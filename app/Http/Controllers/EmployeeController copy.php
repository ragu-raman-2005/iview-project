<?php

namespace App\Http\Controllers;

use App\Mail\SendEmail;
use Illuminate\Support\Arr;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Mail;
use Illuminate\Support\Facades\Storage;
use App\Models\Requestor;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\Invoice;
use App\Models\Invoice_activity;
use App\Models\Master;
use App\Models\Checklist;
use Session;
use Auth;
use Illuminate\Support\Str;
use DB;
use DateTime;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use PhpParser\Node\Stmt\Foreach_;
use App\Models\Misreport_Formulation;




class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = User::join('masters', 'masters.id', '=', 'users.role')
                ->where('masters.master_for', 1)
                ->select('users.*', 'masters.master_value as roles')->get();
            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($row) {
                    $btn = '<center><a href="" data-toggle="tooltip" id="edit_user_data" data-id="' . $row->id . '" data-original-title="Edit" id="edit_master_data" class="edit btn btn-primary btn-sm editCustomer">Edit</a>';
                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin/user_list');
    }
    public function activity_list(Request $request)
    {
        try {
           // if (Auth::user()->role != 2 || Auth::user()->role != 4 ) {
            $employee_id = Auth::id();
            // dd($employee_id);
            $get_processing_invoices = Invoice::where('status', '!=', 0)->where('status', '!=', 1)
                ->where('deleted_at', null)
                ->where('req_id', null)
                ->where(function($query) use ($employee_id){
                    $query->orWhere('uploaded_by', '=', $employee_id);
                    $query->orWhere('assigned_to', '=', $employee_id);
                    $query->orWhere('scanner_id', '=', $employee_id);
                    $query->orWhere('bm_id', '=', $employee_id);
                    $query->orWhere('ba_id', '=', $employee_id);
                    $query->orWhere('bh_id', '=', $employee_id);
                    $query->orWhere('fs_id', '=', $employee_id);
                    $query->orWhere('fm_id', '=', $employee_id);
                    $query->orWhere('fc_id', '=', $employee_id);
                    $query->orWhere('qc_id', '=', $employee_id);
                })
                ->get();
            // if (Auth::user()->role == 2) {
            //     $get_processing_invoices->OrWhere('requestor_tickets.supervisor_id', $employee_id);
            // }

                // dd($get_processing_invoices);
            // }
            // else
            // {
            //     $employee_id = Auth::id();
            //     $get_processing_invoices = Invoice::where('status', '!=', 0)->where('status', '!=', 1)
            //     ->where('deleted_at', null)
            //     ->where('req_id', null)
            //     ->where(function($query) use ($employee_id){
            //         $query->orWhere('uploaded_by', '=', $employee_id);
            //         $query->orWhere('assigned_to', '=', $employee_id);
            //         $query->orWhere('scanner_id', '=', $employee_id);
            //         $query->orWhere('bm_id', '=', $employee_id);
            //         $query->orWhere('ba_id', '=', $employee_id);
                    // $query->orWhere('bh_id', '=', $employee_id);
                    // $query->orWhere('fs_id', '=', $employee_id);
                    // $query->orWhere('fm_id', '=', $employee_id);
                    // $query->orWhere('fc_id', '=', $employee_id);
                    // $query->orWhere('qc_id', '=', $employee_id);
            //     });
           // }
            return Datatables::of($get_processing_invoices)
                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= ($get_processing_invoices->id);

                    return $ticket_id . '';
                })

                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_no', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorname != null ? $get_processing_invoices->vendorname : $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('name')->first();
                    if (isset($assigned_to->name)) {

                        return $assigned_to->name . '';
                    } else {

                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('name')->first();
                        return  $empname ? $empname->name : 'Not Available';
                    }
                })
                ->addColumn('status', function ($get_processing_invoices) {
                    $status = '';
                    if ($get_processing_invoices->status >= '2') {
                        if ($get_processing_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_processing_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {
                            $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                            // dd($assigned_to);
                            if (isset($assigned_to->role)) {

                                // dd($assigned_to->role);
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                if (isset($userrole)) {
                                    if ($userrole->master_value != null) {
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                    }
                                }
                            } else {

                                $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                if ($empname != null) {
                                    $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                    if (isset($userrole)) {
                                        if ($userrole->master_value != null) {
                                            $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                        }
                                    }
                                }
                            }
                        }
                    } else if ($get_processing_invoices->status == '3') {
                        $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                    } else if ($get_processing_invoices->status == '5') {
                        $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                    } else if ($get_processing_invoices->status == '0') {
                        $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                    } else if ($get_processing_invoices->status == '1') {
                        $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();

                        if (isset($assigned_to->role)) {

                            $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                            if (isset($userrole)) {
                                if ($userrole->master_value != null) {
                                    $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                }
                            }
                        }
                    }

                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    $path = $get_processing_invoices->document_path . $get_processing_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_processing_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }

                    $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->ticket_id . '\')"></a>';
                    if (Auth::user()->role == 1) {
                        $deleteactivity = '<a style="cursor: pointer; padding: 5px;  color: red;" class="fa fa-trash view pdf" title="View Activity" onClick="delete_invoice(\'' . $get_processing_invoices->id . '\')"></a>';
                    } else {
                        $deleteactivity = '';
                    }


                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_processing_invoices->document_name . '\', \'' . $get_processing_invoices->ticket_id . '\');"></a>' . $activity . '' . $deleteactivity . '
                   </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("ticket_id", "invoice_id", "invoice_name", "invoice_amount", "invoice_date", "assigned_to", "status", "action", "invoice_no", "id"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
        return view('admin/my_activity');
    }
    public function requestor_activity_list(Request $request)
    {
        try {
            // if (Auth::user()->role != 2 || Auth::user()->role != 4 ) {
                $employee_id = Auth::id();
                $get_processing_invoices = DB::table('requestor_tickets')
                ->select(
                    'requestor_tickets.req_id',
                    'requestor_tickets.selected_quote',
                    'requestor_tickets.request',
                    'requestor_tickets.bill_qty',
                    'requestor_tickets.vendorquote',
                    'requestor_tickets.created_at',
                    'invoices.assigned_to as inv_assigned_to',
                    'requestor_tickets.assigned_to',
                    'requestor_tickets.id',
                    'requestor_tickets.attachment',
                    'requestor_tickets.poqc_verified',
                    'invoices.invoice_id',
                    'invoices.id as invid',
                    'invoices.req_povendorname as invreq_povendorname',
                    'invoices.bm_id',
                    'invoices.fs_id',
                    'invoices.fm_id',
                    'invoices.fc_id',
                    'invoices.qc_id',
                )->leftjoin('invoices', 'invoices.req_id', '=', 'requestor_tickets.id')->where('requestor_tickets.status', '!=', 0)
                // ->where('invoices.scanner_id', null)
                ->where(function($query) use ($employee_id){
                    $query->orWhere('requestor_tickets.created_by', '=', $employee_id);
                    $query->orWhere('requestor_tickets.assigned_to', '=', $employee_id);
                    $query->orWhere('requestor_tickets.req_id', '=', $employee_id);
                    $query->orWhere('requestor_tickets.requestor_id', '=', $employee_id);
                    $query->orWhere('requestor_tickets.supervisor_id', '=', $employee_id);
                    $query->orWhere('requestor_tickets.purchasebm_id', '=', $employee_id);
                    $query->orWhere('requestor_tickets.dh_id', '=', $employee_id);
                    $query->orWhere('requestor_tickets.bh_id', '=', $employee_id);
                    $query->orWhere('requestor_tickets.purchasebm1_id', '=', $employee_id);
                    $query->orWhere('requestor_tickets.poqc_id', '=', $employee_id);
                    $query->orWhere('invoices.bm_id', '=', $employee_id);
                    $query->orWhere('invoices.fs_id', '=', $employee_id);
                    $query->orWhere('invoices.fm_id', '=', $employee_id);
                    $query->orWhere('invoices.fc_id', '=', $employee_id);
                    $query->orWhere('invoices.qc_id', '=', $employee_id);
                });
                // $query->orWhere('bh_id', '=', $employee_id);
                // $query->orWhere('fs_id', '=', $employee_id);
                // $query->orWhere('fm_id', '=', $employee_id);
                // $query->orWhere('fc_id', '=', $employee_id);
                // $query->orWhere('qc_id', '=', $employee_id);
                // if (Auth::user()->role == 4) {
                //     $get_processing_invoices->OrWhere('requestor_tickets.supervisor_id', $employee_id);
                // }
                
                // $result = $get_processing_invoices->get();
            // }else
            // {
            //     $employee_id = Auth::id();
            //     $get_processing_invoices = DB::table('requestor_tickets')
            //     ->select(
            //         'requestor_tickets.req_id',
            //         'requestor_tickets.request',
            //         'requestor_tickets.bill_qty',
            //         'requestor_tickets.vendorquote',
            //         'requestor_tickets.created_at',
            //         'invoices.assigned_to as inv_assigned_to',
            //         'requestor_tickets.assigned_to',
            //         'requestor_tickets.id',
            //         'requestor_tickets.attachment',
            //         'requestor_tickets.poqc_verified',
            //         'invoices.invoice_id',
            //         'invoices.id as invid',
            //         'invoices.req_povendorname as invreq_povendorname'


            //     )->leftjoin('invoices', 'invoices.req_id', '=', 'requestor_tickets.id')->where('requestor_tickets.status', '!=', 0)
                //  ->where(function($query) use ($employee_id){
                //     $query->orWhere('requestor_tickets.created_by', '=', $employee_id);
                //     $query->orWhere('requestor_tickets.assigned_to', '=', $employee_id);
                //     $query->orWhere('requestor_tickets.requestor_id', '=', $employee_id);
                //     $query->orWhere('requestor_tickets.supervisor_id', '=', $employee_id);
                //     $query->orWhere('requestor_tickets.purchasebm_id', '=', $employee_id);
                //     $query->orWhere('requestor_tickets.dh1_id', '=', $employee_id);
                //     $query->orWhere('requestor_tickets.bh_id', '=', $employee_id);
                //     $query->orWhere('requestor_tickets.purchasebm1_id', '=', $employee_id);
                //     $query->orWhere('requestor_tickets.poqc_id', '=', $employee_id);
                // });

            // }
            return Datatables::of($get_processing_invoices)
                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= ($get_processing_invoices->id);

                    return $ticket_id . '';
                })
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= ucfirst($get_processing_invoices->req_id) . '-<span class="badge badge-soft-warning font-size-12">' . $get_processing_invoices->invoice_id . '</span>';

                    return $ticket_id . '';
                })
                ->addColumn('invoiceid', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= ucfirst($get_processing_invoices->invoice_id);

                    return $ticket_id . '';
                })

                ->addColumn('request', function ($get_processing_invoices) {

                    $invoice_id = '';
                    // $invoice_id .= $get_processing_invoices->request == 1 ? 'Recurring' : 'Project';

                    if($get_processing_invoices->request == 1 ){
                        $req_type = 'Recurring';
                    }elseif($get_processing_invoices->request == 2){
                        $req_type = 'Project';
                    }else{
                        $req_type = 'Travel';
                    }
                    $invoice_id .= $req_type;

                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invreq_povendorname;
                    return $invoice_id . '';
                })
                ->addColumn('bill_qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $uploaded_at = $get_processing_invoices->created_at;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices->inv_assigned_to == null ? $get_processing_invoices->assigned_to : $get_processing_invoices->inv_assigned_to)->get('name')->first();
                    if (isset($assigned_to->name)) {
                        $status = '<span class="badge badge-soft-info font-size-12">' . $assigned_to->name . '-Processing</span>';
                        return $status . '';
                    }
                })

                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    //    if(isset($get_processing_invoices->invid)){
                    //     $invid=$get_processing_invoices->invid;
                    //    }else{
                    //     $invid=$get_processing_invoices->id;
                    //    }
                    if ($get_processing_invoices->poqc_verified == 1) {
                        $poqc_status = '<a style="cursor: pointer; padding: 5px;  color: green" class="fa fa-check view pdf" title="POQC Approved" onClick="poqc_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';
                    } else {
                        $poqc_status = '';
                    }
                    $quate_detail = json_decode($get_processing_invoices->selected_quote);
                    if ($get_processing_invoices->attachment) {
                        $att_view = $get_processing_invoices->attachment;
                    }else if ($quate_detail) {
                      $att_view = $quate_detail->file;
                    } else{
                        $att_view = 'images/docimg.gif';
                    }
                    $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_requesor_activity(\'' . $get_processing_invoices->invid . '\',\'' . $get_processing_invoices->req_id . '\',\'' . $get_processing_invoices->id . '\')"></a>';
                    $action .= '<center><a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_activity(\'' . $att_view . '\',\'' . $get_processing_invoices->req_id . '\');"></a>' . $poqc_status . $activity . '</center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("ticket_id", "request", "bill_qty", "vendorquote", "invoice_date", "assigned_to", "status", "action", "invoiceid", "id","invoice_name"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
        return view('admin/my_activity');
    }

    public function get_report_data(Request $request)
    {
        if ($request->ajax()) {
            if ($request->report_for == 1) {
                $res = Invoice::where('created_at', '>=', $request->from_date)->where('status', '!=', 0)->get();
            }
            if ($request->report_for == 2) {
                $res = Invoice::where('created_at', '>=', $request->from_date)->where('created_at', '<=', $request->to_date)->where('status', '!=', 0)->get();
            }
            if ($request->report_for == 3) {
                $res = Invoice::where('status', '!=', 0)->where('scanner_id', $request->user)->orWhere('bm_id', $request->user)->orWhere('bh_id', $request->user)->orWhere('ba_id', $request->user)->orWhere('fs_id', $request->user)->orWhere('fm_id', $request->user)->orWhere('fc_id', $request->user)->orWhere('qc_id', $request->user)->get();
            }
            if ($request->report_for == 4) {
                $res = Invoice::where('status', '!=', 0)->where('created_at', '>=', $request->from_date)->where('scanner_id', $request->user)->orWhere('bm_id', $request->user)->orWhere('bh_id', $request->user)->orWhere('ba_id', $request->user)->orWhere('fs_id', $request->user)->orWhere('fm_id', $request->user)->orWhere('fc_id', $request->user)->orWhere('qc_id', $request->user)->get();
            }
            if ($request->report_for == 5) {
                $res = Invoice::where('status', '!=', 0)->where('created_at', '>=', $request->from_date)->where('created_at', '<=', $request->to_date)->where('scanner_id', $request->user)->orWhere('bm_id', $request->user)->orWhere('bh_id', $request->user)->orWhere('ba_id', $request->user)->orWhere('fs_id', $request->user)->orWhere('fm_id', $request->user)->orWhere('fc_id', $request->user)->orWhere('qc_id', $request->user)->get();
            }
        }
        $data = array();
        foreach ($res as $val) {
            if ($request->user == $val->scanner_id) {
                $val->user_role = 'scanner';
            }
            if ($request->user == $val->bm_id) {
                $val->user_role = 'bm';
            }
            if ($request->user == $val->bh_id) {
                $val->user_role = 'bh';
            }
            if ($request->user == $val->ba_id) {
                $val->user_role = 'ba';
            }
            if ($request->user == $val->fs_id) {
                $val->user_role = 'fs';
            }
            if ($request->user == $val->fm_id) {
                $val->user_role = 'fm';
            }
            if ($request->user == $val->fc_id) {
                $val->user_role = 'fc';
            }
            if ($request->user == $val->qc_id) {
                $val->user_role = 'qc';
            }
            array_push($data, $val);
        }

        foreach ($data as $key => $val) {
            if ($val->status < 45) {
                $status = "In progress";
            } else {
                $status = "Completed";
            }
            echo '<tr>';
            echo '<td>';
            echo $key + 1;
            echo '</td>';
            echo '<td>';
            echo $val->ticket_id;
            echo '</td>';
            echo '<td>';
            echo $val->created_at;
            echo '</td>';
            echo '<td>';
            echo $val->updated_at;
            echo '</td>';
            echo '<td>';
            echo $status;
            echo '</td>';
            echo '<td>';
            echo $val->user_role;
            echo '</td>';
            echo '</tr>';
        }
    }
    public function store(Request $request)
    {
        $user_count = User::where('email', $request->employee_email)->count();
        if ($user_count == 0) {
            $user_data = [
                'name' => $request->employee_name,
                'email' => $request->employee_email,
                'phone' => $request->employee_phone,
                'employee_code' => $request->employee_id,
                'password' => Hash::make("123"),
                'role' => $request->role,
                'dh_id' => $request->divisionhead,
                'supervisor' => $request->supervisor,
                'company_id' => $request->company,
                'department' => $request->department,
                'is_supervisor' => $request->is_supervisor,
                'is_divisonhead' => $request->is_divisonhead
            ];
            User::Create($user_data);
            $data['name'] = ucfirst($request->employee_name);
            $data['emailId'] = $request->employee_email;
            $data['password'] ='123';
            $email = $request->employee_email;
            Mail::send('emails.user_creation', $data, function ($message) use ($data,  $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject('Welcome to the I-View');
                $message->to($email);
            });
            return response()->json(['success' => 'Employee saved successfully.']);
        } else {
            return response()->json(['']);
        }
    }
    public function show(Request $request)
    {
        $employee_id = $request->employee_id;
        $data['employee'] = User::find($employee_id);
        return response()->json($data);
    }
    public function update(Request $request)
    {
        $data = User::find($request->id);
        $data->employee_code = $request->employee_id;
        $data->name = $request->employee_name;
        $data->phone = $request->employee_phone;
        $data->email = $request->employee_email;
        $data->role = $request->department;
        $data->save();
        $message = ['status' => 'User-data Updated Successfully'];
        return response()->json($message);
    }
    public function delete(Request $request)
    {
        $master = Employee::find($request->employee_id)->delete();
        $message = ['status' => 'User-data Deleted Successfully'];
        return response()->json($message);
    }
    public function other_upload(Type $var = null)
    {
        if ($_POST['tags'] !== "") {
            $tags = $_POST['tags'];
        } else {
            $tags = "";
        }
        $employee_id = Auth::id();
        $curent_date11 = date('Y-m-d H:i:s');
        $date = new DateTime("now", new \DateTimeZone('Asia/Kolkata'));
        $curent_date = $date->format('Y-m-d H:i:s');
        $ret = array();
        if (!file_exists('upload/invoice_document/' . $employee_id . '/')) {
            mkdir('upload/invoice_document/' . $employee_id . '/', 0777, true);
        }
        $output_dir = 'upload/invoice_document/' . $employee_id . '/';
        if (isset($_FILES["file"])) {
            if (!is_array($_FILES["file"]["name"])) //single file
            {
                $fileName = $_FILES["file"]["name"];
                $temp = explode(".", $_FILES["file"]["name"]);
                $newfilename = round(microtime(true)) . '.' . end($temp);
                $ext = (explode(".", $fileName));
                $file_ext = $ext[1];
                $parts = parse_url(url()->full());
                $url =  $parts['scheme'] . '://' . $parts['host'] . '/';
                $image_path = "upload/invoice_document/" . $employee_id . "/";
                $image_url = $url . $image_path . $newfilename;
                $data = array(
                    'uploaded_by' => $employee_id,
                    'invoice_id' => $_POST['invoice_id'],
                    'document_orginal_name' => $fileName,
                    'file_for' => $tags,
                    'document_name' => $newfilename,
                    'document_ext' => $file_ext,
                    'document_path' => $image_path,
                    'document_url' => $image_url,
                );
                DB::table('other_documents')->insert($data);
                $master_doc_id = DB::getPdo()->lastInsertId();
                $activity_data = Invoice::where('id', $_POST['invoice_id'])->get();
                $adata = array(
                    'invoice_id' => $_POST['invoice_id'],
                    'user_id' => Auth::id(),
                    'role' => 'scanner',
                    'remark' => '',
                    'activity' => 'Uploading Other Documents'
                );
                DB::table('invoice_activities')->insert($adata);
                move_uploaded_file($_FILES["file"]["tmp_name"], $output_dir . $newfilename);
                $output_path = $image_path . $newfilename;
                array_push($ret, $master_doc_id);
                array_push($ret, $output_path);
                $rdata = $master_doc_id;
            } else {
                $fileCount = count($_FILES["myfile"]["name"]);
                for ($i = 0; $i < $fileCount; $i++) {
                    $fileName = $_FILES["myfile"]["name"][$i];
                    $duplicate_fileName = $employee_id[$i];
                    // $ret[]= $fileName;
                }
            }
            return $data;
        }
    }
    public function scanner_requestorupload(Request $req)
    {
        // dd($req->all());
        $image = $req->file('file_input');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('upload/invoice_document'), $new_name);
        if (!file_exists('upload/invoice_document/')) {
            mkdir('upload/invoice_document/', 0777, true);
        }
        $output_dir = 'upload/invoice_document/';
        $image_path = 'upload/invoice_document/';
        $output_path = $image_path;
        $data = ['document_name' => $new_name, 'document_path' => $output_path];
        DB::table('invoices')->where('id', $req->req_ticketid)->update($data);
        return back()->withInput();
    }

    public function doc_reqinvoice_delete(Request $req){
        // dd($req->all());
        $data = ['document_name' => null, 'document_path' => null];
        DB::table('invoices')->where('id', $req->ticket_id)->update($data);
        return 1;
    }
    public function upload_invoice(Request $req)
    {
        
        try {
            $employee_id = Auth::id();
            $curent_date11 = date('Y-m-d H:i:s');
            $date = new DateTime("now", new \DateTimeZone('Asia/Kolkata'));
            $curent_date = $date->format('Y-m-d H:i:s');
            $ret = array();
            if (!file_exists('upload/invoice_document/' . $employee_id . '/')) {
                mkdir('upload/invoice_document/' . $employee_id . '/', 0777, true);
            }
            $output_dir = 'upload/invoice_document/' . $employee_id . '/';
            if (isset($_FILES["myfile"])) {
                if (!is_array($_FILES["myfile"]["name"])) //single file
                {
                    $fileName = $_FILES["myfile"]["name"];
                    $temp = explode(".", $_FILES["myfile"]["name"]);
                    $newfilename = round(microtime(true)) . '.' . end($temp);
                    $ext = (explode(".", $fileName));
                    $file_ext = $ext[1];
                    $parts = parse_url(url()->full());
                    $url =  $parts['scheme'] . '://' . $parts['host'] . '/';
                    // Storage::disk('minio')->put('upload/invoice_document/', $req->file('myfile'));
                    $image_path = "upload/invoice_document/" . $employee_id . "/";
                    $image_url = $url . $image_path . $newfilename;
                    //output: INV-000001
                    $data = array(

                        'uploaded_by' => $employee_id,
                        'media_type' => $req->media_type,
                        'uploaded_at' => $curent_date,
                        'document_orginal_name' => $fileName,
                        'document_name' => $newfilename,
                        'document_ext' => $file_ext,
                        'document_path' => $image_path,
                        'document_url' => $image_url,
                        'flow_status' => 1,
                        'category_id' => $req->categoryid

                    );
                    Invoice::create($data);
                    $master_doc_id = DB::getPdo()->lastInsertId();


                    // if ($master_doc_id < 9) {
                    $invoices_count = DB::table('invoices')->where('company_id', $req->companyid)->get()->count();
                    $last_invoice = DB::table('invoices')->where('company_id', $req->companyid)->orderBy('id', 'DESC')->first();
                    if ($last_invoice) {
                        if ($last_invoice->company_pkey != null) {
                            $tmp_code =  str_pad(($last_invoice->company_pkey + 1), 5, "0", STR_PAD_LEFT);
                            $compkey = $last_invoice->company_pkey + 1;
                        }
                        if ($last_invoice->company_pkey == null) {
                            $tmp_code =  str_pad((1), 5, "0", STR_PAD_LEFT);
                            $compkey = 1;
                        }
                    } else {
                        $tmp_code =  str_pad((1), 5, "0", STR_PAD_LEFT);
                        $compkey = 1;
                    }


                    $ticket_code = $req->companyname . date('m') . date('y') . '/' . $tmp_code;
                    $data1 = array(
                        'company_id' => $req->companyid,
                        'company_pkey' => $compkey,
                        'ticket_id' => $ticket_code,
                        'document_name' =>  str_replace("/", "-", $ticket_code) . '.' . end($temp),

                    );
                    $newfilename = str_replace("/", "-", $ticket_code) . '.' . end($temp);
                    Invoice::where('id', $master_doc_id)->update($data1);
                    $activity_data = Invoice::where('id', $master_doc_id)->get();
                    $adata = array(
                        'invoice_id' => $master_doc_id,
                        'user_id' => Auth::id(),
                        'role' => 'scanner',
                        'activity' => 'Uploading Document',
                        'status' => 0,
                        'remark' => '',
                        'ticket_status' => 1,
                    );
                    DB::table('invoice_activities')->insert($adata);
                    DB::table('new_mis_report_formulation')->insert(['invoice_id' => $master_doc_id, 'scanner_rev_date' => date('Y-m-d h:i:s')]);
                    move_uploaded_file($_FILES["myfile"]["tmp_name"], $output_dir . $newfilename);
                    $output_path = $image_path . $newfilename;
                    array_push($ret, $master_doc_id);
                    array_push($ret, $output_path);
                    $rdata = $master_doc_id;
                } else {
                    $fileCount = count($_FILES["myfile"]["name"]);
                    for ($i = 0; $i < $fileCount; $i++) {
                        $fileName = $_FILES["myfile"]["name"][$i];
                        $duplicate_fileName = $employee_id[$i];
                    }
                }
                return $rdata;
            }
        } catch (Exception $e) {

            echo 'Message: ' . $e->getMessage();
        }
    }
    public function upload_preapproved_doc(Request $req)
    {
        // $employee_id = Session::get('employee_id');
        $employee_id = Auth::id();
        $curent_date11 = date('Y-m-d H:i:s');
        $date = new DateTime("now", new \DateTimeZone('Asia/Kolkata'));
        $curent_date = $date->format('Y-m-d H:i:s');
        $ret = array();
        if (!file_exists('upload/pre_approved_document/' . $employee_id . '/')) {
            mkdir('upload/pre_approved_document/' . $employee_id . '/', 0777, true);
        }
        $output_dir = 'upload/pre_approved_document/' . $employee_id . '/';
        if (isset($_FILES["myfile"])) {
            if (!is_array($_FILES["myfile"]["name"])) //single file
            {
                $fileName = $_FILES["myfile"]["name"];
                $temp = explode(".", $_FILES["myfile"]["name"]);
                $newfilename = round(microtime(true)) . '.' . end($temp);
                $ext = (explode(".", $fileName));
                $file_ext = $ext[1];
                $parts = parse_url(url()->full());
                $url =  $parts['scheme'] . '://' . $parts['host'] . '/';
                $image_path = "upload/pre_approved_document/" . $employee_id . "/";
                $image_url = $url . $image_path . $newfilename;
                $data = array(
                    'invoice_id' => $req->ticket_id,
                    'uploaded_by' => $employee_id,
                    'created_at' => $curent_date,
                    'document_orginal_name' => $fileName,
                    'document_name' => $newfilename,
                    'document_ext' => $file_ext,
                    'document_path' => $image_path,
                    'document_url' => $image_url,
                );

                DB::table('preapproved_documents')->insert($data);
                $master_doc_id = DB::getPdo()->lastInsertId();
                move_uploaded_file($_FILES["myfile"]["tmp_name"], $output_dir . $newfilename);
                $output_path = $image_path . $newfilename;
                array_push($ret, $master_doc_id);
                array_push($ret, $output_path);
                $rdata = $master_doc_id;
            } else {
                $fileCount = count($_FILES["myfile"]["name"]);
                for ($i = 0; $i < $fileCount; $i++) {
                    $fileName = $_FILES["myfile"]["name"][$i];
                    $duplicate_fileName = $employee_id[$i];
                }
            }
            return ['rdata' => $rdata, 'data' => $data];
        }
    }
    public function upload_profilepic(Request $req)
    {
        $employee_id = Auth::id();
        $curent_date11 = date('Y-m-d H:i:s');
        $date = new DateTime("now", new \DateTimeZone('Asia/Kolkata'));
        $curent_date = $date->format('Y-m-d H:i:s');
        $ret = array();
        if (!file_exists('upload/profilepics/')) {
            mkdir('upload/profilepics/', 0777, true);
        }
        $output_dir = 'upload/profilepics/';
        if (isset($_FILES["myfile"])) {
            if (!is_array($_FILES["myfile"]["name"])) //single file
            {
                $fileName = $_FILES["myfile"]["name"];
                $temp = explode(".", $_FILES["myfile"]["name"]);
                $newfilename = $employee_id;

                $ext = (explode(".", $fileName));
                $file_ext = $ext[1];
                $parts = parse_url(url()->full());
                $url =  $parts['scheme'] . '://' . $parts['host'] . '/';
                $image_path = "upload/profilepics/" . $newfilename . "." . $file_ext;
                $image_url = $url . $image_path . $newfilename . '.' . $file_ext;

                $data = array(
                    'profile_pic' => $image_path,
                );

                DB::table('users')->where('id', Auth::id())->update($data);
                $master_doc_id = DB::getPdo()->lastInsertId();

                $dirHandle = opendir($output_dir);
                while ($file = readdir($dirHandle)) {
                    if ($file == $newfilename) {
                        unlink($output_dir . "/" . $file); //give correct path,
                    }
                }

                move_uploaded_file($_FILES["myfile"]["tmp_name"], $output_dir . $newfilename . '.' . $file_ext);
                $output_path = $image_path . $newfilename;
                array_push($ret, $master_doc_id);
                array_push($ret, $output_path);

                $rdata = $master_doc_id;
            } else {
                $fileCount = count($_FILES["myfile"]["name"]);
                for ($i = 0; $i < $fileCount; $i++) {
                    $fileName = $_FILES["myfile"]["name"][$i];
                    $duplicate_fileName = $employee_id[$i];
                }
            }
            return ['rdata' => $rdata, 'data' => $data];
        }
    }
    public function get_pending_invoices(Request $req)
    {
        try {


            //             $get_pending_invoices = Invoice::where('uploaded_by', $req->auth_id)
            //                 ->where('req_id', null)
            // //   ->where('reverted_by', '!=', 44)
            //                 ->where('status', 1)
            //                 ->where('deleted_at', null)
            //                 ->where('payment_status', 0)
            //                 ->orwhere('status', 4)
            //                 ->orwhere('assigned_to', Auth::id())
            //                 ->where('company_id', '!=', null)
            //                 ->orderBy('created_at', 'desc');
            $variable = $req->auth_id;
            $get_pending_invoices = Invoice::orderBy('created_at', 'desc')
                ->where(function ($query) use ($variable) {
                    $query->where('uploaded_by', $variable)
                        ->where('req_id', null)
                        //   ->where('reverted_by', '!=', 44)
                        ->where('status', 1)
                        ->where('deleted_at', null)
                        ->where('payment_status', 0)
                        // ->orwhere('status', 4)
                        // ->orwhere('assigned_to', Auth::id())
                        ->where('company_id', '!=', null)
                        ->orderBy('created_at', 'desc');
                })
                ->orwhere(function ($query2) {
                    $query2->where('company_id', '!=', null)->where('assigned_to', Auth::id());
                })->get();



            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->invoice_no != null) {
                        $invno = '<span class="badge badge-soft-info font-size-12">INVOICE NO:' . $get_pending_invoices->invoice_no . '</span>';
                    } else {
                        $invno = '';
                    }
                    $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br>' . $invno;
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = date('h:i A', strtotime($DateTime));

                    $uploaded_at .= $data . ' ' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $checkount = DB::table('invoices')->where('ticket_id', $get_pending_invoices->ticket_id)->where('invoice_no', $get_pending_invoices->invoice_no)->count();
                    $status = '';
                    if ($get_pending_invoices->revert_status == '1') {
                        $status .= '<span class="badge badge-soft-danger font-size-12">Reverted</span>';
                    } else {

                        if ($get_pending_invoices->status == '1') {
                            $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                        } else if ($get_pending_invoices->status > '2') {
                            if ($get_pending_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Completed</span>';
                            } else {
                                $status .= '<span class="badge badge-info font-size-12">Processing</span>';
                            }
                        }
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    if ($get_pending_invoices->req_quote1 != null) {
                        $path = $get_pending_invoices->document_path;
                    } else {
                        $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    }
                    $path1 = str_replace("/", "'\'", $path);
                    if (($get_pending_invoices->scanner_checklists_status == 1)) {
                        $edit_color = "green";
                    } else {
                        $edit_color = "red";
                    }
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $checkcount = DB::table('invoices')->where('ticket_id', $get_pending_invoices->ticket_id)->where('invoice_no', $get_pending_invoices->invoice_no)->count();

                    if ($get_pending_invoices->document_path == null) {
                        $fileupload = '<form  action="' . url('/scanner_requestorupload') . '"}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="' . csrf_token() . '" />

                        <div class="image-upload">
                        <label for="file-input">
                        <i class="fa fa-upload" aria-hidden="true"></i>
                        </label>
                        <input  type="number" name="req_ticketid" value="' . $get_pending_invoices->id . '"/>

                        <input id="file-input" type="file" name="file_input" onchange="form.submit()"/>
                        </form>';
                        $viewinvoice = '';
                        $delete = '';
                        $editinvoice = '';
                        $reject = '<a style="cursor: pointer; padding: 5px;color: red;" onclick="rejectreq_invoice(' . $get_pending_invoices->id . ')"class="fa fa-refresh view pdf" title=" ticket"></a>';
                    } else {
                        $fileupload = '';
                        $viewinvoice = '<a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>';
                        if ($checkcount == 1) {
                            $delete = '<a style="cursor: pointer; padding: 5px;color: red;" onclick="delete_invoice(' . $get_pending_invoices->id . ')"class="fa fa-trash view pdf" title="Delete ticket"></a>';
                        } else {
                            $delete = '';
                        }

                        $editinvoice = '<a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>';
                        $reject = '';
                    }

                    $action .= '<center>' . $fileupload . '<a style="cursor: pointer; padding: 5px;color:blue;" onClick="add_documents(\'' . $get_pending_invoices->id . '\', \'' . $get_pending_invoices->ticket_id . '\');" class="fa fa-plus" title="add_documents">' . $viewinvoice . '<a style="cursor: pointer; padding: 5px;color:' . $edit_color . ';" onClick="edit_checkbox(' . $get_pending_invoices->id . ');" class="fa fa-list" title="checklist"></a>' . $editinvoice . $delete . $reject . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a></center> </div>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function feedbacks(Request $req)
    {
        // dd($req->all());
        $tabledatas = DB::table('feedbacks')->where('invoice_id', $req->invoice_id)->where('feedback', '!=', null)->get()->toArray();
        if ($tabledatas != null) {
            $tablehtml = '';
            foreach ($tabledatas as $tabledata) {
                $tablehtml .= '<tr style="text-align:center">';
                $tablehtml .= '<td>' . $tabledata->feedback . '</td>';
                $tablehtml .= '<td>' . DB::table('users')->find($tabledata->assigned_by)->name . '</td>';
                $tablehtml .= '<td>' . $tabledata->created_at . '</td>';
                $tablehtml .= '</tr>';
            }
            return $tablehtml .= '';
        } else {
            $tablehtml = "";
            $tablehtml .= '<tr style="text-align:center"><td colspan="3">No Feedbacks Found</td></tr>';
            return $tablehtml;
        }
    }

    public function get_reqpending_invoices(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('uploaded_by', $req->auth_id)
            ->where(function ($query) {
                $query->where('status', 1)
                ->where('deleted_at', null)
                ->where('req_id', '!=', null)
                ->where('req_scannerreject', 0)
                ->where('payment_status', 0);
            })
            ->orwhere(function ($query2) {
                $query2->where('status', 1)
                ->where('deleted_at', null)
                ->where('req_id', '!=', null)
                ->where('req_scannerreject', 0)
                ->where('reverted_by','!=',null);
            })->get();




            // $get_pending_invoices = Invoice::where('uploaded_by', $req->auth_id)
            //     ->where('status', 1)
            //     ->where('deleted_at', null)
            //     ->where('req_id', '!=', null)
            //     ->where('req_scannerreject', 0)
            //     ->where('payment_status', 0)
            //     ->orwhere('reverted_by','!=',null)
            //     // ->orwhere('status', 4)
            //     ->orderBy('created_at', 'desc');
            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->invoice_id != null) {
                        $invno = '<span class="badge badge-soft-info font-size-12">INVOICE ID:' . $get_pending_invoices->invoice_id . '</span>';
                    } else {
                        $invno = '<span class="badge badge-soft-info font-size-12">PO-NO:' . $get_pending_invoices->req_ponumber . '</span>';
                    }
                    $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br>' . $invno;
                    return $ticket_id . '';
                })
                ->addColumn('pono', function ($get_pending_invoices) {
                    $uploaded_at = '';

                    $uploaded_at .= $get_pending_invoices->req_ponumber;

                    return $uploaded_at . '';
                })
                ->addColumn('vendorname', function ($get_pending_invoices) {
                    $uploaded_at = '';

                    $uploaded_at .= $get_pending_invoices->req_povendorname;

                    return $uploaded_at . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = date('h:i A', strtotime($DateTime));
                    $uploaded_at .= $data . ' ' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->revert_status == '1') {
                        $status .= '<span class="badge badge-soft-danger font-size-12">Reverted</span>';
                    } else {
                        if ($get_pending_invoices->status == '1') {
                            $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                        } else if ($get_pending_invoices->status == '2') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">Partial Payment-Assigned</span>';
                        } else if ($get_pending_invoices->status > '2') {
                            if ($get_pending_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Completed</span>';
                            } else {
                                $status .= '<span class="badge badge-info font-size-12">Processing</span>';
                            }
                        }
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    if (($get_pending_invoices->scanner_checklists_status == 1)) {
                        $edit_color = "green";
                    } else {
                        $edit_color = "red";
                    }
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    if ($get_pending_invoices->document_path == null) {
                        $fileupload = '<form  action="' . url('/scanner_requestorupload') . '"}}" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="_token" value="' . csrf_token() . '" />

                        <div class="image-upload ' . $get_pending_invoices->id . '">
                        <label for="file-input' . $get_pending_invoices->id . '">
                        <i class="fa fa-upload" aria-hidden="true"></i>
                        </label>
                        <input  type="number" name="req_ticketid" value="' . $get_pending_invoices->id . '"/>

                        <input id="file-input' . $get_pending_invoices->id . '" type="file" name="file_input" onchange="form.submit()"/>

                        </form>';
                        $viewinvoice = '';
                        $delete = '';
                        // $editinvoice = '';
                        $editinvoice = '<a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_reqinvoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>';
                        $reject = '<a style="cursor: pointer; padding: 5px;color: red;" onclick="rejectreq_invoice(' . $get_pending_invoices->id . ')"class="fa fa-undo" title="Revert ticket"></a>';
                        $deletedocument = '<a style="cursor: pointer; padding: 5px;color: red;" onClick="documnetdeletereq_invoice(' . $get_pending_invoices->id . ')"class="fa fa-eye-slash" title="Delete Doc"></a>';
                    } else {
                        $fileupload = '';
                        $viewinvoice = '<a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_reqinvoice(\'' . $path . '\', \'' . $get_pending_invoices->ticket_id . '\');"></a>';
                        $delete = '<a style="cursor: pointer; padding: 5px;color: red;" onclick="req_deleteinvoice(' . $get_pending_invoices->id . ')"class="fa fa-trash view pdf" title="Delete ticket"></a>';
                        $editinvoice = '<a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_reqinvoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>';
                        // $reject = '';
                        $reject = '<a style="cursor: pointer; padding: 5px;color: red;" onclick="rejectreq_invoice(' . $get_pending_invoices->id . ')"class="fa fa-undo" title="Revert ticket"></a>';
                        $deletedocument = '<a style="cursor: pointer; padding: 5px;color: red;" onClick="documnetdeletereq_invoice(' . $get_pending_invoices->id . ')"class="fa fa-eye-slash" title="Delete Doc"></a>';
                    }

                    $action .= '<center>' . $fileupload  . $viewinvoice . '<a style="cursor: pointer; padding: 5px;color:' . $edit_color . ';" onClick="edit_reqcheckbox(' . $get_pending_invoices->id . ');" class="fa fa-list" title="checklist"></a>' . $editinvoice  . $reject . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>'. $deletedocument .'</center> </div>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "pono", "ticket_id", "uploaded_at", "status", "vendorname", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function get_partial_payment(Request $req)
    {

        $invoicedata = DB::table('invoices')->where('id', $req->invoice_id)->first();
        $payments = "";
        if ($invoicedata->payment_history != null) {
            $array = Arr::collapse(json_decode($invoicedata->payment_history, true));

            $total = 0;
            foreach ($array as $key => $value) {
                $payments .= "<tr><td>$invoicedata->ticket_id</td><td>$key</td><td>$value</td></tr>";
                $total += $value;
            }
            $payments .= "<tr><td></td><td><b>Total : </b></td><td>$total</td></tr>";
        } else {
            $payments .= "<tr><td colspan='3'>No Records Found</td></tr>";
        }
        return ['paymenthistory' => $payments, 'totalpoamount' => $invoicedata->req_poamount, 'balancepoamount' => $invoicedata->req_poamount - $total];
    }

    public function reject_reqtickets(Request $req)
    {

        $invoice = DB::table('invoices')->where('id', $req->invoice_id)->first();
        $get_pending_invoices = Requestor::where('id', $invoice->req_id)->first();
        $departmentuser = DB::table('users')->find($get_pending_invoices->department);

        // $get_pending_invoices = Requestor::where('id', $invoice->req_id)->update(['assigned_to' => $departmentuser->id, 'status' => 5, 'bh_id' => null, 'purchasebm1_id' => $departmentuser->id, 'created_by' => Auth::id(), 'rejected_byscanner' => 1, 'po_date' => null]);
        $get_pending_invoices = Requestor::where('id', $invoice->req_id)->update(['assigned_to' => $departmentuser->id, 'status' => 5, 'bh_id' => null, 'purchasebm1_id' => $departmentuser->id, 'created_by' => Auth::id(), 'rejected_byscanner' => 1, ]);
        DB::table('invoices')->where('id', $req->invoice_id)->update(['status' => 1, 'req_scannerreject' => 1]);

        $user = User::find(Auth::id());
        $assgineduser = User::find($departmentuser->id);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . Invoice::find($req->invoice_id)->req_id
            . ' ';
        $data['ticket_code'] = Invoice::find($req->invoice_id)->req_id;
        $email = $assgineduser->email;
        $subject = " Ticket Rejected ";
        Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
        $reqdata = array(
            'req_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Scanner',
            'activity' => 'Scanner Reject Ticket',
            'ticket_status' => 2,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($reqdata);


        DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->invoice_id, 'assigned_by' => Auth::id()]);
    }


    public function get_invoices_detailsfc(Request $req)
    {
        $check = array();
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 9)->get();
        if (isset($checklist['0'])) {
            foreach ($checklist as $key => $checkbox_data) {
                $id = $key + 1;
                if ($checkbox_data->checkbox_value == 'Yes') {
                    $yes = "checked";
                    $no = "";
                } else if ($checkbox_data->checkbox_value == 'No') {
                    $no = "checked";
                    $yes = "";
                } else {
                    $no = "";
                    $yes = "";
                }
                $fm_data = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 8)->where('checkbox_label', $checkbox_data->checkbox_label)->get();
                if (isset($fm_data['0'])) {
                    if ($fm_data['0']->checkbox_value == 'Yes') {
                        $f_yes = "checked";
                        $f_no = "";
                    } else if ($fm_data['0']->checkbox_value == 'No') {
                        $f_yes = "";
                        $f_no = "checked";
                    } else {
                        $f_yes = "";
                        $f_no = "";
                    }
                }
                $s = '<input id="bm_checbox_name" name="fc_checbox_name[]" hidden value="' . $checkbox_data->master_id . '">
                <tr>
                    <td class="text-center" scope="col">' . $id . '</td>
                    <td class="text-center" scope="col">' . $checkbox_data->checkbox_label . '</td>

                    <td class="text-center" scope="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" ' . $yes . '  type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox1" value="Yes" required>
                            <label class="form-check-label">
                            Yes
                            </label>
                        </div>
                        </td>
                        <td class="text-center" scope="col">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" ' . $no . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox2" value="No">
                            <label class="form-check-label">
                            No
                            </label>
                        </div>
                    </td>
                </tr>';
                array_push($check, $s);
            }
        } else {
            $res2 = Master::where('master_for', 9)->get();
            foreach ($res2 as $key => $master_data) {
                $fm_data = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 8)->where('checkbox_label', $master_data['master_value'])->get();
                if (isset($fm_data['0'])) {
                    if ($fm_data['0']->checkbox_value == 'Yes') {
                        $f_yes = "checked";
                        $f_no = "";
                    } else if ($fm_data['0']->checkbox_value == 'No') {
                        $f_yes = "";
                        $f_no = "checked";
                    } else {
                        $f_yes = "";
                        $f_no = "";
                    }
                }
                $id = $key + 1;
                $s = '<input id="bm_checbox_name" name="fc_checbox_name[]" hidden value=' . $master_data['id'] . '>
              <tr>
                  <td class="text-center" scope="col">' . $id . '</td>
                  <td class="text-center" scope="col">' . $master_data['master_value'] . '</td>

                  <td class="text-center" scope="col">
                      <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="' . $master_data['master_value'] . '" id="business_checkbox1" value=' . $master_data['checkbox_value1'] . ' required>
                          <label class="form-check-label">
                              ' . $master_data['checkbox_value1'] . '
                          </label>
                      </div>
                      </td>
                      <td class="text-center" scope="col">
                      <div class="form-check form-check-inline">
                          <input class="form-check-input" type="radio" name="' . $master_data['master_value'] . '" id="business_checkbox2" value=' . $master_data['checkbox_value2'] . ' >
                          <label class="form-check-label">
                              ' . $master_data['checkbox_value2'] . '
                          </label>
                      </div>
                  </td>
              </tr>';
                array_push($check, $s);
            }
        }
        $out = '<table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                    <thead class="bg-primary text-white ">
                        <tr>
                            <th class="text-center" scope="col">S.no</th>
                            <th class="text-center" scope="col">Value</th>
                            <th class="text-center" scope="col">Yes</th>
                            <th class="text-center" scope="col">No</th>
                        </tr>
                    </thead>
                    <tbody>' . implode(' ', $check) . '</tbody>
                </table>';
        $data['checklist'] = $out;
        $data['ticket'] = Invoice::find($req->ticket_id);
        return response()->json($data);
    }
    public function get_invoices_detailsfcs(Request $req)
    {
        $check = array();
        $checklist2 = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 8)->get();
        foreach ($checklist2 as $key => $value) {
            $id = $key + 1;
            if ($checkbox_data->checkbox_value == 'Yes') {
                $yes = "checked";
                $no = "";
            } else {
                $no = "checked";
                $yes = "";
            }
            $s = '<div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" ' . $yes . '>
                    <label class="form-check-label">
                        Yes
                    </label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" ' . $no . '>
                    <label class="form-check-label">
                        No
                    </label>
                </div>';
            array_push($data2, $s);
        }
        $check2 = implode('', $data2);
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 9)->get();
        foreach ($checklist as $key => $checkbox_data) {
            $id = $key + 1;
            if ($checkbox_data->checkbox_value == 'Yes') {
                $yes = "checked";
                $no = "";
            } else {
                $no = "checked";
                $yes = "";
            }
            $s = '<input id="bm_checbox_name" name="fm_checbox_name[]" hidden value="' . $checkbox_data->master_id . '">
            <tr>
                <td class="text-center" scope="col">' . $id . '</td>
                <td class="text-center" scope="col">' . $checkbox_data->checkbox_label . '</td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $yes . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox1" value="Yes" required>
                        <label class="form-check-label">
                        Yes
                        </label>
                    </div>
                </td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $no . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox2" value="No" >
                        <label class="form-check-label">
                        No
                        </label>
                    </div>
                </td>
            </tr>';
            array_push($check, $s);
        }
        if (isset($checklist['0'])) {
            $out = '<table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                    <thead class="bg-primary text-white ">
                        <tr>
                            <th class="text-center" scope="col">S.no</th>
                            <th class="text-center" scope="col">Value</th>
                            <th class="text-center" scope="col">Yes</th>
                            <th class="text-center" scope="col">No</th>
                        </tr>
                    </thead>
                    <tbody>' . implode(' ', $check) . '</tbody>
                </table>';
        } else {
            $out = '';
        }
        $data['checklist'] = 'kjb';
        $data['checklist2'] = $check2;
        $data['ticket'] = Invoice::find($req->ticket_id);
        return response()->json($data);
    }
    public function get_invoices_detailsfm(Request $req)
    {
        $check = array();
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 8)->get();
        foreach ($checklist as $key => $checkbox_data) {
            $id = $key + 1;
            if ($checkbox_data->checkbox_value == 'Yes') {
                $yes = "checked";
                $no = "";
            } else if ($checkbox_data->checkbox_value == 'No') {
                $no = "checked";
                $yes = "";
            } else {
                $no = "";
                $yes = "";
            }
            $s = '<input id="bm_checbox_name" name="fm_checbox_name[]" hidden value="' . $checkbox_data->master_id . '">
            <tr>
                <td class="text-center" scope="col">' . $id . '</td>
                <td class="text-center" scope="col">' . $checkbox_data->checkbox_label . '</td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $yes . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox1" value="Yes" required>
                        <label class="form-check-label">
                        Yes
                        </label>
                    </div>
                </td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $no . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox2" value="No">
                        <label class="form-check-label">
                        No
                        </label>
                    </div>
                </td>
            </tr>';
            array_push($check, $s);
        }
        if (isset($checklist['0'])) {
            $out = '<table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                    <thead class="bg-primary text-white ">
                        <tr>
                            <th class="text-center" scope="col">S.no</th>
                            <th class="text-center" scope="col">Value</th>
                            <th class="text-center" scope="col">Yes</th>
                            <th class="text-center" scope="col">No</th>
                        </tr>
                    </thead>
                    <tbody>' . implode(' ', $check) . '</tbody>
                </table>';
        } else {
            $out = '';
        }
        $data['checklist'] = $out;
        $data['ticket'] = Invoice::find($req->ticket_id);
        return response()->json($data);
    }
    public function get_invoices_detailsbm(Request $req)
    {
        $check = array();
        // $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 4)->get();
        $invoice_checklist = DB::table('invoices')->find($req->ticket_id)->category_id;
        // dd($invoice_checklist);
        if (isset($invoice_checklist)) {
            $checklist_no = ($invoice_checklist == 3) ? 12 : 4;
        }
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 4)->get();

        foreach ($checklist as $key => $checkbox_data) {
            $id = $key + 1;
            if ($checkbox_data->checkbox_value == 'Yes') {
                $yes = "checked";
                $no = "";
            } else if ($checkbox_data->checkbox_value == 'No') {
                $no = "checked";
                $yes = "";
            } else {
                $no = "";
                $yes = "";
            }
            $s = '<input id="bm_checbox_name" name="bm_checbox_name[]" hidden value="' . $checkbox_data->master_id . '">
            <tr>
                <td class="text-center" scope="col">' . $id . '</td>
                <td class="text-center" scope="col">' . $checkbox_data->checkbox_label . '</td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $yes . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox1" value="Yes" required>
                        <label class="form-check-label">
                        Yes
                        </label>
                    </div>
                </td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $no . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox2" value="No">
                        <label class="form-check-label">
                        No
                        </label>
                    </div>
                </td>
            </tr>';
            array_push($check, $s);
        }
        if (isset($checklist['0'])) {
            $out = '<table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                    <thead class="bg-primary text-white ">
                        <tr>
                            <th class="text-center" scope="col">S.no</th>
                            <th class="text-center" scope="col">Value</th>
                            <th class="text-center" scope="col">Yes</th>
                            <th class="text-center" scope="col">No</th>
                        </tr>
                    </thead>
                    <tbody>' . implode(' ', $check) . '</tbody>
                </table>';
        } else {
            $out = '';
        }
        $data['checklist'] = $out;
        $data['ticket'] = Invoice::find($req->ticket_id);
        return response()->json($data);
    }
    public function get_invoices_detailspobm(Request $req)
    {
        $check = array();
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 11)->get();
        foreach ($checklist as $key => $checkbox_data) {
            $id = $key + 1;
            if ($checkbox_data->checkbox_value == 'Yes') {
                $yes = "checked";
                $no = "";
            } else if ($checkbox_data->checkbox_value == 'No') {
                $no = "checked";
                $yes = "";
            } else {
                $no = "";
                $yes = "";
            }
            $s = '<input id="bm_checbox_name" name="bm_checbox_name[]" hidden value="' . $checkbox_data->master_id . '">
            <tr>
                <td class="text-center" scope="col">' . $id . '</td>
                <td class="text-center" scope="col">' . $checkbox_data->checkbox_label . '</td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $yes . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox1" value="Yes" required>
                        <label class="form-check-label">
                        Yes
                        </label>
                    </div>
                </td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $no . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox2" value="No">
                        <label class="form-check-label">
                        No
                        </label>
                    </div>
                </td>
            </tr>';
            array_push($check, $s);
        }
        if (isset($checklist['0'])) {
            $out = '<table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                    <thead class="bg-primary text-white ">
                        <tr>
                            <th class="text-center" scope="col">S.no</th>
                            <th class="text-center" scope="col">Value</th>
                            <th class="text-center" scope="col">Yes</th>
                            <th class="text-center" scope="col">No</th>
                        </tr>
                    </thead>
                    <tbody>' . implode(' ', $check) . '</tbody>
                </table>';
        } else {
            $out = '';
        }
        $data['checklist'] = $out;
        $data['ticket'] = DB::table('requestor_tickets')->where('id', $req->ticket_id)->first();
        return response()->json($data);
    }

    public function get_invoices_details(Request $req)
    {

        $check = array();
        $invoice_checklist = DB::table('invoices')->find($req->ticket_id)->category_id;
        if (isset($invoice_checklist)) {
            $checklist_no = ($invoice_checklist == 3) ? 11 : 3;
        }
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 3)->get();
        foreach ($checklist as $key => $checkbox_data) {
            $id = $key + 1;
            if ($checkbox_data->checkbox_value == 'Yes') {
                $yes = "checked";
                $no = "";
            } else if ($checkbox_data->checkbox_value == 'No') {
                $no = "checked";
                $yes = "";
            } else {
                $no = "";
                $yes = "";
            }
            $s = '<input id="scanner_checbox_name" name="scanner_checbox_name[]" hidden value="' . $checkbox_data->master_id . '">
            <tr>
                <td class="text-center" scope="col">' . $id . '</td>
                <td class="text-center" scope="col">' . $checkbox_data->checkbox_label . '</td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $yes . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox1" value="Yes" required>
                        <label class="form-check-label">
                        Yes
                        </label>
                    </div>
                </td>
                <td class="text-center" scope="col">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" ' . $no . ' type="radio" name="' . $checkbox_data->checkbox_label . '" id="business_checkbox2" value="No">
                        <label class="form-check-label">
                        No
                        </label>
                    </div>
                </td>
            </tr>';
            array_push($check, $s);
        }

        if (isset($checklist['0'])) {
            $out = '<table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                    <thead class="bg-primary text-white ">
                        <tr>
                            <th class="text-center" scope="col">S.no</th>
                            <th class="text-center" scope="col">Value</th>
                            <th class="text-center" scope="col">Yes</th>
                            <th class="text-center" scope="col">No</th>
                        </tr>
                    </thead>
                    <tbody>' . implode(' ', $check) . '</tbody>
                </table>';
        } else {
            $out = '';
        }
        $data['checklist'] = $out;
        $ticket = Invoice::find($req->ticket_id);
        $data['ticket'] = $ticket->toArray();

        $attributesToDecode = ['cab_req', 'flight_req', 'train_req','hotel_req','req_emp_id'];

        foreach ($attributesToDecode as $attribute) {
            if (isset($data['ticket'][$attribute])) {
                $data['ticket'][$attribute] = json_decode($data['ticket'][$attribute], true);
            }
        }
        // $data['ticket'] = $ticket;
        $currenturl = preg_replace('#index\.php\/?#', '', url()->current());
        $currenturl = preg_replace('#/ticketdetails_scanner#', '', $currenturl);


        $data['poattach'] = $currenturl . '/' . $ticket->req_poattachement;

        if (isset($ticket->scanner_id)) {
            $data['scanner_id'] = User::find($ticket->scanner_id)->name;
        }
        if (isset($ticket->bm_id)) {
            $data['bm_id'] = User::find($ticket->bm_id)->name;
        }
        if (isset($ticket->ba_id)) {
            $data['ba_id'] = User::find($ticket->ba_id)->name;
        }
        if (isset($ticket->bh_id)) {
            $data['bh_id'] = User::find($ticket->bh_id)->name;
        }
        if (isset($ticket->fs_id)) {
            $data['fs_id'] = User::find($ticket->fs_id)->name;
        }
        if (isset($ticket->fm_id)) {
            $data['fm_id'] = User::find($ticket->fm_id)->name;
        }
        if (isset($ticket->category_id)) {
            $data['category_id'] = DB::table('categories')->find($ticket->category_id)->name;
        }
        if (isset($ticket->payment_history)) {


            $payment_balance = Arr::collapse(json_decode($ticket->payment_history, true));
            $balanceamount = 0;
            foreach ($payment_balance as $key => $payment_value) {
                $balanceamount += $payment_value;
            }
            $data['payment_balance'] = $balanceamount;
        }
        $now = new DateTime();
        $ird = date_diff($now, $ticket->created_at);
        $lfd = date_diff($now, $ticket->updated_at);
        $data['lfd'] = $lfd->d . '-Days';
        $data['ird'] = $ird->d . '-Days';
        return response()->json($data);
    }
    public function delete_invoice(Request $req)
    {
        $data = Invoice::find($req->ticket_id);
        $data->status = 0;
        $data->reason_for_reject = $req->feedback;
        $data->flow_status = 0;
        $data->save();
        Invoice::find($req->ticket_id)->delete();
        $feedback['feedback'] = $req->feedback;
        $feedback['assigned_by'] = Auth::id();
        $feedback['invoice_id'] = $req->ticket_id;
        $res = DB::table('feedbacks')->insert($feedback);
        if (Auth::user()->role == 1) {
            $deleted_by = "Admin";
        } else {
            $deleted_by = "Scanner";
        }

        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => $deleted_by,
            'activity' => $deleted_by . 'Deleted Ticket',
            'remark' => $req->feedback,
            'status' => 2,
        );
        DB::table('invoice_activities')->insert($adata);
        $message = ['status' => 'Ticket Deleted Successfully'];
        return response()->json($message);
    }
    public function assign_invoice2(Request $req)
    {
        $invoice = Invoice::find($req->ticket_id);
        $invoice->assigned_to = $req->user_assign;
        $invoice->bm_id = $req->user_assign;
        $invoice->scanner_remark = $req->scanner_remark;
        $invoice->assigned_by = Auth::id();
        $invoice->scanner_id = Auth::id();
        $invoice->status = 2;
        $invoice->save();
        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'scanner',
            'activity' => 'Scanner Assign Ticket to' . $req->user_assign,
            'ticket_status' => 1,
            'remark' => '',
        );
        DB::table('invoice_activities')->insert($adata);
    }
    public function view_invoice_blank(Type $var = null)
    {
        $id = $_GET['id'];
        $data = DB::table('invoices')->where('id', $id)->first();
        if ($data->status == 2) {
            $postion['place'] = 'BM';
            $postion['person'] = $data->bm_id;
        }
        if ($data->status == 3) {
            $postion['place'] = 'BA';
            $postion['person'] = $data->ba_id;
        }

        return view('user/view_invoice_blank', compact('data'));
    }
    public function duplicate_invoice_check(Request $req)
    {

        $res = DB::table('invoices')->where('invoice_no', $req->invoice_number)->where('invoice_name', $req->invoice_name)->where('invoice_date', $req->invoice_date)->get();
        if (isset($res['0']->id)) {
            $response = $res['0']->id;
        } else {
            $response = 0;
        }
        return json_encode($response);
    }
    public function assign_invoice(Request $req)
    {
        // dd(1);
        $ticketid = $req->req_ticket_id != null ? $req->req_ticket_id : $req->ticket_id;
        $invoiceamount = $req->req_invoice_amount != null ? $req->req_invoice_amount : $req->invoice_amount;
        $ticketinvoice_type = $req->req_invoice_type != null ? $req->req_invoice_type : $req->invoice_type;

        if ($req->scanner_remark != "") {
            $scanner_remark = $req->scanner_remark;
        } else {
            $scanner_remark = null;
        }
        // dd($req->ticket_id);
        $invoice = Invoice::find($ticketid);
        if ($invoice->flow_status == 1) {
            $flow_status = 2;
        }
        if ($invoice->flow_status == 14) {
            $flow_status = 15;
        }
        if ($invoice->flow_status == 22) {
            $flow_status = 23;
        } else {
            $flow_status = 12;
        }
        // dd($flow_status);
        if ($invoice->payment_history == null || $invoice->revert_status == 1) {
            // dd(1);
            $paymenthistory = [[
                date('Y-m-d H:i:s') => intval(preg_replace('/[^\d.]/', '', $invoiceamount))
            ]];
        } else {
            // dd(2);
            $paymenthistory = json_decode($invoice->payment_history, true);
            array_push($paymenthistory, [date('Y-m-d H:i:s') => $invoiceamount]);
        }
        // dd($paymenthistory);
        if ($invoice->revert_status == null) {
            // dd(1);
            if ($invoice->req_id == null) {

                
                 $amt = intval(preg_replace('/[^\d.]/', '', $invoiceamount));
                 if ($invoice->media_type) {
                    $limited_amount = DB::table('invoice_limit')->where('media_type',$invoice->media_type)->pluck('limited_amount')->first();
                    // dd($limited_amount);
                    if ($invoice->media_type == 1 && $amt > $limited_amount) { //media
                        $assign = 44;
                        $limit_id = $req->user_assign;
                        $stat = 20;
                    }else if($invoice->media_type == 2 && $amt > $limited_amount) {  // non-media
                        $assign = 44;
                        $limit_id = $req->user_assign;
                        $stat = 20;
                    }else{
                        $assign = $req->user_assign;
                        $limit_id = null;
                        $stat = 2;
                    }
                 }
                $invoice->invoice_no = $req->invoice_number;
                $invoice->invoice_id = $req->invoice_name;
                $invoice->invoice_amount = intval(preg_replace('/[^\d.]/', '', $invoiceamount));
                $invoice->payment_type = $req->payment_type;
                $invoice->payment_status = $req->payment_type == 1 ? 0 : 1;
                $invoice->payment_history = json_encode($paymenthistory);
                $invoice->invoice_date = $req->invoice_date;
                $invoice->assigned_by = Auth::id();
                $invoice->scanner_id = Auth::id();
                $invoice->assigned_to = $assign;
                $invoice->bm_limit_id = $limit_id;
                $invoice->scanner_remark = $scanner_remark;
                $invoice->priority = $req->priority;
                // $invoice->bm_id = $req->user_assign;
                //$invoice->category_id = $req->category_assign;
                $invoice->flow_status = $flow_status;
                $invoice->status = $stat;
                $invoice->invoice_type = $ticketinvoice_type;
                $invoice->scanner_checklists_status = $req->payment_type == 2 ? 1 : null;
                $invoice->vendor_gst = $req->vendor_gst;
                $invoice->vendor_name = $req->vendor_name;
                $invoice->vendorname = $req->vendor_name;
                $invoice->vendor_code = $req->vendor_code;
                $invoice->scanner_gst_applicable = $req->gst_applicable;
                $invoice->save();
            } else {
                // dd(12);
                if ($req->payment_type == 1) {
                    // dd(121);
                    $invcount = DB::table('invoices')->where('ticket_id', $invoice->ticket_id)->count();
                    $partialtable = [
                        'invoice_id' => 'INV-' . $invcount,
                        'ticket_id' => $invoice->ticket_id,
                        'invoice_no' => $req->invoice_number,
                        'invoice_name' => $req->invoice_name,
                        'req_quote1' => $invoice->req_quote1,
                        'req_quote2' => $invoice->req_quote2,
                        'req_quote3' => $invoice->req_quote3,
                        'req_selectedquote' => $invoice->req_selectedquote,
                        'req_povendorname' => $invoice->req_povendorname,
                        'req_finalquote' => $invoice->req_finalquote,
                        'req_podate' => $invoice->req_podate,
                        'req_ponumber' => $invoice->req_ponumber,
                        'req_povendorcode' => $invoice->req_povendorcode,
                        'req_poamount' => $invoice->req_poamount,
                        'req_scannerreject' => $invoice->req_scannerreject,
                        'req_id' => $invoice->req_id,
                        'flow_status' => $invoice->flow_status,
                        'uploaded_by' => $invoice->uploaded_by,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                        'payment_history' => json_encode($paymenthistory),
                        'req_poamount' => $invoice->req_poamount,
                        'invoice_amount' => intval(preg_replace('/[^\d.]/', '', $invoiceamount)),
                        'payment_type' => $req->payment_type,
                        'payment_status' => $req->payment_type == 1 ? 0 : 1,
                        'invoice_date' => $req->invoice_date,
                        'assigned_by' => Auth::id(),
                        'scanner_id' => Auth::id(),
                        'assigned_to' => $assign,
                        'scanner_remark' => $scanner_remark,
                        'priority' => $req->priority,
                        // 'bm_id' => $req->user_assign,
                        'category_id' => $req->category_assign,
                        'status' => 2,
                        'scanner_checklists_status' => 1,
                        'document_name' => $invoice->document_name,
                        'document_orginal_name' => $invoice->document_orginal_name,
                        'document_ext' => $invoice->document_ext,
                        'document_path' => $invoice->document_path,
                        'document_url' => $invoice->document_url,
                        'invoice_type' => $ticketinvoice_type,
                        'vendor_gst' => $req->vendor_gst,
                        'vendor_name' => $req->req_vendor_name,
                        'vendor_code' => $req->req_vendor_code,
                        'scanner_gst_applicable' => $req->scanner_gst_applicable,
                    ];
                    DB::table('invoices')->insert($partialtable);
                    $lastticketid = DB::getPdo()->lastInsertId();
                    $replacetikcetid = DB::table('checklists')->where('checkbox_for', 3)
                        ->where('invoice_id', $ticketid)
                        ->update(['invoice_id' => $lastticketid]);

                    DB::table('invoices')->where('id', $ticketid)->update([
                        'document_name' => null, 'document_orginal_name' => null, 'document_ext' => null, 'document_path' => null, 'document_url' => null, 'payment_history' => json_encode($paymenthistory), 'scanner_checklists_status' => null
                    ]);
                } else {
                    // dd(122);
                    $invcount = DB::table('invoices')->where('ticket_id', $invoice->ticket_id)->count();
                    $invoice->invoice_no = $req->invoice_number;
                    $invoice->invoice_id = 'INV-' . $invcount;
                    $invoice->invoice_amount = intval(preg_replace('/[^\d.]/', '', $invoiceamount));
                    $invoice->payment_type = $req->payment_type;
                    $invoice->payment_status = $req->payment_type == 1 ? 0 : 1;
                    $invoice->payment_history = json_encode($paymenthistory);
                    $invoice->invoice_date = $req->invoice_date;
                    $invoice->assigned_by = Auth::id();
                    $invoice->scanner_id = Auth::id();
                    $invoice->assigned_to = $assign;
                    $invoice->scanner_remark = $scanner_remark;
                    $invoice->priority = $req->priority;
                    // $invoice->bm_id = $req->user_assign;
                    $invoice->category_id = $req->category_assign;
                    $invoice->flow_status = $flow_status;
                    $invoice->status = 2;
                    $invoice->invoice_type = $ticketinvoice_type;
                    $invoice->scanner_checklists_status = $req->payment_type == 2 ? 1 : null;
                    $invoice->vendor_gst = $req->vendor_gst;
                    $invoice->vendor_name = $req->req_vendor_name;
                    $invoice->vendorname = $req->vendor_name;
                    $invoice->vendor_code = $req->req_vendor_code;
                    $invoice->scanner_gst_applicable = $req->scanner_gst_applicable;
                    $invoice->revert_status = null;
                    $invoice->reverted_by = null;
                    $invoice->save();
                }
            }
        } elseif ($invoice->revert_status == 1) {
            // dd(2);
            DB::table('invoices')->where('id', $invoice->id)->update([
                'invoice_no' => $req->invoice_number,
                'invoice_amount' => intval(preg_replace('/[^\d.]/', '', $invoiceamount)),
                'payment_type' => $req->payment_type,
                'payment_status' => $req->payment_type == 1 ? 0 : 1,
                'payment_history' => json_encode($paymenthistory),
                'invoice_date' => $req->invoice_date,
                'assigned_by' => Auth::id(),
                'scanner_id' => Auth::id(),
                'assigned_to' => $assign,
                'scanner_remark' => $scanner_remark,
                'priority' => $req->priority,
                // 'bm_id' => $req->user_assign,
               // 'category_id' => $req->category_assign,
                'flow_status' => $flow_status,
                'status' => 2,
                'invoice_type' => $ticketinvoice_type,
                'scanner_checklists_status' => $req->payment_type == 2 ? 1 : null,
                'vendor_gst' => $req->vendor_gst,
                'vendor_name' => $req->req_vendor_name,
                'vendorname' => $req->vendor_name,
                'vendor_code' => $req->req_vendor_code,
                'scanner_gst_applicable' => $req->scanner_gst_applicable,
                'revert_status' => null,
                'reverted_by' => null,
            ]);
        }
        // dd(3);

        $user = User::find(Auth::id());
        $assgineduser = User::find($assign);
        // dd($assgineduser);
        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoice->ticketid . ' ';
        $data['ticket_code'] = $invoice->ticketid;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";


        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });

        $adata = array(
            // 'invoice_id' => $req->ticket_id,
            'invoice_id' => $ticketid,
            'user_id' => Auth::id(),
            'role' => 'scanner',
            'activity' => 'Scanner Assign Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => $req->feedback,
        );
        // dd($ticketid);
        DB::table('invoice_activities')->insert($adata);
        DB::table('new_mis_report_formulation')->where('invoice_id', $ticketid)->update(
            ['scanner_proc_date' => date('Y-m-d h:i:s'), 'bm_rev_date' => date('Y-m-d h:i:s')]
        );
        $invoice=DB::table('invoices')->where('id',$ticketid)->first();
        DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
            ['status' => 8,'assigned_to' => $assign,'scaner_to_bm_date'=>Carbon::now()->format('Y-m-d')]
        );
    }

    public function checkponumber(Request $req)
    {
        $pocheck = DB::table('requestor_tickets')->where('po_number', $req->ponumber)->count();

        return $pocheck;
    }
    public function revert_invoice(Request $req)
    {

        //  dd($req->all());
        $invoice = Invoice::find($req->id);
        $status = $invoice->status;
        if ($status == 4) {
            $sst = 3;
        }
        if ($status == 2) {
            $sst = 1;
            $invoice->bm_reason = $req->feedback;
        }
        if ($status == 3) {
            $sst = 2;
        }
        if ($status == 5) {
            $sst = 4;
        }
        if ($status == 55) {
            $sst = 5;
        }
        if ($status == 6) {
            $sst = 5;
        }
        if ($status == 7) {
            $sst = 6;
            $invoice->fc_reason = $req->feedback;
        }
        if ($status == 8) {
            $sst = 7;
        }
        if ($invoice->flow_status == 13) {
            $flow_status = 14;
        } else {
            $flow_status = 11;
        }
        if ($invoice->flow_status == 19) {
            $flow_status = 22;
        }
        if ($invoice->flow_status == 9) {
            $flow_status = 24;
        }

        $invoice->assigned_to =  $invoice->scanner_id;
        $invoice->assigned_by = Auth::id();
        $invoice->reverted_by = Auth::id();
        $invoice->revert_status = 1;
        $invoice->onhold_status = 1;
        $invoice->status = $sst;

        $invoice->flow_status = $flow_status;

        $invoice->update();
        $user = User::find(Auth::id());
        $assgineduser = User::find($invoice->scanner_id);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoice->ticket_id . ' ';
        $data['ticket_code'] = $invoice->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
        $adata = array(
            'invoice_id' => $req->id,
            'user_id' => Auth::id(),
            'role' => 'bm',
            'activity' => 'Business-maker revert Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 2,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($adata);
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->id)->update(
            ['scanner_rev_date' => date('Y-m-d h:i:s'), 'scanner_proc_date' => null, 'bm_rev_date' => null, 'ba_rev_date' => null, 'ba_proc_date' => null, 'bh_rev_date' => null, 'bh_proc_date' => null]
        );
        echo 'success';
        // dd();
    }
    public function revert_invoice_fc(Request $req)
    {

        $invoice = Invoice::find($req->id);
        $invoice->assigned_to =  $invoice->fm_id;
        $invoice->assigned_by = Auth::id();
        $invoice->reverted_by = Auth::id();
        $invoice->revert_status = 1;
        $invoice->status = 6;
        $invoice->update();
        $user = User::find(Auth::id());
        $assgineduser = User::find($invoice->fm_id);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoice->ticket_id . ' ';
        $data['ticket_code'] = $invoice->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });

        $adata = array(
            'invoice_id' => $req->id,
            'user_id' => Auth::id(),
            'role' => 'FC',
            'activity' => 'Finanace Checker revert Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 2,
            'remark' => $req->feedback,

        );
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->id)->update(
            ['fm_rev_date' => date('Y-m-d h:i:s'), 'fm_proc_date' => null, 'fc_proc_date' => null, 'fc_rev_date' => null]
        );
        DB::table('invoice_activities')->insert($adata);
        echo 'success';
    }
    public function bh_revert_invoice(Request $req)
    {

        $invoice = Invoice::find($req->id);
        $status = $invoice->status;
        if ($status == 4) {
            $sst = 3;
        }
        if ($status == 2) {
            $sst = 1;
            $invoice->bm_reason = $req->feedback;
        }

        if ($status == 20) {
            $sst = 1;
            $invoice->bh2_reason = $req->feedback;
        }

        if ($status == 3) {
            $sst = 2;
        }
        if ($status == 5) {
            $sst = 4;
        }
        if ($status == 55) {
            $sst = 5;
        }
        if ($status == 6) {
            $sst = 5;
        }
        if ($status == 7) {
            $sst = 6;
            $invoice->fc_reason = $req->feedback;
        }
        if ($status == 8) {
            $sst = 7;
        }
        $invoice->assigned_to = $invoice->bm_id ? $invoice->bm_id : $invoice->scanner_id;
        $invoice->assigned_by = Auth::id();
        $invoice->reverted_by = Auth::id();
        $invoice->revert_status = 1;
        $invoice->status = $sst;
        $invoice->flow_status = 17;
        $invoice->bh_remark = $req->feedback;
        $invoice->update();
        $user = User::find(Auth::id());
        $assgineduser = User::find($invoice->bm_id ? $invoice->bm_id : $invoice->scanner_id);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoice->ticket_id . ' ';
        $data['ticket_code'] = $invoice->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });

        $adata = array(
            'invoice_id' => $req->id,
            'user_id' => Auth::id(),
            'role' => 'bh',
            'activity' => 'Business-Head revert Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 2,
            'remark' => $req->feedback,

        );
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->id)->update(
            ['bh_rev_date' => null, 'bh_proc_date' => null, 'ba_rev_date' => date('Y-m-d h:i:s'), 'ba_proc_date' => null]
        );
        DB::table('invoice_activities')->insert($adata);
        echo 'success';
    }
    public function get_invoice(Request $req)
    {
        try {
            $get_processing_invoices = Invoice::where('status', '>=', 2)
                ->where('status', '!=', 0)->where('deleted_at', null)->orderBy('created_at', 'desc');
            return Datatables::of($get_processing_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('name')->first();

                    return $assigned_to->name . '';
                })
                ->addColumn('status', function ($get_processing_invoices) {
                    $status = '';
                    if ($get_processing_invoices->status == '1') {
                        $status .= '<span class="badge badge-soft-warning font-size-12">New</span>';
                    } else if ($get_processing_invoices->status == '2') {
                        $status .= '<span class="badge badge-soft-info font-size-12">Assigned</span>';
                    } else if ($get_processing_invoices->status > '2') {
                        if ($get_processing_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_processing_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {

                            $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                            if (isset($assigned_to->role)) {
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            } else {

                                $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            }
                        }
                    } else if ($get_processing_invoices->status == '0') {
                        $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                    }

                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    $path = $get_processing_invoices->document_path . $get_processing_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_processing_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_processing_invoices->document_name . '\');"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                   </center>';
                    return $action . '';
                })
                ->rawColumns(array("ticket_id", "invoice_id", "invoice_name", "invoice_amount", "invoice_date", "assigned_to", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function processing_invoice(Request $req)
    {
        try {
            // $invoices = Invoice::where('assigned_to', '=', Auth::id())
            //     ->where('status', '!=', 0)->where('deleted_at', null)
            //     ->orderBy('created_at', 'desc')->get()->toArray();
            // $get_pending_invoices = [];
            // if (!empty($invoices)) {
            //     foreach ($invoices as $invoice) {
            //         if ($invoice['status'] == 2) {
            //             $get_pending_invoice = Invoice::where('assigned_to', '=', Auth::id())
            //                 ->where('status', '!=', 0)->where('deleted_at', null)
            //                 ->where('bm_id', null)->where('ba_id', null)
            //                 ->orderBy('created_at', 'desc')->first();
            //             // array_push($get_pending_invoices, $get_pending_invoice);
            //         } elseif ($invoice['status'] == 5) {
            //             if ($invoice['assigned_by'] == Auth::id() && $invoice['assigned_to'] == Auth::id()) {
            //                 $get_pending_invoice = Invoice::where('assigned_to', '=', Auth::id())
            //                     ->where('status', '!=', 0)->where('deleted_at', null)
            //                     ->orderBy('created_at', 'desc')->first();
            //                 // array_push($get_pending_invoices, $get_pending_invoice);
            //             } else {
            //                 if (Auth::user()->role == 4) {
            //                     $get_pending_invoice = Invoice::where('assigned_to', '=', Auth::id())
            //                         ->where('status', '!=', 0)->where('deleted_at', null)
            //                         ->orderBy('created_at', 'desc')->first();
            //                     // array_push($get_pending_invoices, $get_pending_invoice);
            //                 } else {
            //                     $get_pending_invoice = [];
            //                     // array_push($get_pending_invoices, $get_pending_invoice);
            //                 }
            //             }
            //         }
            //        array_push($get_pending_invoices, $get_pending_invoice);


            //     }
            // } else {
            //     $get_pending_invoices = [];

            // }
            $variable1 = 3;
            $variable2 = 5;
            $get_pending_invoices = Invoice::where('assigned_to', '=', Auth::id())->where('status', '!=', 0)->where('deleted_at', null)
                ->where(function ($query) use ($variable1) {
                    $query->where('assigned_to', '=', Auth::id())->where('role_assigned', '=', $variable1)->orwhere('role_assigned', null);
                })
                ->orwhere(function ($query2) use ($variable2) {
                    $query2->where('assigned_to', '=', Auth::id())->where('role_assigned', '=', $variable2);
                });

            //  dd($get_pending_invoices->get()->toArray());
            // $get_pending_invoices = Invoice::where('assigned_to', '=', Auth::id())
            //     ->where('status', '!=', 0)->where('deleted_at', null)
            //     ->where('role_assigned', null)
            //     ->orwhere('role_assigned', 3)
            //     // ->orwhere('role_assigned', 5)
            //     ->where('assigned_to', '=', Auth::id())
            //     ->orderBy('created_at', 'desc');

            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b><br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = date('h:i A', strtotime($DateTime));
                    $uploaded_at .= $data . ' </br>' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->onhold_status == '1') {
                        $status .= '<span class="badge badge-warning font-size-12">ON-HOLD</span>';
                    } elseif ($get_pending_invoices->status == '2') {
                        if ($get_pending_invoices->rejected == 1) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">Reverted Ticket</span>';
                        } else {
                            $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                        }
                    } else if ($get_pending_invoices->status == '3') {
                        $status .= '<span class="badge badge-soft-info font-size-12">Processing</span>';
                    } else if ($get_pending_invoices->status == '5') {
                        $status .= '<span class="badge badge-soft-success font-size-12">BA Approved</span>';
                    } else if ($get_pending_invoices->status == '0') {
                        $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                    } else if ($get_pending_invoices->status == '55') {
                        $status .= '<span class="badge badge-soft-danger font-size-12">On-Hold</span>';
                    } else if ($get_pending_invoices->status == '4') {
                        $status .= '<span class="badge badge-soft-danger font-size-12">BH Rejected</span>';
                    } else if ($get_pending_invoices->status == '100') {
                        $status .= '<span class="badge badge-success font-size-12">Completed</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    if ($get_pending_invoices->bm_checklists_status == 1) {
                        $edit_color = "green";
                    } else {
                        $edit_color = "red";
                    }
                    if ($get_pending_invoices->status >= 2) {
                        $checklist = '<a style="cursor: pointer; padding: 5px;color:' . $edit_color . ';" title="checklist" onClick="edit_checkbox(' . $get_pending_invoices->id . ');" class="fa fa-list"></a>';
                    } else {
                        $checklist = '';
                    }
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center style="text-align:left">' . $checklist . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\', \'' . $get_pending_invoices->ticket_id . '\');"></a>

                    <a style="cursor: pointer;  padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>

                                   </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function get_other_documents_table(Type $var = null)
    {
        $invoice_id = $_GET['invoice_id'];
        $other = DB::table('other_documents')->where('invoice_id', $invoice_id)->get();
        $res = array();
        foreach ($other as $key => $value) {
            $assigned_by = User::find($value->uploaded_by);
            $sno = $key + 1;
            $path = $value->document_path . $value->document_name;
            $path1 = str_replace("/", "\\", $path);
            $path2 = public_path($path);
            $data = '<tr>
                       <td>' . $sno . '</td>
                       <td>' . $value->file_for . '</td>

                       <td>' . $value->document_orginal_name . '</td>


                       <td>
                       <a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="additional_view_invoice(\'' . $value->document_path . '\', \'' . $value->document_name . '\',\'' . $value->document_orginal_name . '\');"></a>
                       <a style="cursor: pointer; padding: 5px;color: red;" onclick="delete_otherdoc(' . $value->id . ',' . $invoice_id . ')"class="fa fa-trash view pdf" title="Delete ticket"></a>
                       </td>
                  </tr>';
            array_push($res, $data);
        }
        print_r(implode(' ', $res));
    }
    public function get_bm_other_documents_table(Type $var = null)
    {
        $invoice_id = $_GET['invoice_id'];
        $addother = DB::table('other_documents')->where('invoice_id', $invoice_id)->get();
        $bmother = DB::table('bm_other_documents')->where('invoice_id', $invoice_id)->get();
        $other = array_merge($addother->toArray(), $bmother->toArray());
        $preothers = DB::table('preapproved_documents')->where('invoice_id', $invoice_id)->get();

        $res = array();
        foreach ($other as $key => $value) {
            $assigned_by = User::find($value->uploaded_by);
            $sno = $key + 1;
            $path = $value->document_path . $value->document_name;
            $path1 = str_replace("/", "\\", $path);
            $path2 = public_path($path);
            $data = '<tr>
                       <td>' . $sno . '</td>
                       <td>' . $value->file_for . '</td>

                       <td>' . $value->document_orginal_name . '</td>
                       <td><a style="color:blue" download href="' .  asset($value->document_path . '/' . $value->document_name) . '"class="fa fa-eye"></a>
                       </td>
                  </tr>';
            array_push($res, $data);
        }
        $preapproved = array();
        foreach ($preothers as $key => $preother) {
            $assigned_by = User::find($preother->uploaded_by);
            $sno = $key + 1;
            $path = $preother->document_path . $preother->document_name;
            $path1 = str_replace("/", "\\", $path);
            $path2 = public_path($path);
            $data = '<tr>
                       <td>' . $sno . '</td>
                       <td>' . $preother->file_for . '</td>

                       <td>' . $preother->document_orginal_name . '</td>
                       <td><a style="color:blue" download href="' .  asset($preother->document_path . '/' . $preother->document_name) . '"class="fa fa-eye"></a>
                       </td>
                  </tr>';
            array_push($preapproved, $data);
        }
        print_r(implode(' ', $res), implode(' ', $preapproved));
    }

    public function view_other_documents(Type $var = null)
    {
    }
    public function deleted_invoice(Request $req)
    {
        try {
            if (Auth::user()->role == 1) {
                $get_processing_invoices = Invoice::onlyTrashed()->where('status', 0)->where('deleted_by', Auth::id())->orderBy('created_at', 'desc');
            } else {
                $get_processing_invoices = Invoice::onlyTrashed()->where('status', 0)->where('uploaded_by', Auth::id())->orderBy('created_at', 'desc');
            }

            return Datatables::of($get_processing_invoices)

                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no ? $get_processing_invoices->invoice_no : "Not Available";
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name ? $get_processing_invoices->invoice_name : "Not Available";
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount ? $get_processing_invoices->invoice_name : "Not Available";
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $uploaded_at = $get_processing_invoices->invoice_date ? $get_processing_invoices->invoice_date : "Not Available";
                    return $uploaded_at . '';
                })
                ->addColumn('reason', function ($get_processing_invoices) {
                    return $get_processing_invoices->reason_for_reject;
                })

                ->addColumn('status', function ($get_processing_invoices) {
                    $status = '';
                    if ($get_processing_invoices->status == '1') {
                        $status .= '<span class="badge badge-soft-warning font-size-12">Pending</span>';
                    } else if ($get_processing_invoices->status == '2') {
                        $status .= '<span class="badge badge-soft-info font-size-12">Processing</span>';
                    } else if ($get_processing_invoices->status == '3') {
                        $status .= '<span class="badge badge-soft-warning font-size-12">Rejected</span>';
                    } else if ($get_processing_invoices->status == '4') {
                        $status .= '<span class="badge badge-soft-success font-size-12">Deleted</span>';
                    } else if ($get_processing_invoices->status == '0') {
                        $status .= '<span class="badge badge-soft-danger font-size-12">Deleted</span>';
                    } else if ($get_processing_invoices->status == '100') {
                        $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    $path = $get_processing_invoices->document_path . $get_processing_invoices->document_name;

                    $addother = DB::table('other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_processing_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }

                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_processing_invoices->document_name . '\');"></a>
                    <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                   </center>';
                    return $action . '';
                })
                ->rawColumns(array("ticket_id", "invoice_id", "invoice_name", "invoice_amount", "invoice_date", "assigned_to", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function otherdocdelete(Request $req)
    {
        $data = DB::table('other_documents')->where('id', $req->otherdoc_id)->delete();
        return response()->json(1);
    }
    public function preapproveddocdelete(Request $req)
    {
        unlink($req->docpath . '/' . $req->docname);
        $data = DB::table('preapproved_documents')->where('id', $req->otherdoc_id)->delete();
        return response()->json(1);
    }
    public function assign_invoice_bm(Request $req)
    {
        // temporty chnages for murali vacation
        // if ($req->assign_user_ba == 63) {
        //     $reqba = 44;
        // } else {
        //     $reqba = $req->assign_user_ba;
        // }

            // dd($req->cost_center);
            //dd($req);
        $res = Invoice::find($req->ticket_id_bm);
        $invoice = Invoice::find($req->ticket_id_bm);

        $req_type = $req->ticket_type;
        if ($req_type === null) {
            if ($invoice->bm_id == null) {
                DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm)->update(
                    ['bm_proc_date' => date('Y-m-d h:i:s'), 'ba_rev_date' => date('Y-m-d h:i:s')]
                );
            } else {
                DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm)->update(
                    ['bm1_proc_date' => date('Y-m-d h:i:s'), 'fs_rev_date' => date('Y-m-d h:i:s')]
                );
            }
            if ($invoice->flow_status == 19) {
                $flow_status = 20;
            } else {
                $flow_status = 7;
            }
            $status_code = 5;
            $assigned_to = $req->assign_user_bm;
            $invoice->bm_to_fs = $req->feedback;
            $invoice->flow_status =  $flow_status;
            $invoice->onhold_status =  0;
            $invoice->bm_id = Auth::id();
        } else {

            if ($req->ticket_type == '1') {
                if ($invoice->flow_status == 19) {
                    $flow_status = 20;
                } else {
                    $flow_status = 7;
                }
                $status_code = 5;
                $assigned_to = $req->assign_user_bm;
                $invoice->bm_to_fs = $req->feedback;
                $invoice->flow_status =  $flow_status;
                if ($invoice->bm_id == null) {
                    DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm)->update(
                        ['bm_proc_date' => date('Y-m-d h:i:s'), 'ba_rev_date' => date('Y-m-d h:i:s')]
                    );
                } else {
                    DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm)->update(
                        ['bm1_proc_date' => date('Y-m-d h:i:s'), 'fs_rev_date' => date('Y-m-d h:i:s')]
                    );
                }
            } else {

                if ($invoice->flow_status == 15) {
                    $flow_status = 16;
                } else {
                    $flow_status = 3;
                }

                $status_code = 3;
                $invoice->bm_to_ba = $req->feedback;
                // $assigned_to = $reqba;
                $assigned_to = $req->assign_user_ba;
                $invoice->flow_status = $flow_status;
                // $invoice->bm_id = Auth::id();

                DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm)->update(
                    ['bm_proc_date' => date('Y-m-d h:i:s'), 'ba_rev_date' => date('Y-m-d h:i:s')]
                );
            }
        }


        if (isset($req->bm_remark)) {
            $bm_remark = $req->bm_remark;
        } else {
            $bm_remark = null;
        }

        if ($req->cost_center == null) {
            // $assignto = $reqba;
            $assignto = $req->assign_user_ba;
            $invoice_ticket=DB::table('invoices')->where('id',$req->ticket_id_bm)->first();
            DB::table('new_requestor_tickets_mis')->where('req_id',$invoice_ticket->ticket_id)->update(
                ['status' => 9,'assigned_to' => $assignto,'bm_to_ba_date'=> Carbon::now()->format('Y-m-d')]
            );
        } else {
            $assignto = $req->assign_user_bm;
            $invoice_ticket=DB::table('invoices')->where('id',$req->ticket_id_bm)->first();
            DB::table('new_requestor_tickets_mis')->where('req_id',$invoice_ticket->ticket_id)->update(
                ['status' => 11,'assigned_to' => $assignto, 'bm_to_fs_date'=> Carbon::now()->format('Y-m-d')]
            );
        }

        $invoice->sap_po = $req->sap_no_number;
        $invoice->bm_remark = $bm_remark;
        $invoice->sap_grn = $req->sap_grn_number;
        $invoice->gl_code = $req->gl_code;
        $invoice->rejected = 2;
        $invoice->cost_center = $req->cost_center;
        $invoice->po_type = $req->type;
        // $invoice->vendor_code = $req->vendor_code;
        // $invoice->vendor_name = $req->vendor_name;
        $invoice->assigned_to = $assignto;
        $invoice->role_assigned = 4;
        $invoice->assigned_by = Auth::id();
        $invoice->status = $status_code;
        // if ($req->assign_user_ba == 63) {

        //     $invoice->ba_id = 63;
        //     $invoice->role_assigned = 5;

        // }
        $invoice->save();

        $user = User::find(Auth::id());
        // $assgineduser = User::find($assigned_to);
        $assgineduser = User::find($assignto);
        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoice->ticket_id . ' ';
        $data['ticket_code'] = $invoice->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($subject);
            $message->to($email);
        });

        $adata = array(
            'invoice_id' => $req->ticket_id_bm,
            'user_id' => Auth::id(),
            'role' => 'Business-Manager',
            'activity' => 'Business-Maker Assign Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($adata);


        // return response()->json($message);
    }
    public function assign_invoice_bm_overall(Request $req)
    {
        // temporty chnages for murali vacation
        // if ($req->assign_user_ba == 63) {
        //     $reqba = 44;
        // } else {
        //     $reqba = $req->assign_user_ba;
        // }

            // dd($req->cost_center);
        $res = Invoice::find($req->ticket_id_bm_pending);
        $invoice = Invoice::find($req->ticket_id_bm_pending);

        $req_type = $req->ticket_type;
        if ($req_type === null) {
            if ($invoice->bm_id == null) {
                DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm_pending)->update(
                    ['bm_proc_date' => date('Y-m-d h:i:s'), 'ba_rev_date' => date('Y-m-d h:i:s')]
                );
            } else {
                DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm_pending)->update(
                    ['bm1_proc_date' => date('Y-m-d h:i:s'), 'fs_rev_date' => date('Y-m-d h:i:s')]
                );
            }
            if ($invoice->flow_status == 19) {
                $flow_status = 20;
            } else {
                $flow_status = 7;
            }
            $status_code = 5;
            $assigned_to = $req->assign_user_bm;
            $invoice->bm_to_fs = $req->feedback;
            $invoice->flow_status =  $flow_status;
            $invoice->onhold_status =  0;
            $invoice->bm_id = Auth::id();
        } else {

            if ($req->ticket_type == '1') {
                if ($invoice->flow_status == 19) {
                    $flow_status = 20;
                } else {
                    $flow_status = 7;
                }
                $status_code = 5;
                $assigned_to = $req->assign_user_bm;
                $invoice->bm_to_fs = $req->feedback;
                $invoice->flow_status =  $flow_status;
                if ($invoice->bm_id == null) {
                    DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm_pending)->update(
                        ['bm_proc_date' => date('Y-m-d h:i:s'), 'ba_rev_date' => date('Y-m-d h:i:s')]
                    );
                } else {
                    DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm_pending)->update(
                        ['bm1_proc_date' => date('Y-m-d h:i:s'), 'fs_rev_date' => date('Y-m-d h:i:s')]
                    );
                }
            } else {

                if ($invoice->flow_status == 15) {
                    $flow_status = 16;
                } else {
                    $flow_status = 3;
                }

                $status_code = 3;
                $invoice->bm_to_ba = $req->feedback;
                // $assigned_to = $reqba;
                $assigned_to = $req->assign_user_ba;
                $invoice->flow_status = $flow_status;
                // $invoice->bm_id = Auth::id();

                DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id_bm_pending)->update(
                    ['bm_proc_date' => date('Y-m-d h:i:s'), 'ba_rev_date' => date('Y-m-d h:i:s')]
                );
            }
        }


        if (isset($req->bm_remark)) {
            $bm_remark = $req->bm_remark;
        } else {
            $bm_remark = null;
        }

        if ($req->cost_center == null) {
            // $assignto = $reqba;
            $assignto = $req->assign_user_ba;
            $invoice_ticket=DB::table('invoices')->where('id',$req->ticket_id_bm_pending)->first();
            DB::table('new_requestor_tickets_mis')->where('req_id',$invoice_ticket->ticket_id)->update(
                ['status' => 9,'assigned_to' => $assignto,'bm_to_ba_date'=> Carbon::now()->format('Y-m-d')]
            );
        } else {
            $assignto = $req->assign_user_bm;
            $invoice_ticket=DB::table('invoices')->where('id',$req->ticket_id_bm_pending)->first();
            DB::table('new_requestor_tickets_mis')->where('req_id',$invoice_ticket->ticket_id)->update(
                ['status' => 11,'assigned_to' => $assignto, 'bm_to_fs_date'=> Carbon::now()->format('Y-m-d')]
            );
        }

        $invoice->sap_po = $req->sap_no_number;
        $invoice->bm_remark = $bm_remark;
        $invoice->sap_grn = $req->sap_grn_number;
        $invoice->gl_code = $req->gl_code;
        $invoice->rejected = 2;
        $invoice->cost_center = $req->cost_center;
        $invoice->po_type = $req->type;
        // $invoice->vendor_code = $req->vendor_code;
        // $invoice->vendor_name = $req->vendor_name;
        $invoice->assigned_to = $assignto;
        $invoice->role_assigned = 4;
        $invoice->assigned_by = Auth::id();
        $invoice->status = $status_code;
        // if ($req->assign_user_ba == 63) {

        //     $invoice->ba_id = 63;
        //     $invoice->role_assigned = 5;

        // }
        $invoice->save();

        $user = User::find(Auth::id());
        // $assgineduser = User::find($assigned_to);
        $assgineduser = User::find($assignto);


        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoice->ticket_id . ' ';
        $data['ticket_code'] = $invoice->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($subject);
            $message->to($email);
        });

        $adata = array(
            'invoice_id' => $req->ticket_id_bm_pending,
            'user_id' => Auth::id(),
            'role' => 'Business-Manager',
            'activity' => 'Business-Maker Assign Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($adata);


        // return response()->json($message);
    }
    public function processing_invoice_bussiness_head_approver(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('assigned_to', $req->auth_id)->where('status', '!=', 0)->orderBy('created_at', 'desc');
            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = date('h:i A', strtotime($DateTime));
                    $uploaded_at .= $data . ' ' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status == '3') {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    } else if ($get_pending_invoices->status >= '3') {
                        if ($get_pending_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_pending_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {
                            $assigned_to =  User::where('id', $get_pending_invoices->assigned_to)->get('role')->first();
                            if (isset($assigned_to->role)) {
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            } else {

                                $empname = User::where('id', $get_pending_invoices->assigned_to_checker)->get('role')->first();
                                $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            }
                        }
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                    <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                    </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function processing_invoice_bussiness_approver(Request $req)
    {
        try {
            // dd(Auth::user()->role);
            if (Auth::user()->role == 5) {
                $get_pending_invoices_1 = Invoice::where('assigned_to', $req->auth_id)->where('bm_id', '!=', null)->where('ba_id', '!=', null)->where('status', '!=', 0)->orderBy('created_at', 'desc')->get();
                $get_pending_invoices_limit = Invoice::where('assigned_to', $req->auth_id)->where('bm_limit_id','!=',null)->where('status', '!=', 0)->orderBy('created_at', 'desc')->get();
                $get_pending_invoices = $get_pending_invoices_limit->merge($get_pending_invoices_1);
                // dd($get_pending_invoices);
            } else {

                $get_pending_invoices = Invoice::where('assigned_to', $req->auth_id)->where('bm_id', '!=', null)->where('role_assigned', 4)->where('status', '!=', 0)->orderBy('created_at', 'desc');
            }


            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b><br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br><div class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</div>';
                    }
                    return $ticket_id . '';
                })

                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    if (Auth::user()->role == 5) {

                        $received_at = DB::table('invoice_activities')->where('invoice_id', $get_pending_invoices->id)->where('activity', 'like', 'Uploading Document%')->first();

                        $DateTime = isset($received_at->created_at)?$received_at->created_at:null;
                        if ($DateTime != null) {
                            $uploaded_at .=  \Carbon\Carbon::parse($DateTime)->setTimezone('Asia/kolkata')->format('d/m/Y') . '<br>' . \Carbon\Carbon::parse($DateTime)->setTimezone('Asia/kolkata')->format('g:i A');
                        } else {
                            $uploaded_at .= "";
                        }
                    } else {

                        $uploaded_at .= $get_pending_invoices->updated_at;
                    }
                    return $uploaded_at . '';
                })
                ->addColumn('received_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    if (Auth::user()->role == 5) {
                        $received_at = DB::table('invoice_activities')->where('invoice_id', $get_pending_invoices->id)->where('activity', 'like', 'Business-Approver Assign Ticket toUshaguru%')->first();

                        $received_at_2 = DB::table('invoice_activities')->where('invoice_id', $get_pending_invoices->id)->where('activity', 'like', 'Business-Maker Assign Ticket toUshaguru%')->first();
                        $received_at_3 = DB::table('invoice_activities')->where('invoice_id', $get_pending_invoices->id)->where('activity', 'like', 'Uploading Document%')->first();

                        if (isset($received_at->created_at)) {
                            $DateTime = $received_at->created_at;
                        } elseif (isset($received_at_2->created_at)) {
                            $DateTime = $received_at_2->created_at;
                        } elseif (isset($received_at_3->created_at)) {
                            $DateTime = $received_at_3->created_at;
                        } else {
                            $DateTime = '';

                        }

                        if ($DateTime != null) {
                            $uploaded_at .=  \Carbon\Carbon::parse($DateTime)->setTimezone('Asia/kolkata')->format('d/m/Y') . '<br>' . \Carbon\Carbon::parse($DateTime)->setTimezone('Asia/kolkata')->format('g:i A');
                        } else {
                            $uploaded_at .= "";
                        }
                    } else {
                        $uploaded_at .= $get_pending_invoices->updated_at;
                    }
                    // dd( $uploaded_at);

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status == '3') {

                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    } else if ($get_pending_invoices->flow_status == '17') {
                        $status .= '<span class="badge badge-soft-danger font-size-12">Business Head Rejected</span>';
                    } else if ($get_pending_invoices->flow_status == '100') {
                        $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                    } else {
                        $assigned_to =  User::where('id', $get_pending_invoices->assigned_to)->get('role')->first();
                        if (isset($assigned_to->role)) {
                            $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                            $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '</span>';
                        } else {

                            $empname = User::where('id', $get_pending_invoices->assigned_to_checker)->get('role')->first();

                            $userrole = DB::table('masters')->where('id', $empname->role)->first();
                            $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '</span>';
                        }
                    }

                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                    <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>
                    </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "received_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function get_invoice_bmuser(Request $req)
    {
        try {
            $employee_id = Auth::id();
            if (Auth::user()->role == 2) {
                // dd($employee_id);
                $get_processing_invoices = Invoice::
                    where('status', '!=', 0)
                    ->where('deleted_at', null)
                    ->where(function($query) use ($employee_id){
                        $query->orWhere('uploaded_by', '=', $employee_id);
                        $query->orWhere('assigned_to', '=', $employee_id);
                        $query->orWhere('scanner_id', '=', $employee_id);
                        $query->orWhere('req_id', '=', $employee_id);
                        $query->orWhere('bm_id', '=', $employee_id);
                        $query->orWhere('ba_id', '=', $employee_id);
                        $query->orWhere('bh_id', '=', $employee_id);
                        $query->orWhere('fs_id', '=', $employee_id);
                        $query->orWhere('fm_id', '=', $employee_id);
                        $query->orWhere('fc_id', '=', $employee_id);
                        $query->orWhere('qc_id', '=', $employee_id);
                    });
            } else {
                $get_processing_invoices = Invoice::where('status', '>=', 2)
                    ->where('bm_id', Auth::id())
                    ->where('status', '!=', 0)
                    ->where('deleted_at', null)
                    ->orderBy('updated_at', 'desc')->get();
            }
            return Datatables::of($get_processing_invoices)
                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->id;

                    return $ticket_id . '';
                })

                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('updated_at', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->updated_at;
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices ? $get_processing_invoices->invoice_no : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name == null ? $get_processing_invoices->vendorname : $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('invoice_type', function ($get_processing_invoices) {
                    $invoice_type = '';
                    if ($get_processing_invoices->invoice_type == '1') {
                        $invtype = "Reimbursement";
                    } elseif ($get_processing_invoices->invoice_type == '2') {
                        $invtype = "vendor advance";
                    } elseif ($get_processing_invoices->invoice_type == '3') {
                        $invtype = "vendor payment";
                    } elseif ($get_processing_invoices->invoice_type == '4') {
                        $invtype = "Employee Advance";
                    }elseif ($get_processing_invoices->invoice_type == '5') {
                        $invtype = "NON_PO vendor payment";
                    } else {
                        $invtype = "NA";
                    }
                    $data['invoice_type'] = $invtype;
                    $invoice_type = $invtype;
                    return $invoice_type . '';
                })
                ->addColumn('sapir', function ($get_processing_invoices) {
                    $sapir = '';
                    $sapir = $get_processing_invoices->sap_ir != null ? $get_processing_invoices->sap_ir : 'NA';
                    return $sapir . '';
                })
                ->addColumn('sapref', function ($get_processing_invoices) {
                    $sapref = '';
                    $sapref = $get_processing_invoices->sap_ref != null ? $get_processing_invoices->sap_ref : 'NA';
                    return $sapref . '';
                })
                ->addColumn('vendorcode', function ($get_processing_invoices) {
                    $costcenter = '';
                    $costcenter = $get_processing_invoices->vendor_code != null ? $get_processing_invoices->vendor_code : 'NA';

                    return $costcenter . '';
                })
                ->addColumn('glcode', function ($get_processing_invoices) {
                    $glcode = '';
                    $glcode = $get_processing_invoices->gl_code != null ? $get_processing_invoices->gl_code : 'NA';
                    return $glcode . '';
                })
                ->addColumn('costcenter', function ($get_processing_invoices) {
                    $costcenter = '';
                    $costcenter = $get_processing_invoices->costcenter != null ? $get_processing_invoices->costcenter : 'NA';
                    return $costcenter . '';
                })
                ->addColumn('processstatus', function ($get_processing_invoices) {
                    $processstatus = '';
                    $processstatus = $get_processing_invoices->processstatus != null ? $get_processing_invoices->processstatus : 'NA';
                    return $processstatus . '';
                })
                ->addColumn('sappostingdate', function ($get_processing_invoices) {
                    $sappostingdate = '';
                    $sappostingdate = $get_processing_invoices->sap_posting_date != null ? $get_processing_invoices->sap_posting_date : 'NA';
                    return $sappostingdate . '';
                })

                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('name')->first();
                    if (isset($assigned_to->name)) {
                        return $assigned_to ? $assigned_to->name : 'NA' . '';
                    } else {
                        $assigned_to =  User::where('id', $get_processing_invoices->assigned_to_checker)->get('name')->first();
                        return $assigned_to ? $assigned_to->name : 'NA' . '';
                    }
                })
                ->addColumn('status', function ($get_processing_invoices) {
                    $status = '';
                    if ($get_processing_invoices->status >= '2') {
                        if ($get_processing_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_processing_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {
                            $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                            if ($assigned_to != null) {
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                if (($userrole != null) && ($userrole->master_value != null)) {
                                    $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                }
                            } else {

                                $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();
                                if ($empname != null) {
                                    $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                    }
                                }
                            }
                        }
                    } else if ($get_processing_invoices->status == '3') {
                        $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                    } else if ($get_processing_invoices->status == '5') {
                        $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                    } else if ($get_processing_invoices->status == '0') {
                        $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    $path = $get_processing_invoices->document_path . $get_processing_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->ticket_id . '\')">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_processing_invoices->document_name . '\',\'' . $get_processing_invoices->ticket_id . '\');"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->ticket_id . '\')"></a>
                   </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("ticket_id", "invoice_id", "invoice_name", "invoice_amount", "invoice_date", "assigned_to", "status", "action", 'updated_at', 'id', 'invoice_type', 'sapir', 'sapref', 'vendorcode', 'glcode', 'costcenter', 'processstatus', 'sappostingdate'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function get_invoice_dashboarduser(Request $req)
    {
        try {



            $get_processing_invoices = Invoice::
                // where('status', 8)
                whereBetween('invoice_date', [$req->start, $req->end])->where('deleted_at', null);
            // if (Auth::user()->role == 45) {

            //     $get_processing_invoices = Invoice::where('status', 8)->whereBetween('invoice_date', [$req->start, $req->end]);
            // } else {
            //     $get_processing_invoices = Invoice::where('status', '>=', 2);
            // }


            //  dd($get_processing_invoices->get()->toArray());
            return Datatables::of($get_processing_invoices)

                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices['priority'] == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices['>ticket_id']) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices['ticket_id']);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices['invoice_no'];
                    return $invoice_id . '';
                })

                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices['vendor_name'] != null ? $get_processing_invoices['vendor_name'] : $get_processing_invoices['invoice_name'];
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices['invoice_amount'];
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices['invoice_date'];
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices['invoice_date'])->get('name')->first();
                    if ($assigned_to != null) {
                        $assign = $assigned_to ? $assigned_to->name : '';
                        return $assign . '';
                    } else {
                        if ($get_processing_invoices['assigned_to_checker'] != null) {
                            $assigned_to =  User::where('id', $get_processing_invoices['assigned_to_checker'])->get('name')->first();
                            return $assigned_to->name . '';
                        }
                    }
                })
                ->addColumn('scanner_days', function ($get_processing_invoices) {

                    $invoicedates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "scanner")->first();
                    if (isset($invoicedates->created_at)) {
                        $start = Carbon::parse($invoicedates->created_at);
                        $ageing = $start->diffInDays($start);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('bm_days', function ($get_processing_invoices) {
                    $invoicescannerdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "scanner")->first();
                    $invoicebmdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Business-Manager")->first();
                    if ((isset($invoicescannerdates->created_at)) && (isset($invoicebmdates->created_at))) {
                        $start = Carbon::parse($invoicescannerdates->created_at);
                        $end = Carbon::parse($invoicebmdates->created_at);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('ba_days', function ($get_processing_invoices) {
                    $invoicescannerdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Business-Manager")->first();
                    $invoicebmdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Business-Approver")->first();
                    if ((isset($invoicescannerdates->created_at)) && (isset($invoicebmdates->created_at))) {
                        $start = Carbon::parse($invoicescannerdates->created_at);
                        $end = Carbon::parse($invoicebmdates->created_at);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('fs_days', function ($get_processing_invoices) {
                    $invoicescannerdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Business-Approver")->first();
                    $invoicebmdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Finance-sorter")->first();
                    if ((isset($invoicescannerdates->created_at)) && (isset($invoicebmdates->created_at))) {
                        $start = Carbon::parse($invoicescannerdates->created_at);
                        $end = Carbon::parse($invoicebmdates->created_at);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('fm_days', function ($get_processing_invoices) {
                    $invoicescannerdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Finance-sorter")->first();
                    $invoicebmdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Finance-Maker")->first();
                    if ((isset($invoicescannerdates->created_at)) && (isset($invoicebmdates->created_at))) {
                        $start = Carbon::parse($invoicescannerdates->created_at);
                        $end = Carbon::parse($invoicebmdates->created_at);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('fc_days', function ($get_processing_invoices) {
                    $invoicescannerdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Finance-Maker")->first();
                    $invoicebmdates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('role', "Finance-sorter")->first();
                    if ((isset($invoicescannerdates->created_at)) && (isset($invoicebmdates->created_at))) {
                        $start = Carbon::parse($invoicescannerdates->created_at);
                        $end = Carbon::parse($invoicebmdates->created_at);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    }
                })

                ->addColumn('ageing', function ($get_processing_invoices) {
                    $invoicedates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->get()->toArray();

                    // dd($ageing);
                    $assigned_to = '';
                    if ($invoicedates != null) {
                        $invoice_enddate = Carbon::parse($invoicedates[count($invoicedates) - 1]->created_at);
                        $invoice_startdate = Carbon::parse($invoicedates[0]->created_at);
                        $ageing = $invoice_enddate->diffInDays($invoice_startdate);
                        if (($ageing >= 0) && ($ageing <= 7)) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 7 Days </span>';
                        } elseif (($ageing >= 8) && ($ageing <= 15)) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">8 to 15 Days </span>';
                        } elseif (($ageing >= 16) && ($ageing <= 21)) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">16 to 21 Days </span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">More Than 3 weeks </span>';
                        }
                        return $assigned_to . '';
                    }
                })
                ->addColumn('pending_days', function ($get_processing_invoices) {

                    $invoicedates = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->get()->toArray();
                    if ($invoicedates != null) {
                        $invoice_enddate = Carbon::parse($invoicedates[count($invoicedates) - 1]->created_at);
                        $invoice_startdate = Carbon::parse($invoicedates[0]->created_at);

                        $ageing = '';
                        $ageing = $invoice_enddate->diffInDays($invoice_startdate);
                        return $ageing . '';
                    }
                })
                ->addColumn('status', function ($get_processing_invoices) {
                    $status = '';
                    if (Auth::user()->role == 2) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Payment Processing</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                            } elseif ($get_processing_invoices->status == '8') {
                                $status .= '<span class="badge badge-soft-success font-size-12">Pending for QC</span>';
                            } else {

                                $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                                if ($assigned_to != null) {
                                    $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        if ($userrole->master_value == 'Bussiness Maker') {
                                            $statusname = "Pending for BM";
                                        } elseif ($userrole->master_value == 'Bussiness Approver') {
                                            $statusname = "Pending for BA";
                                        } elseif ($userrole->master_value == 'Finance sorter') {
                                            $statusname = "Pending for FS";
                                        } elseif ($userrole->master_value == 'Finance Maker') {
                                            $statusname = "Pending for FM/FC";
                                        } elseif ($userrole->master_value == 'Completed') {
                                            $statusname = "Pending for QC";
                                        } else {
                                            $statusname = $userrole->master_value;
                                        }
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '-Processing</span>';
                                    }
                                } else {

                                    if ($get_processing_invoices->assigned_to_checker != null) {
                                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                        if ($empname->role != null) {
                                            $userrole = DB::table('masters')->where('id', $empname->role)->first();

                                            if (($userrole != null) && ($userrole->master_value != null)) {
                                                if ($userrole->master_value == 'Bussiness Maker') {
                                                    $statusname = "Pending for BM";
                                                } elseif ($userrole->master_value == 'Bussiness Approver') {
                                                    $statusname = "Pending for BA";
                                                } elseif ($userrole->master_value == 'Finance sorter') {
                                                    $statusname = "Pending for FS";
                                                } elseif ($userrole->master_value == 'Finance Maker') {
                                                    $statusname = "Pending for FM/FC";
                                                } elseif ($userrole->master_value == 'Completed') {
                                                    $statusname = "Pending for QC";
                                                } else {
                                                    $statusname = $userrole->master_value;
                                                }
                                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                            }
                                        }
                                    }
                                }
                            }
                        } else if ($get_processing_invoices->status == '3') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                        } else if ($get_processing_invoices->status == '5') {
                            $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                        } else if ($get_processing_invoices->status == '0') {
                            $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                        } else if (($get_processing_invoices->status != null) && ($get_processing_invoices->revert_status == '1') && ($get_processing_invoices->reverted_by != null)) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">BM Rejected</span>';
                        }
                    }
                    if (Auth::user()->role == 3) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Payment Processing</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                            } elseif ($get_processing_invoices->status == '8') {
                                $status .= '<span class="badge badge-soft-success font-size-12">Pending for QC</span>';
                            } else {

                                $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                                if ($assigned_to != null) {
                                    $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        if ($userrole->master_value == 'Bussiness Maker') {
                                            $statusname = "BM_Pending";
                                        } elseif ($userrole->master_value == 'Bussiness Approver') {
                                            $statusname = "BM Approved";
                                        } elseif ($userrole->master_value == 'Finance sorter') {
                                            $statusname = "BM Approved";
                                        } elseif ($userrole->master_value == 'Finance Maker') {
                                            $statusname = "Pending for FM/FC";
                                        } elseif ($userrole->master_value == 'Completed') {
                                            $statusname = "Pending for QC";
                                        } else {
                                            $statusname = $userrole->master_value;
                                        }
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '-Processing</span>';
                                    }
                                } else {

                                    if ($get_processing_invoices->assigned_to_checker != null) {
                                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                        if ($empname->role != null) {
                                            $userrole = DB::table('masters')->where('id', $empname->role)->first();

                                            if (($userrole != null) && ($userrole->master_value != null)) {
                                                if ($userrole->master_value == 'Bussiness Maker') {
                                                    $statusname = "Pending for BM";
                                                } elseif ($userrole->master_value == 'Bussiness Approver') {
                                                    $statusname = "Pending for BA";
                                                } elseif ($userrole->master_value == 'Finance sorter') {
                                                    $statusname = "Pending for FS";
                                                } elseif ($userrole->master_value == 'Finance Maker') {
                                                    $statusname = "Pending for FM/FC";
                                                } elseif ($userrole->master_value == 'Completed') {
                                                    $statusname = "Pending for QC";
                                                } else {
                                                    $statusname = $userrole->master_value;
                                                }
                                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                            }
                                        }
                                    }
                                }
                            }
                        } else if ($get_processing_invoices->status == '3') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                        } else if ($get_processing_invoices->status == '5') {
                            $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                        } else if ($get_processing_invoices->status == '0') {
                            $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                        } else if (($get_processing_invoices->status != null) && ($get_processing_invoices->revert_status == '1') && ($get_processing_invoices->reverted_by != null)) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">BM Rejected</span>';
                        }
                    }
                    if (Auth::user()->role == 4) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Payment Processing</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                            }
                            if ($get_processing_invoices->status == '5') {
                                $status .= '<span class="badge badge-soft-info font-size-12">BA_Approved</span>';
                            } elseif ($get_processing_invoices->status == '8') {
                                $status .= '<span class="badge badge-soft-success font-size-12">Pending for QC</span>';
                            } else {

                                $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                                if ($assigned_to != null) {
                                    $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        if ($userrole->master_value == 'Bussiness Maker') {
                                            $statusname = "BA_Rejected";
                                        } elseif ($userrole->master_value == 'Bussiness Approver') {
                                            $statusname = "BA_Pending";
                                        } elseif ($userrole->master_value == 'Finance sorter') {
                                            $statusname = "Pending for FS";
                                        } elseif ($userrole->master_value == 'Finance Maker') {
                                            $statusname = "Pending for FM/FC";
                                        } elseif ($userrole->master_value == 'Completed') {
                                            $statusname = "Pending for QC";
                                        } else {
                                            $statusname = $userrole->master_value;
                                        }
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                    }
                                } else {

                                    if ($get_processing_invoices->assigned_to_checker != null) {
                                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                        if ($empname->role != null) {
                                            $userrole = DB::table('masters')->where('id', $empname->role)->first();

                                            if (($userrole != null) && ($userrole->master_value != null)) {
                                                if ($userrole->master_value == 'Bussiness Maker') {
                                                    $statusname = "Pending for BM";
                                                } elseif ($userrole->master_value == 'Bussiness Approver') {
                                                    $statusname = "Pending for BA";
                                                } elseif ($userrole->master_value == 'Finance sorter') {
                                                    $statusname = "Pending for FS";
                                                } elseif ($userrole->master_value == 'Finance Maker') {
                                                    $statusname = "Pending for FM/FC";
                                                } elseif ($userrole->master_value == 'Completed') {
                                                    $statusname = "Pending for QC";
                                                } else {
                                                    $statusname = $userrole->master_value;
                                                }
                                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                            }
                                        }
                                    }
                                }
                            }
                        } else if ($get_processing_invoices->status == '3') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                        } else if ($get_processing_invoices->status == '5') {
                            $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                        } else if ($get_processing_invoices->status == '0') {
                            $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                        } else if (($get_processing_invoices->status != null) && ($get_processing_invoices->revert_status == '1') && ($get_processing_invoices->reverted_by != null)) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">BM Rejected</span>';
                        }
                    }
                    if (Auth::user()->role == 5) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Payment Processing</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                            }
                            if ($get_processing_invoices->status == '5') {
                                if ($get_processing_invoices->bh_id == Auth::id()) {
                                    $status .= '<span class="badge badge-soft-info font-size-12">BH_Approved</span>';
                                } else {
                                    $status .= '<span class="badge badge-soft-warning font-size-12">BH_Pending</span>';
                                }
                            } elseif ($get_processing_invoices->status == '8') {
                                $status .= '<span class="badge badge-soft-success font-size-12">Pending for QC</span>';
                            } else {

                                $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                                if ($assigned_to != null) {
                                    $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        if ($userrole->master_value == 'Bussiness Maker') {
                                            $statusname = "BA_Rejected";
                                        } elseif ($userrole->master_value == 'Bussiness Approver') {
                                            $statusname = "BA_Pending";
                                        } elseif ($userrole->master_value == 'Finance sorter') {
                                            $statusname = "Pending for FS";
                                        } elseif ($userrole->master_value == 'Finance Maker') {
                                            $statusname = "Pending for FM/FC";
                                        } elseif ($userrole->master_value == 'Completed') {
                                            $statusname = "Pending for QC";
                                        } else {
                                            $statusname = $userrole->master_value;
                                        }
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                    }
                                } else {

                                    if ($get_processing_invoices->assigned_to_checker != null) {
                                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                        if ($empname->role != null) {
                                            $userrole = DB::table('masters')->where('id', $empname->role)->first();

                                            if (($userrole != null) && ($userrole->master_value != null)) {
                                                if ($userrole->master_value == 'Bussiness Maker') {
                                                    $statusname = "Pending for BM";
                                                } elseif ($userrole->master_value == 'Bussiness Approver') {
                                                    $statusname = "Pending for BA";
                                                } elseif ($userrole->master_value == 'Finance sorter') {
                                                    $statusname = "Pending for FS";
                                                } elseif ($userrole->master_value == 'Finance Maker') {
                                                    $statusname = "Pending for FM/FC";
                                                } elseif ($userrole->master_value == 'Completed') {
                                                    $statusname = "Pending for QC";
                                                } else {
                                                    $statusname = $userrole->master_value;
                                                }
                                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                            }
                                        }
                                    }
                                }
                            }
                        } else if ($get_processing_invoices->status == '3') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                        } else if ($get_processing_invoices->status == '5') {
                            $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                        } else if ($get_processing_invoices->status == '0') {
                            $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                        } else if (($get_processing_invoices->status != null) && ($get_processing_invoices->revert_status == '1') && ($get_processing_invoices->reverted_by != null)) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">BM Rejected</span>';
                        }
                    }
                    if (Auth::user()->role == 42) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Payment Processing</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                            }
                            if ($get_processing_invoices->status == '5') {
                                if ($get_processing_invoices->bh_id == Auth::id()) {
                                    $status .= '<span class="badge badge-soft-info font-size-12">BH_Approved</span>';
                                } else {
                                    $status .= '<span class="badge badge-soft-warning font-size-12">FS_Pending</span>';
                                }
                            } elseif ($get_processing_invoices->status == '8') {
                                $status .= '<span class="badge badge-soft-success font-size-12">Pending for QC</span>';
                            } else {

                                $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                                if ($assigned_to != null) {
                                    $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        if ($userrole->master_value == 'Bussiness Maker') {
                                            $statusname = "BA_Rejected";
                                        } elseif ($userrole->master_value == 'Bussiness Approver') {
                                            $statusname = "BA_Pending";
                                        } elseif ($userrole->master_value == 'Finance sorter') {
                                            $statusname = "Pending for FS";
                                        } elseif ($userrole->master_value == 'Finance Maker') {
                                            $statusname = "FS_Approved";
                                        } elseif ($userrole->master_value == 'Completed') {
                                            $statusname = "Pending for QC";
                                        } else {
                                            $statusname = $userrole->master_value;
                                        }
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                    }
                                } else {

                                    if ($get_processing_invoices->assigned_to_checker != null) {
                                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                        if ($empname->role != null) {
                                            $userrole = DB::table('masters')->where('id', $empname->role)->first();

                                            if (($userrole != null) && ($userrole->master_value != null)) {
                                                if ($userrole->master_value == 'Bussiness Maker') {
                                                    $statusname = "Pending for BM";
                                                } elseif ($userrole->master_value == 'Bussiness Approver') {
                                                    $statusname = "Pending for BA";
                                                } elseif ($userrole->master_value == 'Finance sorter') {
                                                    $statusname = "Pending for FS";
                                                } elseif ($userrole->master_value == 'Finance Maker') {
                                                    $statusname = "FS_Approved";
                                                } elseif ($userrole->master_value == 'Completed') {
                                                    $statusname = "Pending for QC";
                                                } else {
                                                    $statusname = $userrole->master_value;
                                                }
                                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                                            }
                                        }
                                    }
                                }
                            }
                        } else if ($get_processing_invoices->status == '3') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                        } else if ($get_processing_invoices->status == '5') {
                            $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                        } else if ($get_processing_invoices->status == '0') {
                            $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                        } else if (($get_processing_invoices->status != null) && ($get_processing_invoices->revert_status == '1') && ($get_processing_invoices->reverted_by != null)) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">BM Rejected</span>';
                        }
                    }
                    if (Auth::user()->role == 43) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Payment Processing</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                            }
                            if ($get_processing_invoices->status == '5') {
                                if ($get_processing_invoices->bh_id == Auth::id()) {
                                    $status .= '<span class="badge badge-soft-info font-size-12">BH_Approved</span>';
                                } else {
                                    $status .= '<span class="badge badge-soft-warning font-size-12">FS_Pending</span>';
                                }
                            } elseif ($get_processing_invoices->status == '8') {
                                $status .= '<span class="badge badge-soft-success font-size-12">Pending for QC</span>';
                            } else {

                                $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                                if ($assigned_to != null) {
                                    $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        if ($userrole->master_value == 'Bussiness Maker') {
                                            $statusname = "BA_Rejected";
                                        } elseif ($userrole->master_value == 'Bussiness Approver') {
                                            $statusname = "BA_Pending";
                                        } elseif ($userrole->master_value == 'Finance sorter') {
                                            $statusname = "Pending for FS";
                                        } elseif ($userrole->master_value == 'Finance Checker') {
                                            $statusname = "FM_Approved";
                                        } elseif ($userrole->master_value == 'Finance Maker') {
                                            $statusname = "FM_Pending";
                                        } elseif ($userrole->master_value == 'Completed') {
                                            $statusname = "Pending for QC";
                                        } else {
                                            $statusname = $userrole->master_value;
                                        }
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                    }
                                } else {

                                    if ($get_processing_invoices->assigned_to_checker != null) {
                                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                        if ($empname->role != null) {
                                            $userrole = DB::table('masters')->where('id', $empname->role)->first();

                                            if (($userrole != null) && ($userrole->master_value != null)) {
                                                if ($userrole->master_value == 'Bussiness Maker') {
                                                    $statusname = "Pending for BM";
                                                } elseif ($userrole->master_value == 'Bussiness Approver') {
                                                    $statusname = "Pending for BA";
                                                } elseif ($userrole->master_value == 'Finance sorter') {
                                                    $statusname = "Pending for FS";
                                                } elseif ($userrole->master_value == 'Finance Maker') {
                                                    $statusname = "FM_Pending";
                                                } elseif ($userrole->master_value == 'Finance Checker') {
                                                    $statusname = "FM_Approved";
                                                } elseif ($userrole->master_value == 'Completed') {
                                                    $statusname = "Pending for QC";
                                                } else {
                                                    $statusname = $userrole->master_value;
                                                }
                                                $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                            }
                                        }
                                    }
                                }
                            }
                        } else if ($get_processing_invoices->status == '3') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                        } else if ($get_processing_invoices->status == '5') {
                            $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                        } else if ($get_processing_invoices->status == '0') {
                            $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                        } else if (($get_processing_invoices->status != null) && ($get_processing_invoices->revert_status == '1') && ($get_processing_invoices->reverted_by != null)) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">BM Rejected</span>';
                        }
                    }
                    if (Auth::user()->role == 44) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-success font-size-12">Payment Processing</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                            }
                            if ($get_processing_invoices->status == '5') {
                                if ($get_processing_invoices->bh_id == Auth::id()) {
                                    $status .= '<span class="badge badge-soft-info font-size-12">BH_Approved</span>';
                                } else {
                                    $status .= '<span class="badge badge-soft-warning font-size-12">FS_Pending</span>';
                                }
                            } elseif ($get_processing_invoices->status == '8') {
                                $status .= '<span class="badge badge-soft-info font-size-12">FC Approved</span>';
                            } else {

                                $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                                if ($assigned_to != null) {
                                    $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        if ($userrole->master_value == 'Bussiness Maker') {
                                            $statusname = "BA_Rejected";
                                        } elseif ($userrole->master_value == 'Bussiness Approver') {
                                            $statusname = "BA_Pending";
                                        } elseif ($userrole->master_value == 'Finance sorter') {
                                            $statusname = "Pending for FS";
                                        } elseif ($userrole->master_value == 'Finance Checker') {
                                            $statusname = "FC_Pending";
                                        } elseif ($userrole->master_value == 'Finance Maker') {
                                            $statusname = "FC_Pending";
                                        } elseif ($userrole->master_value == 'Completed') {
                                            $statusname = "Pending for QC";
                                        } else {
                                            $statusname = $userrole->master_value;
                                        }
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                    }
                                } else {

                                    if ($get_processing_invoices->assigned_to_checker != null) {
                                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                        if ($empname->role != null) {
                                            $userrole = DB::table('masters')->where('id', $empname->role)->first();

                                            if (($userrole != null) && ($userrole->master_value != null)) {
                                                if ($userrole->master_value == 'Bussiness Maker') {
                                                    $statusname = "Pending for BM";
                                                } elseif ($userrole->master_value == 'Bussiness Approver') {
                                                    $statusname = "Pending for BA";
                                                } elseif ($userrole->master_value == 'Finance sorter') {
                                                    $statusname = "Pending for FS";
                                                } elseif ($userrole->master_value == 'Finance Maker') {
                                                    $statusname = "FC_Pending";
                                                } elseif ($userrole->master_value == 'Finance Checker') {
                                                    $statusname = "FC_Pending";
                                                } elseif ($userrole->master_value == 'Completed') {
                                                    $statusname = "Pending for QC";
                                                } else {
                                                    $statusname = $userrole->master_value;
                                                }
                                                $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                            }
                                        }
                                    }
                                }
                            }
                        } else if ($get_processing_invoices->status == '3') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                        } else if ($get_processing_invoices->status == '5') {
                            $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                        } else if ($get_processing_invoices->status == '0') {
                            $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                        } else if (($get_processing_invoices->status != null) && ($get_processing_invoices->revert_status == '1') && ($get_processing_invoices->reverted_by != null)) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">BM Rejected</span>';
                        }
                    }
                    if (Auth::user()->role == 45) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-soft-info font-size-12">QC_Approved</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                            }
                            if ($get_processing_invoices->status == '5') {
                                if ($get_processing_invoices->bh_id == Auth::id()) {
                                    $status .= '<span class="badge badge-soft-info font-size-12">BH_Approved</span>';
                                } else {
                                    $status .= '<span class="badge badge-soft-warning font-size-12">FS_Pending</span>';
                                }
                            } elseif ($get_processing_invoices->status == '8') {
                                $status .= '<span class="badge badge-soft-info font-size-12">QC_Pending</span>';
                            } else {

                                $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                                if ($assigned_to != null) {
                                    $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                    if (($userrole != null) && ($userrole->master_value != null)) {
                                        if ($userrole->master_value == 'Bussiness Maker') {
                                            $statusname = "BA_Rejected";
                                        } elseif ($userrole->master_value == 'Bussiness Approver') {
                                            $statusname = "BA_Pending";
                                        } elseif ($userrole->master_value == 'Finance sorter') {
                                            $statusname = "Pending for FS";
                                        } elseif ($userrole->master_value == 'Finance Checker') {
                                            $statusname = "FC_Pending";
                                        } elseif ($userrole->master_value == 'Finance Maker') {
                                            $statusname = "FC_Pending";
                                        } elseif ($userrole->master_value == 'Quality checker') {
                                            $statusname = "";
                                        } elseif ($userrole->master_value == 'Completed') {
                                            $statusname = "Pending for QC";
                                        } else {
                                            $statusname = $userrole->master_value;
                                        }
                                        $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                    }
                                } else {

                                    if ($get_processing_invoices->assigned_to_checker != null) {
                                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                        if ($empname->role != null) {
                                            $userrole = DB::table('masters')->where('id', $empname->role)->first();

                                            if (($userrole != null) && ($userrole->master_value != null)) {
                                                if ($userrole->master_value == 'Bussiness Maker') {
                                                    $statusname = "Pending for BM";
                                                } elseif ($userrole->master_value == 'Bussiness Approver') {
                                                    $statusname = "Pending for BA";
                                                } elseif ($userrole->master_value == 'Finance sorter') {
                                                    $statusname = "Pending for FS";
                                                } elseif ($userrole->master_value == 'Finance Maker') {
                                                    $statusname = "FC_Pending";
                                                } elseif ($userrole->master_value == 'Finance Checker') {
                                                    $statusname = "FC_Pending";
                                                } elseif ($userrole->master_value == 'Completed') {
                                                    $statusname = "Pending for QC";
                                                } else {
                                                    $statusname = $userrole->master_value;
                                                }
                                                $status .= '<span class="badge badge-soft-info font-size-12">' . $statusname . '</span>';
                                            }
                                        }
                                    }
                                }
                            }
                        } else if ($get_processing_invoices->status == '3') {
                            $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                        } else if ($get_processing_invoices->status == '5') {
                            $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                        } else if ($get_processing_invoices->status == '0') {
                            $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                        } else if (($get_processing_invoices->status != null) && ($get_processing_invoices->revert_status == '1') && ($get_processing_invoices->reverted_by != null)) {
                            $status .= '<span class="badge badge-soft-danger font-size-12">BM Rejected</span>';
                        }
                    }
                    if (Auth::user()->role == 158) {

                        if ($get_processing_invoices->status >= '2') {
                            if ($get_processing_invoices->status == '100') {
                                $status .= '<span class="badge badge-soft-info font-size-12">UTR_Pending</span>';
                            }
                            if ($get_processing_invoices->status == '101') {
                                if ($get_processing_invoices->completed_date == date('Y-m-d')) {
                                    $status .= '<span class="badge badge-success font-size-12">UTR_Today_Payment</span>';
                                } else {
                                    $status .= '<span class="badge badge-success font-size-12">UTR_Overall_Payment</span>';
                                }
                            }
                        }
                    }


                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    $path = $get_processing_invoices->document_path . $get_processing_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {

                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->ticket_id . '\')">+</a>';
                    } else {
                        $othr = "";
                    }

                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px; color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_processing_invoices->document_name . '\',\'' . $get_processing_invoices->ticket_id . '\');"></a>
                   </center>';
                    return $action . '';
                })
                ->rawColumns(array(
                    "ticket_id", "invoice_id", "invoice_name", "invoice_amount", "invoice_date", "assigned_to",
                    "status", "action", "ageing", "pending_days",
                    "scanner_days", "bm_days", "ba_days", "fs_days", "fm_days", "fc_days",
                    "scanner_upload"
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function get_invoice_bauser(Request $req)
    {
        $invoices = Invoice::select('*')->where('status', '>=', 3)->get()->toArray();
        return response()->json(['invoice' => $invoices]);
    }
    public function processing_bauser(Request $req)
    {
        try {
            $employee_id = Auth::id();
            // dd(Auth::user()->role);
            if (Auth::user()->role == 4) {
                $get_pending_invoices = Invoice::where('status', '>=', 2)
                ->where('ba_id', Auth::id())
                ->where('status', '!=', 0)
                ->where('deleted_at', null)
                ->orWhere(function($query) use ($employee_id){
                    $query->where('assigned_to', '=', $employee_id);
                })
                ->orderBy('created_at', 'desc');
            } elseif (Auth::user()->role == 5) {
                $get_pending_invoices = Invoice::where('status', '>=', 2)->where('bh_id', Auth::id())->where('status', '!=', 0)->where('deleted_at', null)
                ->where(function($query) use ($employee_id){
                    $query->orWhere('assigned_to', '=', $employee_id);
                })  
                ->orderBy('created_at', 'desc');
            } else {
                $get_pending_invoices = Invoice::where('status', '>=', 2)->where('ba_id', Auth::id())->where('status', '!=', 0)->where('deleted_at', null)
                ->where(function($query) use ($employee_id){
                    $query->orWhere('assigned_to', '=', $employee_id);
                })
                    ->orderBy('created_at', 'desc');
            }

            return Datatables::of($get_pending_invoices)
                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= ($get_processing_invoices->id);

                    return $ticket_id . '';
                })
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::find($get_processing_invoices->assigned_to);
                    if (isset($assigned_to)) {
                        return $assigned_to->name . '';
                    } else {
                        $assigned_to =  User::find($get_processing_invoices->assigned_to_checker);
                        return $assigned_to ? $assigned_to->name : 'NA' . '';
                    }
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status >= '2') {
                        if ($get_pending_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_pending_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {
                            $assigned_to =  User::where('id', $get_pending_invoices->assigned_to)->get('role')->first();
                            if (isset($assigned_to->role)) {
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            } else {

                                $empname = User::where('id', $get_pending_invoices->assigned_to_checker)->get('role')->first();

                                $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            }
                        }
                    } else if ($get_pending_invoices->status == '3') {
                        $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                    } else if ($get_pending_invoices->status == '5') {
                        $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                    } else if ($get_pending_invoices->status == '0') {
                        $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>
                                   </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action", 'id'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function rejeced_bauser()
    {
        try {
            $get_pending_invoices = Invoice::where('rejected', '=', 1)->where('reverted_by', Auth::id())
                ->orderBy('created_at', 'desc');
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('name')->first();
                    return $assigned_to->name . '';
                })
                ->addColumn('reason', function ($get_processing_invoices) {
                    return $get_processing_invoices->reason_for_reject . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status >= '2') {
                        if ($get_pending_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_pending_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {
                            $assigned_to =  User::where('id', $get_pending_invoices->assigned_to)->get('role')->first();
                            if (isset($assigned_to->role)) {
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            } else {

                                $empname = User::where('id', $get_pending_invoices->assigned_to_checker)->get('role')->first();

                                $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            }
                            // $userrole = DB::table('masters')->where('id', Auth::user()->role)->first();
                            // $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                        }
                    } else if ($get_pending_invoices->status == '3') {
                        $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                    } else if ($get_pending_invoices->status == '5') {
                        $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                    } else if ($get_pending_invoices->status == '0') {
                        $status .= '<span class="badge badge-soft-danger font-size-12">Deleted</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);

                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }

                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                                   </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function processing_fsuser(Request $req)
    {
        try {
            if (Auth::user()->role == 44) {
                $get_processing_invoices = Invoice::where('status', '>=', 2)->where('fc_id', Auth::id())
                    ->where('status', '!=', 0)->where('deleted_at', null)
                    ->orderBy('created_at', 'desc');
            } elseif (Auth::user()->role == 42) {
                $get_processing_invoices = Invoice::where('status', '>=', 2)->where('fs_id', Auth::id())
                    ->where('status', '!=', 0)->where('deleted_at', null)
                    ->orderBy('created_at', 'desc');
            }

            return Datatables::of($get_processing_invoices)

                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= ($get_processing_invoices->id);

                    return $ticket_id . '';
                })
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('name')->first();
                    if (isset($assigned_to)) {
                        $asn = $assigned_to->name;
                    } else {
                        $assigned_to =  User::where('id', $get_processing_invoices->assigned_to_checker)->get('name')->first();

                        $asn = $assigned_to->name;
                    }
                    return $asn;
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status >= '2') {
                        if ($get_pending_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_pending_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {
                            $assigned_to =  User::where('id', $get_pending_invoices->assigned_to)->get('role')->first();
                            if (isset($assigned_to->role)) {
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            } else {

                                $empname = User::where('id', $get_pending_invoices->assigned_to_checker)->get('role')->first();

                                $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            }
                        }
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>
                                   </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action", 'id'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function processing_fmuser(Request $req)
    {
        try {

            $get_processing_invoices = Invoice::where('status', '>=', 2)->where('fm_id', Auth::id())
                ->where('status', '!=', 0)->where('deleted_at', null);
            return Datatables::of($get_processing_invoices)

                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= ($get_processing_invoices->id);

                    return $ticket_id . '';
                })
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::find($get_processing_invoices->assigned_to);

                    if (isset($assigned_to)) {
                        return $assigned_to->name . '';
                    } else {
                        $assigned_to =  User::find($get_processing_invoices->assigned_to_checker);
                        return $assigned_to ? $assigned_to->name : 'NA' . '';

                        // return 'dafdf';

                    }
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status >= '2') {
                        if ($get_pending_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_pending_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {
                            $assigned_to =  User::where('id', $get_pending_invoices->assigned_to)->get('role')->first();
                            if (isset($assigned_to->role)) {
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            } else {

                                $empname = User::where('id', $get_pending_invoices->assigned_to_checker)->get('role')->first();

                                $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            }
                        }
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>
                                   </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action", "id"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function get_invoice_fsuser(Request $req)
    {
        $invoices = Invoice::select('*')->where('status', '>', 4)->get()->toArray();
        return response()->json(['invoice' => $invoices]);
    }
    public function get_invoice_fpuser(Request $req)
    {
        $invoices = Invoice::select('*')->where('status', '>', 5)->get()->toArray();
        return response()->json(['invoice' => $invoices]);
    }
    public function get_invoice_details_bmuser(Request $req)
    {
        $invoice_checklist = DB::table('invoices')->find($req->ticket_id)->category_id;
        if (isset($invoice_checklist)) {
            $checklist_no = ($invoice_checklist == 3) ? 12 : 4;
        }
        // dd($invoice_checklist);
        // // $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 4)->get();

        $ticket = Invoice::where('id', $req->ticket_id)->where('assigned_to', Auth::id())->get()->toArray();

        // dd($ticket);
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 4)->get()->toArray();
        if (isset($checklist['0'])) {
            $data['checklist'] = true;
        } else {
            $data['checklist'] = false;
        }
        $data['ticket'] = $ticket;
        if ($ticket[0]['invoice_type'] == 1) {
            $invtype = "Reimbursement";
        } elseif ($ticket[0]['invoice_type'] == 2) {
            $invtype = "vendor advance";
        } elseif ($ticket[0]['invoice_type'] == 3) {
            $invtype = "vendor payment";
        } elseif ($ticket[0]['invoice_type'] == 4) {
            $invtype = "Employee Advance";
        } elseif ($ticket[0]['invoice_type'] == 5) {
            $invtype = "NON-PO vendor payment";
        } else {
            $invtype = "";
        }
        $data['invoice_type'] = $invtype;
        $data['scanner_name'] = User::find($ticket['0']['scanner_id'])->name;
        $data['bm_name'] = User::find($ticket['0']['assigned_to'])->name;
        if(isset($data['category_name'])){
            $data['category_name'] = DB::table('categories')->find($ticket['0']['category_id'])->name;
        }else{
            $data['category_name'] = "";
        }
        if ($ticket['0']['bh_id'] !== null) {
            $data['bh_name'] = User::find($ticket['0']['bh_id'])->name;
        } else {
            $data['bh_name'] = "";
        }
        date_default_timezone_set("Asia/Kolkata");
        $now = new DateTime();
        $irdd = new DateTime($ticket['0']['created_at']);
        $lfdd = new DateTime($ticket['0']['updated_at']);
        $ird = date_diff($now, $irdd);
        $lfd = date_diff($now, $lfdd);
        $data['lfd'] = $lfd->d . '-Days';
        $data['ird'] = $ird->d . '-Days';
        $invoiceactivites = DB::table('invoice_activities')->where('invoice_id', $ticket[0]['id'])->where('status', 1)->orderBy('created_at', 'ASC')->get()->toArray();
        $data['tracktimeline'] = "";
        foreach ($invoiceactivites as $key => $info) {
            if ($info->ticket_status == 0) {
                $data['tracktimeline'] .=  '<div class="timeline-item clearfix"><div class="timeline-info"><img alt="Avatar" src="https://bootdey.com/img/Content/avatar/avatar1.png"></div><div class="widget-box transparent"><div class="widget-header widget-header-small"><h5 class="widget-title smaller"><span class="widget-toolbar"></span><a href="#" class="blue">' . $info->role . '</a></h5></div><div class="widget-body"><div class="widget-main">' . $info->activity . '</div></div></div></div>';
            } elseif ($info->ticket_status == 1) {
                $data['tracktimeline'] .=  '<div class="timeline-item clearfix"><div class="timeline-info"><img alt="Avatar" src="https://bootdey.com/img/Content/avatar/avatar1.png"></div><div class="widget-box widget-color-green3"><div class="widget-header widget-header-small"><h5 class="widget-title smaller"><span class="widget-toolbar"></span><a href="#" class="blue" style="color:white">' . $info->role . '</a></h5></div><div class="widget-body"><div class="widget-main">' . $info->activity . '</div></div></div></div>';
            } elseif ($info->ticket_status == 2) {
                $data['tracktimeline'] .=  '<div class="timeline-item clearfix"><div class="timeline-info"><img alt="Avatar" src="https://bootdey.com/img/Content/avatar/avatar1.png"></div><div class="widget-box widget-color-red2"><div class="widget-header widget-header-small"><h5 class="widget-title smaller"><span class="widget-toolbar"></span><a href="#" class="blue" style="color:white">' . $info->role . '</a></h5></div><div class="widget-body"><div class="widget-main">' . $info->activity . '</div></div></div></div>';
            }
        }
        // BH choose by organization
        $user_datas1 = User::where('role_set', '!=', null)->where('deleted_at', null)
            ->get()
            ->toArray();
        $a = [];
        foreach ($user_datas1 as $user_datas11) {
            $role_set_arr = explode(',', $user_datas11['role_set']);
            if (in_array('4', $role_set_arr)) {
                $user_datas111 = $user_datas11;
                array_push($a, $user_datas111);
            }
        }
        $user_datas_uniq = User::whereIn('role', [4])->where('deleted_at', null)
            // ->where('company_id', $ticket[0]['company_id'])
            ->get()
            ->toArray();
        $ba_datas = array_unique(array_merge($user_datas_uniq, $a), SORT_REGULAR);
        $select_ba = "";
        if (count($ba_datas) == 1)
            // {{ $bh_datas['0']['name'] }}
            $select_ba .= '<input type="hidden" id="assign_user_ba" name="assign_user_ba" value=' . $ba_datas['0']['id'] . '>';
        else
            $select_ba .= '<select id="assign_user_ba" name="assign_user_ba" class="form-control">
     <option value="" selected disabled>Select Business Approver</option>';
        foreach ($ba_datas as $ba_data) {
            $department = DB::table('department')
            ->where('id', $ba_data['department'])
            ->first();
            $select_ba .= '<option value=' . $ba_data['id'] . '>' . $ba_data['name'] .' - ('. $department->name.')'.'</option>';
        }
        $select_ba .= '</select>';
        $data['select_ba'] = $select_ba;
        return response()->json($data);
    }
    public function get_invoice_details_bhuser(Request $req)
    {
        $ticket = Invoice::where('id', $req->ticket_id)->where('assigned_to', Auth::id())->get()->toArray();
        // dd( $ticket);
        $data['ticket'] = $ticket;
        $data['scanner'] = User::find($ticket['0']['scanner_id'])->name;
        $data['bm'] = $ticket['0']['bm_id'] ? User::find($ticket['0']['bm_id'])->name : (User::find($ticket['0']['bm_limit_id']) ? User::find($ticket['0']['bm_limit_id'])->name : '-');
        $data['ba'] = $ticket['0']['ba_id'] ? User::find($ticket['0']['ba_id'])->name : '-';
        $data['category_name'] = DB::table('categories')->find($ticket['0']['category_id'])->name;
        $now = new DateTime();
        $irdd = new DateTime($ticket['0']['created_at']);
        $lfdd = new DateTime($ticket['0']['updated_at']);
        $ird = date_diff($now, $irdd);
        $lfd = date_diff($now, $lfdd);
        $data['lfd'] = $lfd->d . '-Days';
        $data['ird'] = $ird->d . '-Days';
        return response()->json($data);
    }

    public function get_invoice_details_bauser(Request $req)
    {
        $ticket = Invoice::where('id', $req->ticket_id)->where('assigned_to', Auth::id())->get()->toArray();
        $master_datas = Master::where('master_for', 10)->get()->toArray();
        $master_datasoth = Master::where('master_for', 15)->get()->toArray();
        if ($ticket['0']['invoice_amount'] >= $master_datas['0']['checkbox_value1']) {
            $budget = true;
        } else {
            $budget = false;
        }


        if ($ticket['0']['invoice_amount'] == 3 && $ticket['0']['invoice_amount'] >= $master_datasoth['0']['checkbox_value1']) {
            $saplbudget = true;
        } else {
            $saplbudget = false;
        }

        $data['ticket'] = $ticket;
        if ($ticket[0]['invoice_type'] == 1) {
            $invtype = "Reimbursement";
        } elseif ($ticket[0]['invoice_type'] == 2) {
            $invtype = "vendor advance";
        } elseif ($ticket[0]['invoice_type'] == 3) {
            $invtype = "vendor payment";
        } elseif ($ticket[0]['invoice_type'] == 4) {
            $invtype = "Employee Advcance";
        } elseif ($ticket[0]['invoice_type'] == 5) {
            $invtype = "NON-PO vendor payment";
        } else {
            $invtype = "";
        }
        $data['invoice_type'] = $invtype;
        $data['budget'] = $budget;
        $data['ticket'] = $ticket;
        $data['scanner'] = User::find($ticket['0']['scanner_id'])->name;
        $data['bm'] = User::find($ticket['0']['bm_id'])->name;
        $data['category_name'] = DB::table('categories')->find($ticket['0']['category_id'])->name;
        $now = new DateTime();
        $irdd = new DateTime($ticket['0']['created_at']);
        $lfdd = new DateTime($ticket['0']['updated_at']);
        $ird = date_diff($now, $irdd);
        $lfd = date_diff($now, $lfdd);
        $data['lfd'] = $lfd->d . '-Days';
        $data['ird'] = $ird->d . '-Days';


        // BH choose by organization

        $user_datas1 = User::where('role_set', '!=', null)
            ->where('company_id', $ticket[0]['company_id'])

            // ->where('company_id',$ticket->company_id)
            // ->orwhere('company_id',$ticket->company_id)
            ->get()
            ->toArray();

            if(empty($user_datas1)){
                $user_datas1 =User::where('role_set', '!=', null)
                ->where('company_id', 1)
                ->get()
                ->toArray();
            }

        $a = [];
        foreach ($user_datas1 as $user_datas11) {
            $role_set_arr = explode(',', $user_datas11['role_set']);
            if (in_array('5', $role_set_arr)) {
                $user_datas111 = $user_datas11;
                array_push($a, $user_datas111);
            }
        }

        // dd($user_datas1);
        $user_datas_uniq = User::whereIn('role', [5])
            ->where('company_id', $ticket[0]['company_id'])
            ->get()
            ->toArray();
        if(empty($user_datas_uniq)){
            $user_datas_uniq = User::whereIn('role', [5])
            ->where('company_id', 1)
            ->get()
            ->toArray();
        }
        //  dd($user_datas_uniq);

        $bh_datas = array_unique(array_merge($user_datas_uniq, $a), SORT_REGULAR);

        $select_bh = "";
        if (count($bh_datas) == 1)
            // {{ $bh_datas['0']['name'] }}
            $select_bh .= '<input type="hidden" id="bh_value" name="bh" value=' . $bh_datas['0']['id'] . '>';
        else
            $select_bh .= '<select id="bh_value" name="bh" class="form-control">';
        foreach ($bh_datas as $bh_data) {
            // dd($ticket['0']['company_id']);
            if($ticket['0']['company_id']=='2')
            {
                if($bh_data['id']=='93')
                {
                    $select_bh .= '<option value=' . $bh_data['id'] . '>' . $bh_data['name'] . '</option>';

                }

            }else
            {
                if($bh_data['id']=='44')
                {
                $select_bh .= '<option value=' . $bh_data['id'] . '>' . $bh_data['name'] . '</option>';
                 }
            }
        }

        $select_bh .= '</select>';

        $data['select_bh'] = $select_bh;

        return response()->json($data);
    }
    public function save_checklist_scanner(Request $req)
    {
        $invoice_checklist = DB::table('invoices')->find($req->checkbox_ticket_id)->category_id;
        if (isset($invoice_checklist)) {
            $checklist_no = ($invoice_checklist == 3) ? 11 : 3;
        }

        $checklist_check = Checklist::where("invoice_id", $req->checkbox_ticket_id)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 3)->get()->toArray();
        $masterdata_check = Master::where('master_for', isset($invoice_checklist) ? $checklist_no : 3)->pluck('id')->toArray();

        // $checklist_check = Checklist::where("invoice_id", $req->checkbox_ticket_id)->get()->toArray();
        $scanner_checklists = Invoice::find($req->checkbox_ticket_id);
        $scanner_checklists->scanner_checklists_status = 1;
        $scanner_checklists->save();
        if (empty($checklist_check)) {
            foreach ($req->scanner_checbox_name as $key => $value) {
                $masterdata = Master::where('id', $value)->get()->toArray();
                $replace = str_replace(' ', '_', $masterdata[0]['master_value']);
                if (in_array($value, $masterdata_check)) {
                    $data = [
                        "master_id" => $value,
                        "checkbox_for" => $masterdata[0]['master_for'],
                        'checkbox_label' => $masterdata[0]['master_value'],
                        'checkbox_value' => $req->$replace,
                        "invoice_id" => $req->checkbox_ticket_id,
                        "weightage" => $masterdata[0]['mark']
                    ];
                    $checklist = Checklist::insert($data);
                }
            }
            $adata = array(
                'invoice_id' => $req->checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'scanner',
                'activity' => 'Scanner Checklist Insert',
                'status' => 0,
                'remark' => '',

            );
            DB::table('invoice_activities')->insert($adata);
        } else {
            foreach ($checklist_check as $key => $checklist_value) {
                $masterdata = Master::where('id', $req->scanner_checbox_name[$key])->get()->toArray();
                $replace = str_replace(' ', '_', $masterdata[0]['master_value']);
                $checklist = Checklist::find($checklist_value['id']);
                $checklist->master_id = $req->scanner_checbox_name[$key];
                $checklist->checkbox_for = $masterdata[0]['master_for'];
                $checklist->checkbox_label = $masterdata[0]['master_value'];
                $checklist->checkbox_value = $req->$replace;
                $checklist->invoice_id = $req->checkbox_ticket_id;
                $checklist->weightage = $masterdata[0]['mark'];
                $checklist->update();
            }
            $adata = array(
                'invoice_id' => $req->checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'scanner',
                'activity' => 'Scanner Checklist Update',
                'remark' => '',

            );
            DB::table('invoice_activities')->insert($adata);
        }
    }

    public function save_reqchecklist_scanner(Request $req)
    {
        // dd($req->all());
        $checklist_check = Checklist::where("invoice_id", $req->req_checkbox_ticket_id)->get()->toArray();
        $scanner_checklists = Invoice::find($req->req_checkbox_ticket_id);
        $scanner_checklists->scanner_checklists_status = 1;
        $scanner_checklists->save();
        if (empty($checklist_check)) {
            // dd(1);
            foreach ($req->scanner_checbox_name as $key => $value) {
                $masterdata = Master::where('id', $value)->get()->toArray();
                $replace = str_replace(' ', '_', $masterdata[0]['master_value']);
                $data = [
                    "master_id" => $value,
                    "checkbox_for" => $masterdata[0]['master_for'],
                    'checkbox_label' => $masterdata[0]['master_value'],
                    'checkbox_value' => $req->$replace,
                    "invoice_id" => $req->req_checkbox_ticket_id,
                    "weightage" => $masterdata[0]['mark']
                ];
                $checklist = Checklist::insert($data);
            }
            $adata = array(
                'invoice_id' => $req->req_checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'scanner',
                'activity' => 'Scanner Checklist Insert',
                'status' => 0,
                'remark' => '',

            );
            DB::table('invoice_activities')->insert($adata);
        } else {
            // dd(2);

            foreach ($checklist_check as $key => $checklist_value) {
                $masterdata = Master::where('id', $req->scanner_checbox_name[$key])->get()->toArray();
                $replace = str_replace(' ', '_', $masterdata[0]['master_value']);
                $checklist = Checklist::find($checklist_value['id']);
                $checklist->master_id = $req->scanner_checbox_name[$key];
                $checklist->checkbox_for = $masterdata[0]['master_for'];
                $checklist->checkbox_label = $masterdata[0]['master_value'];
                $checklist->checkbox_value = $req->$replace;
                $checklist->invoice_id = $req->req_checkbox_ticket_id;
                $checklist->weightage = $masterdata[0]['mark'];
                $checklist->update();
            }
            $adata = array(
                'invoice_id' => $req->req_checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'scanner',
                'activity' => 'Scanner Checklist Update',
                'remark' => '',

            );
            DB::table('invoice_activities')->insert($adata);
        }
    }


    public function save_checklist_bmuser(Request $req)
    {


        $invoice_checklist = DB::table('invoices')->find($req->checkbox_ticket_id)->category_id;
        if (isset($invoice_checklist)) {
            $checklist_no = ($invoice_checklist == 3) ? 12 : 4;
        }
        // dd($invoice_checklist);
        // // $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 4)->get();



        $checklist_check = Checklist::where("invoice_id", $req->checkbox_ticket_id)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 4)->get()->toArray();
        $masterdata_check = Master::where('master_for', isset($invoice_checklist) ? $checklist_no : 4)->pluck('id')->toArray();

        $bm_checklists = Invoice::find($req->checkbox_ticket_id);
        $bm_checklists->bm_checklists_status = 1;
        $bm_checklists->save();
        // $predefined_checlists=[];


        // dd($checklist_no);


        if (empty($checklist_check)) {
            $predefined_checlists="";

            if ($checklist_no == '12') {
                $predefined_checlists = '<table class="table table-bordered"
                style="border-collapse: collapse; border-spacing: 0; width: 100%;font-size:10px"
                id="">
                <thead class="bg-danger text-white">
                    <tr>
                        <th class="text-center" scope="col" style="width:100px">S.no</th>
                        <th class="text-center" scope="col">Checklists</th>
                        <th class="text-center" scope="col" style="width:100px">Value</th>
                    </tr>
                </thead>
                <tbody>';

                $set_tbodydata = 0;
                foreach ($req->bm_checbox_name as $key => $value) {
                    // $masterdata = Master::where('id', $value)->first();
                    $masterdata = Master::where('id', $value)->first();
                    //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);
                    if (in_array($value, $masterdata_check)) {
                        $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                        $replace = str_replace("\r", '', $replace_data);
                        if ($req->$replace == "No") {
                            // array_push($predefined_checlists,[ $replace => $req->$replace]);
                            $predefined_checlists .= "<tr>";
                            $predefined_checlists .= "<td>" . ($key + 1) . "</td>";
                            $predefined_checlists .= "<td>" . $masterdata->master_value . "</td>";
                            $predefined_checlists .= "<td>" . $req->$replace . "</td>";
                            $predefined_checlists .= "</tr>";
                            $set_tbodydata = 1;
                        }
                    }
                }

                $predefined_checlists .= '</tbody></table>';

                if ($set_tbodydata == 0) {
                    $predefined_checlists = "";
                }

                if ($predefined_checlists=="") {
                    foreach ($req->bm_checbox_name as $key => $value) {
                        $masterdata = Master::where('id', $value)->first();
                        $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                        $replace = str_replace("\r", '', $replace_data);

                        //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);

                        if (in_array($value, $masterdata_check)) {
                            $data = [
                                "master_id" => $value,
                                "checkbox_for" => $masterdata->master_for,
                                'checkbox_label' => $masterdata->master_value,
                                'checkbox_value' => $req->$replace,
                                "invoice_id" => $req->checkbox_ticket_id,
                                "weightage" => $masterdata->mark
                            ];
                            $checklist = Checklist::insert($data);
                        }
                        $adata = array(
                            'invoice_id' => $req->checkbox_ticket_id,
                            'user_id' => Auth::id(),
                            'role' => 'BM',
                            'activity' => 'BM Checklist Insert',
                            'status' => 0,
                            'remark' => '',

                        );
                        DB::table('invoice_activities')->insert($adata);
                    }
                } else {
                    $userscanner = "";
                    $userscanner .= '<select class="form-control select2" style="width:100%"
                    id="" name="" required>
                    <option selected disabled value="">Choose User</option>';
                    $user_datas = DB::table('users')->where('role', 2)->where('id', '58')->get()->toArray();
                    foreach ($user_datas as $scanuser) {
                        $userscanner .= '<option   value=' . $scanuser->id . '>' . $scanuser->name . '</option>';
                    }
                    $userscanner .= '</select>';

                    $data['predefined_checlists'] = $predefined_checlists;
                    $data['userscanner'] = $userscanner;
                    // dd($data);
                    return $data;
                }
            } else {
                foreach ($req->bm_checbox_name as $key => $value) {
                    $masterdata = Master::where('id', $value)->first();
                    $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                    $replace = str_replace("\r", '', $replace_data);

                    //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);

                    if (in_array($value, $masterdata_check)) {
                        $data = [
                            "master_id" => $value,
                            "checkbox_for" => $masterdata->master_for,
                            'checkbox_label' => $masterdata->master_value,
                            'checkbox_value' => $req->$replace,
                            "invoice_id" => $req->checkbox_ticket_id,
                            "weightage" => $masterdata->mark
                        ];
                        $checklist = Checklist::insert($data);
                    }
                    $adata = array(
                        'invoice_id' => $req->checkbox_ticket_id,
                        'user_id' => Auth::id(),
                        'role' => 'BM',
                        'activity' => 'BM Checklist Insert',
                        'status' => 0,
                        'remark' => '',

                    );
                    DB::table('invoice_activities')->insert($adata);
                }
            }
        } else {
            // dd($checklist_check);


            $predefined_checlists="";
            if ($checklist_no == '12') {
                $predefined_checlists = '<table class="table table-bordered"
                style="border-collapse: collapse; border-spacing: 0; width: 100%;font-size:10px"
                id="">
                <thead class="bg-danger text-white">
                    <tr>
                        <th class="text-center" scope="col" style="width:100px">S.no</th>
                        <th class="text-center" scope="col">Checklists</th>
                        <th class="text-center" scope="col" style="width:100px">Value</th>
                    </tr>
                </thead>
                <tbody>';

                $set_tbodydata = 0;
                foreach (array_unique($req->bm_checbox_name) as $key => $value) {

                    // $masterdata = Master::where('id', $value)->first();
                    $masterdata = Master::where('id', $value)->first();
                    //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);
                    if (in_array($value, $masterdata_check)) {
                        $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                        $replace = str_replace("\r", '', $replace_data);
                        if ($req->$replace == "No") {
                            // array_push($predefined_checlists,[ $replace => $req->$replace]);
                            $predefined_checlists .= "<tr>";
                            $predefined_checlists .= "<td>" . ($key + 1) . "</td>";
                            $predefined_checlists .= "<td>" . $masterdata->master_value . "</td>";
                            $predefined_checlists .= "<td>" . $req->$replace . "</td>";
                            $predefined_checlists .= "</tr>";
                            $set_tbodydata = 1;
                        }
                    }
                }

                $predefined_checlists .= '</tbody></table>';
                // dd($predefined_checlists);

                if ($set_tbodydata == 0) {
                    $predefined_checlists = "";
                }

                if ($predefined_checlists=="") {
                    foreach ($req->bm_checbox_name as $key => $value) {
                        $masterdata = Master::where('id', $value)->first();
                        $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                        $replace = str_replace("\r", '', $replace_data);

                        //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);

                        if (in_array($value, $masterdata_check)) {
                            $data = [
                                "master_id" => $value,
                                "checkbox_for" => $masterdata->master_for,
                                'checkbox_label' => $masterdata->master_value,
                                'checkbox_value' => $req->$replace,
                                "invoice_id" => $req->checkbox_ticket_id,
                                "weightage" => $masterdata->mark
                            ];
                            $checklist = Checklist::insert($data);
                        }
                        $adata = array(
                            'invoice_id' => $req->checkbox_ticket_id,
                            'user_id' => Auth::id(),
                            'role' => 'BM',
                            'activity' => 'BM Checklist Insert',
                            'status' => 0,
                            'remark' => '',

                        );
                        DB::table('invoice_activities')->insert($adata);
                    }
                } else {

                    $bm_checklists = Invoice::find($req->checkbox_ticket_id);
                    $bm_checklists->bm_checklists_status = 0;
                    $bm_checklists->save();
                    DB::table('checklists')->where('invoice_id',$req->checkbox_ticket_id)->where('checkbox_for',12)->delete();

                    $userscanner = "";
                    $userscanner .= '<select class="form-control select2" style="width:100%"
                    id="" name="" required>
                    <option selected disabled value="">Choose User</option>';
                    $user_datas = DB::table('users')->where('role', 2)->where('id', '58')->get()->toArray();
                    foreach ($user_datas as $scanuser) {
                        $userscanner .= '<option   value=' . $scanuser->id . '>' . $scanuser->name . '</option>';
                    }
                    $userscanner .= '</select>';

                    $data['predefined_checlists'] = $predefined_checlists;
                    $data['userscanner'] = $userscanner;
                    // dd($data);
                    return $data;
                }
            } else {

                foreach ($checklist_check as $key => $checklist_value) {
                    $masterdata = Master::where('id', $req->bm_checbox_name[$key])->first();
                    $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                    $replace = str_replace("\r", '', $replace_data);

                    // $replace = str_replace(' ', '_', $masterdata->master_value);

                    if (in_array($req->bm_checbox_name[$key], $masterdata_check)) {
                    $checklist = Checklist::find($checklist_value['id']);
                    $checklist->master_id = $req->bm_checbox_name[$key];
                    $checklist->checkbox_for = $masterdata->master_for;
                    $checklist->checkbox_label = $masterdata->master_value;
                    $checklist->checkbox_value = $req->$replace;
                    $checklist->invoice_id = $req->checkbox_ticket_id;
                    $checklist->weightage = $masterdata->mark;
                    $checklist->update();
                    }
                }
                $adata = array(
                    'invoice_id' => $req->checkbox_ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'BM',
                    'activity' => 'BM Checklist Update',
                    'remark' => '',

                );
                DB::table('invoice_activities')->insert($adata);
            }

        }
    }

    public function save_checklist_bmuser_overall(Request $req)
    {


        $invoice_checklist = DB::table('invoices')->find($req->checkbox_ticket_id_bm_pending)->category_id;
        if (isset($invoice_checklist)) {
            $checklist_no = ($invoice_checklist == 3) ? 12 : 4;
        }
        // dd($invoice_checklist);
        // // $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 4)->get();



        $checklist_check = Checklist::where("invoice_id", $req->checkbox_ticket_id_bm_pending)->where('checkbox_for', isset($invoice_checklist) ? $checklist_no : 4)->get()->toArray();
        $masterdata_check = Master::where('master_for', isset($invoice_checklist) ? $checklist_no : 4)->pluck('id')->toArray();

        $bm_checklists = Invoice::find($req->checkbox_ticket_id_bm_pending);
        $bm_checklists->bm_checklists_status = 1;
        $bm_checklists->save();
        // $predefined_checlists=[];


        // dd($checklist_no);


        if (empty($checklist_check)) {
            $predefined_checlists="";

            if ($checklist_no == '12') {
                $predefined_checlists = '<table class="table table-bordered"
                style="border-collapse: collapse; border-spacing: 0; width: 100%;font-size:10px"
                id="">
                <thead class="bg-danger text-white">
                    <tr>
                        <th class="text-center" scope="col" style="width:100px">S.no</th>
                        <th class="text-center" scope="col">Checklists</th>
                        <th class="text-center" scope="col" style="width:100px">Value</th>
                    </tr>
                </thead>
                <tbody>';

                $set_tbodydata = 0;
                foreach ($req->bm_checbox_name as $key => $value) {
                    // $masterdata = Master::where('id', $value)->first();
                    $masterdata = Master::where('id', $value)->first();
                    //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);
                    if (in_array($value, $masterdata_check)) {
                        $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                        $replace = str_replace("\r", '', $replace_data);
                        if ($req->$replace == "No") {
                            // array_push($predefined_checlists,[ $replace => $req->$replace]);
                            $predefined_checlists .= "<tr>";
                            $predefined_checlists .= "<td>" . ($key + 1) . "</td>";
                            $predefined_checlists .= "<td>" . $masterdata->master_value . "</td>";
                            $predefined_checlists .= "<td>" . $req->$replace . "</td>";
                            $predefined_checlists .= "</tr>";
                            $set_tbodydata = 1;
                        }
                    }
                }

                $predefined_checlists .= '</tbody></table>';

                if ($set_tbodydata == 0) {
                    $predefined_checlists = "";
                }

                if ($predefined_checlists=="") {
                    foreach ($req->bm_checbox_name as $key => $value) {
                        $masterdata = Master::where('id', $value)->first();
                        $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                        $replace = str_replace("\r", '', $replace_data);

                        //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);

                        if (in_array($value, $masterdata_check)) {
                            $data = [
                                "master_id" => $value,
                                "checkbox_for" => $masterdata->master_for,
                                'checkbox_label' => $masterdata->master_value,
                                'checkbox_value' => $req->$replace,
                                "invoice_id" => $req->checkbox_ticket_id_bm_pending,
                                "weightage" => $masterdata->mark
                            ];
                            $checklist = Checklist::insert($data);
                        }
                        $adata = array(
                            'invoice_id' => $req->checkbox_ticket_id_bm_pending,
                            'user_id' => Auth::id(),
                            'role' => 'BM',
                            'activity' => 'BM Checklist Insert',
                            'status' => 0,
                            'remark' => '',

                        );
                        DB::table('invoice_activities')->insert($adata);
                    }
                } else {
                    $userscanner = "";
                    $userscanner .= '<select class="form-control select2" style="width:100%"
                    id="" name="" required>
                    <option selected disabled value="">Choose User</option>';
                    $user_datas = DB::table('users')->where('role', 2)->where('id', '58')->get()->toArray();
                    foreach ($user_datas as $scanuser) {
                        $userscanner .= '<option   value=' . $scanuser->id . '>' . $scanuser->name . '</option>';
                    }
                    $userscanner .= '</select>';

                    $data['predefined_checlists'] = $predefined_checlists;
                    $data['userscanner'] = $userscanner;
                    // dd($data);
                    return $data;
                }
            } else {
                foreach ($req->bm_checbox_name as $key => $value) {
                    $masterdata = Master::where('id', $value)->first();
                    $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                    $replace = str_replace("\r", '', $replace_data);

                    //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);

                    if (in_array($value, $masterdata_check)) {
                        $data = [
                            "master_id" => $value,
                            "checkbox_for" => $masterdata->master_for,
                            'checkbox_label' => $masterdata->master_value,
                            'checkbox_value' => $req->$replace,
                            "invoice_id" => $req->checkbox_ticket_id_bm_pending,
                            "weightage" => $masterdata->mark
                        ];
                        $checklist = Checklist::insert($data);
                    }
                    $adata = array(
                        'invoice_id' => $req->checkbox_ticket_id_bm_pending,
                        'user_id' => Auth::id(),
                        'role' => 'BM',
                        'activity' => 'BM Checklist Insert',
                        'status' => 0,
                        'remark' => '',

                    );
                    DB::table('invoice_activities')->insert($adata);
                }
            }
        } else {
            // dd($checklist_check);


            $predefined_checlists="";
            if ($checklist_no == '12') {
                $predefined_checlists = '<table class="table table-bordered"
                style="border-collapse: collapse; border-spacing: 0; width: 100%;font-size:10px"
                id="">
                <thead class="bg-danger text-white">
                    <tr>
                        <th class="text-center" scope="col" style="width:100px">S.no</th>
                        <th class="text-center" scope="col">Checklists</th>
                        <th class="text-center" scope="col" style="width:100px">Value</th>
                    </tr>
                </thead>
                <tbody>';

                $set_tbodydata = 0;
                foreach (array_unique($req->bm_checbox_name) as $key => $value) {

                    // $masterdata = Master::where('id', $value)->first();
                    $masterdata = Master::where('id', $value)->first();
                    //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);
                    if (in_array($value, $masterdata_check)) {
                        $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                        $replace = str_replace("\r", '', $replace_data);
                        if ($req->$replace == "No") {
                            // array_push($predefined_checlists,[ $replace => $req->$replace]);
                            $predefined_checlists .= "<tr>";
                            $predefined_checlists .= "<td>" . ($key + 1) . "</td>";
                            $predefined_checlists .= "<td>" . $masterdata->master_value . "</td>";
                            $predefined_checlists .= "<td>" . $req->$replace . "</td>";
                            $predefined_checlists .= "</tr>";
                            $set_tbodydata = 1;
                        }
                    }
                }

                $predefined_checlists .= '</tbody></table>';
                // dd($predefined_checlists);

                if ($set_tbodydata == 0) {
                    $predefined_checlists = "";
                }

                if ($predefined_checlists=="") {
                    foreach ($req->bm_checbox_name as $key => $value) {
                        $masterdata = Master::where('id', $value)->first();
                        $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                        $replace = str_replace("\r", '', $replace_data);

                        //  dd($value,$replace,$req->checkbox_ticket_id,$checklist_check,$masterdata_check);

                        if (in_array($value, $masterdata_check)) {
                            $data = [
                                "master_id" => $value,
                                "checkbox_for" => $masterdata->master_for,
                                'checkbox_label' => $masterdata->master_value,
                                'checkbox_value' => $req->$replace,
                                "invoice_id" => $req->checkbox_ticket_id_bm_pending,
                                "weightage" => $masterdata->mark
                            ];
                            $checklist = Checklist::insert($data);
                        }
                        $adata = array(
                            'invoice_id' => $req->checkbox_ticket_id_bm_pending,
                            'user_id' => Auth::id(),
                            'role' => 'BM',
                            'activity' => 'BM Checklist Insert',
                            'status' => 0,
                            'remark' => '',

                        );
                        DB::table('invoice_activities')->insert($adata);
                    }
                } else {

                    $bm_checklists = Invoice::find($req->checkbox_ticket_id_bm_pending);
                    $bm_checklists->bm_checklists_status = 0;
                    $bm_checklists->save();
                    DB::table('checklists')->where('invoice_id',$req->checkbox_ticket_id_bm_pending)->where('checkbox_for',12)->delete();

                    $userscanner = "";
                    $userscanner .= '<select class="form-control select2" style="width:100%"
                    id="" name="" required>
                    <option selected disabled value="">Choose User</option>';
                    $user_datas = DB::table('users')->where('role', 2)->where('id', '58')->get()->toArray();
                    foreach ($user_datas as $scanuser) {
                        $userscanner .= '<option   value=' . $scanuser->id . '>' . $scanuser->name . '</option>';
                    }
                    $userscanner .= '</select>';

                    $data['predefined_checlists'] = $predefined_checlists;
                    $data['userscanner'] = $userscanner;
                    // dd($data);
                    return $data;
                }
            } else {

                foreach ($checklist_check as $key => $checklist_value) {
                    $masterdata = Master::where('id', $req->bm_checbox_name[$key])->first();
                    $replace_data = str_replace(array(' ', '.'), '_', $masterdata->master_value);
                    $replace = str_replace("\r", '', $replace_data);

                    // $replace = str_replace(' ', '_', $masterdata->master_value);

                    if (in_array($req->bm_checbox_name[$key], $masterdata_check)) {
                    $checklist = Checklist::find($checklist_value['id']);
                    $checklist->master_id = $req->bm_checbox_name[$key];
                    $checklist->checkbox_for = $masterdata->master_for;
                    $checklist->checkbox_label = $masterdata->master_value;
                    $checklist->checkbox_value = $req->$replace;
                    $checklist->invoice_id = $req->checkbox_ticket_id_bm_pending;
                    $checklist->weightage = $masterdata->mark;
                    $checklist->update();
                    }
                }
                $adata = array(
                    'invoice_id' => $req->checkbox_ticket_id_bm_pending,
                    'user_id' => Auth::id(),
                    'role' => 'BM',
                    'activity' => 'BM Checklist Update',
                    'remark' => '',

                );
                DB::table('invoice_activities')->insert($adata);
            }

        }
    }

    public function save_checklist_pobmuser(Request $req)
    {
        $checklist_check = Checklist::where("invoice_id", $req->checkbox_ticket_id)->where('checkbox_for', 11)->get()->toArray();

        DB::table('requestor_tickets')->where('id', $req->checkbox_ticket_id)->update([
            'pobm_checklist' => 1
        ]);
        if (empty($checklist_check)) {
            foreach ($req->bm_checbox_name as $key => $value) {
                $masterdata = Master::where('id', $value)->first();
                $replace = str_replace(' ', '_', $masterdata->master_value);
                $data = [
                    "master_id" => $value,
                    "checkbox_for" => $masterdata->master_for,
                    'checkbox_label' => $masterdata->master_value,
                    'checkbox_value' => $req->$replace,
                    "invoice_id" => $req->checkbox_ticket_id,
                    "weightage" => $masterdata->mark
                ];
                $checklist = Checklist::insert($data);
            }
            $adata = array(
                'invoice_id' => $req->checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'BM',
                'activity' => 'BM Checklist Insert',
                'status' => 0,
                'remark' => '',

            );
            DB::table('invoice_activities')->insert($adata);
        } else {
            foreach ($checklist_check as $key => $checklist_value) {
                $masterdata = Master::where('id', $req->bm_checbox_name[$key])->first();
                $replace = str_replace(' ', '_', $masterdata->master_value);
                $checklist = Checklist::find($checklist_value['id']);
                $checklist->master_id = $req->bm_checbox_name[$key];
                $checklist->checkbox_for = $masterdata->master_for;
                $checklist->checkbox_label = $masterdata->master_value;
                $checklist->checkbox_value = $req->$replace;
                $checklist->invoice_id = $req->checkbox_ticket_id;
                $checklist->weightage = $masterdata->mark;
                $checklist->update();
            }
            $adata = array(
                'invoice_id' => $req->checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'BM',
                'activity' => 'BM Checklist Update',
                'remark' => '',

            );
            DB::table('invoice_activities')->insert($adata);
        }
    }
    public function get_invoice_revert_bmuser(Request $req)
    {
        $ticket = Invoice::find($req->ticket_id);
        $ticket->status = 1;
        $ticket->revert_status = 1;
        $ticket->assigned_to = Auth::id();
        $ticket->save();
        $ticket = Invoice::find($req->ticket_id);
        $ticket = json_decode($ticket->assigndata, true)['scanner'];
        $ticket['reject_status'] = 1;
        $ticket['rejected_date'] = \Carbon\Carbon::now()->toDateTimeString();
        $data_array = [
            'scanner' => $ticket
        ];
        $ticket = Invoice::find($req->ticket_id);

        $ticket->assigndata = json_encode($data_array);
        $ticket->save();
        DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);
    }
    public function get_invoice_approve_bhuser(Request $req)
    {
        if ($req->feedback == "") {
            $feedback = null;
        } else {
            $feedback = $req->feedback;
        }
        $invoice = Invoice::where('id', $req->ticket_id)->get()->toArray();
        $invoices = Invoice::find($req->ticket_id);
        $invoices->assigned_by = $invoice[0]['assigned_to'];
        $invoices->assigned_to = $invoice[0]['bm_id'] ? $invoice[0]['bm_id'] : $invoice[0]['bm_limit_id'];
        if ($invoice[0]['bm_id'] == null && $invoice[0]['bm_limit_id']) {
            $invoices->status = 2;
            $invoices->flow_status = 12;
            $invoices->bh_limit_feed = $feedback;
            $invoices->bh2_id = Auth::id();
        }else{
            $invoices->bh_to_bm = $feedback;
            $invoices->bh_id = Auth::id();
            $invoices->status = 5;
            $invoices->flow_status = 5;
        }
        $invoices->save();

        $user = User::find(Auth::id());
        $assgineduser = User::find($invoice[0]['bm_id'] ? $invoice[0]['bm_id'] : $invoice[0]['bm_limit_id']);
        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoices->ticket_id . ' ';
        $data['ticket_code'] = $invoices->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";
        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Business-Head',
            'activity' => 'Business-Head Assign Ticket to-' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => $req->feedback,
        );
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
            ['bh_proc_date' => date('Y-m-d h:i:s'), 'bm1_rev_date' => date('Y-m-d h:i:s')]
        );

        DB::table('invoice_activities')->insert($adata);

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
        $message = ['status' => 'Assign data Saved Successfully'];
        return response()->json($message);
    }
    public function bh_budget_process(Type $var = null)
    {
        $id = $_POST['id'];
        $amount_data = Master::find($id);
        $amount_data->checkbox_value1 = $_POST['checkbox_value1'];
        $amount_data->save();
        $message = ['status' => 'Assign data Saved Successfully'];
        return response()->json($message);
    }
    public function get_invoice_approve_bauser(Request $req)
    {
        $invoice = Invoice::where('id', $req->ticket_id)->get()->toArray();
        $invoices = Invoice::find($req->ticket_id);

         //    SAPL budget amount
        $master_datas = Master::where('master_for', 15)->get()->toArray();

            if($invoice[0]['company_id'] == 3 && $invoice[0]['invoice_amount'] > $master_datas['0']['checkbox_value1'])
            {
                    if (!empty($invoice[0]['bh_id'])) {
                        $invoices->assigned_to = $invoices->bm_id;
                        $assign=$invoices->bm_id;
                        $invoices->role_assigned = 3;

                        $invoices->ba_to_bm = $req->feedback;
                        $invoices->assigned_by = Auth::id();
                        $invoices->flow_status = 6;
                        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
                            ['ba_proc_date' => date('Y-m-d h:i:s'), 'bm1_rev_date' => date('Y-m-d h:i:s')]
                        );
                    } else {
                        if ($invoices->flow_status == 17) {
                            $flow_status = 18;
                        } else {
                            $flow_status = 4;
                        }
                        //if same user having same roles Both BA & BH


                        if (Auth::id() == $req->bh_user) {

                            $invoices->assigned_by = $invoice[0]['assigned_to'];
                            $invoices->assigned_to = $invoice[0]['bm_id'];
                            $assign=$invoice[0]['bm_id'];
                            $invoices->bh_id = Auth::id();
                            $invoices->status = 5;
                            $invoices->role_assigned = 5;
                            // dd($req->bh_user."f");

                            DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
                                ['ba_proc_date' => date('Y-m-d h:i:s'), 'bh_proc_date' => date('Y-m-d h:i:s'), 'bm1_rev_date' => date('Y-m-d h:i:s')]
                            );
                        } else {

                            $invoices->assigned_to = $req->bh_user;
                            $assign=$req->bh_user;
                            $invoices->role_assigned = 5;

                            $invoices->ba_to_bh = $req->feedback;
                            $invoices->assigned_by = Auth::id();
                            $invoices->flow_status = $flow_status;

                            // dd($req->bh_user."s");
                            DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
                                ['ba_proc_date' => date('Y-m-d h:i:s'), 'bh_rev_date' => date('Y-m-d h:i:s')]
                            );
                        }
                    }

            }
            else {

                // $invoice = Invoice::where('id', $req->ticket_id)->get()->toArray();
                // $invoices = Invoice::find($req->ticket_id);

                 //    other organasation budget amount
                $master_datasoth = Master::where('master_for', 10)->get()->toArray();
                if ( $invoice[0]['company_id'] != 3 && $invoice[0]['invoice_amount'] > $master_datasoth['0']['checkbox_value1']) {


                    if (!empty($invoice[0]['bh_id'])) {
                        $invoices->assigned_to = $invoices->bm_id;
                        $assign=$invoices->bm_id;
                        $invoices->role_assigned = 3;

                        $invoices->ba_to_bm = $req->feedback;
                        $invoices->assigned_by = Auth::id();
                        $invoices->flow_status = 6;
                        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
                            ['ba_proc_date' => date('Y-m-d h:i:s'), 'bm1_rev_date' => date('Y-m-d h:i:s')]
                        );
                    } else {
                        if ($invoices->flow_status == 17) {
                            $flow_status = 18;
                        } else {
                            $flow_status = 4;
                        }
                        //if same user having same roles Both BA & BH


                        if (Auth::id() == $req->bh_user) {

                            $invoices->assigned_by = $invoice[0]['assigned_to'];
                            $invoices->assigned_to = $invoice[0]['bm_id'];
                            $assign=$invoice[0]['bm_id'];
                            $invoices->bh_id = Auth::id();
                            $invoices->status = 5;
                            $invoices->role_assigned = 5;
                            // dd($req->bh_user."f");

                            DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
                                ['ba_proc_date' => date('Y-m-d h:i:s'), 'bh_proc_date' => date('Y-m-d h:i:s'), 'bm1_rev_date' => date('Y-m-d h:i:s')]
                            );
                        } else {

                            $invoices->assigned_to = $req->bh_user;
                            $assign=$req->bh_user;
                            $invoices->role_assigned = 5;

                            $invoices->ba_to_bh = $req->feedback;
                            $invoices->assigned_by = Auth::id();
                            $invoices->flow_status = $flow_status;

                            // dd($req->bh_user."s");
                            DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
                                ['ba_proc_date' => date('Y-m-d h:i:s'), 'bh_rev_date' => date('Y-m-d h:i:s')]
                            );
                        }
                    }
                } else {

                    $invoices->assigned_to = $invoice[0]['bm_id'];
                    $assign=$invoice[0]['bm_id'];
                    $invoices->ba_to_bm = $req->feedback;
                    $invoices->assigned_by = Auth::id();
                    $invoices->flow_status = 6;
                    $invoices->role_assigned = 3;
                    DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
                        ['ba_proc_date' => date('Y-m-d h:i:s'), 'bm1_rev_date' => date('Y-m-d h:i:s')]
                    );
                }
            }

        if (!empty($req->ba_reason)) {
            $ba_reason = $req->ba_reason;
        } else {
            $ba_reason = null;
        }
        $invoices->status = 5;
        $invoices->ba_id = Auth::id();
        $invoices->ba_reason = $ba_reason;

        $invoices->save();

        $invoice=DB::table('invoices')->where('id',$req->ticket_id)->first();
        DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
            ['status' => 10,'assigned_to' =>  $assign]
        );
        $user = User::find(Auth::id());
        $assgineduser = User::find($invoices->assigned_to);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoices->ticket_id . ' ';
        $data['ticket_code'] = $invoices->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Business-Approver',
            'activity' => 'Business-Approver Assign Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($adata);


        $message = ['status' => 'Assign data Saved Successfully'];
        return response()->json($message);
    }
    public function get_invoice_reject_bauser(Request $req)
    {
        $invoices = Invoice::find($req->ticket_id);
        if ($invoices->bm_id != null) {
            $assignto = $invoices->bm_id;
        } else {
            $assignto = $invoices->assigned_to;
        }
        // dd($invoices->bm_id!=null?$invoices->bm_id:$invoices->assigned_to);

        $invoices->rejected = 1;
        $invoices->reverted_by = Auth::id();
        $invoices->status = 2;
        $invoices->bm_id = null;
        $invoices->assigned_to = $assignto;
        $invoices->reason_for_reject = $req->reason;
        $invoices->ba_reason = $req->reason;
        $invoices->role_assigned = null;
        $invoices->flow_status = 13;
        $invoices->save();
        $user = User::find(Auth::id());
        $assgineduser = User::find($assignto);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoices->ticket_id . ' ';
        $data['ticket_code'] = $invoices->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });


        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Business-Approver',
            'activity' => 'Business-Approver Reverted Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 2,
            'remark' => $req->reason,

        );
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
            ['bm_rev_date' => date('Y-m-d h:i:s'), 'bm_proc_date' => null, 'ba_rev_date' => null]
        );
        DB::table('invoice_activities')->insert($adata);
    }
    public function processing_invoice_finance_sorter(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('status', 5)
                ->where('assigned_to', Auth::id());

            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = date('h:i A', strtotime($DateTime));

                    $uploaded_at .= $data . ' ' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $res = DB::table('checklists')->where('invoice_id', $get_pending_invoices->id)->get();
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $other = DB::table('other_documents')
                        ->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')
                        ->where('invoice_id', $get_pending_invoices->id)->get();
                    // dd(array_merge($other,$bmother));
                    // if (isset($other['0'])) {
                    if (isset($other['0']) || isset($bmother['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                                <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>
                                </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function get_invoice_details_financesorter(Request $req)
    {
        $ticket = Invoice::where('id', $req->ticket_id)->where('status', 5)->get()->toArray();
        $data['ticket'] = $ticket;
        $data['scanner'] = User::find($ticket['0']['scanner_id'])->name;
        $data['bm'] = User::find($ticket['0']['bm_id'])->name;
        // dd($ticket['0']['ba_id']);
        if ($ticket['0']['ba_id'] != null) {
            $data['ba_name'] = User::find($ticket['0']['ba_id'])->name;
        } else {
            $data['ba_name'] = "";
        }
        $data['category_name'] = DB::table('categories')->find($ticket['0']['category_id'])->name;
        if ($ticket['0']['bh_id'] != null) {
            $data['bh_name'] = User::find($ticket['0']['bh_id'])->name;
        } else {
            $data['bh_name'] = "";
        }
        $data['ticket'] = $ticket;
        if ($ticket[0]['invoice_type'] == 1) {
            $invtype = "Reimbursement";
        } elseif ($ticket[0]['invoice_type'] == 2) {
            $invtype = "vendor advance";
        } elseif ($ticket[0]['invoice_type'] == 3) {
            $invtype = "vendor payment";
        } elseif ($ticket[0]['invoice_type'] == 4) {
            $invtype = "Employee Advance";
        }elseif ($ticket[0]['invoice_type'] == 5) {
            $invtype = "NON-PO vendor payment";
        }  else {
            $invtype = "";
        }
        $data['invoice_type'] = $invtype;
        $now = new DateTime();
        $irdd = new DateTime($ticket['0']['created_at']);
        $lfdd = new DateTime($ticket['0']['updated_at']);
        $ird = date_diff($now, $irdd);
        $lfd = date_diff($now, $lfdd);
        $data['lfd'] = $lfd->d . '-Days';
        $data['ird'] = $ird->d . '-Days';
        return response()->json($data);
    }
    public function get_pending_financesorter(Request $req)
    {
        $data['ticket'] = Invoice::where('id', $req->ticket_id)->where('status', 6)->where('financesorter_checklists_status', null)->get()->toArray();
        return response()->json($data);
    }

    public function get_invoice_approve_fsuser(Request $req)
    {
        if ($req->feedback == "") {
            $feedback = null;
        } else {
            $feedback = $req->feedback;
        }
        $invoices = Invoice::find($req->ticket_id);

        if ($invoices->flow_status = 20) {
            $flow_status = 21;
        } else {
            $flow_status = 8;
        }

        $invoices->assigned_by = Auth::id();
        $invoices->fs_id = Auth::id();
        $invoices->assigned_to = $req->fm_user;
        $invoices->fs_to_fm = $feedback;
        $invoices->fs_to_fc = $feedback;
        $invoices->assigned_to_checker = $req->fc_user;
        $invoices->status = 6;
        $invoices->flow_status = $flow_status;

        $invoices->save();

        $invoice=DB::table('invoices')->where('id',$req->ticket_id)->first();
        DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
            ['status' => 12,'assigned_to' =>  $req->fm_user,'fs_to_fm_date'=> Carbon::now()->format('Y-m-d')]
        );
        $user = User::find(Auth::id());
        $assgineduser = User::find($req->fm_user);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoices->ticket_id . ' ';
        $data['ticket_code'] = $invoices->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Finance-sorter',
            'activity' => 'Finance-sorter Approved Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => $req->feedback,


        );
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
            ['fs_proc_date' => date('Y-m-d h:i:s'), 'fm_rev_date' => date('Y-m-d h:i:s')]
        );

        DB::table('invoice_activities')->insert($adata);
    }
    public function get_invoice_approve_fmuser(Request $req)
    {
        if ($req->fm_remark != "" || $req->fm_remark != null) {
            $fm_remark = $req->fm_remark;
        } else {
            $fm_remark = null;
        }
        if ($req->feedback == "") {
            $feedback = null;
        } else {
            $feedback = $req->feedback;
        }
        $invoices = Invoice::find($req->ticket_id);

        if ($invoices->flow_status = 24) {
            $flow_status = 25;
        } else {
            $flow_status = 9;
        }
        $invoices->assigned_by = $req->auth_id;
        $invoices->fm_id = $req->auth_id;
        $invoices->fm_to_fc = $feedback;
        $invoices->assigned_to = $req->fp_user;
        $invoices->fm_remark = $fm_remark;
        $invoices->sap_ir = $req->sap_ir;
        $invoices->sap_ref = $req->sap_ref;
        $invoices->qc_id = $req->fp_user;
        $invoices->reverted_by = null;
        // $invoices->status = 7;
        // $invoices->flow_status = $flow_status;

        $invoices->status = 8;
        $invoices->flow_status = 10;
        $invoices->processstatus = $req->processstatus;
        $invoices->sap_posting_date = $req->sap_posting_date;
        $invoices->sap_posted_by = Auth::id();

        $invoices->save();
        $invoice=DB::table('invoices')->where('id',$req->ticket_id)->first();
        // DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
        //     ['status' => 13,'assigned_to' =>$invoice->assigned_to_checker,'fm_to_fc_date'=> Carbon::now()->format('Y-m-d')]
        // );

        DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
            ['status' => 14,'assigned_to' =>  $req->fp_user,'fc_to_qc_date'=> Carbon::now()->format('Y-m-d')]
        );
        $user = User::find(Auth::id());
        $assgineduser = User::find($req->fp_user);
        $email = $assgineduser->email;

        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Finance-Maker',
            'activity' => 'Finance-Maker approved Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => $req->feedback,
        );
        // DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
        //     ['fm_proc_date' => date('Y-m-d h:i:s'), 'fc_rev_date' => date('Y-m-d h:i:s')]
        // );
         DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
            ['fm_proc_date' => date('Y-m-d h:i:s'), 'qc_rev_date' => date('Y-m-d h:i:s')]
        );


        DB::table('invoice_activities')->insert($adata);

          $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoices->ticket_id . ' ';
        $data['ticket_code'] = $invoices->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
    }
    public function get_invoice_hold_fmuser(Request $req)
    {
        $feedback['feedback'] = $req->feedback;
        $feedback['assigned_by'] = Auth::id();
        $feedback['invoice_id'] = $req->ticket_id;
        $res = DB::table('feedbacks')->insertGetId($feedback);
        $bm_id = Invoice::find($req->ticket_id);
        $invoices = Invoice::find($req->ticket_id);
        $invoices->assigned_by = Auth::id();
        $invoices->fm_id = Auth::id();
        $invoices->assigned_to = $bm_id->bm_id;
        $invoices->sap_ir = $req->sap_ir;
        $invoices->fm_reason = $req->feedback;
        $invoices->feedback_id = $res;
        $invoices->status = 55;
        $invoices->flow_status = 19;

        $invoices->save();
        $user = User::find(Auth::id());
        $assgineduser = User::find($bm_id->bm_id);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket ON-HOLD';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoices->ticket_id . 'ON-HOLD ';
        $data['ticket_code'] = $invoices->ticket_id;
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_notify_onhold', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Finance-maker',
            'activity' => 'Finance-maker Hold Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => '',

        );
        DB::table('invoice_activities')->insert($adata);
    }
    public function get_invoice_reject_fsuser(Request $req)
    {
        $invoices = Invoice::find($req->ticket_id);
        $invoices->status = 1;
        $invoices->bm_id = null;
        $invoices->ba_id = null;
        $invoices->bh_id = null;
        $invoices->fs_id = null;
        $invoices->role_assigned = null;
        $invoices->assigned_to =  $invoices->scanner_id;
        $invoices->reverted_by = Auth::id();
        $invoices->revert_status = 1;

        $invoices->save();

        $assgineduser = User::find($invoices->scanner_id);

        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Finance-sorter',
            'activity' => 'Finance-sorter Revert Ticket to' . $assgineduser->name . '(' . $assgineduser->email . ')',
            'ticket_status' => 2,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($adata);
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
            ['scanner_rev_date' => date('Y-m-d h:i:s'), 'scanner_proc_date' => null, 'bm_rev_date' => null, 'bm_proc_date' => null, 'bh_rev_date' => null, 'bh_proc_date' => null, 'bm1_rev_date' => null, 'bm1_proc_date' => null, 'fs_rev_date' => null, 'fs_proc_date' => null]
        );
        // DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);
    }

    public function get_invoice_reject_fmuser(Request $req)
    {
        $invoices = Invoice::find($req->ticket_id);
        $invoices->status = 1;
        $invoices->bm_id = null;
        $invoices->ba_id = null;
        $invoices->bh_id = null;
        $invoices->fs_id = null;
        $invoices->role_assigned = null;
        $invoices->assigned_to =  $invoices->scanner_id;
        $invoices->reverted_by = Auth::id();
        $invoices->revert_status = 1;

        $invoices->save();
        $assgineduser = User::find($invoices->scanner_id);

        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Finance-maker',
            'activity' => 'Finance-maker Revert Ticket to' . $assgineduser->name . '(' . $assgineduser->email . ')',
            'ticket_status' => 2,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($adata);
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
            ['scanner_rev_date' => date('Y-m-d h:i:s'), 'scanner_proc_date' => null, 'bm_rev_date' => null, 'bm_proc_date' => null, 'bh_rev_date' => null, 'bh_proc_date' => null, 'bm1_rev_date' => null, 'bm1_proc_date' => null, 'fs_rev_date' => null, 'fs_proc_date' => null, 'fm_rev_date' => null]
        );
        // DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);
    }
    public function processing_invoice_finance_manager(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('status', 6)->where('assigned_to', Auth::id())->where('status', '!=', 0)->orderBy('created_at', 'desc');
            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b><br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = date('h:i A', strtotime($DateTime));

                    $uploaded_at .= $data . ' ' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';

                    $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    if ($get_pending_invoices->financemanager_checklists_status == 1) {
                        $edit_color = 'green';
                    } else {
                        $edit_color = 'red';
                    }
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                                <a style="cursor: pointer; padding: 5px;color: ' . $edit_color . ';" title="checklist" onClick="edit_checkbox(' . $get_pending_invoices->id . ');" class="fa fa-list"></a>
                                <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>
                                </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function get_invoice_details_financemanager(Request $req)
    {
        $ticket = Invoice::where('id', $req->ticket_id)->where('status', 6)->get()->toArray();
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 8)->get()->toArray();
        if (isset($checklist['0'])) {
            $data['checklist'] = true;
        } else {
            $data['checklist'] = false;
        }
        $data['scanner'] = User::find($ticket['0']['scanner_id'])->name;
        $data['bm'] = User::find($ticket['0']['bm_id'])->name;
        if ($ticket['0']['ba_id'] != null) {
            $data['ba_name'] = User::find($ticket['0']['ba_id'])->name;
        } else {
            $data['ba_name'] = "";
        }
        $data['fs_name'] = User::find($ticket['0']['fs_id'])->name;
        $data['category_name'] = DB::table('categories')->find($ticket['0']['category_id'])->name;
        if ($ticket['0']['bh_id'] !== null) {
            $data['bh_name'] = User::find($ticket['0']['bh_id'])->name;
        } else {
            $data['bh_name'] = "";
        }
        $data['ticket'] = $ticket;
        if ($ticket[0]['invoice_type'] == 1) {
            $invtype = "Reimbursement";
        } elseif ($ticket[0]['invoice_type'] == 2) {
            $invtype = "vendor advance";
        } elseif ($ticket[0]['invoice_type'] == 3) {
            $invtype = "vendor payment";
        } elseif ($ticket[0]['invoice_type'] == 4) {
            $invtype = "Employee Advcnce";
        } elseif ($ticket[0]['invoice_type'] == 5) {
            $invtype = "NON-PO vendor payment";
        } else {
            $invtype = "";
        }
        $data['invoice_type'] = $invtype;
        $data['ticket'] = $ticket;
        $now = new DateTime();
        $irdd = new DateTime($ticket['0']['created_at']);
        $lfdd = new DateTime($ticket['0']['updated_at']);
        $ird = date_diff($now, $irdd);
        $lfd = date_diff($now, $lfdd);
        $data['lfd'] = $lfd->d . '-Days';
        $data['ird'] = $ird->d . '-Days';
        return response()->json($data);
    }

    public function save_checklist_bauser(Request $req)
    {
        $data = $req->except('_token', 'checkbox_ticket_id');
        $invoice = Invoice::where('id', $req->checkbox_ticket_id)->where('status', 3)->get('checkboxdata');
        $test = [
            'businessapprover' => ($data),
        ];
        $invoice_checkboxdata = array_merge(json_decode(($invoice[0]['checkboxdata']), true), $test);
        $invoices = Invoice::find($req->checkbox_ticket_id);
        $invoices->checkboxdata = json_encode($invoice_checkboxdata);
        $invoices->save();
        $message = ['status' => 'CheckList Saved Successfully'];
        return response()->json($message);
    }
    public function save_checklist_financesorteruser(Request $req)
    {
        $fs_checklists = Invoice::find($req->checkbox_ticket_id);
        $fs_checklists->financesorter_checklists_status = 1;
        $fs_checklists->save();
        foreach ($req->fs_checbox_name as $key => $value) {
            $masterdata = Master::where('id', $value)->get()->toArray();
            $replace = str_replace(' ', '_', $masterdata[0]['master_value']);
            $checklist = Checklist::updateOrCreate(
                [
                    "master_id" => $value,
                    "checkbox_for" => $masterdata[0]['master_for'],
                    "invoice_id" => $req->checkbox_ticket_id,

                ],
                [
                    "master_id" => $value,
                    "checkbox_for" => $masterdata[0]['master_for'],
                    'checkbox_label' => $masterdata[0]['master_value'],
                    'checkbox_value' => $req->$replace,
                    "invoice_id" => $req->checkbox_ticket_id,
                ]
            );
        }
    }
    public function save_checklist_financemanageruser(Request $req)
    {

        $checklist_check = Checklist::where("invoice_id", $req->checkbox_ticket_id)->where('checkbox_for', 8)->get()->toArray();
        $fm_checklists = Invoice::find($req->checkbox_ticket_id);
        $fm_checklists->financemanager_checklists_status = 1;
        $fm_checklists->save();
        if (empty($checklist_check)) {
            foreach ($req->fm_checbox_name as $key => $value) {
                $masterdata = Master::where('id', $value)->first();
                $replace = str_replace(' ', '_', $masterdata->master_value);
                $data = [
                    "master_id" => $value,
                    "checkbox_for" => $masterdata->master_for,
                    'checkbox_label' => $masterdata->master_value,
                    'checkbox_value' => $req->$replace,
                    "invoice_id" => $req->checkbox_ticket_id,
                    "weightage" => $masterdata->mark
                ];
                $checklist = Checklist::insert($data);
            }
            $adata = array(
                'invoice_id' => $req->checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'FM',
                'activity' => 'FM Checklist Insert',
                'status' => 0,
            );
            DB::table('invoice_activities')->insert($adata);
        } else {
            foreach ($checklist_check as $key => $checklist_value) {
                $masterdata = Master::where('id', $req->fm_checbox_name[$key])->first();
                $replace = str_replace(' ', '_', $masterdata->master_value);
                $checklist = Checklist::find($checklist_value['id']);
                $checklist->master_id = $req->fm_checbox_name[$key];
                $checklist->checkbox_for = $masterdata->master_for;
                $checklist->checkbox_label = $masterdata->master_value;
                $checklist->checkbox_value = $req->$replace;
                $checklist->invoice_id = $req->checkbox_ticket_id;
                $checklist->weightage = $masterdata->mark;
                $checklist->update();
            }
            $adata = array(
                'invoice_id' => $req->checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'FM',
                'activity' => 'FM Checklist Update'
            );
            DB::table('invoice_activities')->insert($adata);
        }
    }
    public function save_checklist_financecheckeruser(Request $req)
    {


        $checklist_check = Checklist::where("invoice_id", $req->checkbox_ticket_id)->where('checkbox_for', 9)->get()->toArray();
        $fc_checklists = Invoice::find($req->checkbox_ticket_id);
        $fc_checklists->financechecker_checklists_status = 1;
        $fc_checklists->save();
        if (empty($checklist_check)) {
            foreach ($req->fc_checbox_name as $key => $value) {
                $masterdata = Master::where('id', $value)->first();
                $replace = str_replace(' ', '_', $masterdata->master_value);
                $data = [
                    "master_id" => $value,
                    "checkbox_for" => $masterdata->master_for,
                    'checkbox_label' => $masterdata->master_value,
                    'checkbox_value' => $req->$replace,
                    "invoice_id" => $req->checkbox_ticket_id,
                    "weightage" => $masterdata->mark
                ];
                $checklist = Checklist::insert($data);
            }
            $adata = array(
                'invoice_id' => $req->checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'FC',
                'activity' => 'FC Checklist Insert',
                'status' => 0,
            );
            DB::table('invoice_activities')->insert($adata);
        } else {
            foreach ($checklist_check as $key => $checklist_value) {
                $masterdata = Master::where('id', $req->fc_checbox_name[$key])->first();
                $replace = str_replace(' ', '_', $masterdata->master_value);
                $checklist = Checklist::find($checklist_value['id']);
                $checklist->master_id = $req->fc_checbox_name[$key];
                $checklist->checkbox_for = $masterdata->master_for;
                $checklist->checkbox_label = $masterdata->master_value;
                $checklist->checkbox_value = $req->$replace;
                $checklist->invoice_id = $req->checkbox_ticket_id;
                $checklist->weightage = $masterdata->mark;
                $checklist->update();
            }
            $adata = array(
                'invoice_id' => $req->checkbox_ticket_id,
                'user_id' => Auth::id(),
                'role' => 'FC',
                'activity' => 'FC Checklist Update'
            );
            DB::table('invoice_activities')->insert($adata);
        }
    }
    public function processing_invoice_finance_checker(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('status', '=', 7)
                ->where('assigned_to_checker', Auth::id());
            //  ->orwhere('reverted_by', '!=', null);


            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b><br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = date('h:i A', strtotime($DateTime));

                    $uploaded_at .= $data . ' ' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    if ($get_pending_invoices->financechecker_checklists_status == 1) {
                        $edit_color = 'green';
                    } else {
                        $edit_color = 'red';
                    }

                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                                <a style="cursor: pointer; padding: 5px;color: ' . $edit_color . ';" title="checklist" onClick="edit_checkbox(' . $get_pending_invoices->id . ');" class="fa fa-list"></a>
                                <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>
                                </center>';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function processing_utr_tickets(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('status', 100);

            return Datatables::of($get_pending_invoices)
                ->addColumn('checkbox', function ($get_my_pending_ticket) {
                    return '<input type="checkbox" name="ticket_checkbox" data-id="' . $get_my_pending_ticket->id . '"><lable></lable>';
                })
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('invoice', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->invoice_id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = '';
                    $uploaded_at .= $data . ' ' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    if ($get_pending_invoices->financechecker_checklists_status == 1) {
                        $edit_color = 'green';
                    } else {
                        $edit_color = 'red';
                    }
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>

                                <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                                </center>';
                    return $action . '';
                })
                ->rawColumns(array("checkbox", "invoice_id", "ticket_id", "uploaded_at", "status", "action", 'invoice'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function reopenticket(Request $req)
    {


        $tests = DB::table('invoices')->whereIn('id', $req->checkedticket_id)->get()->toArray();
        $tbody = "";
        foreach ($tests as $key => $test) {
            $tbody .= '<tr>
            <td>' . ($key + 1) . '</td>
            <td>' . $test->ticket_id . '</td>
            <td>' . $test->invoice_id . '</td>
            <td><input type="text" class="form-control" name="' . $test->id . '" id="utrno' . $test->id . '"></input></td>

            </tr>';
        }
        $html = "";
        $html .= '<table class="table table-bordered dt-responsive nowrap"
               style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
               <thead class="bg-primary text-white ">
                   <tr>
                       <th class="text-center" scope="col">ID</th>
                       <th class="text-center" scope="col">Ticket ID</th>
                       <th class="text-center" scope="col">Invoice ID</th>
                       <th class="text-center" scope="col">UTR-NO</th>

                   </tr>
               </thead>
               <tbody class="other_tbody">
' . $tbody . '

               </tbody>
           </table>';
        return $html . '';
    }
    public function get_cost_center(Request $request)
    {
        $html = "";
        if($request->company == "HEPL")
        {

            $cost=DB::table('cost_center')->where('status',1)->get();
            $html = "";
            $html .= '<option disabled selected>Select Type</option>';
            foreach( $cost as $data)
            {
                $html .= '<option value='.$data->cost_center.'>'.$data->cost_center.'</option>';
            }
            return $html . '';
        }
        else{
            $html .= '<option disabled selected>Select Type</option>
                    <option value="IT_Infra">IT_Infra</option>
                    <option value="Accounts">Accounts</option>
                    <option value="Internal_Audit">Internal_Audit</option>
                    <option value="ITsoftware">ITsoftware</option>
                    <option value=">Packaging_&_Designing">Packaging_&_Designing</option>
                    <option value="HR">HR</option>
                    <option value="CustomerSuccess">CustomerSuccess</option>
                    <option value="Sales">Sales</option>
                    <option value="CITPL">CITPL</option>
                    <option value="TECHNOLOGY">TECHNOLOGY</option>
                    <option value="Product_management">Product management</option>
                    <option value="SOCIAL_ANTS">SOCIAL_ANTS</option>
                    <option value="OPERATION">OPERATION</option>
                    <option value="CK_Institution">CK_Institution</option>
                    <option value="IOT">IOT</option> ';
                    return $html . '';
        }
    }
    public function utrpayments_save(Request $req)
    {
        $image = $req->file('formFile');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('utrfile'), $new_name);
        if (!file_exists('utrfile/')) {
            mkdir('utrfile/', 0777, true);
        }
        $output_dir = 'utrfile/';
        $image_path = 'utrfile/';
        $output_path = $image_path . $new_name;

        foreach ($req->all() as $key => $value) {
            if (is_numeric($key)) {
                $rr = DB::table('invoices')->where('id', $key)->update(['utr_no' => $value, 'status' => '101', 'utr_attachment' => $output_path, 'assigned_to' => Auth::id()]);
            }
        }
        return 1;
    }
    public function completed_utr_tickets(Request $req)
    {

        try {
            $get_pending_invoices = Invoice::where('status', 101);
            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->invoice_id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->created_at;
                    $data = date('d-m-Y', strtotime($DateTime));
                    $time = date('h:i A', strtotime($DateTime));
                    // $newDateTime = date('d-m-Y h:i A', strtotime($DateTime));
                    // $uploaded_at .= $data.'<br>'.$time;
                    $uploaded_at .= $data . ' ' . $time;

                    return $uploaded_at . '';
                })
                ->addColumn('utr', function ($get_pending_invoices) {
                    $status = '';
                    $status .= $get_pending_invoices ? $get_pending_invoices->utr_no : 'NA';
                    return $status . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    $status .= '<span class="badge badge-soft-success font-size-12">Payment-Completed</span>';
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    if ($get_pending_invoices->financemanager_checklists_status == 1) {
                        $edit_color = 'green';
                    } else {
                        $edit_color = 'red';
                    }
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>

                                <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice(' . $get_pending_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                                </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action", "utr"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function scanner_qc_mark_post(Request $req)
    {
        // dd($req->all());
        $invoice_id = $req->invoice_id;
        foreach ($req->all() as $key => $data) {
            if ($key == 'invoice_id') {
            } else {
                $sum[$key] = $data;
                $res = DB::table('checklists')->find($key);
                $where = DB::table('qc_marks')->where('invoice_id', $invoice_id)->where('checklist_id', $key)->get();
                if (isset($where['0']->id)) {
                    $query = DB::table('qc_marks')->where('id', $where['0']->id)->update(['mark' => $data]);
                } else {
                    $qc_mark = array(
                        'invoice_id' => $invoice_id,
                        'checklist_id' => $key,
                        'checklist_for' => 1,
                        'mark' => $data
                    );
                    $query = DB::table('qc_marks')->upsert($qc_mark, ['invoice_id', 'checklist_id'], ['mark']);
                }
            }
        }
        return array_sum($sum);
    }
    public function bm_qc_mark_post(Request $req)
    {
        $invoice_id = $req->invoice_id;
        foreach ($req->all() as $key => $data) {
            if ($key == 'invoice_id') {
            } else {
                $sum[$key] = $data;
                $res = DB::table('checklists')->find($key);
                $where = DB::table('qc_marks')->where('invoice_id', $invoice_id)->where('checklist_id', $key)->get();
                if (isset($where['0']->id)) {
                    $query = DB::table('qc_marks')->where('id', $where['0']->id)->update(['mark' => $data]);
                } else {
                    $qc_mark = array(
                        'invoice_id' => $invoice_id,
                        'checklist_id' => $key,
                        'checklist_for' => 2,
                        'mark' => $data
                    );
                    $query = DB::table('qc_marks')->upsert($qc_mark, ['invoice_id', 'checklist_id'], ['mark']);
                }
            }
        }
        return array_sum($sum);
    }
    public function fmfc_qc_mark_post(Request $req)
    {
        $invoice_id = $req->invoice_id;
        foreach ($req->all() as $key => $data) {
            if ($key == 'invoice_id') {
            } else {
                $sum[$key] = $data;
                $res = DB::table('checklists')->find($key);
                $where = DB::table('qc_marks')->where('invoice_id', $invoice_id)->where('checklist_id', $key)->get();
                if (isset($where['0']->id)) {
                    $query = DB::table('qc_marks')->where('id', $where['0']->id)->update(['mark' => $data]);
                } else {
                    $qc_mark = array(
                        'invoice_id' => $invoice_id,
                        'checklist_id' => $key,
                        'checklist_for' => 3,
                        'mark' => $data
                    );
                    $query = DB::table('qc_marks')->upsert($qc_mark, ['invoice_id', 'checklist_id'], ['mark']);
                }
            }
        }
        return array_sum($sum);
    }
    public function get_invoice_details_financechecker(Request $req)
    {
        $ticket = Invoice::where('id', $req->ticket_id)->get()->toArray();
        $checklist = DB::table('checklists')->where('invoice_id', $req->ticket_id)->where('checkbox_for', 9)->get()->toArray();
        if (isset($checklist['0'])) {
            $data['checklist'] = true;
        } else {
            $data['checklist'] = false;
        }
        $data['ticket'] = $ticket;
        $data['scanner'] = User::find($ticket['0']['scanner_id']) ? User::find($ticket['0']['scanner_id'])->name : 'NA';
        $data['bm'] = User::find($ticket['0']['bm_id'])->name;
        if ($ticket['0']['ba_id'] != null) {
            $data['ba_name'] = User::find($ticket['0']['ba_id']) ? User::find($ticket['0']['ba_id'])->name : "NA";
        } else {
            $data['ba_name'] = "";
        }
        $data['fs_name'] = User::find($ticket['0']['fs_id']) ? User::find($ticket['0']['fs_id'])->name : "NA";
        $data['fm_name'] = User::find($ticket['0']['fm_id']) ? User::find($ticket['0']['fm_id'])->name : "NA";
        $data['category_name'] = DB::table('categories')->find($ticket['0']['category_id'])->name;
        if ($ticket['0']['bh_id'] !== null) {
            $data['bh_name'] = User::find($ticket['0']['bh_id']) ? User::find($ticket['0']['bh_id'])->name : "NA";
        } else {
            $data['bh_name'] = "";
        }
        $data['ticket'] = $ticket;
        if ($ticket[0]['invoice_type'] == 1) {
            $invtype = "Reimbursement";
        } elseif ($ticket[0]['invoice_type'] == 2) {
            $invtype = "vendor advance";
        } elseif ($ticket[0]['invoice_type'] == 3) {
            $invtype = "vendor payment";
        } elseif ($ticket[0]['invoice_type'] == 4) {
            $invtype = "Employee Advcnce";
        } elseif ($ticket[0]['invoice_type'] == 5) {
            $invtype = "NON-PO vendor payment";
        } else {
            $invtype = "";
        }
        $data['invoice_type'] = $invtype;
        $now = new DateTime();
        $irdd = new DateTime($ticket['0']['created_at']);
        $lfdd = new DateTime($ticket['0']['updated_at']);
        $ird = date_diff($now, $irdd);
        $lfd = date_diff($now, $lfdd);
        $data['lfd'] = $lfd->d . '-Days';
        $data['ird'] = $ird->d . '-Days';
        // dd($data);
        return response()->json($data);
    }
    public function finance_checker_approve(Request $req)
    {
        //  dd($req->all());
        if ($req->feedback == "") {
            $feedback = null;
        } else {
            $feedback = $req->feedback;
        }
        $invoices = Invoice::find($req->ticket_id);
        $invoices->assigned_by = Auth::id();
        $invoices->fc_id = Auth::id();
        $invoices->assigned_to = $req->fp_user;
        // $invoices->assigned_to = 53;

        $invoices->fc_to_qc = $feedback;
        $invoices->qc_id = $req->fp_user;
        // $invoices->qc_id =53 ;

        $invoices->status = 8;
        $invoices->flow_status = 10;
        $invoices->processstatus = $req->processstatus;
        $invoices->sap_posting_date = $req->sap_posting_date;
        $invoices->sap_posted_by = Auth::id();
        $invoices->reverted_by = null;


        $invoices->save();
        $user = User::find(Auth::id());
        $assgineduser = User::find($req->fp_user);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        // $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW request for ' . $invoices->ticket_id . ' ';
        $email = $assgineduser->email;
        $subject = "Ticket Assigned";

        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Finance-Checker',
            'activity' => 'Finance-checker Approve Ticket to' . $assgineduser->name . '(' . $email . ')',
            'ticket_status' => 1,
            'remark' => $req->feedback,

        );
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
            ['fc_proc_date' => date('Y-m-d h:i:s'), 'qc_rev_date' => date('Y-m-d h:i:s')]
        );
        $invoice=DB::table('invoices')->where('id',$req->ticket_id)->first();
        DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
            ['status' => 14,'assigned_to' =>  $req->fp_user,'fc_to_qc_date'=> Carbon::now()->format('Y-m-d')]
        );
        DB::table('invoice_activities')->insert($adata);

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
    }
    public function processing_invoice_qualitychecker11(Request $req)
    {
        //  try {
        $get_pending_invoices1 = Invoice::select('*')->where('status', 8)->where('status', '!=', 0)->get();
        $get_pending_invoices = $get_pending_invoices1->unique('ticket_id');
        //  dd($get_pending_invoices);
        return Datatables::of($get_pending_invoices)
            ->addColumn('invoice_id', function ($get_pending_invoices) {
                $invoice_id = '';
                $invoice_id .= $get_pending_invoices->id;
                return $invoice_id . '';
            })
            ->addColumn('ticket_id', function ($get_pending_invoices) {
                $ticket_id = '';
                if ($get_pending_invoices->priority == 1) {
                    $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b><br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                } else {
                    $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                }
                return $ticket_id . '';
            })
            ->addColumn('sap_posting_date', function ($get_pending_invoices) {
                $ticket_id = '';
                $ticket_id .= ucfirst($get_pending_invoices->sap_posting_date);
                return $ticket_id . '';
            })
            ->addColumn('sap_posted_by', function ($get_pending_invoices) {
                $ticket_id = '';
                $ticket_id .= DB::table('users')->where('id', $get_pending_invoices->sap_posted_by)->first()->name;
                return $ticket_id . '';
            })
            ->addColumn('invoice_number', function ($get_pending_invoices) {
                $ticket_id = '';
                $ticket_id .= ucfirst($get_pending_invoices->invoice_no);;
                return $ticket_id . '';
            })
            ->addColumn('invoice_name', function ($get_pending_invoices) {
                $ticket_id = '';
                $ticket_id .= ucfirst($get_pending_invoices->vendor_name);;
                return $ticket_id . '';
            })
            ->addColumn('process_status', function ($get_pending_invoices) {
                $ticket_id = '';
                $ticket_id .= ucfirst($get_pending_invoices->processstatus);;
                return $ticket_id . '';
            })
            ->addColumn('invoice_amount', function ($get_pending_invoices) {
                $ticket_id = '';
                $ticket_id .= ucfirst($get_pending_invoices->invoice_amount);;
                return $ticket_id . '';
            })
            ->addColumn('tds_applicable', function ($get_pending_invoices) {
                $ticket_id = '';
                $ticket_id .= DB::table('checklists')->where('invoice_id', $get_pending_invoices->id)->where('checkbox_for', 9)->where('master_id', 77)->first()->checkbox_value;
                return $ticket_id . '';
            })
            ->addColumn('invoice_type', function ($get_pending_invoices) {
                if ($get_pending_invoices->invoice_type == 1) {
                    $invtype = "Reimbursement";
                } elseif ($get_pending_invoices->invoice_type == 2) {
                    $invtype = "vendor_advance";
                } elseif ($get_pending_invoices->invoice_type == 3) {
                    $invtype = "vendor payment";
                } elseif ($get_pending_invoices->invoice_type == 4) {
                    $invtype = "Employee Advcance";
                } else {
                    $invtype = "";
                }
                $ticket_id = '';
                $ticket_id .= ucfirst($invtype);
                return $ticket_id . '';
            })
            ->addColumn('qc_received_date', function ($get_pending_invoices) {
                $ticket_id = '';
                $ticket_id .= DB::table('invoice_activities')->where('invoice_id', $get_pending_invoices->id)->orwhere('req_id', $get_pending_invoices->id)->where('role', 'Finance-Maker')->first()->created_at;
                return $ticket_id . '';
            })
            ->addColumn('uploaded_at', function ($get_pending_invoices) {
                $uploaded_at = '';
                $DateTime = $get_pending_invoices->updated_at;
                $newDateTime = date('d-m-Y h:i A', strtotime($DateTime));
                $uploaded_at .= $newDateTime;
                return $uploaded_at . '';
            })
            ->addColumn('status', function ($get_pending_invoices) {
                $status = '';
                $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                return $status . '';
            })
            ->addColumn('action', function ($get_pending_invoices) {
                $action = '';
                $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                $path1 = str_replace("/", "'\'", $path);
                $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                $other = array_merge($addother->toArray(), $bmother->toArray());
                if (isset($other['0'])) {
                    $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                } else {
                    $othr = "";
                }
                $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                    <a style="cursor: pointer; padding: 5px; color: orange;" class="fa fa-edit edit" href="qc_view?invoice_id=' . $get_pending_invoices->id . '"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a></center>';
                return $action . '';
            })
            ->rawColumns(array(
                "invoice_id", "ticket_id", "uploaded_at", "status", "action", 'sap_posting_date', 'sap_posted_by', 'tds_applicable', 'invoice_type', 'qc_received_date', 'invoice_number', 'invoice_number', 'invoice_name', 'invoice_amount', 'process_status'
            ))
            ->make(true);
        // } catch (QueryException $e) {
        //     echo "Bad Request";
        //     dd();
        // }
    }

    public function processing_invoice_qualitychecker(Request $req)
    {
        try {
            $get_pending_invoices1 = Invoice::select('*')->where('status', 8)->where('status', '!=', 0)->get();
            $get_pending_invoices = $get_pending_invoices1->unique('ticket_id');
            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->updated_at;
                    $newDateTime = date('d-m-Y h:i A', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }

                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                    <a style="cursor: pointer; padding: 5px; color: orange;" class="fa fa-edit edit" href="qc_view?invoice_id=' . $get_pending_invoices->id . '"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_pending_invoices->id . '\',\'' . $get_pending_invoices->ticket_id . '\')"></a>

                    </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }


    public function qc_view(Type $var = null)
    {

        $data = DB::table('invoices')->find($_GET['invoice_id']);
        $datainvoice = DB::table('invoices')->find($_GET['invoice_id']);
        $other_data = DB::table('other_documents')->where('invoice_id', $_GET['invoice_id'])->get();

        if($datainvoice->category_id == 3)
        {
            // DB::enableQueryLog();
            $scanner_checklists = DB::table('checklists')
            ->where('checklists.invoice_id', $_GET['invoice_id'])
            ->where('checklists.checkbox_for', 11)
            ->get();

            // dd(DB::getQuerylog());
            $bm_checklists = DB::table('checklists')

            ->where('checklists.invoice_id', $_GET['invoice_id'])
            ->where('checklists.checkbox_for', 12)
            ->get();

        }else
        {

            $scanner_checklists = DB::table('checklists')
            ->where('checklists.invoice_id', $_GET['invoice_id'])
            ->where('checklists.checkbox_for', 3)
            ->get();


        $bm_checklists = DB::table('checklists')

            ->where('checklists.invoice_id', $_GET['invoice_id'])
            ->where('checklists.checkbox_for', 4)
            ->get();

        }



        $fm_checklists = DB::table('checklists')

            ->where('checklists.invoice_id', $_GET['invoice_id'])
            ->where('checklists.checkbox_for', 8)
            ->get();

        $fc_checklists = DB::table('checklists')

            ->where('checklists.invoice_id', $_GET['invoice_id'])
            ->where('checklists.checkbox_for', 9)
            ->get();

        $qc_mark = DB::table('qc_marks')->where('invoice_id', $_GET['invoice_id'])->get();

        return view("user/qc_view", compact('data', 'scanner_checklists', 'bm_checklists', 'fm_checklists', 'fc_checklists', 'other_data', 'qc_mark'));
    }
    public function get_invoice_details_qualitychecker(Request $req)
    {
        $data['ticket'] = Invoice::find($req->ticket_id)->where('status', 8)->get()->toArray();
        return response()->json($data);
    }
    public function get_notification()
    {
        $count_details = Invoice::where('assigned_to', Auth::id())->get()->toArray();
        $notification_details = [];
        foreach ($count_details as $key => $value) {
            array_push($notification_details, [
                'ticket_id' => $value['ticket_id'],
                'assigned_by' => $value['assigned_by'],
                'updated_at' => \Carbon\Carbon::parse($value['updated_at'])->diffForHumans()
            ]);
        }
        $notification_data = ['count' => count($count_details), 'details' => $notification_details];
        return response()->json($notification_data);
    }
    public function pending_scanner(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('scanner_checklists_status', null)->where('status', '>=', 2)->where('status', '!=', 0)->where('uploaded_by', Auth::id())->where('deleted_at', null)
                ->orderBy('created_at', 'desc');
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->checkboxdata == null) {
                        $status .= '<span class="badge badge-soft-warning font-size-12">Pending</span>';
                    } else if ($get_pending_invoices->status == '100') {
                        $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                                <a style="cursor: pointer; padding: 5px;color: green;" title="checklist" onClick="edit_checkbox(' . $get_pending_invoices->id . ');" class="fa fa-list"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                                </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function on_hold_list(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('status', 55)->where('assigned_to', Auth::id())->where('status', '!=', 0)->where('deleted_at', null)
                ->orderBy('created_at', 'desc');
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('reason', function ($get_processing_invoices) {
                    $res = DB::table('feedbacks')->find($get_processing_invoices->feedback_id);
                    if (isset($res)) {
                        return $res->feedback;
                    }
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '<span class="badge badge-soft-warning font-size-12">On-Hold</span>';
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                                </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function pending_financesorter(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('financesorter_checklists_status', null)->where('assigned_to', Auth::id())->where('status', 6)->where('status', '!=', 0)->where('deleted_at', null)
                ->orderBy('created_at', 'desc');
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->checkboxdata == null) {
                        $status .= '<span class="badge badge-soft-warning font-size-12">Pending</span>';
                    } else if ($get_pending_invoices->status == '100') {
                        $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                                <a style="cursor: pointer; padding: 5px;color: green;" title="checklist" onClick="edit_checkbox(' . $get_pending_invoices->id . ');" class="fa fa-list"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                                </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function pending_financemanager(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::where('financemanager_checklists_status', null)->where('assigned_to', Auth::id())->where('status', 7)->where('status', '!=', 0)->where('deleted_at', null)
                ->orderBy('created_at', 'desc');
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->checkboxdata == null) {
                        $status .= '<span class="badge badge-soft-warning font-size-12">Pending</span>';
                    } else if ($get_pending_invoices->status == '100') {
                        $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                                <a style="cursor: pointer; padding: 5px;color: green;" title="checklist" onClick="edit_checkbox(' . $get_pending_invoices->id . ');" class="fa fa-list"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                                </center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", "ticket_id", "uploaded_at", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function qc_partialmarks(Request $req)
    {

        $ticketid = DB::table('invoices')->where('id', $req->ticket_id)->first();
        $allticketids = DB::table('invoices')->where('ticket_id', $ticketid->ticket_id)->get()->toArray();
        $partialinvoices = [];

        foreach ($allticketids as $key => $allticketid) {
            $partialinvoices[$allticketid->invoice_id] = 0;
            $partialschecklistids = DB::table('qc_marks')->where('invoice_id', $allticketid->id)->get('mark');
            foreach ($partialschecklistids as $partialschecklistid) {
                $partialinvoices[$allticketid->invoice_id] += $partialschecklistid->mark;
            }
        }
        $table = '<table class="table table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;" id=""><thead class="bg-primary text-white "><tr><th class="text-center" scope="col">INVOICE ID</th><th class="text-center" scope="col">TOTAL MARKS</th></tr></thead><tbody class="text-center">';
        foreach ($partialinvoices as $key => $finalqcmark) {

            $table .= '<tr><td>' . $key . '</td><td>' . $finalqcmark . '</td></tr>';
        }
        $table .= '</tbody></table>';
        if ($ticketid->req_id != null) {
            return $table;
        } else {
            return $table = "";
        }
    }


    public function qc_overallclosed(Request $req)
    {
        $scanner_checklists = DB::table('checklists')
            ->where('checklists.invoice_id', $req->ticket_id)
            ->where('checklists.checkbox_for', 3)
            ->get('id')->toArray();
        $bm_checklists = DB::table('checklists')
            ->where('checklists.invoice_id', $req->ticket_id)
            ->where('checklists.checkbox_for', 4)
            ->get()->unique('checkbox_label');
        $fm_checklists = DB::table('checklists')
            ->where('checklists.invoice_id', $req->ticket_id)
            ->where('checklists.checkbox_for', 8)
            ->get('id')->toArray();

        $arrayvalues = Arr::collapse([$scanner_checklists, $bm_checklists, $fm_checklists]);

        $checklistids = DB::table('qc_marks')->where('invoice_id', $req->ticket_id)->get('checklist_id')->toArray();

        if ((!empty($arrayvalues)) && (!empty($checklistids))) {
            $arrayvalues2 = [];
            foreach ($checklistids as $checklistid) {
                array_push($arrayvalues2, $checklistid->checklist_id);
            }
            $arrayvalues1 = [];
            foreach ($arrayvalues as $arrayvalue) {
                array_push($arrayvalues1, $arrayvalue->id);
            }

            $diff_result = array_diff($arrayvalues1, $arrayvalues2);
            if (empty($diff_result)) {
                $updatestatus = DB::table('invoices')->where('id', $req->ticket_id)->first();
                DB::table('invoices')->where('ticket_id', $updatestatus->ticket_id)->update(["status" => "100", 'qcmark' => $req->overallqcmarks, 'completed_date' => date('Y-m-d'),]);

                $adata = array(
                    'invoice_id' => $req->ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'QC',
                    'activity' => 'QC Approve Ticket',
                    'ticket_status' => 1,
                    'remark' => '',

                );
                DB::table('invoice_activities')->insert($adata);

                DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
                    ['qc_proc_date' => date('Y-m-d h:i:s')]
                );


                return response()->json(1);
            } else {

                return response()->json(0);
            }
        } else {

            return response()->json(0);
        }
    }

    public function qc_completed(Request $req)
    {
        $scanner_checklists = DB::table('checklists')
            ->where('checklists.invoice_id', $req->ticket_id)
            ->where('checklists.checkbox_for', 3)
            ->get('id')->toArray();
        $bm_checklists = DB::table('checklists')
            ->where('checklists.invoice_id', $req->ticket_id)
            ->where('checklists.checkbox_for', 4)
            ->get()->unique('checkbox_label');
        $fm_checklists = DB::table('checklists')
            ->where('checklists.invoice_id', $req->ticket_id)
            ->where('checklists.checkbox_for', 8)
            ->get('id')->toArray();

        $arrayvalues = Arr::collapse([$scanner_checklists, $bm_checklists, $fm_checklists]);

        $checklistids = DB::table('qc_marks')->where('invoice_id', $req->ticket_id)->get('checklist_id')->toArray();

        if ((!empty($arrayvalues)) && (!empty($checklistids))) {
            $arrayvalues2 = [];
            foreach ($checklistids as $checklistid) {
                array_push($arrayvalues2, $checklistid->checklist_id);
            }
            $arrayvalues1 = [];
            foreach ($arrayvalues as $arrayvalue) {
                array_push($arrayvalues1, $arrayvalue->id);
            }
            $diff_result = array_diff($arrayvalues1, $arrayvalues2);

            if (empty($diff_result)) {
                // dd("completed");
                $updatestatus = DB::table('invoices')->where('id', $req->ticket_id)->first();
                DB::table('invoices')->where('id', $req->ticket_id)->update(["status" => "8", 'qcmark' => $req->overallqcmarks, 'completed_date' => date('Y-m-d'), 'qc_remark' => $req->ticket_qcremarks, 'reverted_by' => null, 'channel' => $updatestatus->channel != 3 ? $req->channel : 3, 'qc_verified' => 1, 'qc_status' => 100]);

                $invoice=DB::table('invoices')->where('id',$req->ticket_id)->first();
                DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
                    ['status' => 15,'complete_date'=> Carbon::now()->format('Y-m-d')]
                );
                $adata = array(
                    'invoice_id' => $req->ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'QC',
                    'activity' => 'QC Approve Ticket',
                    'ticket_status' => 1,
                    'remark' => '',

                );
                DB::table('invoice_activities')->insert($adata);

                return response()->json(1);
            } else {

                return response()->json(0);
            }
        } else {

            return response()->json(0);
        }
    }

    public function qc_revertticket(Request $req)
    {
        $fcid = DB::table('invoices')->where('id', $req->ticket_id)->first();
        DB::table('invoices')->where('id', $req->ticket_id)->update(["status" => 7, 'qcmark' => $req->overallqcmarks, 'completed_date' => date('Y-m-d'), 'qc_remark' => $req->ticket_qcremarks, 'channel' => $req->channel, 'reverted_by' => Auth::id(), 'qc_verified' => 3, 'qc_id' => null]);

        $adata = array(
            'invoice_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'QC',
            'activity' => 'QC Revwert Ticket',
            'ticket_status' => 1,
            'remark' => '',
        );
        DB::table('new_mis_report_formulation')->where('invoice_id', $req->ticket_id)->update(
            ['fc_rev_date' => date('Y-m-d h:i:s'), 'fc_proc_date' => null, 'qc_rev_date' => null]
        );
        DB::table('invoice_activities')->insert($adata);
        return response()->json(1);
    }


    public function qccompleted_list(Request $req)
    {
        try {
            // $get_pending_invoices = Invoice::where('status', 100)->where('assigned_to', Auth::id())->where('status', '!=', 0)->where('deleted_at', null)->orderBy('created_at', 'desc');
            $get_pending_invoices = Invoice::where('status', 100)->where('assigned_to', 53)->where('status', '!=', 0)->where('deleted_at', null)->orderBy('created_at', 'desc');

            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name == null ? $get_processing_invoices->vendor_name : $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })

                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    $qctotmarks = $get_pending_invoices->qcmark ? $get_pending_invoices->qcmark : 'NA';
                    if ($get_pending_invoices->checkboxdata == null) {
                        $status .= '<span class="badge badge-soft-success font-size-12">Completed</span></br>QC-Mark:' . $qctotmarks . '';
                    } else if ($get_pending_invoices->status == '100') {
                        $status .= '<span class="badge badge-soft-success font-size-12">Completed</span></br>QC-Mark:' . $qctotmarks . '';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }

                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>


                                </center>';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                    return $action . '';
                })

                ->rawColumns(array("invoice_id", 'invoice_name', 'invoice_amount', 'invoice_date', "ticket_id", "reason", "status", "action"))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function activity(Request $req)
    {
        // dd($req->all());

        if ($req->ticket_id == null && $req->req_invoice_id != null) {
            $invoiceactivites = DB::table('invoice_activities')
                ->where('ticket_status', '!=', null)
                ->where('req_id', $req->req_invoice_id)
                ->where('ticket_status', '>=', 1)->orderBy('created_at', 'ASC')->get()->toArray();
        } else {
            $reqid = DB::table('invoices')->where('id', $req->ticket_id)->first();
            $invoiceactivites = DB::table('invoice_activities')
                ->where('invoice_id', $req->ticket_id)
                ->where('ticket_status', '!=', null)
                ->orwhere('req_id', $reqid->req_id != null ? $reqid->req_id : $req->ticket_id)
                ->where('ticket_status', '>=', 1)->orderBy('created_at', 'ASC')->get()->toArray();
        }

        // date_default_timezone_set('Asia/Kolkata');

        $data['tracktimeline'] = "";

        foreach ($invoiceactivites as $key => $info) {
            $datestart = new Carbon($invoiceactivites[$key]->created_at);
            $start  = $datestart;
            if ($key == 0) {
                $end = new Carbon($invoiceactivites[$key]->created_at);
            } else {
                $end = new Carbon($invoiceactivites[$key - 1]->created_at);
            }
            $age = $start->diff($end)->format('%D Day %H:%I min');

            // src="https://bootdey.com/img/Content/avatar/avatar1.png"
            $emp = DB::table('users')->where('id', $info->user_id)->first();
            // dd($emp);
            // if ($emp->profile_pic != null && $emp->name != null) {
            if ($info->ticket_status == 0) {
                $data['tracktimeline'] .=  '<div class="timeline-item clearfix" ><div class="timeline-info"><img alt="Avatar" src="asset($emp->profile_pic)"></div><div class="widget-box transparent"><div class="widget-header widget-header-small"><h5 class="widget-title smaller"><span class="widget-toolbar"></span><a href="#" class="blue">' . $info->role . '<span style="font-size:10px;float:right;color:white">' . \Carbon\Carbon::parse($info->created_at)->format('d/m/Y g:i A') . '</span></a></h5></div><div class="widget-body"><div class="widget-main">' . $info->activity . '<span style="float:right"><button type="button" class="btn waves-effect" id="">
                <i class="fa fa-clock-o"></i>
            </button></span></div></div></div></div>';
            } else {
                //changes
                if ($info->ticket_status == 1) {

                    if (isset($emp->profile_pic)) {
                        $profimage = asset($emp->profile_pic);
                    } else {
                        $profimage = asset('images/users/avatar.png');
                    }
                    $data['tracktimeline'] .=  '<div class="timeline-item clearfix"><div class="timeline-info"><img alt="Avatar" src="' . $profimage . '" style="height:45px"></div><div class="widget-box widget-color-green3"><div class="widget-header widget-header-small"><h5 class="widget-title smaller"><span class="widget-toolbar"></span><a href="#" class="blue" style="color:white;font-size:15px">' . $emp->name . '-(' .  ($info->role) . ')
            <span class="badge badge-info badge-pill pull-right"><i class="fa fa-clock-o"></i>&nbsp' . $age . '</span>
            </a></h5></div><div class="widget-body"><div class="widget-main">STATUS :' . $info->activity . '<br>REMARKS :' . $info->remark . '<div>

            <span style="font-size:10px;color:black"><b>RECEIVED - </b>' . \Carbon\Carbon::parse($end)->format('d/m/Y g:i A') . '</span>&nbsp&nbsp&nbsp
            <span style="font-size:10px;color:black"><b>SENT - </b>' . \Carbon\Carbon::parse($info->created_at)->format('d/m/Y g:i A') . '</span></div></div></div></div></div>';
                } elseif ($info->ticket_status == 2) {
                    if (isset($emp->profile_pic)) {
                        $profimage = asset($emp->profile_pic);
                    } else {
                        $profimage = asset('images/users/avatar.png');
                    }

                    $data['tracktimeline'] .=  '<div class="timeline-item clearfix"><div class="timeline-info"><img alt="Avatar" src="' . $profimage . '"  style="height:45px"></div><div class="widget-box widget-color-red2"><div class="widget-header widget-header-small"><h5 class="widget-title smaller"><span class="widget-toolbar"></span><a href="#" class="blue" style="color:white;font-size:15px">' . $emp->name . '-(' .  $info->role . ') <span class="badge badge-info badge-pill pull-right"><i class="fa fa-clock-o"></i>&nbsp' . $age . '</span>
                </a></h5></div><div class="widget-body"><div class="widget-main">' . $info->activity . '<br>REMARKS :' . $info->remark . '<div>
                <span style="font-size:10px;color:black"><b>RECEIVED - </b>' . \Carbon\Carbon::parse($end)->format('d/m/Y g:i A') . '</span>&nbsp&nbsp&nbsp
                <span style="font-size:10px;color:black"><b>SENT - </b>' . \Carbon\Carbon::parse($info->created_at)->format('d/m/Y g:i A') . '</span></div></div></div></div></div>';
                }
            }
            // }
        }
        // dd($data);
        return response()->json($data);
    }

    public function supportemail(Request $req)
    {
        $user = User::find(Auth::id());
        $assgineduser = User::find($req->user_assign);

        $data['user_name'] = ucfirst($user->name);
        $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = "software support";
        $data['message_data'] = trim($req->content);

        $email = 'softwaresupport@hepl.com';
        $subject = "Ticket Assigned";

        Mail::send('emails.ticket_notify_support', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
    }

    public function create_requestor_tickets(Request $req)
    {
        try {
            if ($req->file('attachment') != null) {

                $image = $req->file('attachment');

                $new_name = rand() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('requestorupload'), $new_name);
                if (!file_exists('requestorupload/')) {
                    mkdir('requestorupload/', 0777, true);
                }
                $output_dir = 'requestorupload/';
                $image_path = 'requestorupload/';
                $output_path = $image_path . $new_name;
            } else {
                $output_path = null;
            }



            $data1 = Arr::except($req->all(), ['_token', 'reqremarks','requirement_select','cab_travel_req','cab_pickup_point','cab_drop_point','cab_travel_type','cab_req_startdate','cab_req_end_date','flight_travel','flight_departrue','flight_arrival','flight_travel_type','flight_req_startdate','flight_req_end_date','hotel_stay','hotel_location','no_of_hotel_rooms','hotel_room_type','hotel_req_startdate','hotel_req_end_date','req_emp_id','train_travel','train_departure','train_arrival','train_travel_type','train_req_startdate','train_req_end_date']);


            if ((Auth::user()->supervisor == Auth::user()->dh_id) && (Auth::user()->pbm_role == null)) {
                $assginedtouser = Auth::user()->dh_id;
                $dhuser = Auth::user()->dh_id;
                $status = 2;
                $purchasebmuser = null;
            } elseif ((Auth::user()->supervisor != Auth::user()->dh_id) && ((Auth::user()->pbm_role == null) || (Auth::user()->pbm_role != null))) {
                $assginedtouser = Auth::user()->supervisor;
                $dhuser = null;
                $status = 2;
                $purchasebmuser = null;
                // dd($assginedtouser,$dhuser);
            } elseif ((Auth::user()->supervisor == Auth::user()->dh_id) && (Auth::user()->pbm_role != null)) {
                $assginedtouser = $req->department;
                $dhuser = Auth::user()->dh_id;
                $purchasebmuser = $req->department;
                $status = 3;
            }

            $cab_request_data = [
                'cab_travel_req' => $req->input('cab_travel_req'),
                'cab_pickup_point' => $req->input('cab_pickup_point'),
                'cab_drop_point' => $req->input('cab_drop_point'),
                'cab_travel_type' => $req->input('cab_travel_type'),
                'cab_req_startdate' => $req->input('cab_req_startdate'),
                'cab_req_end_date' => $req->input('cab_req_end_date'),
            ];
            $flight_request_data = [
                'flight_travel' => $req->input('flight_travel'),
                'flight_departrue' => $req->input('flight_departrue'),
                'flight_arrival' => $req->input('flight_arrival'),
                'flight_travel_type' => $req->input('flight_travel_type'),
                'flight_req_startdate' => $req->input('flight_req_startdate'),
                'flight_req_end_date' => $req->input('flight_req_end_date'),
            ];
            $train_request_data = [
                'train_travel' => $req->input('train_travel'),
                'train_departure' => $req->input('train_departure'),
                'train_arrival' => $req->input('train_arrival'),
                'train_travel_type' => $req->input('train_travel_type'),
                'train_req_startdate' => $req->input('train_req_startdate'),
                'train_req_end_date' => $req->input('train_req_end_date'),
            ];

            $hotel_request_data = [
                'hotel_stay' => $req->input('hotel_stay'),
                'hotel_location' => $req->input('hotel_location'),
                'no_of_hotel_rooms' => $req->input('no_of_hotel_rooms'),
                'hotel_room_type' => $req->input('hotel_room_type'),
                'hotel_req_startdate' => $req->input('hotel_req_startdate'),
                'hotel_req_end_date' => $req->input('hotel_req_end_date'),
            ];

            $req_emp_ids = [
                'req_emp_id' => $req->input('req_emp_id'),
            ];

            if($req->input('cab_travel_req') != null){
                $cab_request_data_json = json_encode($cab_request_data);
            }else{
                $cab_request_data_json = null;
            }
            if($req->input('flight_travel') != null){
                    $flight_request_data_json = json_encode($flight_request_data);
            }else{
                $flight_request_data_json = null;
            }
            if($req->input('train_travel') != null){
                    $train_request_data_json = json_encode($train_request_data);
            }else{
                $train_request_data_json = null;
            }
            if($req->input('hotel_stay') != null){
                    $hotel_request_data_json = json_encode($hotel_request_data);
            }else{
                $hotel_request_data_json = null;
            }
            if($req->input('req_emp_id') != null){
                    $req_emp_id_data_json = json_encode($req_emp_ids);
            }else{
                $req_emp_id_data_json = null;
            }
// dd($req->all());
            $data2 = array('created_by' => Auth::id(), 'travel_remark' => $req->input('travel_remark'),'assigned_to' => $assginedtouser, 'supervisor_id' => $assginedtouser, 'dh_id' => $dhuser, 'purchasebm_id' => $purchasebmuser, 'status' => $status, 'attachment' => $output_path, 'requestor_id' => Auth::id(), 'rejected_by' => null, 'cab_req' => $cab_request_data_json,'flight_req' => $flight_request_data_json,'train_req' => $train_request_data_json,'hotel_req' => $hotel_request_data_json,'req_emp_id' => $req_emp_id_data_json);

            $data = Arr::collapse([$data1, $data2]);
            DB::table('requestor_tickets')->insert($data);
            $master_doc_id = DB::getPdo()->lastInsertId();

            if ($master_doc_id < 9) {
                $data1 = array(
                    'req_id' => 'REQ00' . $master_doc_id,
                );
            }
            if ($master_doc_id > 9) {
                $data1 = array(
                    'req_id' => 'REQ0' . $master_doc_id,
                );
            }
            if ($master_doc_id > 99) {
                $data1 = array(
                    'req_id' => 'REQ' . $master_doc_id,
                );
            }
            DB::table('requestor_tickets')->where('id', $master_doc_id)->update($data1);

            // $master_mid
            $mis_data = array('created_by' => Auth::id(), 'assigned_to' => $assginedtouser,'supervisor_id' => $assginedtouser,'bh_id'=>44,'created_date'=>Carbon::now()->format('Y-m-d') ,'dh_id' => $dhuser, 'purchasebm_id' => $purchasebmuser,'request_to_sup_date'=>Carbon::now()->format('Y-m-d'), 'status' => $status,'rejected_by' => null);
            DB::table('new_requestor_tickets_mis')->insert($mis_data);
            $master_mid = DB::getPdo()->lastInsertId();
            DB::table('new_requestor_tickets_mis')->where('id', $master_mid)->update($data1);

            $reqdata = array(
                'req_id' => $master_doc_id,
                'user_id' => Auth::id(),
                'role' => 'Requestor',
                'activity' => 'Requestor Approve Ticket to supervisor',
                'ticket_status' => 1,
                'remark' => $req->reqremarks,

            );
            DB::table('invoice_activities')->insert($reqdata);

            $user = User::find(Auth::id());
            $assgineduser = User::find($assginedtouser);
            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW Requestor request for ' . Requestor::find($master_doc_id)->req_id . ' ';
            $data['ticket_code'] = $master_doc_id;
            $email = $assgineduser->email;
            $subject = "Requestor Ticket Assigned";
            Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });

            return response()->json(1);
        } catch (QueryException $e) {
        }
    }
    public function requestor_process_table(Request $req)
    {
        try {

            $get_pending_invoices = Requestor::where('requestor_id', Auth::id())
            // /->where('requestor_id','=',Null)
            ->orwhere('status', 0)
            ->WhereNotNull('requestor_id')
            ->orderBy('id', 'DESC')
            ->get();
            // dd($get_pending_invoices);
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->req_id ? $get_processing_invoices->req_id : 'Not Available');
                    return $ticket_id . '';
                })
                ->addColumn('request', function ($get_processing_invoices) {
                    $invoice_id = '';
                    // $invoice_id .= $get_processing_invoices->request == 1 ? 'Recurring' : 'Project';

                    if($get_processing_invoices->request == 1 ){
                        $req_type = 'Recurring';
                    }elseif($get_processing_invoices->request == 2){
                        $req_type = 'Project';
                    }else{
                        $req_type = 'Travel';
                    }
                    $invoice_id .= $req_type;


                    return $invoice_id . '';
                })

                ->addColumn('billqty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('requirement', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $uploaded_at = $get_processing_invoices->requirement;
                    return $uploaded_at . '';
                })
                ->addColumn('budgetvalue', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->budget_value) ? $get_processing_invoices->budget_value : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->qty) ? $get_processing_invoices->qty : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('position', function ($get_processing_invoices) {
                    $empname = DB::table('users')->where('id', $get_processing_invoices->assigned_to)->first();
                    $invoice_id = '';
                    $invoice_id .= $empname ? $empname->name : 'Not Available';
                    return $invoice_id . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ((($get_pending_invoices->status == 1) || ($get_pending_invoices->status == 0)) && ($get_pending_invoices->rejected_by != null)) {
                        if ($get_pending_invoices->rejected_by != null) {
                            $empname = DB::table('users')->where('id', $get_pending_invoices->rejected_by)->first();
                            $reason = "Reason :" . $get_pending_invoices->rejected_reason;

                            $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                        }
                    } elseif ($get_pending_invoices->status == 7) {
                        $status .= '<span class="badge badge-success font-size-12">Moved to Finance </span>';
                    } else {
                        $status .= '<span class="badge badge-soft-success font-size-12">Processing</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {

                    $action = '';
                    $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';
                    if ($get_processing_invoices->attachment != null) {
                        $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $get_processing_invoices->attachment . '\',\'' . $get_processing_invoices->req_id . '\');"></a>';
                    } else {
                        $view = '';
                    }



                    $action .= '<center>' . $view . $activity . '</center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("ticket_id", "request", "billqty", "vendorquote", "requirement", "budgetvalue", "qty", "status", 'action', 'position'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function approval_requestor_process_table(Request $req)
    {
        try {

            $get_pending_invoices = Requestor::where('assigned_to', Auth::id())->where('requestor_id', '!=', null)->where('status', '!=', 0)->where('dh_id', null)
                // ->orwhere('rejected_by', Auth::id())
                ->get();

            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->req_id ? $get_processing_invoices->req_id : 'Not Available');
                    return $ticket_id . '';
                })
                ->addColumn('request', function ($get_processing_invoices) {
                    $invoice_id = '';
                    if($get_processing_invoices->request == 1 ){
                        $req_type = 'Recurring';
                    }elseif($get_processing_invoices->request == 2){
                        $req_type = 'Project';
                    }else{
                        $req_type = 'Travel';
                    }
                    $invoice_id .= $req_type;
                    return $invoice_id . '';
                })
                ->addColumn('ticketfrom', function ($get_processing_invoices) {
                    $empname = DB::table('users')->where('id', $get_processing_invoices->requestor_id)->first();
                    $invoice_id = '';
                    if (isset($empname->name)) {
                        $invoice_id .= $empname->name;
                    }
                    return $invoice_id . '';
                })
                ->addColumn('billqty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('requirement', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $uploaded_at = $get_processing_invoices->requirement;
                    return $uploaded_at . '';
                })
                ->addColumn('budgetvalue', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->budget_value) ? $get_processing_invoices->budget_value : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->qty) ? $get_processing_invoices->qty : "NA";
                    return $invoice_id . '';
                })

                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if (($get_pending_invoices->status == 1) && ($get_pending_invoices->rejected_by != null)) {
                        if ($get_pending_invoices->rejected_by != null) {
                            $empname = DB::table('users')->where('id', $get_pending_invoices->rejected_by)->first();
                            $reason = "Reason :" . $get_pending_invoices->rejected_reason;

                            $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                        }
                    } elseif (($get_pending_invoices->assigned_to == Auth::id()) && ($get_pending_invoices->rejected_by != null)) {
                        if ($get_pending_invoices->rejected_by != null) {
                            $empname = DB::table('users')->where('id', $get_pending_invoices->rejected_by)->first();
                            $reason = "Reason :" . $get_pending_invoices->rejected_reason;

                            $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                        }
                    } else {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    }
                    return $status . '';
                })

                ->addColumn('action', function ($get_processing_invoices) {

                    if ($get_processing_invoices->rejected_by == Auth::id()) {
                        $editoption = '';
                    } else {
                        $editoption = '<a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>';
                    }
                    $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';

                    if ($get_processing_invoices->attachment != null) {
                        $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $get_processing_invoices->attachment . '\',\'' . $get_processing_invoices->req_id . '\');"></a>';
                    } else {
                        $view = '';
                    }
                    $action = '';
                    $action .= '<center>' . $view . $editoption . $activity . '</center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("ticketfrom", "ticket_id", "request", "billqty", "vendorquote", "requirement", "budgetvalue", "qty", "status", 'action'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function edit_reqform(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id)->first();

        $asssigneduser = DB::table('users')->find($get_pending_invoices->created_by);
        $departmentuser = DB::table('users')->find($get_pending_invoices->department);
        $dept = DB::table('department')->where('id', $departmentuser->department)->first();

        $currenturl = preg_replace('#index\.php\/?#', '', url()->current());
        $currenturl = preg_replace('#/edit_reqform#', '', $currenturl);

        if($get_pending_invoices->request == 1){
            $reqtype = 'Recurring';
        }
        elseif($get_pending_invoices->request == 2){
            $reqtype = 'Project';
        }
        else{
            $reqtype = 'Travel';
        }

        $data = [
            "id" => $get_pending_invoices->id,
            "req_id" => $get_pending_invoices->req_id,
            "request" => $reqtype,
            "bill_qty" => $get_pending_invoices->bill_qty,
            "vendorquote" => $get_pending_invoices->vendorquote,
            "requirement" => $get_pending_invoices->requirement,
            "budget_value" => $get_pending_invoices->budget_value,
            "qty" => $get_pending_invoices->qty,
            "attachment" => $get_pending_invoices->attachment,
            "status" => $get_pending_invoices->status,
            "created_by" => $get_pending_invoices->created_by,
            "assigned_to" => $asssigneduser ? $asssigneduser->name : 'NA',
            "supervisor_id" => $get_pending_invoices->supervisor_id,
            "dh_id" => $get_pending_invoices->dh_id,
            "bh_id" => $get_pending_invoices->bh_id,
            "created_at" => $get_pending_invoices->created_at,
            "updated_at" => $get_pending_invoices->updated_at,
            "purchasebm_id" => $get_pending_invoices->purchasebm_id,
            "requestor_id" => $get_pending_invoices->requestor_id,
            "quote_type" => $get_pending_invoices->quote_type,
            'quote1' => json_decode($get_pending_invoices->quote1, true),
            'quote2' => json_decode($get_pending_invoices->quote2, true),
            'quote3' => json_decode($get_pending_invoices->quote3, true),
            'nonquote' => json_decode($get_pending_invoices->nonquote, true),
            'selected_quote' => json_decode($get_pending_invoices->selected_quote, true),
            'final_quote' => $get_pending_invoices->final_quote,
            'po_date' => $get_pending_invoices->po_date,
            'po_number' => $get_pending_invoices->po_number,
            'vendor_code' => $get_pending_invoices->vendor_code,
            'vendor_name' => $get_pending_invoices->vendor_name,
            'travel_remark' => $get_pending_invoices->travel_remark,
            'department' => $dept->name,
            'rejected_by' => $get_pending_invoices->rejected_by,
            'vendor_amount' => $get_pending_invoices->vendor_amount,
            'rejected_byscanner' => $get_pending_invoices->rejected_byscanner,
            'vendor_gst' => $get_pending_invoices->vendor_gst,
            'request_from' => DB::table('users')->find($get_pending_invoices->requestor_id)->name,
            'poattachement' => $currenturl . '/' . $get_pending_invoices->pofile,
            'cab_req'=>json_decode($get_pending_invoices->cab_req,true),
            'flight_req'=>json_decode($get_pending_invoices->flight_req,true),
            'train_req'=>json_decode($get_pending_invoices->train_req,true),
            'hotel_req'=>json_decode($get_pending_invoices->hotel_req,true),
            'req_emp_id'=>json_decode($get_pending_invoices->req_emp_id,true),
        ];

        // dd($data);

        return response()->json($data);
    }

    public function edit_reqquote(Request $req)
    {
        $q1file = $req->file('editfile');
        $q1new_name = rand() . '.' . $q1file->getClientOriginalExtension();
        if (!file_exists('quotation/')) {
            mkdir('quotation/', 0777, true);
        }
        $output_dir = 'quotation/';
        $image_path = 'quotation/';
        $output_pathq1 = $image_path . $q1new_name;
        $q1file->move(public_path('quotation'), $q1new_name);
        $quotation = [
            'quantity' => $req->editquantity,
            'brand' => $req->editbrand,
            'value' => $req->editvalue,
            'file' => $output_pathq1,
            'perprice' => $req->editvalue / $req->editquantity
        ];
        DB::table('requestor_tickets')->where('id', $req->reqticketid)->update([$req->quotenumber => json_encode($quotation)]);

        $get_pending_invoices = Requestor::where('id', $req->reqticketid)->first();

        $asssigneduser = DB::table('users')->find($get_pending_invoices->created_by);
        $departmentuser = DB::table('users')->find($get_pending_invoices->department);
        $data = [
            "id" => $get_pending_invoices->id,
            "req_id" => $get_pending_invoices->req_id,
            "request" => $get_pending_invoices->request == 1 ? "Recurring" : "Project",
            "bill_qty" => $get_pending_invoices->bill_qty,
            "vendorquote" => $get_pending_invoices->vendorquote,
            "requirement" => $get_pending_invoices->requirement,
            "budget_value" => $get_pending_invoices->budget_value,
            "qty" => $get_pending_invoices->qty,
            "attachment" => $get_pending_invoices->attachment,
            "status" => $get_pending_invoices->status,
            "created_by" => $get_pending_invoices->created_by,
            "assigned_to" => $asssigneduser ? $asssigneduser->name : 'NA',
            "supervisor_id" => $get_pending_invoices->supervisor_id,
            "dh_id" => $get_pending_invoices->dh_id,
            "bh_id" => $get_pending_invoices->bh_id,
            "created_at" => $get_pending_invoices->created_at,
            "updated_at" => $get_pending_invoices->updated_at,
            "purchasebm_id" => $get_pending_invoices->purchasebm_id,
            "requestor_id" => $get_pending_invoices->requestor_id,
            'quote1' => json_decode($get_pending_invoices->quote1, true),
            'quote2' => json_decode($get_pending_invoices->quote2, true),
            'quote3' => json_decode($get_pending_invoices->quote3, true),
            'nonquote' => json_decode($get_pending_invoices->nonquote, true),
            'selected_quote' => json_decode($get_pending_invoices->selected_quote, true),
            'final_quote' => $get_pending_invoices->final_quote,
            'po_date' => $get_pending_invoices->po_date,
            'po_number' => $get_pending_invoices->po_number,
            'vendor_code' => $get_pending_invoices->vendor_code,
            'vendor_name' => $get_pending_invoices->vendor_name,
            'department' => $departmentuser ? $departmentuser->name . '   <' . $departmentuser->email . '>' : 'NA',
            'rejected_by' => $get_pending_invoices->rejected_by,
            'vendor_amount' => $get_pending_invoices->vendor_amount,
            'rejected_byscanner' => $get_pending_invoices->rejected_byscanner,
        ];
        return response()->json($data);
    }


    public function findDivisonHead($ticketid)
    {
        $requestorid = Requestor::where('id', $ticketid)->first()->requestor_id;
        $dhid = DB::table('users')->find($requestorid);
        return $dhid;
    }
    public function supervisor_approve(Request $req)
    {

        $dhid = $this->findDivisonHead($req->ticket_id);
        if ($dhid->dh_id != null) {
            $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['created_by' => Auth::id(), 'dh_id' => $dhid->dh_id, 'status' => 2, 'assigned_to' => $dhid->dh_id]);
            $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
            // dd( $get[0]['']);
            $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update(['dh_id' => $dhid->dh_id,'status' => 3,'sup_to_dh_date'=>Carbon::now()->format('Y-m-d H:i:s'),'assigned_to' => $dhid->dh_id]);
            $user = User::find(Auth::id());
            $assgineduser = User::find($dhid->dh_id);
            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW Supervisor request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
            $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
            $email = $assgineduser->email;
            $subject = "Supervisor Ticket Assigned";


            Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });
            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'Supervisor',
                'activity' => 'Supervisor Approve Ticket to Divison Head',
                'ticket_status' => 1,
                'remark' => $req->feedback

            );
            DB::table('feedbacks')->insert(['feedback_type' => 1, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);
            DB::table('invoice_activities')->insert($reqdata);
            return response()->json(1);
        } else {
            return response()->json(0);
        }
    }

    public function bh_process_table(Request $req)
    {
        try {

            $get_pending_invoices = Requestor::where('assigned_to', Auth::id())->where('status', '!=', 0)->where('bh_id', 44)->get();
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->req_id ? $get_processing_invoices->req_id : 'Not Available');
                    return $ticket_id . '';
                })
                ->addColumn('request', function ($get_processing_invoices) {

                    $invoice_id = '';
                    // $invoice_id .= $get_processing_invoices->request == 1 ? 'Recurring' : 'Project';

                    if($get_processing_invoices->request == 1 ){
                        $req_type = 'Recurring';
                    }elseif($get_processing_invoices->request == 2){
                        $req_type = 'Project';
                    }else{
                        $req_type = 'Travel';
                    }
                    $invoice_id .= $req_type;

                    return $invoice_id . '';
                })
                ->addColumn('billqty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('requirement', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $uploaded_at = $get_processing_invoices->requirement;
                    return $uploaded_at . '';
                })
                ->addColumn('budgetvalue', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->budget_value) ? $get_processing_invoices->budget_value : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->qty) ? $get_processing_invoices->qty : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status == 1) {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    } else {
                        if ($get_pending_invoices->rejected_by != null) {
                            $empname = DB::table('users')->where('id', $get_pending_invoices->rejected_by)->first();
                            $reason = "Reason :" . $get_pending_invoices->rejected_reason;

                            $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                        } else {

                            $empname = DB::table('users')->where('id', $get_pending_invoices->bh_id)->first();
                            if (($get_pending_invoices->rejected_reason != null) && ($get_pending_invoices->rejected_by != null)) {
                                $reason = "Reason :" . $get_pending_invoices->rejected_reason;

                                $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                            } else {
                                $status .= '<span class="badge badge-soft-success font-size-12">Processing</span>';
                            }
                        }
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';
                    if ($get_processing_invoices->attachment != null) {
                        $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $get_processing_invoices->attachment . '\',\'' . $get_processing_invoices->req_id . '\');"></a>';
                    } else {
                        $view = '';
                    }

                    $action .= '<center>' . $view . '
                    <a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>
                            ' . $activity . ' </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("ticket_id", "request", "billqty", "vendorquote", "requirement", "budgetvalue", "qty", "status", 'action'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function overallajax(Request $req)
    {
        try {

            $get_pending_requestors = Requestor::where('assigned_to', Auth::id())->where('status', '!=', 0)->get();
            // select('ticket_id','invoice_id','invoice_no','priority','assigned_to as invoice_assigned_to','bm_id as invoice_bm_id','ba_id as invoice_ba_id','role_assigned as invoice_role_assigned','status as invoice_status','id as invoice_primery_id','document_name as invoice_document_name','document_path as invoice_document_path')

            $get_pending_invoices = Invoice::where('assigned_to', Auth::id())->where('status', '!=', 0)->get();
            $get_pending_overall =  $get_pending_requestors->merge($get_pending_invoices);
            // dd($get_pending_overall);

            return Datatables::of($get_pending_overall)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if($get_processing_invoices->req_id && $get_processing_invoices->request == 1 || $get_processing_invoices->request == 2 || $get_processing_invoices->request == 3 )
                    {
                        $ticket_id .= ($get_processing_invoices->req_id ? $get_processing_invoices->req_id : 'Not Available');
                    }
                    else
                    {
                        if ($get_processing_invoices->priority == 1) {
                            $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b><br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_processing_invoices->invoice_no . '</span>';
                        } else {
                            $ticket_id .= ucfirst($get_processing_invoices->ticket_id) . '<br><div class="badge badge-soft-info font-size-12">INV NO:' . $get_processing_invoices->invoice_no . '</div>';
                        }
                    }
                    return $ticket_id . '';
                })

                ->addColumn('request', function ($get_processing_invoices) {

                    $invoice_id = '';
                    if($get_processing_invoices->req_id && $get_processing_invoices->request == 1 || $get_processing_invoices->request == 2 || $get_processing_invoices->request == 3 )
                    {
                        if($get_processing_invoices->request == 1)
                        {
                            $invoice_id .= 'Recurring';

                        }else if($get_processing_invoices->request == 2)
                        {
                            $invoice_id .= 'Project';

                        }else if($get_processing_invoices->request == 3)
                        {
                            $invoice_id .= 'Travel Request';
                        }
                    }
                    else
                    {
                        $invoice_id .= '';
                    }
                    return $invoice_id . '';
                })
                ->addColumn('billqty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('requirement', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    if($get_processing_invoices->request == 3)
                        {
                            $uploaded_at = $get_processing_invoices->travel_remark;

                        }else
                        {
                            $uploaded_at = $get_processing_invoices->requirement;

                        }
                    return $uploaded_at . '';
                })
                ->addColumn('budgetvalue', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->budget_value) ? $get_processing_invoices->budget_value : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->qty) ? $get_processing_invoices->qty : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status == 1) {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    } else {
                        if ($get_pending_invoices->rejected_by != null) {
                            $empname = DB::table('users')->where('id', $get_pending_invoices->rejected_by)->first();
                            $reason = "Reason :" . $get_pending_invoices->rejected_reason;

                            $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                        } else {

                            $empname = DB::table('users')->where('id', $get_pending_invoices->bh_id)->first();
                            if (($get_pending_invoices->rejected_reason != null) && ($get_pending_invoices->rejected_by != null)) {
                                $reason = "Reason :" . $get_pending_invoices->rejected_reason;

                                $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                            } else {
                                $status .= '<span class="badge badge-soft-success font-size-12">Processing</span>';
                            }
                        }
                    }
                    return $status . '';
                })
                ->addColumn('processedby', function ($get_processing_invoices) {
                    $processedby = '';

                if($get_processing_invoices->bh_id == Auth::id() && $get_processing_invoices->assigned_to == Auth::id() )
                {
                        $processedby .= '<span class="badge badge-soft-success font-size-12">bussiness head </span><br>';
                }
                else if($get_processing_invoices->dh_id == Auth::id() && $get_processing_invoices->dh_id == $get_processing_invoices->assigned_to)
                {
                        $processedby .= '<span class="badge badge-soft-success font-size-12">Division head </span><br>';
                }
               else if($get_processing_invoices->dh_id != null && $get_processing_invoices->purchasebm_id == $get_processing_invoices->assigned_to &&  $get_processing_invoices->assigned_to == Auth::id())
                {
                        $processedby .= '<span class="badge badge-soft-success font-size-12">Purchase BM </span><br>';
                 }
                else if($get_processing_invoices->requestor_id != null  && $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->assigned_to == $get_processing_invoices->supervisor_id   )
                {
                    $processedby .= '<span class="badge badge-soft-success font-size-12"> Supervisor </span><br>';
                 }
                else if($get_processing_invoices->assigned_to == Auth::id()  && $get_processing_invoices->bm_id != null && $get_processing_invoices->role_assigned == 4)
                {
                    $processedby .= '<span class="badge badge-soft-success font-size-12"> Bussiness Approver  </span><br>';
                }
                 else if($get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->poqc_id == Auth::id() )
                {
                    $processedby .= '<span class="badge badge-soft-success font-size-12"> POQC </span><br>';
                }
                else if($get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->role_assigned ==  3 || $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->role_assigned == null
                || $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->ticket_id != null  && $get_processing_invoices->bh_id != null ||
                 $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->revert_status == 1 && $get_processing_invoices->reverted_by == 44  || $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->flow_status == 12  )
                {
                    $processedby .= '<span class="badge-soft-success font-size-12">  Bussiness Maker  </span><br>';
                 }
                else if($get_processing_invoices->assigned_to == 44  && $get_processing_invoices->ba_id != null && $get_processing_invoices->ticket_id != null  && $get_processing_invoices->bh_id == null)
                {
                    $processedby .= '<span class="badge badge-soft-success font-size-12">  Bussiness Head  </span><br>';
                }
                else
                {
                        $processedby .= '<center>   </center>';
                }


                    return $processedby . '';
                 })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                   if($get_processing_invoices->bh_id == Auth::id() && $get_processing_invoices->assigned_to == Auth::id() ){
                            $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity_new(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';
                            if ($get_processing_invoices->attachment != null) {
                                $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_approval(\'' . $get_processing_invoices->attachment . '\',\'' . $get_processing_invoices->req_id . '\');"></a>';
                            } else {
                                $view = '';
                            }
                            $action .= '<center>' . $view . '
                            <a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_requestor_bh(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>
                                    ' . $activity . ' </center>';
                    }
                    else if($get_processing_invoices->dh_id == Auth::id() && $get_processing_invoices->dh_id == $get_processing_invoices->assigned_to)
                   {
                            $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity_new(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';

                            if ($get_processing_invoices->attachment != null) {
                                $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_common(\'' . $get_processing_invoices->attachment . '\');"></a>';
                            } else {
                                $view = '';
                            }

                            $action .= '<center>' . $view . '
                            <a style="cursor: pointer; padding: 5px;color: orange;"  onClick="edit_invoice_divisionhead(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>
                            ' . $activity . '</center>';
                    }
                   else if($get_processing_invoices->dh_id != null && $get_processing_invoices->purchasebm_id == $get_processing_invoices->assigned_to &&  $get_processing_invoices->assigned_to == Auth::id())
                   {
                            $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity_new(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';
                            if ($get_processing_invoices->attachment != null) {
                                $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_common(\'' . $get_processing_invoices->attachment . '\');"></a>';
                            } else {
                                $view = '';
                            }
                            if ($get_processing_invoices->selected_quote == null) {
                                $action .= '<center> <a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice_pbm(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>' . $view . $activity . '
                                </center>';
                            } elseif ($get_processing_invoices->selected_quote != null) {
                                $action .= '<center>' . $view . '<a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice_pbm(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>' . $activity . '
                                </center>';
                            }
                     }
                    else if($get_processing_invoices->requestor_id != null  && $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->assigned_to == $get_processing_invoices->supervisor_id   )
                    {
                            if ($get_processing_invoices->rejected_by == Auth::id()) {
                                $editoption = '';
                            } else {
                                $editoption = '<a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice_supervisor(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>';
                            }
                            $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity_new(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';

                            if ($get_processing_invoices->attachment != null) {
                                $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_approval(\'' . $get_processing_invoices->attachment . '\',\'' . $get_processing_invoices->req_id . '\');"></a>';
                            } else {
                                $view = '';
                            }
                            $action = '';
                            $action .= '<center>' . $view . $editoption . $activity . '</center>';
                     }
                    else if($get_processing_invoices->assigned_to == Auth::id()  && $get_processing_invoices->bm_id != null && $get_processing_invoices->role_assigned == 4)
                    {
                        $path = $get_processing_invoices->document_path . $get_processing_invoices->document_name;
                        $path1 = str_replace("/", "'\'", $path);
                        $addother = DB::table('other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                        $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                        $other = array_merge($addother->toArray(), $bmother->toArray());
                        if (isset($other['0'])) {
                            $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_processing_invoices->id . ');">+</a>';
                        } else {
                            $othr = "";
                        }
                        $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_approval(\'' . $path . '\', \'' . $get_processing_invoices->ticket_id . '\');"></a>
                        <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice_ba_pendings(' . $get_processing_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity_invoices(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>
                        </center>';
                     }
                     else if($get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->poqc_id == Auth::id() )
                    {
                        $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity_new(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';

                        if ($get_processing_invoices->attachment != null) {
                            $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_approval(\'' . $get_processing_invoices->attachment . '\',\'' . $get_processing_invoices->req_id . '\');"></a>';
                        } else {
                            $view = '';
                        }

                        $action .= '<center>' . $view . '
                        <a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice_poqc(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>
                           ' . $activity . '         </center>';
                     }
                    else if($get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->role_assigned ==  3 || $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->role_assigned == null
                    || $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->ticket_id != null  && $get_processing_invoices->bh_id != null ||
                     $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->revert_status == 1 && $get_processing_invoices->reverted_by == 44  || $get_processing_invoices->assigned_to == Auth::id() && $get_processing_invoices->flow_status == 12  )
                    {
                        if ($get_processing_invoices->bm_checklists_status == 1) {
                            $edit_color = "green";
                        } else {
                            $edit_color = "red";
                        }
                        if ($get_processing_invoices->status >= 2) {
                            $checklist = '<a style="cursor: pointer; padding: 5px;color:' . $edit_color . ';" title="checklist" onClick="edit_checkbox_bmpending(' . $get_processing_invoices->id . ');" class="fa fa-list"></a>';
                        } else {
                            $checklist = '';
                        }
                        $action = '';
                        $path = $get_processing_invoices->document_path . $get_processing_invoices->document_name;
                        $path1 = str_replace("/", "'\'", $path);
                        $addother = DB::table('other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                        $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                        $other = array_merge($addother->toArray(), $bmother->toArray());
                        if (isset($other['0'])) {
                            $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_processing_invoices->id . ');">+</a>';
                        } else {
                            $othr = "";
                        }
                        $action .= '<center style="text-align:left">' . $checklist . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_approval(\'' . $path . '\',\'' . $get_processing_invoices->ticket_id . '\');"></a>

                        <a style="cursor: pointer;  padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice_bm_pending(' . $get_processing_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity_invoices(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>

                                       </center>';
                     }
                    else if($get_processing_invoices->assigned_to == 44  && $get_processing_invoices->ba_id != null && $get_processing_invoices->ticket_id != null  && $get_processing_invoices->bh_id == null)
                    {
                        $path = $get_processing_invoices->document_path . $get_processing_invoices->document_name;
                        $path1 = str_replace("/", "'\'", $path);
                        $addother = DB::table('other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                        $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_processing_invoices->id)->get();
                        $other = array_merge($addother->toArray(), $bmother->toArray());
                        if (isset($other['0'])) {
                            $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_processing_invoices->id . ');">+</a>';
                        } else {
                            $othr = "";
                        }
                        $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice_approval(\'' . $path . '\', \'' . $get_processing_invoices->ticket_id . '\');"></a>
                        <a style="cursor: pointer; padding: 5px; color: orange;"  title="Assign invoice"onClick="edit_invoice_bh(' . $get_processing_invoices->id . ');" class="fa fa-edit edit"></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity_invoices(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>
                        </center>';
                    }
                    else
                    {
                            $activity = ' ';
                            $action .= '';
                            $action .= '<center>   </center>';
                    }
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })

                ->rawColumns(array("ticket_id", "ticket_id1", "request", "billqty", "vendorquote", "requirement", "budgetvalue", "qty", "status","processedby", 'action'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function dh_processtable(Request $req)
    {

        try {


            $get_pending_invoices = Requestor::where('assigned_to', Auth::id())->where('dh_id', Auth::id())->where('status', '!=', 0)->get();

            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->req_id ? $get_processing_invoices->req_id : 'Not Available');
                    return $ticket_id . '';
                })
                ->addColumn('request', function ($get_processing_invoices) {

                    $invoice_id = '';
                    if($get_processing_invoices->request == 1){
                        $req_type = "Recurring";
                    }elseif($get_processing_invoices->request == 2){
                        $req_type = "Project";
                    }else{
                        $req_type = "Travel";
                    }
                    $invoice_id .= $req_type;
                    return $invoice_id . '';
                })

                ->addColumn('ticketfrom', function ($get_processing_invoices) {
                    $empname = DB::table('users')->where('id', $get_processing_invoices->requestor_id)->first();
                    $invoice_id = '';
                    $invoice_id .= $empname->name;
                    return $invoice_id . '';
                })

                ->addColumn('billqty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('requirement', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $uploaded_at = $get_processing_invoices->requirement;
                    return $uploaded_at . '';
                })
                ->addColumn('budgetvalue', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->budget_value) ? $get_processing_invoices->budget_value : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->qty) ? $get_processing_invoices->qty : "NA";
                    return $invoice_id . '';
                })

                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status == 1) {
                        $status .= '<span class="badge badge-soft-success font-size-12">Processing</span>';
                    } elseif ($get_pending_invoices->status >= 2) {
                        if ($get_pending_invoices->rejected_by != null) {
                            $empname = DB::table('users')->where('id', $get_pending_invoices->rejected_by)->first();
                            $reason = "Reason :" . $get_pending_invoices->rejected_reason;
                            $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                        } else {
                            $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                        }
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->ticket_id . '\')"></a>';

                    if ($get_processing_invoices->attachment != null) {
                        $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $get_processing_invoices->attachment . '\');"></a>';
                    } else {
                        $view = '';
                    }

                    $action .= '<center>' . $view . '
                    <a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>
                    ' . $activity . '</center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("ticketfrom", "ticket_id", "request", "billqty", "vendorquote", "requirement", "budgetvalue", "qty", "status", 'action'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function dh_approve(Request $req)
    {
        //  dd($req->all());
        $quote = $req->selectedquote;
        // dd($quote);
        $selectedquote = Requestor::where('id', $req->ticket_id)->first();
        if ($quote != null) {
            // dd(1);
            $finalprice = json_decode($selectedquote[$quote], true);
            // dd($quote);
            $budgetamount = DB::table('masters')->where('master_for', 10)->first();
            if ($finalprice['value'] >= $budgetamount->checkbox_value1) {
                // dd(11);
                $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['assigned_to' => 44, 'status' => 51, 'bh_id' => 44, 'final_quote' => $quote, 'selected_quote' => ($selectedquote[$quote]), 'created_by' => Auth::id(), 'rejected_by' => null]);
                $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
                // dd( $get[0]['']);
                $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update(['status' => 51,'dh_to_bh_date'=>Carbon::now()->format('Y-m-d H:i:s') ,'assigned_to' => 44]);

                $user = User::find(Auth::id());
                $assgineduser = User::find(44);

                $data['user_name'] = ucfirst($user->name);
                // $data['subject'] = 'Ticket Assign';

                $data['assigned_by'] = $assgineduser->name;
                $data['subject'] = 'i-VIEW Requestor request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
                $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
                $email = $assgineduser->email;
                $subject = "Requestor Ticket Assigned";


                Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
                    //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                    $message->subject($data['subject']);
                    $message->to($email);
                });
                $reqdata = array(
                    'req_id' => $req->ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'Divison-Head',
                    'activity' => 'Divison-Head Approve Ticket to Business Head',
                    'ticket_status' => 1,
                    'remark' => $req->feedback,


                );
                DB::table('feedbacks')->insert(['feedback_type' => 1, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);
                DB::table('invoice_activities')->insert($reqdata);
                return response()->json($get_pending_invoices);
            } else {
                // dd(12);
                if (($quote != null) && ($req->po_date == null)) {
                    // dd(121);
                    $update_array = ['assigned_to' => $selectedquote->department, 'status' => 5, 'bh_id' => null, 'purchasebm1_id' => $selectedquote->department, 'final_quote' => $quote, 'selected_quote' => ($selectedquote[$quote]), 'created_by' => Auth::id(), 'rejected_by' => null, 'rejected_reason' => null];
                    $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update($update_array);
                    $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
                    // dd( $get[0]['']);
                    $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update([ 'status' => 5, 'assigned_to' => $selectedquote->department,'dh_to_pbm_return_date'=>Carbon::now()->format('Y-m-d H:i:s')]);
                //    dd()
                } elseif (($quote != null) && ($req->po_date != null)) {
                    // dd(122);
                    $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['status' => 6, 'assigned_to' => 69, 'created_by' => Auth::id(), 'po_date' => $req->po_date, 'po_number' => $req->po_number, 'vendor_code' => $req->vendor_code, 'vendor_name' => $req->vendor_name, 'vendor_gst' => $req->vendor_gst, 'poqc_id' => 69, 'vendor_amount' => $req->vendor_poamount, 'rejected_byscanner' => 0, 'rejected_by' => null, 'pofile' => $output_pathpo, 'nonquote' => json_encode($nonquote), 'vendor_gst' => $req->gst_applicable, 'rejected_by' => null, 'rejected_reason' => null]);
                }

                // dd(1);
                $user = User::find(Auth::id());
                $assgineduser = User::find($selectedquote->department);

                $data['user_name'] = ucfirst($user->name);
                // $data['subject'] = 'Ticket Assign';
                $data['assigned_by'] = $assgineduser->name;
                $data['subject'] = 'i-VIEW Division Head request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
                $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
                $email = $assgineduser->email;
                $subject = "Division Head Ticket Assigned";


                Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
                    //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                    $message->subject($data['subject']);
                    $message->to($email);
                });

                $reqdata = array(
                    'req_id' => $req->ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'Divison-Head',
                    'activity' => 'Divison-Head Approve Ticket to PBM',
                    'ticket_status' => 1,
                    'remark' => $req->feedback,

                );
                DB::table('invoice_activities')->insert($reqdata);
                DB::table('feedbacks')->insert(['feedback_type' => 1, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);
                return response()->json($get_pending_invoices);
            }
        } else {
            // dd(2);
            $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['purchasebm_id' => $selectedquote->department,  'status' => 3, 'assigned_to' => $selectedquote->department, 'created_by' => Auth::id(), 'rejected_by' => null]);
            $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
            $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update([ 'purchasebm_id'=> $selectedquote->department,'status' => 3,'dh_to_pbm_date'=>Carbon::now()->format('Y-m-d H:i:s') , 'assigned_to' => $selectedquote->department]);


            $user = User::find(Auth::id());
            $assgineduser = User::find($selectedquote->department);

            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW Division Head request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
            $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
            $email = $assgineduser->email;
            $subject = "Division Head Ticket Assigned";


            Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });

            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'Divison-Head',
                'activity' => 'Divison-Head Approve Ticket to PBM',
                'ticket_status' => 1,
                'remark' => $req->feedback,


            );
            DB::table('feedbacks')->insert(['feedback_type' => 1, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);
            DB::table('invoice_activities')->insert($reqdata);
            return response()->json($get_pending_invoices);
        }
    }

    public function purchasebmrocess_table(Request $req)
    {
        try {

            $get_pending_invoices = Requestor::where('assigned_to', Auth::id())->where('status', '!=', 0)->where('dh_id', '!=', null)->get();
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->req_id ? $get_processing_invoices->req_id : 'Not Available');
                    return $ticket_id . '';
                })
                ->addColumn('request', function ($get_processing_invoices) {

                    $invoice_id = '';
                    if($get_processing_invoices->request == 1)
                        {
                            $invoice_id .= 'Recurring';

                        }else if($get_processing_invoices->request == 2)
                        {
                            $invoice_id .= 'Project';

                        }else if($get_processing_invoices->request == 3)
                        {
                            $invoice_id .= 'Travel Request';
                        }
                    return $invoice_id . '';
                })
                ->addColumn('ticketfrom', function ($get_processing_invoices) {
                    $empname = DB::table('users')->where('id', $get_processing_invoices->requestor_id)->first();
                    $invoice_id = '';
                    $invoice_id .= $empname->name;
                    return $invoice_id . '';
                })
                ->addColumn('billqty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('requirement', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    if($get_processing_invoices->request == 3)
                    {
                        $uploaded_at = $get_processing_invoices->travel_remark;

                    }else
                    {
                        $uploaded_at = $get_processing_invoices->requirement;

                    }
                    return $uploaded_at . '';
                })
                ->addColumn('budgetvalue', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->budget_value) ? $get_processing_invoices->budget_value : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->qty) ? $get_processing_invoices->qty : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';

                    if ($get_pending_invoices->status == 3) {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    } elseif (($get_pending_invoices->status == 5) && ($get_pending_invoices->rejected_byscanner == 1)) {
                        $status .= '<span class="badge badge-soft-danger font-size-12">Scanner-Rejected</span>';
                    } else {

                        if ($get_pending_invoices->rejected_by != null) {
                            $empname = DB::table('users')->where('id', $get_pending_invoices->rejected_by)->first();
                            $reason = "Reason :" . $get_pending_invoices->rejected_reason;

                            $status .= '<span class="badge badge-soft-danger font-size-12">' . $empname->name . '-Rejected</span><br>' . $reason;
                        } else {
                            $status .= '<span class="badge badge-soft-info font-size-12">Processing</span>';
                        }
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {

                    $action = '';
                    $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';
                    if ($get_processing_invoices->attachment != null) {
                        $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $get_processing_invoices->attachment . '\');"></a>';
                    } else {
                        $view = '';
                    }

                    if ($get_processing_invoices->selected_quote == null) {

                        $action .= '<center> <a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>' . $view . $activity . '


                                    </center>';
                    } elseif ($get_processing_invoices->selected_quote != null) {

                        $action .= '<center>' . $view . '<a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>' . $activity . '

                                                </center>';
                    }

                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                    return $action . '';
                })
                ->rawColumns(array("ticket_id", "request", "billqty", "vendorquote", "requirement", "budgetvalue", "qty", "status", 'action', 'ticketfrom'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function poqc_processtable(Request $req)
    {
        try {

            $get_pending_invoices = Requestor::where('assigned_to', Auth::id())->where('status', '!=', 0)->get();
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->req_id ? $get_processing_invoices->req_id : 'Not Available');
                    return $ticket_id . '';
                })
                ->addColumn('request', function ($get_processing_invoices) {

                    $invoice_id = '';
                    // $invoice_id .= $get_processing_invoices->request == 1 ? 'Recurring' : 'Project';

                    if($get_processing_invoices->request == 1 ){
                        $invoice_id .= 'Recurring';
                    }elseif($get_processing_invoices->request == 2){
                        $invoice_id .= 'Project';
                    }else{
                        $invoice_id .= 'Travel';
                    }
                    return $invoice_id . '';
                })

                ->addColumn('billqty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('requirement', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $uploaded_at = $get_processing_invoices->requirement;
                    return $uploaded_at . '';
                })
                ->addColumn('budgetvalue', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->budget_value) ? $get_processing_invoices->budget_value : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= isset($get_processing_invoices->qty) ? $get_processing_invoices->qty : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status == 1) {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    } else {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';
                    $activity = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-retweet view pdf" title="View Activity" onClick="view_activity(\'' . $get_processing_invoices->id . '\',\'' . $get_processing_invoices->req_id . '\')"></a>';

                    if ($get_processing_invoices->attachment != null) {
                        $view = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $get_processing_invoices->attachment . '\',\'' . $get_processing_invoices->req_id . '\');"></a>';
                    } else {
                        $view = '';
                    }

                    $action .= '<center>' . $view . '
                    <a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a>
                       ' . $activity . '         </center>';
                    return $action . '';
                    // <a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                })
                ->rawColumns(array("ticket_id", "request", "billqty", "vendorquote", "requirement", "budgetvalue", "qty", "status", 'action'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function pbm_approve(Request $req)
    {
        // dd($req->all());
        if (($req->po_date == null) && ($req->nonquotefile != null)) {
            // dd(1);
            //  dd($req->all());

            // $pofile = $req->file('pofile');
            $nonquotefile = $req->file('nonquotefile');
            // $ponew_name = rand() . '.' . $pofile->getClientOriginalExtension();
            if (isset($nonquotefile)) {
                $nonquotenew_name = rand() . '.' . $nonquotefile->getClientOriginalExtension();
                $nonquoteimage_path = 'nonquotefolder/';
                $output_pathnonquote = $nonquoteimage_path . $nonquotenew_name;
                $nonquotefile->move(public_path('nonquotefolder'), $nonquotenew_name);
                $nonquote = [
                    'quantity' => $req->nonquotequantity,
                    'brand' => $req->nonquotebrand,
                    'value' => $req->nonquotevalue,
                    'file' => $output_pathnonquote,
                    'perprice' => ''
                ];
            } else {
                $nonquote = null;
            }





            // $image_path = 'pbmpofolder/';
            // $output_pathpo = $image_path . $ponew_name;
            // $pofile->move(public_path('pbmpofolder'), $ponew_name);

            // dd($nonquote);


            $dhid = $this->findDivisonHead($req->ticket_id);
            if ($dhid->dh_id != null) {
                // dd($dhid->dh_id);
                $get_pending_invoices = Requestor::where('id', $req->ticket_id)
                    ->update(['status' => 4, 'assigned_to' => $dhid->dh_id,  'dh1_id' => $dhid->dh_id, 'rejected_byscanner' => null, 'nonquote' => json_encode($nonquote), 'rejected_by' => null, 'quote_type' => $req->quotetype]);

                    $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
                    // dd( $get[0]['']);
                    $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update(['status' => 4,'assigned_to' => $dhid->dh_id,'pbm_to_dh_date'=>Carbon::now()->format('Y-m-d H:i:s')]);

                $user = User::find(Auth::id());
                $assgineduser = User::find($dhid->dh_id);

                $data['user_name'] = ucfirst($user->name);
                // $data['subject'] = 'Ticket Assign';
                $data['assigned_by'] = $assgineduser->name;
                $data['subject'] = 'i-VIEW PBM request for' . Requestor::find($req->ticket_id)->req_id . ' ';
                $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
                $email = $assgineduser->email;
                $subject = "PBM Ticket Assigned";

                $reqdata = array(
                    'req_id' => $req->ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'PBM',
                    'activity' => 'PBM Approve Ticket to Division-Head',
                    'ticket_status' => 1,
                    'remark' => $req->feedback,
                );
                DB::table('invoice_activities')->insert($reqdata);

                Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
                    //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                    $message->subject($data['subject']);
                    $message->to($email);
                });
            } else {
                return response()->json(0);
            }
        } elseif (($req->po_date != null)) {
            // dd(2);
            $pofile = $req->file('pofile');
            $ponew_name = rand() . '.' . $pofile->getClientOriginalExtension();
            $image_path = 'pbmpofolder/';
            $output_pathpo = $image_path . $ponew_name;
            $pofile->move(public_path('pbmpofolder'), $ponew_name);


            $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['status' => 6, 'assigned_to' => 69, 'created_by' => Auth::id(), 'po_date' => $req->po_date, 'po_number' => $req->po_number, 'vendor_code' => $req->vendor_code, 'vendor_name' => $req->vendor_name, 'vendor_gst' => $req->vendor_gst, 'poqc_id' => 69, 'vendor_amount' => $req->vendor_poamount, 'rejected_byscanner' => 0, 'rejected_by' => null, 'pofile' => $output_pathpo,  'vendor_gst' => $req->gst_applicable]);
            $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
            // dd( $get[0]['']);
            $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update(['status' => 6,'assigned_to' => 69,'pbm_to_poqu_date'=>Carbon::now()->format('Y-m-d H:i:s')]);

            $user = User::find(Auth::id());
            $assgineduser = User::find(69);
            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW PBM request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
            $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
            $email = 'internalaudit@hepl.com';
            // $email = $assgineduser->email;
            $subject = "PBM Ticket Assigned to POQC";


            Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });
            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'PBM',
                'activity' => 'PBM Approve Ticket to PO-QC',
                'ticket_status' => 1,
                'remark' => $req->feedback,
            );
            DB::table('invoice_activities')->insert($reqdata);
            // DB::table('feedbacks')->insert(['feedback_type' => 1, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);


        } else if (($req->po_date == null) && ($req->file('q1file') != null)) {
            // dd(3);
            $q1file = $req->file('q1file');
            $q2file = $req->file('q2file');
            $q3file = $req->file('q3file');



            $q1new_name = rand() . '.' . $q1file->getClientOriginalExtension();
            $q2new_name = rand() . '.' . $q2file->getClientOriginalExtension();
            if ($q3file != null) {
                $q3new_name = rand() . '.' . $q3file->getClientOriginalExtension();
            }

            if (!file_exists('quotation/')) {
                mkdir('quotation/', 0777, true);
            }
            $output_dir = 'quotation/';
            $image_path = 'quotation/';
            $output_pathq1 = $image_path . $q1new_name;
            $output_pathq2 = $image_path . $q2new_name;
            if ($q3file != null) {
                $output_pathq3 = $image_path . $q3new_name;
            }


            $q1file->move(public_path('quotation'), $q1new_name);
            $q2file->move(public_path('quotation'), $q2new_name);
            if ($q3file != null) {

                $q3file->move(public_path('quotation'), $q3new_name);
            }


            $quotation1 = [
                'quantity' => $req->q1quantity,
                'brand' => $req->q1brand,
                'value' => $req->q1value,
                'file' => $output_pathq1,
                'perprice' => $req->q1value / $req->q1quantity
            ];
            $quotation2 = [
                'quantity' => $req->q2quantity,
                'brand' => $req->q2brand,
                'value' => $req->q2value,
                'file' => $output_pathq2,
                'perprice' => $req->q2value / $req->q2quantity,

            ];

            if ($q3file != null) {
                $quotation3 = [
                    'quantity' => $req->q3quantity,
                    'brand' => $req->q3brand,
                    'value' => $req->q3value,
                    'file' => $output_pathq3,
                    'perprice' => $req->q3value / $req->q3quantity

                ];
            } else {
                $quotation3 = null;
            }
            $neworderfinal = [];
            $quoteorder = array($quotation1, $quotation2, $quotation3);
            $neworder = collect($quoteorder)->sortBy('perprice')->filter()->toArray();
            array_push($neworderfinal, array_values($neworder));
            $leastprice = $neworderfinal[0];
            // dd($leastprice);

            if (count($leastprice) == 2) {
                array_push($leastprice, null);
            }
            $dhid = $this->findDivisonHead($req->ticket_id);
            if ($dhid->dh_id != null) {
                $get_pending_invoices = Requestor::where('id', $req->ticket_id)
                    ->update(['status' => 4, 'assigned_to' => $dhid->dh_id, 'quote1' => json_encode($leastprice[0]), 'quote2' => json_encode($leastprice[1]), 'quote3' => json_encode($leastprice[2]), 'created_by' => Auth::id(), 'dh1_id' => $dhid->dh_id, 'rejected_byscanner' => null, 'rejected_by' => null, 'quote_type' => $req->quotetype]);
                    $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
                    // dd( $get[0]['']);
                    $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update(['status' => 4,'assigned_to' => $dhid->dh_id,'pbm_to_dh_date'=>Carbon::now()->format('Y-m-d H:i:s')]);

                $user = User::find(Auth::id());
                $assgineduser = User::find($dhid->dh_id);

                $data['user_name'] = ucfirst($user->name);
                // $data['subject'] = 'Ticket Assign';
                $data['assigned_by'] = $assgineduser->name;
                $data['subject'] = 'i-VIEW PBM request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
                $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
                $email = $assgineduser->email;
                $subject = "PBM Ticket Assigned";

                $reqdata = array(
                    'req_id' => $req->ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'PBM',
                    'activity' => 'PBM Approve Ticket to Division-Head',
                    'ticket_status' => 1,
                    'remark' => $req->feedback,
                );
                DB::table('invoice_activities')->insert($reqdata);



                DB::table('feedbacks')->insert(['feedback_type' => 1, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);

                Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
                    //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                    $message->subject($data['subject']);
                    $message->to($email);
                });
            } else {
                return response()->json(0);
            }
        }
         else {
            // dd(4);



            $leastprice = Requestor::where('id', $req->ticket_id)->first();
            $editquote1 = json_decode($leastprice->quote1);
            $editquote2 = json_decode($leastprice->quote2);
            $editquote3 = json_decode($leastprice->quote3);
            $editquoteorder = array($editquote1, $editquote2, $editquote3);

            $editneworder = collect($editquoteorder)->sortBy('perprice')->toArray();
            $neweditorderfinal = [];
            array_push($neweditorderfinal, array_values(array_filter($editneworder)));
            $editleastprice = $neweditorderfinal[0];

            if (count($editleastprice) == 2) {
                array_push($editleastprice, null);
            }
            $dhid = $this->findDivisonHead($req->ticket_id);


                $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['status' => 4, 'assigned_to' => $dhid->dh_id, 'quote1' => json_encode($editleastprice[0]), 'quote2' => json_encode($editleastprice[1]), 'quote3' => json_encode($editleastprice[2]), 'created_by' => Auth::id(), 'dh1_id' => $dhid->dh_id, 'rejected_byscanner' => 0, 'rejected_by' => null]);




            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'PBM',
                'activity' => 'PBM Approve Ticket to Division-Head',
                'ticket_status' => 1,
                'remark' => $req->feedback,
            );
            DB::table('invoice_activities')->insert($reqdata);
        }
        return response()->json($get_pending_invoices);
    }

    public function bf_approve(Request $req)
    {
        $requestor_tickets = Requestor::where('id', $req->ticket_id)->first();
        $data = array(
            'ticket_id' => $requestor_tickets->req_id,
            'document_name' => $requestor_tickets->req_id,
            'uploaded_by' => 58,
            'flow_status' => 1,
        );
        Invoice::create($data);
        $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['status' => 6, 'assigned_to' => 58]);
        return response()->json($get_pending_invoices);
    }

    public function bf_process_table(Request $req)
    {
        try {

            $get_pending_invoices = Requestor::where('assigned_to', Auth::id())->where('status', '!=', 0)->get();
            return Datatables::of($get_pending_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->req_id ? $get_processing_invoices->req_id : 'Not Available');
                    return $ticket_id . '';
                })
                ->addColumn('request', function ($get_processing_invoices) {
                    $invoice_id = '';
                    // $invoice_id .= $get_processing_invoices->request == 1 ? 'Recurring' : 'Project';

                    if($get_processing_invoices->request == 1 ){
                        $req_type = 'Recurring';
                    }elseif($get_processing_invoices->request == 2){
                        $req_type = 'Project';
                    }else{
                        $req_type = 'Travel';
                    }
                    $invoice_id .= $req_type;

                    return $invoice_id . '';
                })

                ->addColumn('billqty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->bill_qty;
                    return $invoice_id . '';
                })
                ->addColumn('vendorquote', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendorquote;
                    return $invoice_id . '';
                })
                ->addColumn('requirement', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $uploaded_at = $get_processing_invoices->requirement;
                    return $uploaded_at . '';
                })
                ->addColumn('budgetvalue', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->budget_value;
                    return $invoice_id . '';
                })
                ->addColumn('qty', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->qty;
                    return $invoice_id . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    if ($get_pending_invoices->status == 1) {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    } else {
                        $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    }
                    return $status . '';
                })
                ->addColumn('action', function ($get_processing_invoices) {
                    $action = '';

                    $action .= '<center><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment"  onClick="view_invoice(\'' . $get_processing_invoices->attachment . '\')"></a>
                    <a style="cursor: pointer; padding: 5px;color: orange;" onClick="edit_invoice(' . $get_processing_invoices->id . ');" class="fa fa-edit edit" title="Assign invoice"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_processing_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a>
                                </center>';
                    return $action . '';
                })
                ->rawColumns(array("ticket_id", "request", "billqty", "vendorquote", "requirement", "budgetvalue", "qty", "status", 'action'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function bh_requestorapprove(Request $req)
    {


        $selectedquote = Requestor::where('id', $req->ticket_id)->first();

        $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['assigned_to' => $selectedquote->department, 'status' => 61, 'purchasebm1_id' => $selectedquote->department, 'created_by' => Auth::id(), 'rejected_by' => null]);
        // dd($get_pending_invoices);
        $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
        // dd( $get[0]['']);
        $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update(['status' => 61,'assigned_to' => $selectedquote->department,'bh_to_pbm_date'=>Carbon::now()->format('Y-m-d H:i:s')]);

        $user = User::find(Auth::id());
        $assgineduser = User::find($selectedquote->department);
        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW Divison-Head request for ' . Requestor::find($req->ticket_id)->req_id
            . ' ';
        $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
        $email = $assgineduser->email;
        $subject = "Divison-Head Ticket Assigned";

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
        $reqdata = array(
            'req_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'Divison-Head',
            'activity' => 'Divison-Head Approve Ticket to PBM',
            'ticket_status' => 1,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($reqdata);
        DB::table('feedbacks')->insert(['feedback_type' => 1, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);
        return response()->json($get_pending_invoices);
    }
    public function rejectrequest(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id);
        $req_id = $get_pending_invoices->first()->requestor_id;
        if ($req_id != null) {
            $get_pending_invoices->update(['created_by' => Auth::id(), 'assigned_to' => $req_id, 'status' => 0, 'rejected_by' => Auth::id(), 'rejected_reason' => $req->feedback, 'supervisor_id' => null, 'dh_id' => null, 'purchasebm_id' => null, 'requestor_id' => null]);

            $user = User::find(Auth::id());
            $assgineduser = User::find($req_id);

            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW request for ' . Requestor::find($req->ticket_id)->req_id
                . ' ';
            $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
            $email = $assgineduser->email;
            $subject = " Ticket Rejected ";
            Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });
            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'Supervisor',
                'activity' => 'Supervisor Reject Ticket',
                'ticket_status' => 2,
                'remark' => $req->feedback,

            );
            DB::table('invoice_activities')->insert($reqdata);


            return response()->json(1);
        } else {

            return response()->json(0);
        }
    }

    public function bhrejectrequest(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id);
        $req_id = $get_pending_invoices->first()->dh1_id;
        if ($req_id != null) {
            $get_pending_invoices->update(['created_by' => Auth::id(), 'assigned_to' => $req_id, 'status' => 5, 'rejected_by' => Auth::id(), 'rejected_reason' => $req->feedback, 'supervisor_id' => null]);

            $user = User::find(Auth::id());
            $assgineduser = User::find($req_id);

            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW request for ' . Requestor::find($req->ticket_id)->req_id
                . ' ';
            $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
            $email = $assgineduser->email;
            $subject = " Ticket Rejected ";
            Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });
            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'Business-Head',
                'activity' => 'Business-Head Reject Ticket to Divison-Head',
                'ticket_status' => 2,
                'remark' => $req->feedback,

            );
            DB::table('invoice_activities')->insert($reqdata);
            DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);

            return response()->json(1);
        } else {

            return response()->json(0);
        }
    }

    public function dh_rejectrequest(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id);
        if (($get_pending_invoices->first()->quote1 != null) && ($get_pending_invoices->first()->rejected_by == null)) {
            $this->dh1_rejectrequest($req);
        } else {
            $supervisor_id = $get_pending_invoices->first()->supervisor_id;
            $purchasebm_id = $get_pending_invoices->first()->purchasebm_id;
            if (($supervisor_id != null) && ($purchasebm_id != null)) {
                // if ((Auth::user()->supervisor == Auth::user()->dh_id)) {
                //     $assginedtouser = $req->department;
                //     $dhuser = Auth::user()->dh_id;
                //     $purchasebmuser = $req->department;
                //     $status = 3;

                //     $data2 = array('created_by' => Auth::id(), 'assigned_to' => $assginedtouser, 'supervisor_id' => $assginedtouser, 'dh_id' => $dhuser, 'purchasebm_id' => $purchasebmuser, 'status' => $status, 'attachment' => $output_path, 'requestor_id' => Auth::id(), 'rejected_by' => null,'po_date' => null, 'po_number' => null, 'vendor_code' => null, 'vendor_name' => null, 'vendor_gst' => nullt, 'vendor_amount' => null);

                //     DB::table('requestor_tickets')->where('id', $req->ticket_id)->update($data2);

                // }else{

                DB::table('requestor_tickets')->where('id', $req->ticket_id)->update([
                    'created_by' => Auth::id(),
                    'assigned_to' => $supervisor_id,
                    'status' => 3,
                    'rejected_by' => Auth::id(),
                    'rejected_reason' => $req->feedback,
                    'purchasebm_id' => null,
                    'dh1_id' => null,
                    'bh_id' => null,
                    'pofile' => null,
                    'quote1' => null,
                    'quote2' => null,
                    'quote3' => null,
                    'po_date' => null,
                    'po_number' => null,
                    'vendor_code' => null,
                    'vendor_name' => null,
                    'vendor_gst' => null,
                    'vendor_amount' => null,
                    'selected_quote' => null,
                    'nonquote' => null,
                    'final_quote' => null,
                    'quote_type' => null,

                ]);
                $user = User::find(Auth::id());
                // }

                $assgineduser = User::find($supervisor_id);

                $data['user_name'] = ucfirst($user->name);
                // $data['subject'] = 'Ticket Assign';
                $data['assigned_by'] = $assgineduser->name;
                $data['subject'] = 'i-VIEW request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
                $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
                $email = $assgineduser->email;
                $subject = " Ticket Rejected ";
                $reqdata = array(
                    'req_id' => $req->ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'Divison-Head',
                    'activity' => 'Division-Head Reject Ticket to Supervisor',
                    'ticket_status' => 2,
                    'remark' => $req->feedback,

                );
                DB::table('invoice_activities')->insert($reqdata);
                Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
                    //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                    $message->subject($data['subject']);
                    $message->to($email);
                });



                return response()->json(1);
            } elseif (($supervisor_id != null) && ($purchasebm_id == null)) {

                $data2 = array(
                    'created_by' => Auth::id(), 'assigned_to' => $supervisor_id, 'supervisor_id' => $supervisor_id,  'status' => 2, 'purchasebm_id' => null,
                    'dh1_id' => null,
                    'bh_id' => null,
                    'pofile' => null,
                    'quote1' => null,
                    'quote2' => null,
                    'quote3' => null,
                    'po_date' => null,
                    'po_number' => null,
                    'vendor_code' => null,
                    'vendor_name' => null,
                    'vendor_gst' => null,
                    'vendor_amount' => null,
                    'selected_quote' => null,
                    'nonquote' => null,
                    'quote_type' => null,
                    'final_quote' => null
                );

                DB::table('requestor_tickets')->where('id', $req->ticket_id)->update($data2);

                $user = User::find(Auth::id());
                // }

                $assgineduser = User::find($supervisor_id);

                $data['user_name'] = ucfirst($user->name);
                // $data['subject'] = 'Ticket Assign';
                $data['assigned_by'] = $assgineduser->name;
                $data['subject'] = 'i-VIEW request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
                $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
                $email = $assgineduser->email;
                $subject = " Ticket Rejected ";
                $reqdata = array(
                    'req_id' => $req->ticket_id,
                    'user_id' => Auth::id(),
                    'role' => 'Divison-Head',
                    'activity' => 'Division-Head Reject Ticket to Supervisor',
                    'ticket_status' => 2,
                    'remark' => $req->feedback,

                );
                DB::table('invoice_activities')->insert($reqdata);
                Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
                    //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                    $message->subject($data['subject']);
                    $message->to($email);
                });



                return response()->json(1);
            } else {
                return response()->json(0);
            }
        }
    }
    public function pbm_rejectrequest(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id)->first();
        if (($get_pending_invoices->quote1 != null) && ($get_pending_invoices->rejected_by != null)) {

            $this->pbm1_rejectrequest($req);
        } else {
            $this->rejectrequest($req);
            // $get_pending_invoices = Requestor::where('id', $req->ticket_id);
            // $dh_id = $get_pending_invoices->first()->dh_id;
            // $status = $get_pending_invoices->first()->status;
            // $requestor_id = $get_pending_invoices->first()->requestor_id;
            // if ($dh_id != null) {

            //     DB::table('requestor_tickets')->where('id', $req->ticket_id)->update([
            //         'created_by' => Auth::id(), 'assigned_to' => $dh_id, 'status' => 1, 'rejected_by' => Auth::id(), 'rejected_reason' => $req->feedback,
            //         'purchasebm_id' => null
            //     ]);
            //     $user = User::find(Auth::id());
            //     $assgineduser = User::find($dh_id);

            //     $data['user_name'] = ucfirst($user->name);
            //     // $data['subject'] = 'Ticket Assign';
            //     $data['assigned_by'] = $assgineduser->name;
            //     $data['subject'] = 'i-VIEW request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
            //     $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
            //     $email = $assgineduser->email;
            //     $subject = " Ticket Rejected ";
            //     Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
            //         //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            //         $message->subject($data['subject']);
            //         $message->to($email);
            //     });
            //     $reqdata = array(
            //         'req_id' => $req->ticket_id,
            //         'user_id' => Auth::id(),
            //         'role' => 'PBM',
            //         'activity' => 'PBM Reject Ticket to Division-Head',
            //         'ticket_status' => 2,
            //         'remark' => $req->feedback,

            //     );
            //     DB::table('invoice_activities')->insert($reqdata);


            //     return response()->json(1);
            // } else {
            //     return response()->json(0);
            // }
        }
    }
    public function dh1_rejectrequest(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id);
        $purchasebm_id = $get_pending_invoices->first()->purchasebm_id;
        if ($purchasebm_id != null) {
            $get_pending_invoices->update(['created_by' => Auth::id(), 'assigned_to' => $purchasebm_id, 'status' => 4, 'rejected_by' => Auth::id(), 'rejected_reason' => $req->feedback, 'dh1_id' => null]);
            $user = User::find(Auth::id());
            $assgineduser = User::find($purchasebm_id);
            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW request for ' . $req->ticket_id . ' ';
            $data['ticket_code'] = $req->ticket_id;
            $email = $assgineduser->email;
            $subject = " Ticket Rejected ";
            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'Division-Head',
                'activity' => 'Division-Head Reject Ticket to PBM',
                'ticket_status' => 2,
                'remark' => $req->feedback,

            );
            DB::table('invoice_activities')->insert($reqdata);
            Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });

            DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);

            return response()->json(1);
        } else {
            return response()->json(0);
        }
    }
    public function pbm1_rejectrequest(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id);
        $dh1_id = $get_pending_invoices->first()->dh1_id;

        // 'purchasebm1_id' => null
        if ($dh1_id != null) {
            $get_pending_invoices->update([
                'created_by' => Auth::id(), 'assigned_to' => $dh1_id, 'status' => 5, 'rejected_by' => Auth::id(), 'rejected_reason' => $req->feedback, 'purchasebm1_id' => null
            ]);
            $user = User::find(Auth::id());
            $assgineduser = User::find($dh1_id);
            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW request for ' . $req->ticket_id . ' ';
            $data['ticket_code'] = $req->ticket_id;
            $email = $assgineduser->email;
            $subject = " Ticket Rejected ";
            Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });
            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'PBM',
                'activity' => 'PBM Reject Ticket to Division-Head',
                'ticket_status' => 2,
                'remark' => $req->feedback,

            );
            DB::table('invoice_activities')->insert($reqdata);
            DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);

            return response()->json(1);
        } else {
            return response()->json(0);
        }
    }

    public function poqc_rejectrequest(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id);
        $purchasebm1_id = $get_pending_invoices->first()->purchasebm1_id != null ? $get_pending_invoices->first()->purchasebm1_id : $get_pending_invoices->first()->purchasebm_id;
        // dd($purchasebm1_id);

        if ($purchasebm1_id != null) {
            $get_pending_invoices->update(['created_by' => Auth::id(), 'assigned_to' => $purchasebm1_id, 'status' => 6, 'rejected_by' => Auth::id(), 'rejected_reason' => $req->feedback, 'channel' => $req->channel, 'poqc_verified' => 3, 'poqc_id' => null]);
            $user = User::find(Auth::id());
            $assgineduser = User::find($purchasebm1_id);
            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW request for ' . Requestor::find($req->ticket_id)->req_id . ' ';
            $data['ticket_code'] = Requestor::find($req->ticket_id)->req_id;
            $email = $assgineduser->email;
            $subject = " Ticket Rejected ";
            Mail::send('emails.ticket_reject', $data, function ($message) use ($data, $subject, $email) {
                //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
                $message->subject($data['subject']);
                $message->to($email);
            });
            $reqdata = array(
                'req_id' => $req->ticket_id,
                'user_id' => Auth::id(),
                'role' => 'POQC',
                'activity' => 'POQC Reject Ticket to PBM',
                'ticket_status' => 2,
                'remark' => $req->feedback,

            );
            DB::table('invoice_activities')->insert($reqdata);
            DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);

            return response()->json(1);
        } else {
            return response()->json(0);
        }
    }

    public function bfreject(Request $req)
    {
        $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update(['status' => 7, 'assigned_to' => 66]);
        DB::table('feedbacks')->insert(['feedback_type' => 2, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);

        return response()->json($get_pending_invoices);
    }


    public function dbupdate()
    {
        $checks = DB::table('masters')->select('master_for', 'master_value', 'mark', 'id')->whereIn('master_for', [3, 4, 8, 9])->get()->toArray();
        foreach ($checks as $check) {
            $update = DB::table('checklists')->where('checkbox_for', $check->master_for)->where('master_id', $check->id)->update(['weightage' => $check->mark, 'checkbox_label' => $check->master_value]);
        }
    }

    public function get_report_dataxlx()
    {
        try {
            $get_processing_invoices = Invoice::where('status', '!=', 0)->where('status', '!=', 1)
                ->where('deleted_at', null)->get();


            return Datatables::of($get_processing_invoices)

                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('attachement_name', function ($get_processing_invoices) {
                    $attachement_name = '';
                    $attachement_name .= $get_processing_invoices->document_orginal_name;
                    return $attachement_name . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('po_type', function ($get_processing_invoices) {
                    if ($get_processing_invoices->po_type == 1) {
                        $povalue = "PO";
                    } else {
                        $povalue = "Non-PO";
                    }
                    $invoice_id = '';
                    $invoice_id .= $povalue;
                    return $invoice_id . '';
                })

                ->addColumn('scan_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Scanner Assign Tic%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })

                ->addColumn('bm_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)
                        ->orwhere('activity', 'like', 'Business-Maker Assign Tic%')
                        ->where('activity', 'like', 'Business-Manager Assign Tic%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('bm_date_1', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)
                        ->orwhere('activity', 'like', 'Business-Maker Assign Tic%')
                        ->where('activity', 'like', 'Business-Manager Assign Tic%')->latest('id')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })

                ->addColumn('ba_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Approver Assign Tic%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('fs_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'LIKE', 'Finance-sorter Rever%')->orwhere('activity', 'LIKE', 'Finance-sorter Appr%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('fm_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'LIKE', 'Finance-Maker approved Tic%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('fc_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'LIKE', 'Finance-checker Approve Tic%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('vendor_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendor_code;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('name')->first();
                    if (isset($assigned_to->name)) {
                        return $assigned_to->name . '';
                    } else {
                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('name')->first();
                        return  $empname ? $empname->name : 'Not Available';
                    }
                })
                ->addColumn('status', function ($get_processing_invoices) {
                    $status = '';
                    if ($get_processing_invoices->status >= '2') {
                        if ($get_processing_invoices->status == '100') {
                            $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                        } elseif ($get_processing_invoices->status == '8') {
                            $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                        } else {
                            $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                            if (isset($assigned_to->role)) {
                                $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            } else {

                                $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();

                                $userrole = DB::table('masters')->where('id', $empname->role)->first();
                                $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                            }
                        }
                    } else if ($get_processing_invoices->status == '3') {
                        $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                    } else if ($get_processing_invoices->status == '5') {
                        $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                    } else if ($get_processing_invoices->status == '0') {
                        $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                    }

                    return $status . '';
                })

                ->rawColumns(array("ticket_id", "invoice_id", "invoice_name", "invoice_amount", "invoice_date", "assigned_to", "status", "action", "attachement_name", 'po_type', 'vendor_name', 'scan_date', 'bm_date', 'ba_date', 'fm_date', 'fc_date', 'bm_date_1', 'fs_date'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function get_report_dataxlx_user(Request $req)
    {
        try {
            if ($req->utrno != null) {
                $get_processing_invoices = Invoice::where('utr_no', $req->utrno)->get();
            } else {
                $get_processing_invoices = Invoice::where('status', '!=', 0)->where('status', '!=', 1)->where('deleted_at', null)->get();
            }
            return Datatables::of($get_processing_invoices)
                ->addColumn('ticket_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_processing_invoices->ticket_id) . '</b>';
                    } else {
                        $ticket_id .= ucfirst($get_processing_invoices->ticket_id);
                    }
                    return $ticket_id . '';
                })
                ->addColumn('attachement_name', function ($get_processing_invoices) {
                    $attachement_name = '';
                    $attachement_name .= $get_processing_invoices->document_orginal_name;
                    return $attachement_name . '';
                })
                ->addColumn('invoice_id', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_no;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendor_name != null ? $get_processing_invoices->vendor_name : $get_processing_invoices->vendorname;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->invoice_amount;
                    return $invoice_id . '';
                })
                ->addColumn('po_type', function ($get_processing_invoices) {
                    if ($get_processing_invoices->po_type == 1) {
                        $povalue = "Po";
                    } else {
                        $povalue = "Non-PO";
                    }
                    $invoice_id = '';
                    $invoice_id .= $povalue;
                    return $invoice_id . '';
                })
                ->addColumn('scan_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Scanner Assign Ticket%')->first();
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->created_at;
                    return $invoice_id . '';
                    $invoice_id = '';

                    $invoice_id .= '<li>' . $activities->created_at . '</li>';
                    return $invoice_id . '';
                })
                ->addColumn('scan_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Scanner Assign Ticket%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })

                ->addColumn('bm_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Maker Assign Ticket%')->first();
                    if (empty($activities)) {

                        $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Manager Assign Ticket%')->first();
                    }
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                // Business-Manager Assign Ticket
                ->addColumn('bm_date_1', function ($get_processing_invoices) {

                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Approver Assign Ticket%')->first();
                    if (!empty($ba_activities)) {
                        $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Maker Assign Ticket%')->latest()->first();
                        // dd($activities);
                        if (empty($activities)) {

                            $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Manager Assign Ticket%')->latest()->first();
                        }
                    }
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })

                ->addColumn('ba_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Approver Assign Ticket%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('fs_date', function ($get_processing_invoices) {

                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Finance-sorter Reverted%')->first();
                    if (empty($activities)) {

                        $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Finance-sorter Approved%')->first();
                    }

                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('fm_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'LIKE', 'Finance-Maker approved Ticket%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })
                ->addColumn('fc_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'LIKE', 'Finance-checker Approve Ticket%')->first();
                    $invoice_id = '';
                    $invoice_id .= $activities ? $activities->created_at : "NA";
                    return $invoice_id . '';
                })

                ->addColumn('vendor_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_processing_invoices->vendor_name;
                    return $invoice_id . '';
                })
                ->addColumn('invoice_date', function ($get_processing_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_processing_invoices->invoice_date;
                    $newDateTime = date('d-m-Y', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })

                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('name')->first();
                    if (isset($assigned_to->name)) {

                        return $assigned_to->name . '';
                    } else {

                        $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('name')->first();
                        return  $empname ? $empname->name : 'Not Available';
                    }
                })
                ->addColumn('utrno', function ($get_processing_invoices) {
                    $utrno = '';
                    $utrno .= $get_processing_invoices->utr_no;
                    return $utrno . '';
                })
                // ->addColumn('status', function ($get_processing_invoices) {
                //     $status = '';
                //     if ($get_processing_invoices->status >= '2') {
                //         if ($get_processing_invoices->status == '100') {
                //             $status .= '<span class="badge badge-success font-size-12">Closed</span>';
                //         } elseif ($get_processing_invoices->status == '8') {
                //             $status .= '<span class="badge badge-soft-success font-size-12">Completed</span>';
                //         } else {
                //             $assigned_to =  User::where('id', $get_processing_invoices->assigned_to)->get('role')->first();
                //             if ($assigned_to != null) {
                //                 if ($assigned_to->role != null) {
                //                     $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                //                 }
                //                 if (isset($userrole)) {
                //                     if ($userrole->master_value != null) {
                //                         $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                //                     }
                //                 }
                //             } else {
                //                 $empname = User::where('id', $get_processing_invoices->assigned_to_checker)->get('role')->first();
                //                 if ($empname != null) {

                //                     if ($$assigned_to->role != null) {
                //                         $userrole = DB::table('masters')->where('id', $assigned_to->role)->first();
                //                         if (isset($userrole)) {
                //                             if ($userrole->master_value != null) {
                //                                 $status .= '<span class="badge badge-soft-info font-size-12">' . $userrole->master_value . '-Processing</span>';
                //                             }
                //                         }
                //                     }
                //                 }
                //             }
                //         }
                //     } else if ($get_processing_invoices->status == '3') {
                //         $status .= '<span class="badge badge-soft-warning font-size-12">waitng for ba approval</span>';
                //     } else if ($get_processing_invoices->status == '5') {
                //         $status .= '<span class="badge badge-success font-size-12">BH Approved</span>';
                //     } else if ($get_processing_invoices->status == '0') {
                //         $status .= '<span class="badge badge-warning font-size-12">Deleted</span>';
                //     }

                //     return $status . '';
                // })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                                   </center>';
                    return $action . '';
                })
                ->rawColumns(array("ticket_id", "invoice_id", "invoice_name", "invoice_amount", "invoice_date", "assigned_to", "status", "action", "attachement_name", 'po_type', 'vendor_name', 'scan_date', 'bm_date', 'ba_date', 'fm_date', 'fc_date', 'bm_date_1', 'fs_date', 'action', 'utrno'))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }


    public function mis_replicate()
    {
        DB::table('mis_report')->truncate();

        Misreport_Formulation::query()
            ->each(function ($oldRecord) {
                $oldRecord->replicate()
                    ->setTable('mis_report')
                    ->save();
            });

        dd("replicated");
    }
    public function uploadmis()
    {

        try {
            DB::table('new_mis_report_formulation')->truncate();
            // DB::table('mis_invoices')->truncate();
            // DB::table('mis_invoice_activities')->truncate();
            // Invoice::query()
            // ->each(function ($oldRecord) {
            //     $oldRecord->replicate()
            //         ->setTable('mis_invoices')
            //         ->save();
            // });
            // Invoice_activity::query()
            // ->each(function ($oldRecord) {
            //     $oldRecord->replicate()
            //         ->setTable('mis_invoice_activities')
            //         ->save();
            // });

            $get_processing_invoices = DB::table('invoices')
                ->select(
                    'invoices.id as id',
                    'invoices.ticket_id as inv_ticket_id',
                    'invoices.assigned_to as inv_assigned_to',
                    'invoices.assigned_to_checker as inv_assigned_to_checker',
                    'invoices.invoice_no as inv_invoice_no',
                    'invoices.payment_type as inv_payment_type',
                    'invoices.payment_status as inv_payment_status',
                    'invoices.status as inv_status',
                    'invoices.revert_status as inv_revert_status',
                    'invoices.reverted_by as inv_reverted_by',
                    'invoices.assigned_by as inv_assigned_by',
                    'invoices.scanner_id as inv_scanner_id',
                    'invoices.bm_id as inv_bm_id',
                    'invoices.ba_id as inv_ba_id',
                    'invoices.bh_id as inv_bh_id',
                    'invoices.fs_id as inv_fs_id',
                    'invoices.fm_id as inv_fm_id',
                    'invoices.fc_id as inv_fc_id',
                    'invoices.qc_id as inv_qc_id',
                    'invoices.invoice_name as inv_invoice_name',
                    'invoices.invoice_amount as inv_invoice_amount',
                    'invoices.invoice_date as inv_invoice_date',
                    'invoices.sap_po as inv_sap_po',
                    'invoices.po_type as inv_po_type',
                    'invoices.sap_grn as inv_sap_grn',
                    'invoices.gl_code as inv_gl_code',
                    'invoices.cost_center as inv_cost_center',
                    'invoices.vendor_code as inv_vendor_code',
                    'invoices.vendor_name as inv_vendor_name',
                    'invoices.sap_ir as inv_sap_ir',
                    'invoices.sap_ref as inv_sap_ref',
                    'invoices.category_id as inv_category_id',
                    'invoices.qcmark as inv_qcmark',
                    'invoices.completed_date as inv_completed_date',
                    'invoices.processstatus as inv_processstatus',
                    'invoices.sap_posting_date as inv_sap_posting_date',
                    'invoices.invoice_type as inv_invoice_type',
                    'invoices.scanner_gst_applicable as inv_scanner_gst_applicable',
                    'users.name as usr_name',
                    'users.email as usr_email',
                    'users.role as usr_role as usr_role',
                )

                // CITP0623/00054
                // CITP0623/00062
                //   ->where('invoices.ticket_id', "CITP0623/00054")

                //  ->where('invoices.ticket_id',"HEPL0623/00768")
                //   ->where('invoices.ticket_id',"HEPL0623/00737")


                ->where('invoices.status', '!=', 0)->where('invoices.status', '>=', 1)
                ->where('invoices.deleted_at', null)
                ->join('users', 'users.id', '=', 'invoices.assigned_to')->get();
            foreach ($get_processing_invoices as $get_processing_invoice) {


                $query = DB::table('users')->select('name');

                $scanner_name = $query->where('id', $get_processing_invoice->inv_scanner_id)->first();
                $bm_name = $query->where('id', $get_processing_invoice->inv_scanner_id)->first();


                $scanner_name = DB::table('users')->select('name')->where('id', $get_processing_invoice->inv_scanner_id)->first();

                $scanner_rev_date = DB::table('invoice_activities')->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Uploading Document%')->where('ticket_status', '!=', 2)->first();
                $scanner_proc_date = DB::table('invoice_activities')->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Scanner Assign Ticket%')->where('ticket_status', '!=', 2)->first();
                $scanner_rej_reason = DB::table('invoice_activities')->select('remark')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Scanner reject Ticket%')->where('ticket_status', '!=', 2)->first();

                $bm_name = DB::table('users')->select('name')->where('id', $get_processing_invoice->inv_bm_id)->first();
                $bm_proc_date = DB::table('invoice_activities')->select('created_at')->where('ticket_status', '!=', 2)->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Business-Maker Assign%')->first();
                $bm_rej_reason = DB::table('invoice_activities')->select('remark')->where('ticket_status', '!=', 2)->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Business-maker revert%')->first();

                $ba_name = DB::table('users')->select('name')->where('id', $get_processing_invoice->inv_ba_id)->first();
                $baprocdates = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->where('invoice_id', $get_processing_invoice->id)->where('activity', 'not like', 'Business-Approver revert%')->where('activity', 'like', 'Business-Approver Assign%')->get();
                $ba_proc_dates_bh = "";
                $ba_proc_dates_bm = "";

                foreach ($baprocdates as $baprocdate) {
                    if (str_contains($baprocdate->activity, 'Business-Approver Assign Ticket toUshaguru(ushaguru@cavinkare.com)')) {
                        $ba_proc_dates_bh = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoice->id)->where('ticket_status', '!=', 2)->where('activity', 'like', 'Business-Approver Assign Ticket toUshaguru%')->first();
                    } else {
                        $ba_proc_dates_bm = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoice->id)->where('ticket_status', '!=', 2)->where('activity', 'like', $baprocdate->activity . '%')->first();
                    }
                }
                $ba_rej_reason = DB::table('invoice_activities')->select('remark')->where('invoice_id', $get_processing_invoice->id)->where('ticket_status', '!=', 2)->where('activity', 'like', 'Business-Approver revert%')->first();

                $bh_name = DB::table('users')->select('name')->where('id', $get_processing_invoice->inv_bh_id)->first();
                $bh_proc_date = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Business-Head Assign%')->first();
                $bh_rej_reason = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('remark')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Business-Head revert%')->first();

                $bm1_brforeproc_date = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Business-Maker Assign%')->where('activity', 'not like', 'Business-Approver revert%')->orderBy('id', 'desc')->count();
                if ($bm1_brforeproc_date >= 2) {
                    $bm1_proc_date = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Business-Maker Assign%')->orderBy('id', 'desc')->first();
                } else {
                    $bm1_proc_date = null;
                }

                // dd($bm1_proc_date);
                $bm1_rej_reason = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('remark')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Business-maker revert%')->orderBy('id', 'desc')->first();

                $fs_name = DB::table('users')->select('name')->where('id', $get_processing_invoice->inv_fs_id)->first();
                $fs_proc_date = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Finance-sorter Approved%')->orderBy('id', 'desc')->first();
                $fs_rej_reason = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('remark')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Finance-sorter revert%')->orderBy('id', 'desc')->first();

                $fm_name = DB::table('users')->select('name')->where('id', $get_processing_invoice->inv_fm_id)->first();
                $fm_proc_date = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Finance-maker approved%')->orderBy('id', 'desc')->first();
                $fm_rej_reason = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('remark')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Finanace maker revert%')->orderBy('id', 'desc')->first();

                $fc_name = DB::table('users')->select('name')->where('id', $get_processing_invoice->inv_fc_id)->first();
                $fc_proc_date = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Finance-checker Approve%')->orderBy('id', 'desc')->first();
                $fc_rej_reason = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('remark')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'Finance-checker revert%')->orderBy('id', 'desc')->first();

                $qc_name = DB::table('users')->select('name')->where('id', $get_processing_invoice->inv_qc_id)->first();
                $qc_proc_date = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('created_at')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'QC Approve%')->orderBy('id', 'desc')->first();
                $qc_rej_reason = DB::table('invoice_activities')->where('ticket_status', '!=', 2)->select('remark')->where('invoice_id', $get_processing_invoice->id)->where('activity', 'like', 'QC revert%')->orderBy('id', 'desc')->first();



                if (isset($ba_proc_dates_bm->created_at) && (isset($baprocdates))) {
                    $bm1_rev_date = $ba_proc_dates_bm->created_at;
                } elseif (isset($ba_proc_dates_bh->created_at) && (isset($bh_proc_date->created_at))) {
                    $bm1_rev_date = $ba_proc_dates_bh->created_at;
                } else {
                    $bm1_rev_date = null;
                }

                // $bm1_proc_date=isset($bm1_rev_date)?$bm1_proc_date->created_at : null;
                //  dd($baprocdates->created_at);


                $ba_proc_date = (isset($ba_proc_dates_bm->created_at) && isset($bm_proc_date->created_at)) ? ($ba_proc_dates_bm->created_at) : (isset($ba_proc_dates_bh->created_at) ? $ba_proc_dates_bh->created_at : null);

                $bh_proc_date = (isset($bh_proc_date->created_at) && isset($ba_proc_date)) ? $bh_proc_date->created_at : null;


                $db_scanner_rev_date = isset($scanner_rev_date->created_at) ? $scanner_rev_date->created_at : null;
                $db_scanner_proc_date = isset($scanner_proc_date->created_at) ? $scanner_proc_date->created_at : null;
                $db_scanner_rej_reason = isset($scanner_rej_reason->created_at) ? $scanner_rej_reason->created_at : null;
                $db_bm_rev_date = isset($scanner_proc_date->created_at) ? $scanner_proc_date->created_at : null;
                $db_bm_proc_date = (isset($bm_proc_date->created_at) && isset($scanner_proc_date->created_at)) ? $bm_proc_date->created_at : null;
                $db_bm_rej_reason = isset($bm_rej_reason->created_at) ? $bm_rej_reason->created_at : null;
                $db_ba_rev_date = isset($bm_proc_date->created_at) ? $bm_proc_date->created_at : null;
                $db_ba_proc_date = $ba_proc_date;
                $db_ba_rej_reason = isset($ba_rej_reason->created_at) ? $ba_rej_reason->created_at : null;
                $db_bh_rev_date = isset($ba_proc_date->created_at) ? ($ba_proc_date->created_at) : (isset($ba_proc_dates_bh->created_at) ? $ba_proc_dates_bh->created_at : null);
                $db_bh_proc_date = $bh_proc_date;
                $db_bh_rej_reason = isset($bh_rej_reason->created_at) ? $bh_rej_reason->created_at : null;
                $db_bm1_rev_date = $bm1_rev_date;
                $db_bm1_proc_date = (isset($bm1_proc_date->created_at) && (isset($bm1_rev_date)) && (isset($bh_proc_date) || isset($ba_proc_date))) ? $bm1_proc_date->created_at : null;
                $db_bm1_rej_reason = isset($bm1_rej_reason->created_at) ? $bm1_rej_reason->created_at : null;
                $db_fs_rev_date = (isset($bm1_proc_date->created_at) && (isset($bm1_rev_date)) && (isset($bh_proc_date) || isset($ba_proc_date))) ? $bm1_proc_date->created_at : null;
                $db_fs_proc_date = (isset($fs_proc_date->created_at) && isset($bm1_proc_date)) ? $fs_proc_date->created_at : null;
                $db_fs_rej_reason = isset($fs_rej_reason->created_at) ? $fs_rej_reason->created_at : null;
                $db_fm_rev_date = (isset($fs_proc_date->created_at) && isset($bm1_proc_date->created_at)) ? $fs_proc_date->created_at : null;
                $db_fm_proc_date = (isset($fm_proc_date->created_at) && isset($fs_proc_date->created_at)) ? $fm_proc_date->created_at : null;
                $db_fm_rej_reason = isset($fm_rej_reason->created_at) ? $fm_rej_reason->created_at : null;
                $db_fc_rev_date =  (isset($fm_proc_date->created_at) && isset($fs_proc_date->created_at)) ? $fm_proc_date->created_at : null;
                $db_fc_proc_date = (isset($fc_proc_date->created_at) && isset($fm_proc_date->created_at)) ? $fc_proc_date->created_at : null;
                $db_fc_rej_reason = isset($fc_rej_reason->created_at) ? $fc_rej_reason->created_at : null;
                $db_qc_rev_date = (isset($fc_proc_date->created_at) && isset($fm_proc_date->created_at)) ? $fc_proc_date->created_at : null;
                $db_qc_proc_date = (isset($qc_proc_date->created_at) && isset($qc_proc_date->created_at)) ? $qc_proc_date->created_at : null;



                if (isset($db_scanner_rev_date)) {
                    $invoice_scenddate = Carbon::parse($db_scanner_proc_date);
                    $invoice_scstartdate = Carbon::parse($db_scanner_proc_date);
                    $scageing = $invoice_scstartdate->diffInDays($invoice_scenddate);
                } else {
                    $invoice_scenddate = Carbon::parse($db_scanner_proc_date);
                    $invoice_scstartdate = Carbon::parse($db_scanner_proc_date);
                    $scageing = $invoice_scstartdate->diffInDays($invoice_scenddate);
                }


                if (isset($db_bm_rev_date) && (isset($db_bm_proc_date))) {
                    $invoice_bmenddate = Carbon::parse($db_bm_proc_date);
                    $invoice_bmstartdate = Carbon::parse($db_bm_rev_date);
                    $bmageing = $invoice_bmstartdate->diffInDays($invoice_bmenddate);
                } elseif (isset($db_bm_rev_date)) {

                    $invoice_bmenddate = Carbon::now();
                    $invoice_bmstartdate = Carbon::parse($db_bm_rev_date);
                    $bmageing = $invoice_bmstartdate->diffInDays($invoice_bmenddate);
                } else {
                    $bmageing = null;
                }


                if (isset($db_ba_rev_date) && (isset($db_ba_proc_date))) {
                    $invoice_baenddate = Carbon::parse($db_ba_proc_date);
                    $invoice_bastartdate = Carbon::parse($db_ba_rev_date);
                    $baageing = $invoice_bastartdate->diffInDays($invoice_baenddate);
                } elseif (isset($db_ba_rev_date)) {

                    $invoice_baenddate = Carbon::now();
                    $invoice_bastartdate = Carbon::parse($db_ba_rev_date);
                    $baageing = $invoice_bastartdate->diffInDays($invoice_baenddate);
                } else {
                    $baageing = null;
                }






                if (isset($db_bh_rev_date) && (isset($db_bh_proc_date))) {
                    $invoice_bhenddate = Carbon::parse($db_bh_rev_date);
                    $invoice_bhstartdate = Carbon::parse($db_bh_proc_date);
                    $bhageing = $invoice_bhstartdate->diffInDays($invoice_bhenddate);
                } elseif (isset($db_bh_rev_date)) {

                    $invoice_bhenddate = Carbon::now();
                    $invoice_bhstartdate = Carbon::parse($db_bh_rev_date);
                    $bhageing = $invoice_bhstartdate->diffInDays($invoice_bhenddate);
                } else {
                    $bhageing = null;
                }





                if (isset($db_bm1_rev_date) && (isset($db_bm1_proc_date))) {
                    $invoice_bm1enddate = Carbon::parse($db_bm1_rev_date);
                    $invoice_bm1startdate = Carbon::parse($db_bm1_proc_date);
                    $bm1ageing = $invoice_bm1startdate->diffInDays($invoice_bm1enddate);
                } elseif (isset($db_bm1_rev_date)) {

                    $invoice_bm1enddate = Carbon::now();
                    $invoice_bm1startdate = Carbon::parse($db_bm1_rev_date);
                    $bm1ageing = $invoice_bm1startdate->diffInDays($invoice_bm1enddate);
                } else {
                    $bm1ageing = null;
                }





                if (isset($db_fs_rev_date) && (isset($db_fs_proc_date))) {
                    $invoice_fsenddate = Carbon::parse($db_fs_rev_date);
                    $invoice_fsstartdate = Carbon::parse($db_fs_proc_date);
                    $fsageing = $invoice_fsstartdate->diffInDays($invoice_fsenddate);
                } elseif (isset($db_fs_rev_date)) {

                    $invoice_fsenddate = Carbon::now();
                    $invoice_fsstartdate = Carbon::parse($db_fs_rev_date);
                    $fsageing = $invoice_fsstartdate->diffInDays($invoice_fsenddate);
                } else {
                    $fsageing = null;
                }




                if (isset($db_fm_rev_date) && (isset($db_fm_proc_date))) {
                    $invoice_fmenddate = Carbon::parse($db_fm_rev_date);
                    $invoice_fmstartdate = Carbon::parse($db_fm_proc_date);
                    $fmageing = $invoice_fmstartdate->diffInDays($invoice_fmenddate);
                } elseif (isset($db_fm_rev_date)) {
                    $invoice_fmenddate = Carbon::now();
                    $invoice_fmstartdate = Carbon::parse($db_fm_rev_date);
                    $fmageing = $invoice_fmstartdate->diffInDays($invoice_fmenddate);
                } else {
                    $fmageing = null;
                }

                if (isset($db_fc_rev_date) && (isset($db_fc_proc_date))) {

                    $invoice_fcenddate = Carbon::parse($db_fc_rev_date);
                    $invoice_fcstartdate = Carbon::parse($db_fc_proc_date);
                    $fcageing = $invoice_fcstartdate->diffInDays($invoice_fcenddate);
                } elseif (isset($db_fc_rev_date)) {
                    $invoice_fcenddate = Carbon::now();
                    $invoice_fcstartdate = Carbon::parse($db_fc_rev_date);
                    $fcageing = $invoice_fcstartdate->diffInDays($invoice_fcenddate);
                } else {
                    $fcageing = null;
                }




                if (isset($db_qc_rev_date) && (isset($db_qc_proc_date))) {

                    $invoice_qcenddate = Carbon::parse($db_qc_rev_date);
                    $invoice_qcstartdate = Carbon::parse($db_qc_proc_date);
                    $qcageing = $invoice_qcstartdate->diffInDays($invoice_qcenddate);
                } elseif (isset($db_qc_rev_date)) {


                    $invoice_qcenddate = Carbon::now();
                    $invoice_qcstartdate = Carbon::parse($db_qc_rev_date);
                    $qcageing = $invoice_qcstartdate->diffInDays($invoice_qcenddate);
                } else {
                    $qcageing = null;
                }
                $userrole = DB::table('users')->find($get_processing_invoice->inv_assigned_to)->role;

                $pending_days = 0;
                if ($userrole == 2) {
                    $pending_days = $scageing;
                } elseif ($userrole == 3) {
                    if ($get_processing_invoice->inv_ba_id != null) {
                        $pending_days = $bm1ageing;
                    } else {
                        $pending_days = $bmageing;
                    }
                } elseif ($userrole == 4) {
                    $pending_days = $baageing;
                } elseif ($userrole == 5) {
                    $pending_days = $bhageing;
                } elseif ($userrole == 42) {
                    $pending_days = $fsageing;
                } elseif ($userrole == 43) {
                    $pending_days = $fmageing;
                } elseif ($userrole == 44) {
                    $pending_days = $fcageing;
                } elseif ($userrole == 45) {
                    $pending_days = $qcageing;
                }


                //  dd($ba_proc_date->created_at);
                $data = [
                    "invoice_id" => $get_processing_invoice->id,
                    // "inv_ticket_id" => $get_processing_invoice->inv_ticket_id,
                    // "inv_assigned_to" => $get_processing_invoice->inv_assigned_to,
                    // "inv_assigned_to_checker" => $get_processing_invoice->inv_assigned_to_checker,
                    // "inv_invoice_no" => $get_processing_invoice->inv_invoice_no,
                    // "inv_payment_type" => $get_processing_invoice->inv_payment_type,
                    // "inv_payment_status" => $get_processing_invoice->inv_payment_status,
                    // "inv_status" => $get_processing_invoice->inv_status,
                    // "inv_revert_status" => $get_processing_invoice->inv_revert_status,
                    // "inv_reverted_by" => $get_processing_invoice->inv_reverted_by,
                    // "inv_assigned_by" => $get_processing_invoice->inv_assigned_by,
                    // "inv_scanner_id" => $get_processing_invoice->inv_scanner_id,
                    // "inv_bm_id" => $get_processing_invoice->inv_bm_id,
                    // "inv_ba_id" => $get_processing_invoice->inv_ba_id,
                    // "inv_bh_id" => $get_processing_invoice->inv_bh_id,
                    // "inv_fs_id" => $get_processing_invoice->inv_fs_id,
                    // "inv_fm_id" => $get_processing_invoice->inv_fm_id,
                    // "inv_fc_id" => $get_processing_invoice->inv_fc_id,
                    // "inv_qc_id" => $get_processing_invoice->inv_qc_id,
                    // "inv_invoice_name" => $get_processing_invoice->inv_invoice_name,
                    // "inv_invoice_amount" => $get_processing_invoice->inv_invoice_amount,
                    // "inv_invoice_date" => $get_processing_invoice->inv_invoice_date,
                    // "inv_sap_po" => $get_processing_invoice->inv_sap_po,
                    // "inv_po_type" => $get_processing_invoice->inv_po_type,
                    // "inv_sap_grn" => $get_processing_invoice->inv_sap_grn,
                    // "inv_gl_code" => $get_processing_invoice->inv_gl_code,
                    // "inv_cost_center" => $get_processing_invoice->inv_cost_center,
                    // "inv_vendor_code" => $get_processing_invoice->inv_vendor_code,
                    // "inv_vendor_name" => $get_processing_invoice->inv_vendor_name,
                    // "inv_sap_ir" => $get_processing_invoice->inv_sap_ir,
                    // "inv_sap_ref" => $get_processing_invoice->inv_sap_ref,
                    // "inv_category_id" => $get_processing_invoice->inv_category_id,
                    // "inv_qcmark" => $get_processing_invoice->inv_qcmark,
                    // "inv_completed_date" => $get_processing_invoice->inv_completed_date,
                    // "inv_processstatus" => $get_processing_invoice->inv_processstatus,
                    // "inv_sap_posting_date" => $get_processing_invoice->inv_sap_posting_date,
                    // "inv_invoice_type" => $get_processing_invoice->inv_invoice_type,
                    // "inv_scanner_gst_applicable" => $get_processing_invoice->inv_scanner_gst_applicable,
                    // "usr_name" => $get_processing_invoice->usr_name,
                    // "usr_email" => $get_processing_invoice->usr_email,
                    // "usr_role" => DB::table('masters')->where('master_for', 1)->where('id', $get_processing_invoice->usr_role)->first()->master_value,
                    // 'scanner_name' => $scanner_name != null ? $scanner_name->name : null,
                    // 'bm_name' => $bm_name != null ? $bm_name->name : null,
                    // 'ba_name' => $ba_name != null ? $ba_name->name : null,
                    // 'bh_name' => $bh_name != null ? $bh_name->name : null,
                    // 'fs_name' => $fs_name != null ? $fs_name->name : null,
                    // 'fm_name' => $fm_name != null ? $fm_name->name : null,
                    // 'fc_name' => $fc_name != null ? $fc_name->name : null,
                    // 'qc_name' => $qc_name != null ? $qc_name->name : null,
                    'scanner_rev_date' => $db_scanner_rev_date,
                    'scanner_proc_date' => $db_scanner_proc_date,
                    'scanner_rej_reason' => $db_scanner_rej_reason,
                    'bm_rev_date' => $db_bm_rev_date,
                    'bm_proc_date' => $db_bm_proc_date,
                    'bm_rej_reason' => $db_bm_rej_reason,
                    'ba_rev_date' => $db_ba_rev_date,
                    'ba_proc_date' => $db_ba_proc_date,
                    'ba_rej_reason' => $db_ba_rej_reason,
                    'bh_rev_date' => $db_bh_rev_date,
                    'bh_proc_date' => $db_bh_proc_date,
                    'bh_rej_reason' => $db_bh_rej_reason,
                    'bm1_rev_date' => $db_bm1_rev_date,
                    'bm1_proc_date' => $db_bm1_proc_date,
                    'bm1_rej_reason' => $db_bm1_rej_reason,
                    'fs_rev_date' => $db_fs_rev_date,
                    'fs_proc_date' => $db_fs_proc_date,
                    'fs_rej_reason' => $db_fs_rej_reason,
                    'fm_rev_date' => $db_fm_rev_date,
                    'fm_proc_date' => $db_fm_proc_date,
                    'fm_rej_reason' => $db_fm_rej_reason,
                    'fc_rev_date' => $db_fc_rev_date,
                    'fc_proc_date' => $db_fc_proc_date,
                    'fc_rej_reason' => $db_fc_rej_reason,
                    'qc_rev_date' => $db_qc_rev_date,
                    'qc_proc_date' => $db_qc_proc_date,
                    // 'scanner_days' => $scageing,
                    // 'bm_days' => $bmageing,
                    // 'ba_days' => $baageing,
                    // 'bh_days' => $bhageing,
                    // 'bm1_days' => $bm1ageing,
                    // 'fs_days' => $fsageing,
                    // 'fm_days' => $fmageing,
                    // 'fc_days' => $fcageing,
                    // 'qc_days' => $qcageing,
                    // 'pending_days' => $scageing + $bmageing + $baageing + $bhageing + $bm1ageing + $fsageing + $fmageing + $fcageing + $qcageing
                    // 'pending_days' => $pending_days

                ];
                //  dd($data);
                DB::table('new_mis_report_formulation')->insert($data);


                // dd($get_processing_invoices_array);

                // array_push($get_processing_invoices_array, $data);
            }
            // dd('inserted');
            // DB::table('mis_report')->truncate();

            // Misreport_Formulation::query()
            //     ->each(function ($oldRecord) {
            //         $oldRecord->replicate()
            //             ->setTable('mis_report')
            //             ->save();
            //     });

            dd("inserted && replicated");
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function get_report_datefileterdataxlx_user(Request $req)
    {
        try {
            $get_processing_invoices = DB::table('mis_report');
            //  ->where('inv_ticket_id','HEPL0623/00754');

            // ->whereBetween('completed_date', [$req->start, $req->end])
            return Datatables::of($get_processing_invoices)
                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->id;
                    return $ticket_id . '';
                })
                ->addColumn('ticketid', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->inv_ticket_id;
                    return $ticket_id . '';
                })
                ->addColumn('vendor_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->inv_vendor_name;
                    return $ticket_id . '';
                })->addColumn('vendor_code', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->inv_vendor_code;
                    return $ticket_id . '';
                })->addColumn('invoice_no', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->inv_invoice_no;
                    return $ticket_id . '';
                })
                ->addColumn('payment_type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->inv_payment_type == 2 ? "Full Payment" : '';
                    return $ticket_id . '';
                })
                ->addColumn('invoice_type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->inv_invoice_type == 1) {
                        $ticket_id .= "Reimbursement";
                    } elseif ($get_processing_invoices->inv_invoice_type == 2) {
                        $ticket_id .= "Vendor Advance";
                    } elseif ($get_processing_invoices->inv_invoice_type == 3) {
                        $ticket_id .= "Vendor Payment";
                    }elseif ($get_processing_invoices->inv_invoice_type == 5) {
                        $ticket_id .= "NON-PO Vendor Payment";
                    } else {
                        $ticket_id .= "Employee Advance";
                    }

                    return $ticket_id . '';
                })
                ->addColumn('gst_applicable', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->inv_scanner_gst_applicable == 1 ? 'YES' : 'NO';
                    return $ticket_id . '';
                })->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->inv_invoice_amount;
                    return $ticket_id . '';
                })->addColumn('invoice_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->inv_invoice_date;
                    return $ticket_id . '';
                })->addColumn('type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->inv_po_type == 1) ? 'PO' : 'NON-PO';
                    return $ticket_id . '';
                })->addColumn('sap_po', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->inv_sap_po);
                    return $ticket_id . '';
                })->addColumn('sap_grn', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->inv_sap_grn);
                    return $ticket_id . '';
                })->addColumn('gl', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->inv_gl_code);
                    return $ticket_id . '';
                })->addColumn('cost_centre', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->inv_cost_center);
                    return $ticket_id . '';
                })->addColumn('sap_ir', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->inv_sap_ir);
                    return $ticket_id . '';
                })->addColumn('sap_ref', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->inv_sap_ref);
                    return $ticket_id . '';
                })
                ->addColumn('scanner_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->scanner_name);
                    return $ticket_id . '';
                })->addColumn('scanner_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_rev_date;
                    return $ticket_id . '';
                })->addColumn('scanner_proc_date', function ($get_processing_invoices) {

                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_proc_date;;
                    return $ticket_id . '';
                })->addColumn('scanner_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_rej_reason;;
                    return $ticket_id . '';
                })
                ->addColumn('bm_l1_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_name;
                    return $ticket_id . '';
                })->addColumn('bm_li_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_proc_date;
                    return $ticket_id . '';
                })->addColumn('bm_l1_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_proc_date;
                    return $ticket_id . '';
                })->addColumn('bm_l1_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_rej_reason;;
                    return $ticket_id . '';
                })
                ->addColumn('ba1_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ba_name;
                    return $ticket_id . '';
                })->addColumn('ba1_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_proc_date;
                    return $ticket_id . '';
                })->addColumn('ba1_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ba_proc_date;;
                    return $ticket_id . '';
                })->addColumn('ba1_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ba_rej_reason;;
                    return $ticket_id . '';
                })

                ->addColumn('bh_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bh_name;
                    return $ticket_id . '';
                })->addColumn('bh_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bh_rev_date;
                    return $ticket_id . '';
                })->addColumn('bh_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bh_proc_date;;
                    return $ticket_id . '';
                })->addColumn('bh_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bh_rej_reason;;
                    return $ticket_id . '';
                })
                ->addColumn('bm_l2_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_name;
                    return $ticket_id . '';
                })->addColumn('bm_l2_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm1_rev_date;
                    return $ticket_id . '';
                })->addColumn('bm_l2_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm1_proc_date;
                    return $ticket_id . '';
                })->addColumn('bm_l2_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm1_rej_reason;;
                    return $ticket_id . '';
                })
                ->addColumn('fs_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fs_name;
                    return $ticket_id . '';
                })
                ->addColumn('fs_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm1_proc_date;
                    return $ticket_id . '';
                })
                ->addColumn('fs_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fs_proc_date;
                    return $ticket_id . '';
                })
                ->addColumn('fs_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fs_rej_reason;;
                    return $ticket_id . '';
                })
                ->addColumn('fm_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_name;
                    return $ticket_id . '';
                })
                ->addColumn('fm_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fs_proc_date;
                    return $ticket_id . '';
                })->addColumn('fm_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_proc_date;
                    return $ticket_id . '';
                })->addColumn('fm_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_rej_reason;;
                    return $ticket_id . '';
                })->addColumn('fc_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fc_name;
                    return $ticket_id . '';
                })->addColumn('fc_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_proc_date;
                    return $ticket_id . '';
                })->addColumn('fc_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fc_proc_date;
                    return $ticket_id . '';
                })->addColumn('fc_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= "";
                    return $ticket_id . '';
                })
                ->addColumn('qc_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qc_name;
                    return $ticket_id . '';
                })
                ->addColumn('qc_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qc_rev_date;
                    return $ticket_id . '';
                })->addColumn('qc_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qc_proc_date;
                    return $ticket_id . '';
                })->addColumn('qc_rej_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= "";
                    return $ticket_id . '';
                })
                ->addColumn('fm_hold_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= "";
                    return $ticket_id . '';
                })->addColumn('fm_release_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= '';
                    return $ticket_id . '';
                })->addColumn('fm_hold_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= '';
                    return $ticket_id . '';
                })->addColumn('fc_hold_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= '';
                    return $ticket_id . '';
                })->addColumn('fc_release_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= '';
                    return $ticket_id . '';
                })->addColumn('fc_hold_reason', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= '';
                    return $ticket_id . '';
                })->addColumn('fc_remark', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= '';
                    return $ticket_id . '';
                })

                ->addColumn('scanner_days', function ($get_processing_invoices) {

                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->scanner_days;



                    return $ticket_id . '';
                })
                ->addColumn('bm_days', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->bm_days;


                    return $ticket_id . '';
                })
                ->addColumn('ba1_days', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->ba_days;


                    return $ticket_id . '';
                })
                ->addColumn('bh_days', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->bh_days;


                    return $ticket_id . '';
                })
                ->addColumn('bm1_days', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->bm1_days;


                    return $ticket_id . '';
                })

                ->addColumn('fs_days', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->fs_days;

                    return $ticket_id . '';
                })
                ->addColumn('fm_days', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_days;



                    return $ticket_id . '';
                })
                ->addColumn('fc_days', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->fc_days;

                    return $ticket_id . '';
                })
                ->addColumn('qc_days', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qc_days;

                    return $ticket_id . '';
                })
                ->addColumn('pending_days', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->pending_days;


                    return $ticket_id . '';
                })
                ->addColumn('ageing', function ($get_processing_invoices) {

                    $ageing = $get_processing_invoices->pending_days;
                    $assigned_to = '';
                    if (($ageing >= 0) && ($ageing <= 4)) {
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 4 Days </span>';
                    } elseif (($ageing >= 4) && ($ageing <= 7)) {
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 Days </span>';
                    } elseif (($ageing >= 8) && ($ageing <= 15)) {
                        $assigned_to .= '<span class="badge badge-soft-warning font-size-12">8 to 15 Days </span>';
                    } elseif (($ageing >= 16) && ($ageing <= 30)) {
                        $assigned_to .= '<span class="badge badge-soft-danger font-size-12">16 to 21 Days </span>';
                    } else {
                        $assigned_to .= '<span class="badge badge-danger font-size-12">More Than 30days </span>';
                    }



                    return $assigned_to . '';
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::select('name', 'role')->where('id', $get_processing_invoices->inv_assigned_to)->first();

                    if (isset($assigned_to->name)) {
                        $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_to->role)->first();
                        if (isset($role)) {
                            return $assigned_to->name . '(' . $role->master_value . ')';
                        }
                    } else {

                        $empname = User::select('name', 'role')->where('id', $get_processing_invoices->inv_assigned_to_checker)->first();

                        $role = DB::table('masters')->where('master_for', 1)->where('id', $empname->role)->first();
                        if (isset($role)) {
                            return  $empname ? $empname->name . '(' . $role->master_value . ')' : 'Not Available';
                        }
                    }
                })
                ->addColumn('status', function ($get_processing_invoices) {
                    $assigned_to = '';
                    if ($get_processing_invoices->inv_status == 100) {
                        $assigned_to .= '<span class="badge badge-success font-size-12">QC PROCESSED</span>';
                    }
                    //  elseif ($get_processing_invoices->inv_onhold_status == 1) {
                    //     $assigned_to .= '<span class="badge badge-soft-warning font-size-12">TICKET ON-HOLD</span>';
                    // }
                    elseif ($get_processing_invoices->inv_status == 8) {
                        $assigned_to .= '<span class="badge badge-soft-success font-size-12">PROCESSED</span>';
                    } else {

                        // if ($get_processing_invoices->inv_reverted_by != null) {
                        //     $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->inv_reverted_by)->first();
                        //     if (isset($assigned_role->name) && isset($assigned_role->role)) {
                        //         $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_role->role)->first();

                        //         $assigned_to .= '<span class="badge badge-soft-danger font-size-12">' . '(' . $role->master_value . ')' . ' Rejected</span>';
                        //     }
                        // } else {

                        $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->inv_assigned_to != null ? $get_processing_invoices->inv_assigned_to : $get_processing_invoices->inv_assigned_to_checker)->first();

                        // $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->assigned_to)->first();

                        if (isset($assigned_role->name) && isset($assigned_role->role)) {
                            $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_role->role)->first();

                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . '(' . $role->master_value . ')' . ' Processing</span>';
                        }
                        // }



                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">TICKET Processing</span>';
                    }

                    return $assigned_to . '';
                })
                ->addColumn('completed_date', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->inv_completed_date;


                    return $ticket_id . '';
                })
                ->addColumn('qc_mark', function ($get_processing_invoices) {
                    $ticket_id = '';

                    $ticket_id .= $get_processing_invoices->inv_qcmark;


                    return $ticket_id . '';
                })
                ->rawColumns(array(
                    'id',
                    'ticketid',
                    'vendor_name',
                    'vendor_code',
                    'invoice_no',
                    'payment_type',
                    'invoice_type',
                    'gst_applicable',
                    'invoice_amount',
                    'invoice_date',
                    'type',
                    'sap_po',
                    'sap_grn',
                    'gl',
                    'cost_centre',
                    'sap_ir',
                    'sap_ref',
                    // 'voucher_no',
                    'scanner_name',
                    'scanner_rev_date',
                    'scanner_proc_date',
                    'scanner_rej_reason',

                    'bm_l1_name',
                    'bm_li_rev_date',
                    'bm_l1_proc_date',
                    'bm_l1_rej_reason',

                    'ba1_name',
                    'ba1_rev_date',
                    'ba1_proc_date',
                    'ba1_rej_reason',

                    'bh_name', 'bh_rev_date', 'bh_proc_date', 'bh_rej_reason',



                    'bm_l2_name',
                    'bm_l2_rev_date',
                    'bm_l2_proc_date',
                    'bm_l2_rej_reason',


                    'fs_name',
                    'fs_rev_date',
                    'fs_proc_date',
                    'fs_rej_reason',

                    'fm_name',
                    'fm_rev_date',
                    'fm_proc_date',
                    'fm_rej_reason',


                    'fc_name',
                    'fc_rev_date',
                    'fc_proc_date',
                    'fc_rej_reason',

                    'fm_hold_date',
                    'fm_release_date',
                    'fm_hold_reason',

                    'fc_hold_date',
                    'fm_release_date',
                    'fc_hold_reason',

                    'qc_name',
                    'qc_rev_date',
                    'qc_proc_date',
                    'qc_rej_reason',


                    'fc_remark',

                    'companyname',
                    "scanner_days", "bm_days", "ba1_days", "bh_days", "bm1_days", "fs_days", "fm_days", "fc_days", "qc_days", "pending_days",
                    'assigned_to', 'completed_date', 'qc_mark',
                    'ageing',
                    'status'
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }


    public function new_get_report_datefileterdataxlx_user(Request $req)
    {
        try {
            $get_processing_invoices = DB::table('invoices')
                ->join('new_mis_report_formulation', 'new_mis_report_formulation.invoice_id', '=', 'invoices.id')
                ->where('invoices.status', '!=', 0)->where('status', '!=', 1)->where('invoices.status', '>=', 1)->where('invoices.deleted_at', null)
                ->get();
            //  dd($get_processing_invoices);
            // ->whereBetween('completed_date', [$req->start, $req->end])
            return Datatables::of($get_processing_invoices)
                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->id;
                    return $ticket_id . '';
                })
                ->addColumn('ticketid', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ticket_id;
                    return $ticket_id . '';
                })
                ->addColumn('vendor_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->vendor_name;
                    if ($ticket_id == '') {
                        $ticket_id .= $get_processing_invoices->vendorname;
                    }
                    return $ticket_id . '';
                })->addColumn('vendor_code', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->vendor_code;
                    return $ticket_id . '';
                })->addColumn('invoice_no', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->invoice_no;
                    return $ticket_id . '';
                })
                ->addColumn('payment_type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->payment_type == 2 ? "Full Payment" : '';
                    return $ticket_id . '';
                })
                ->addColumn('invoice_type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->invoice_type == 1) {
                        $ticket_id .= "Reimbursement";
                    } elseif ($get_processing_invoices->invoice_type == 2) {
                        $ticket_id .= "Vendor Advance";
                    } elseif ($get_processing_invoices->invoice_type == 3) {
                        $ticket_id .= "Vendor Payment";
                    }elseif ($get_processing_invoices->invoice_type == 5) {
                        $ticket_id .= "NON-PO Vendor Payment";
                    } else {
                        $ticket_id .= "Employee Advance";
                    }

                    return $ticket_id . '';
                })
                ->addColumn('gst_applicable', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_gst_applicable == 1 ? 'YES' : 'NO';
                    return $ticket_id . '';
                })->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->invoice_amount;
                    return $ticket_id . '';
                })->addColumn('invoice_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->invoice_date;
                    return $ticket_id . '';
                })->addColumn('type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->po_type == 1) ? 'PO' : 'NON-PO';
                    return $ticket_id . '';
                })->addColumn('sap_po', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->sap_po);
                    return $ticket_id . '';
                })->addColumn('sap_grn', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->sap_grn);
                    return $ticket_id . '';
                })->addColumn('gl', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->gl_code);
                    return $ticket_id . '';
                })->addColumn('cost_centre', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->cost_center);
                    return $ticket_id . '';
                })->addColumn('sap_ir', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->sap_ir);
                    return $ticket_id . '';
                })->addColumn('sap_ref', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->sap_ref);
                    return $ticket_id . '';
                })
                ->addColumn('scanner_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->scanner_proc_date != null) {
                        $scanner_name = DB::table('users')->find($get_processing_invoices->scanner_id != null ? $get_processing_invoices->scanner_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($scanner_name) ? $scanner_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('scanner_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_rev_date;
                    return $ticket_id . '';
                })->addColumn('scanner_proc_date', function ($get_processing_invoices) {

                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_proc_date;;
                    return $ticket_id . '';
                })
                // ->addColumn('scanner_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= $get_processing_invoices->scanner_rej_reason;;
                //     return $ticket_id . '';
                // })
                ->addColumn('bm_l1_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->scanner_proc_date != null) {

                        $bm_name = DB::table('users')->find($get_processing_invoices->bm_id != null ? $get_processing_invoices->bm_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($bm_name->name) ? $bm_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('bm_li_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_rev_date;
                    return $ticket_id . '';
                })->addColumn('bm_l1_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_proc_date;
                    return $ticket_id . '';
                })
                // ->addColumn('bm_l1_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= $get_processing_invoices->bm_rej_reason;;
                //     return $ticket_id . '';
                // })
                ->addColumn('ba1_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->bm_proc_date != null) {

                        $ba_name = DB::table('users')->find($get_processing_invoices->ba_id != null ? $get_processing_invoices->ba_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($ba_name->name) ? $ba_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('ba1_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ba_rev_date;
                    return $ticket_id . '';
                })->addColumn('ba1_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ba_proc_date;;
                    return $ticket_id . '';
                })
                // ->addColumn('ba1_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= $get_processing_invoices->ba_rej_reason;;
                //     return $ticket_id . '';
                // })

                ->addColumn('bh_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->ba_proc_date != null && $get_processing_invoices->status != 8) {

                        $bh_name = DB::table('users')->find($get_processing_invoices->bh_id != null ? $get_processing_invoices->bh_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($bh_name->name) ? $bh_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('bh_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bh_rev_date;
                    return $ticket_id . '';
                })->addColumn('bh_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bh_proc_date;;
                    return $ticket_id . '';
                })
                // ->addColumn('bh_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= $get_processing_invoices->bh_rej_reason;;
                //     return $ticket_id . '';
                // })
                ->addColumn('bm_l2_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->ba_proc_date != null) {

                        $bm_name = DB::table('users')->find($get_processing_invoices->bm_id != null ? $get_processing_invoices->bm_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($bm_name->name) ? $bm_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('bm_l2_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm1_rev_date;
                    return $ticket_id . '';
                })->addColumn('bm_l2_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm1_proc_date;
                    return $ticket_id . '';
                })
                // ->addColumn('bm_l2_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= $get_processing_invoices->bm1_rej_reason;;
                //     return $ticket_id . '';
                // })
                ->addColumn('fs_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->bm1_proc_date != null) {

                        $fs_name = DB::table('users')->find($get_processing_invoices->fs_id != null ? $get_processing_invoices->fs_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($fs_name->name) ? $fs_name->name : '';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('fs_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fs_rev_date;
                    return $ticket_id . '';
                })
                ->addColumn('fs_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fs_proc_date;
                    return $ticket_id . '';
                })
                // ->addColumn('fs_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= $get_processing_invoices->fs_rej_reason;;
                //     return $ticket_id . '';
                // })
                ->addColumn('fm_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->fs_proc_date != null) {

                        $fm_name = DB::table('users')->find($get_processing_invoices->fm_id != null ? $get_processing_invoices->fm_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($fm_name->name) ? $fm_name->name : '';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('fm_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_rev_date;
                    return $ticket_id . '';
                })->addColumn('fm_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_proc_date;
                    return $ticket_id . '';
                })
                // ->addColumn('fm_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= $get_processing_invoices->fm_rej_reason;;
                //     return $ticket_id . '';
                // })
                ->addColumn('fc_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->fm_proc_date != null) {

                        $fc_name = DB::table('users')->find($get_processing_invoices->fc_id != null ? $get_processing_invoices->fc_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($fc_name->name) ? $fc_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('fc_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fc_proc_date;
                    return $ticket_id . '';
                })->addColumn('fc_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fc_proc_date;
                    return $ticket_id . '';
                })
                // ->addColumn('fc_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= "";
                //     return $ticket_id . '';
                // })
                ->addColumn('qc_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->fm_proc_date != null) {

                        $qc_name = DB::table('users')->find($get_processing_invoices->qc_id != null ? $get_processing_invoices->qc_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($qc_name->name) ? $qc_name->name : '';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('qc_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qc_rev_date;
                    return $ticket_id . '';
                })->addColumn('qc_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qc_proc_date;
                    return $ticket_id . '';
                })
                // ->addColumn('qc_rej_reason', function ($get_processing_invoices) {
                //     $ticket_id = '';
                //     $ticket_id .= "";
                //     return $ticket_id . '';
                // })


                ->addColumn('scanner_days', function ($get_processing_invoices) {

                    if (($get_processing_invoices->scanner_rev_date != '') && ($get_processing_invoices->scanner_proc_date != '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->scanner_rev_date);
                        $end = Carbon::parse($get_processing_invoices->scanner_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ///////////////////////////////////////////////////////////////////////////////

                ->addColumn('bm_days', function ($get_processing_invoices) {

                    if (($get_processing_invoices->bm_rev_date != '') && ($get_processing_invoices->bm_proc_date != '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bm_rev_date);
                        $end = Carbon::parse($get_processing_invoices->bm_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bm_rev_date != '') && ($get_processing_invoices->bm_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';


                        return $assigned_to . '';
                    }
                })


                ->addColumn('ba1_days', function ($get_processing_invoices) {

                    if (($get_processing_invoices->ba_rev_date != '') && ($get_processing_invoices->ba_proc_date != '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->ba_rev_date);
                        $end = Carbon::parse($get_processing_invoices->ba_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->ba_rev_date != '') && ($get_processing_invoices->ba_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->ba_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';


                        return $assigned_to . '';
                    }
                })
                ->addColumn('bh_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bh_rev_date != '') && ($get_processing_invoices->bh_proc_date != '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bh_rev_date);
                        $end = Carbon::parse($get_processing_invoices->bh_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bh_rev_date != '') && ($get_processing_invoices->bh_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bh_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';


                        return $assigned_to . '';
                    }
                })
                ->addColumn('bm1_days', function ($get_processing_invoices) {

                    if (($get_processing_invoices->bm1_rev_date != '') && ($get_processing_invoices->bm1_proc_date != '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bm1_rev_date);
                        $end = Carbon::parse($get_processing_invoices->bm1_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bm1_rev_date != '') && ($get_processing_invoices->bm1_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bm1_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';


                        return $assigned_to . '';
                    }
                })
                ->addColumn('fs_days', function ($get_processing_invoices) {

                    if (($get_processing_invoices->fs_rev_date != '') && ($get_processing_invoices->fs_proc_date != '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->fs_rev_date);
                        $end = Carbon::parse($get_processing_invoices->fs_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fs_rev_date != '') && ($get_processing_invoices->fs_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fs_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('fm_days', function ($get_processing_invoices) {
                    // dd($new_get_processing_invoices['fm_revdate'],$new_get_processing_invoices['fm_procdate']);
                    if (($get_processing_invoices->fm_rev_date != '') && ($get_processing_invoices->fm_proc_date != '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fm_rev_date);
                        $end = Carbon::parse($get_processing_invoices->fm_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fm_rev_date != '') && ($get_processing_invoices->fm_proc_date == '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->fm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {

                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('fc_days', function ($get_processing_invoices) {

                    if (($get_processing_invoices->fc_rev_date != '') && ($get_processing_invoices->fc_proc_date != '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fc_rev_date);
                        $end = Carbon::parse($get_processing_invoices->fc_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fc_rev_date != '') && ($get_processing_invoices->fc_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {

                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('qc_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->qc_rev_date != '') && ($get_processing_invoices->qc_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->qc_rev_date);
                        $end = Carbon::parse($get_processing_invoices->qc_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->qc_rev_date != '') && ($get_processing_invoices->qc_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->qc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })


                ///////////////////////////////////////////////////////////////////////////

                ->addColumn('pending_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bm_rev_date != '') && ($get_processing_invoices->bm_proc_date == '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->bm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->ba_rev_date != '') && ($get_processing_invoices->ba_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->ba_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bh_rev_date != '') && ($get_processing_invoices->bh_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bh_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bm1_rev_date != '') && ($get_processing_invoices->bm1_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bm1_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fs_rev_date != '') && ($get_processing_invoices->fs_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fs_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fm_rev_date != '') && ($get_processing_invoices->fm_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fc_rev_date != '') && ($get_processing_invoices->fc_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->qc_rev_date != '') && ($get_processing_invoices->qc_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->qc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('ageing', function ($get_processing_invoices) {
                    $assigned_to = '';

                    if (($get_processing_invoices->scanner_rev_date != '') && ($get_processing_invoices->scanner_proc_date == '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->scanner_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';

                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->bm_rev_date != '') && ($get_processing_invoices->bm_proc_date == '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->bm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';

                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->ba_rev_date != '') && ($get_processing_invoices->ba_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->ba_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->bh_rev_date != '') && ($get_processing_invoices->bh_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bh_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->bm1_rev_date != '') && ($get_processing_invoices->bm1_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bm1_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->fs_rev_date != '') && ($get_processing_invoices->fs_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fs_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->fm_rev_date != '') && ($get_processing_invoices->fm_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->fc_rev_date != '') && ($get_processing_invoices->fc_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->qc_rev_date != '') && ($get_processing_invoices->qc_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->qc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    }else{
                        return  '';
                    }
                })

                ->addColumn('assigned_to', function ($get_processing_invoices) {

                    $assigned_to = '';
                    $assigned_to =  User::select('name', 'role')->where('id', $get_processing_invoices->assigned_to)->first();

                    if (isset($assigned_to->name) && isset($assigned_to->role)) {
                        $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_to->role)->first();
                        return $assigned_to->name . '(' . $role->master_value . ')';
                    } else {

                        $empname = User::select('name', 'role')->where('id', $get_processing_invoices->assigned_to_checker)->first();
                        if (isset($empname->name) && isset($empname->role)) {
                            $role = DB::table('masters')->where('master_for', 1)->where('id', $empname->role)->first();
                            return  $empname ? $empname->name . '(' . $role->master_value . ')' : 'Not Available';
                        }
                    }
                })
                ->addColumn('status', function ($get_processing_invoices) {



                    $assigned_to = '';
                    if ($get_processing_invoices->status == 100) {
                        $assigned_to .= '<span class="badge badge-success font-size-12">QC Processed</span>';
                    } elseif ($get_processing_invoices->status == 8) {
                        $assigned_to .= '<span class="badge badge-soft-success font-size-12">Processed</span>';
                    } else {
                        if ($get_processing_invoices->reverted_by != null) {
                            $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->reverted_by)->first();
                            if (isset($assigned_role->name) && isset($assigned_role->role)) {
                                $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_role->role)->first();

                                $assigned_to .= '<span class="badge badge-soft-danger font-size-12">' . $role->alias_name .  '_Rejected</span>';
                            }
                        } else {

                            $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->assigned_to != null ? $get_processing_invoices->assigned_to : $get_processing_invoices->assigned_to_checker)->first();

                            if (isset($assigned_role->name) && isset($assigned_role->role)) {
                                $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_role->role)->first();
                                if ($role->alias_name == 'BM') {

                                    if ($get_processing_invoices->bm_id != null && $get_processing_invoices->ba_id) {
                                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $role->alias_name . '_Pending L2</span>';
                                    } else {
                                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $role->alias_name . '_Pending L1</span>';
                                    }
                                } else {
                                    $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $role->alias_name . '_Pending</span>';
                                }
                            }
                        }
                    }

                    return $assigned_to . '';
                })

                ->addColumn('completed_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->completed_date;
                    return $ticket_id . '';
                })
                ->addColumn('qc_mark', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qcmark;
                    return $ticket_id . '';
                })
                ->rawColumns(array(
                    'id',
                    'ticketid',
                    'vendor_name',
                    'vendor_code',
                    'invoice_no',
                    'payment_type',
                    'invoice_type',
                    'gst_applicable',
                    'invoice_amount',
                    'invoice_date',
                    'type',
                    'sap_po',
                    'sap_grn',
                    'gl',
                    'cost_centre',
                    'sap_ir',
                    'sap_ref',
                    // 'voucher_no',
                    'scanner_name',
                    'scanner_rev_date',
                    'scanner_proc_date',

                    'bm_l1_name',
                    'bm_li_rev_date',
                    'bm_l1_proc_date',

                    'ba1_name',
                    'ba1_rev_date',
                    'ba1_proc_date',

                    'bh_name',
                    'bh_rev_date',
                    'bh_proc_date',

                    'bm_l2_name',
                    'bm_l2_rev_date',
                    'bm_l2_proc_date',


                    'fs_name',
                    'fs_rev_date',
                    'fs_proc_date',

                    'fm_name',
                    'fm_rev_date',
                    'fm_proc_date',


                    'fc_name',
                    'fc_rev_date',
                    'fc_proc_date',



                    'qc_name',
                    'qc_rev_date',
                    'qc_proc_date',



                    // 'companyname',
                    "scanner_days", "bm_days", "ba1_days", "bh_days", "bm1_days", "fs_days", "fm_days", "fc_days", "qc_days", "pending_days",
                    'assigned_to', 'completed_date', 'qc_mark',
                    'ageing',
                    'status'
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function new_get_report_employee_claims(Request $req)
    {
        try {
            $get_processing_invoices = DB::table('invoices')
                ->join('new_mis_report_formulation', 'new_mis_report_formulation.invoice_id', '=', 'invoices.id')
                ->where('invoices.status', '!=', 0)->where('status', '!=', 1)->where('invoices.status', '>=', 1)
                ->where('invoices.deleted_at', null)
                ->where('invoices.category_id', 3)
                ->get();
            //  dd($get_processing_invoices);
            // ->whereBetween('completed_date', [$req->start, $req->end])
            return Datatables::of($get_processing_invoices)
                ->addColumn('id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->id;
                    return $ticket_id . '';
                })
                ->addColumn('ticketid', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ticket_id;
                    return $ticket_id . '';
                })
                ->addColumn('vendor_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->vendor_name;
                    if ($ticket_id == '') {
                        $ticket_id .= $get_processing_invoices->vendorname;
                    }
                    return $ticket_id . '';
                })->addColumn('vendor_code', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->vendor_code;
                    return $ticket_id . '';
                })->addColumn('invoice_no', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->invoice_no;
                    return $ticket_id . '';
                })
                ->addColumn('payment_type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->payment_type == 2 ? "Full Payment" : '';
                    return $ticket_id . '';
                })
                ->addColumn('invoice_type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->invoice_type == 1) {
                        $ticket_id .= "Reimbursement";
                    } elseif ($get_processing_invoices->invoice_type == 2) {
                        $ticket_id .= "Vendor Advance";
                    } elseif ($get_processing_invoices->invoice_type == 3) {
                        $ticket_id .= "Vendor Payment";
                    }elseif ($get_processing_invoices->invoice_type == 5) {
                        $ticket_id .= "NON-PO Vendor Payment";
                    } else {
                        $ticket_id .= "Employee Advance";
                    }
                    return $ticket_id . '';
                })
                ->addColumn('gst_applicable', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_gst_applicable == 1 ? 'YES' : 'NO';
                    return $ticket_id . '';
                })->addColumn('invoice_amount', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->invoice_amount;
                    return $ticket_id . '';
                })->addColumn('invoice_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->invoice_date;
                    return $ticket_id . '';
                })->addColumn('type', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_processing_invoices->po_type == 1) ? 'PO' : 'NON-PO';
                    return $ticket_id . '';
                })->addColumn('sap_po', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->sap_po);
                    return $ticket_id . '';
                })->addColumn('sap_grn', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->sap_grn);
                    return $ticket_id . '';
                })->addColumn('gl', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->gl_code);
                    return $ticket_id . '';
                })->addColumn('cost_centre', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->cost_center);
                    return $ticket_id . '';
                })->addColumn('sap_ir', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->sap_ir);
                    return $ticket_id . '';
                })->addColumn('sap_ref', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_processing_invoices->sap_ref);
                    return $ticket_id . '';
                })
                ->addColumn('scanner_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->scanner_proc_date != null) {
                        $scanner_name = DB::table('users')->find($get_processing_invoices->scanner_id != null ? $get_processing_invoices->scanner_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($scanner_name) ? $scanner_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('scanner_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_rev_date;
                    return $ticket_id . '';
                })->addColumn('scanner_proc_date', function ($get_processing_invoices) {

                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->scanner_proc_date;;
                    return $ticket_id . '';
                })
                ->addColumn('bm_l1_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->scanner_proc_date != null) {

                        $bm_name = DB::table('users')->find($get_processing_invoices->bm_id != null ? $get_processing_invoices->bm_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($bm_name->name) ? $bm_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('bm_li_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_rev_date;
                    return $ticket_id . '';
                })->addColumn('bm_l1_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm_proc_date;
                    return $ticket_id . '';
                })
                ->addColumn('ba1_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->bm_proc_date != null) {

                        $ba_name = DB::table('users')->find($get_processing_invoices->ba_id != null ? $get_processing_invoices->ba_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($ba_name->name) ? $ba_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('ba1_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ba_rev_date;
                    return $ticket_id . '';
                })->addColumn('ba1_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->ba_proc_date;;
                    return $ticket_id . '';
                })
                ->addColumn('bh_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->ba_proc_date != null && $get_processing_invoices->status != 8) {
                        $bh_name = DB::table('users')->find($get_processing_invoices->bh_id != null ? $get_processing_invoices->bh_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($bh_name->name) ? $bh_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('bh_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bh_rev_date;
                    return $ticket_id . '';
                })->addColumn('bh_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bh_proc_date;;
                    return $ticket_id . '';
                })
                ->addColumn('bm_l2_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->ba_proc_date != null) {
                        $bm_name = DB::table('users')->find($get_processing_invoices->bm_id != null ? $get_processing_invoices->bm_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($bm_name->name) ? $bm_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('bm_l2_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm1_rev_date;
                    return $ticket_id . '';
                })->addColumn('bm_l2_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->bm1_proc_date;
                    return $ticket_id . '';
                })
                ->addColumn('fs_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->bm1_proc_date != null) {
                        $fs_name = DB::table('users')->find($get_processing_invoices->fs_id != null ? $get_processing_invoices->fs_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($fs_name->name) ? $fs_name->name : '';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('fs_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fs_rev_date;
                    return $ticket_id . '';
                })
                ->addColumn('fs_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fs_proc_date;
                    return $ticket_id . '';
                })
                ->addColumn('fm_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->fs_proc_date != null) {
                        $fm_name = DB::table('users')->find($get_processing_invoices->fm_id != null ? $get_processing_invoices->fm_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($fm_name->name) ? $fm_name->name : '';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('fm_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_rev_date;
                    return $ticket_id . '';
                })->addColumn('fm_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fm_proc_date;
                    return $ticket_id . '';
                })
                ->addColumn('fc_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->fm_proc_date != null) {
                        $fc_name = DB::table('users')->find($get_processing_invoices->fc_id != null ? $get_processing_invoices->fc_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($fc_name->name) ? $fc_name->name : '';
                    }
                    return $ticket_id . '';
                })->addColumn('fc_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fc_proc_date;
                    return $ticket_id . '';
                })->addColumn('fc_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->fc_proc_date;
                    return $ticket_id . '';
                })
                ->addColumn('qc_name', function ($get_processing_invoices) {
                    $ticket_id = '';
                    if ($get_processing_invoices->fm_proc_date != null) {
                        $qc_name = DB::table('users')->find($get_processing_invoices->qc_id != null ? $get_processing_invoices->qc_id : $get_processing_invoices->assigned_to);
                        $ticket_id .= isset($qc_name->name) ? $qc_name->name : '';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('qc_rev_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qc_rev_date;
                    return $ticket_id . '';
                })->addColumn('qc_proc_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qc_proc_date;
                    return $ticket_id . '';
                })
                ->addColumn('scanner_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->scanner_rev_date != '') && ($get_processing_invoices->scanner_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->scanner_rev_date);
                        $end = Carbon::parse($get_processing_invoices->scanner_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ///////////////////////////////////////////////////////////////////////////////

                ->addColumn('bm_days', function ($get_processing_invoices) {

                    if (($get_processing_invoices->bm_rev_date != '') && ($get_processing_invoices->bm_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->bm_rev_date);
                        $end = Carbon::parse($get_processing_invoices->bm_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bm_rev_date != '') && ($get_processing_invoices->bm_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->bm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('ba1_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->ba_rev_date != '') && ($get_processing_invoices->ba_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->ba_rev_date);
                        $end = Carbon::parse($get_processing_invoices->ba_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->ba_rev_date != '') && ($get_processing_invoices->ba_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->ba_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('bh_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bh_rev_date != '') && ($get_processing_invoices->bh_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->bh_rev_date);
                        $end = Carbon::parse($get_processing_invoices->bh_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bh_rev_date != '') && ($get_processing_invoices->bh_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->bh_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('bm1_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bm1_rev_date != '') && ($get_processing_invoices->bm1_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->bm1_rev_date);
                        $end = Carbon::parse($get_processing_invoices->bm1_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bm1_rev_date != '') && ($get_processing_invoices->bm1_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->bm1_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('fs_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->fs_rev_date != '') && ($get_processing_invoices->fs_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fs_rev_date);
                        $end = Carbon::parse($get_processing_invoices->fs_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fs_rev_date != '') && ($get_processing_invoices->fs_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fs_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('fm_days', function ($get_processing_invoices) {
                    // dd($new_get_processing_invoices['fm_revdate'],$new_get_processing_invoices['fm_procdate']);
                    if (($get_processing_invoices->fm_rev_date != '') && ($get_processing_invoices->fm_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fm_rev_date);
                        $end = Carbon::parse($get_processing_invoices->fm_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fm_rev_date != '') && ($get_processing_invoices->fm_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('fc_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->fc_rev_date != '') && ($get_processing_invoices->fc_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fc_rev_date);
                        $end = Carbon::parse($get_processing_invoices->fc_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fc_rev_date != '') && ($get_processing_invoices->fc_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {

                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('qc_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->qc_rev_date != '') && ($get_processing_invoices->qc_proc_date != '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->qc_rev_date);
                        $end = Carbon::parse($get_processing_invoices->qc_proc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->qc_rev_date != '') && ($get_processing_invoices->qc_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->qc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';
                        return $assigned_to . '';
                    }
                })


                ///////////////////////////////////////////////////////////////////////////

                ->addColumn('pending_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bm_rev_date != '') && ($get_processing_invoices->bm_proc_date == '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->bm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->ba_rev_date != '') && ($get_processing_invoices->ba_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->ba_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bh_rev_date != '') && ($get_processing_invoices->bh_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bh_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bm1_rev_date != '') && ($get_processing_invoices->bm1_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->bm1_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fs_rev_date != '') && ($get_processing_invoices->fs_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fs_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fm_rev_date != '') && ($get_processing_invoices->fm_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fc_rev_date != '') && ($get_processing_invoices->fc_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->fc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->qc_rev_date != '') && ($get_processing_invoices->qc_proc_date == '') && ($get_processing_invoices->status != 100)) {


                        $start = Carbon::parse($get_processing_invoices->qc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        return $assigned_to . '';
                    }
                })
                ->addColumn('ageing', function ($get_processing_invoices) {
                    $assigned_to = '';

                    if (($get_processing_invoices->scanner_rev_date != '') && ($get_processing_invoices->scanner_proc_date == '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->scanner_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';

                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->bm_rev_date != '') && ($get_processing_invoices->bm_proc_date == '') && ($get_processing_invoices->status != 100)) {

                        $start = Carbon::parse($get_processing_invoices->bm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';

                    } elseif (($get_processing_invoices->ba_rev_date != '') && ($get_processing_invoices->ba_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->ba_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bh_rev_date != '') && ($get_processing_invoices->bh_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->bh_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->bm1_rev_date != '') && ($get_processing_invoices->bm1_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->bm1_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fs_rev_date != '') && ($get_processing_invoices->fs_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fs_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fm_rev_date != '') && ($get_processing_invoices->fm_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fm_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->fc_rev_date != '') && ($get_processing_invoices->fc_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->fc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->qc_rev_date != '') && ($get_processing_invoices->qc_proc_date == '') && ($get_processing_invoices->status != 100)) {
                        $start = Carbon::parse($get_processing_invoices->qc_rev_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }else{
                        return  '';
                    }
                })
                ->addColumn('assigned_to', function ($get_processing_invoices) {
                    $assigned_to = '';
                    $assigned_to =  User::select('name', 'role')->where('id', $get_processing_invoices->assigned_to)->first();
                    if (isset($assigned_to->name) && isset($assigned_to->role)) {
                        $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_to->role)->first();
                        return $assigned_to->name . '(' . $role->master_value . ')';
                    } else {
                        $empname = User::select('name', 'role')->where('id', $get_processing_invoices->assigned_to_checker)->first();
                        if (isset($empname->name) && isset($empname->role)) {
                            $role = DB::table('masters')->where('master_for', 1)->where('id', $empname->role)->first();
                            return  $empname ? $empname->name . '(' . $role->master_value . ')' : 'Not Available';
                        }
                    }
                })
                ->addColumn('status', function ($get_processing_invoices) {
                    $assigned_to = '';
                    if ($get_processing_invoices->status == 100) {
                        $assigned_to .= '<span class="badge badge-success font-size-12">QC Processed</span>';
                    } elseif ($get_processing_invoices->status == 8) {
                        $assigned_to .= '<span class="badge badge-soft-success font-size-12">Processed</span>';
                    } else {
                        if ($get_processing_invoices->reverted_by != null) {
                            $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->reverted_by)->first();
                            if (isset($assigned_role->name) && isset($assigned_role->role)) {
                                $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_role->role)->first();

                                $assigned_to .= '<span class="badge badge-soft-danger font-size-12">' . $role->alias_name .  '_Rejected</span>';
                            }
                        } else {
                            $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->assigned_to != null ? $get_processing_invoices->assigned_to : $get_processing_invoices->assigned_to_checker)->first();
                            if (isset($assigned_role->name) && isset($assigned_role->role)) {
                                $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_role->role)->first();
                                if ($role->alias_name == 'BM') {

                                    if ($get_processing_invoices->bm_id != null && $get_processing_invoices->ba_id) {
                                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $role->alias_name . '_Pending L2</span>';
                                    } else {
                                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $role->alias_name . '_Pending L1</span>';
                                    }
                                } else {
                                    $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $role->alias_name . '_Pending</span>';
                                }
                            }
                        }
                    }
                    return $assigned_to . '';
                })
                ->addColumn('completed_date', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->completed_date;
                    return $ticket_id . '';
                })
                ->addColumn('qc_mark', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->qcmark;
                    return $ticket_id . '';
                })
                ->addColumn('channel', function ($get_processing_invoices) {
                    // $channel = '';
                    // if ($get_processing_invoices->revert_status == '1') {
                    //     $channel .= '<span class="badge badge-soft-danger font-size-12">Red Channel</span>';
                    // } else {
                    //     if ($get_processing_invoices->status == '1') {
                    //         $channel .= '<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    //     } else if ($get_processing_invoices->status >= '2') {
                    //         if ($get_processing_invoices->status == '100') {
                    //             $channel .= '<span class="badge badge-success font-size-12">Green Channel</span>';
                    //         } else {
                    //             $channel .= '<span class="badge badge-warning font-size-12">Yellow Channel</span>';
                    //         }
                    //     }
                    // }
                    // return $channel . '';

                     $channel = '';
                    if ($get_processing_invoices->status == 100) {
                        $channel .= '<span class="badge badge-soft-success font-size-12">Green Channel</span>';
                    } elseif ($get_processing_invoices->status == 8) {
                        $channel .= '<span class="badge badge-soft-success font-size-12">Green Channel</span>';
                    } else {
                        if ($get_processing_invoices->reverted_by != null) {
                            $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->reverted_by)->first();
                            if (isset($assigned_role->name) && isset($assigned_role->role)) {
                                $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_role->role)->first();

                                $channel .= '<span class="badge badge-soft-danger font-size-12">Red Channel</span>';
                            }
                        } else {
                            $assigned_role =  User::select('name', 'role')->where('id', $get_processing_invoices->assigned_to != null ? $get_processing_invoices->assigned_to : $get_processing_invoices->assigned_to_checker)->first();
                            if (isset($assigned_role->name) && isset($assigned_role->role)) {
                                $role = DB::table('masters')->where('master_for', 1)->where('id', $assigned_role->role)->first();
                                if ($role->alias_name == 'BM') {

                                    if ($get_processing_invoices->bm_id != null && $get_processing_invoices->ba_id) {
                                        $channel .= '<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                                    } else {
                                        $channel .= '<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                                    }
                                } else {
                                    $channel .= '<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                                }
                            }
                        }
                    }
                    return $channel . '';
                })
                ->rawColumns(array(
                    'id',
                    'ticketid',
                    'vendor_name',
                    'vendor_code',
                    'invoice_no',
                    'payment_type',
                    'invoice_type',
                    'gst_applicable',
                    'invoice_amount',
                    'invoice_date',
                    'type',
                    'sap_po',
                    'sap_grn',
                    'gl',
                    'cost_centre',
                    'sap_ir',
                    'sap_ref',
                    // 'voucher_no',
                    'scanner_name',
                    'scanner_rev_date',
                    'scanner_proc_date',

                    'bm_l1_name',
                    'bm_li_rev_date',
                    'bm_l1_proc_date',

                    'ba1_name',
                    'ba1_rev_date',
                    'ba1_proc_date',

                    'bh_name',
                    'bh_rev_date',
                    'bh_proc_date',

                    'bm_l2_name',
                    'bm_l2_rev_date',
                    'bm_l2_proc_date',


                    'fs_name',
                    'fs_rev_date',
                    'fs_proc_date',

                    'fm_name',
                    'fm_rev_date',
                    'fm_proc_date',


                    'fc_name',
                    'fc_rev_date',
                    'fc_proc_date',



                    'qc_name',
                    'qc_rev_date',
                    'qc_proc_date',



                    // 'companyname',
                    "scanner_days", "bm_days", "ba1_days", "bh_days", "bm1_days", "fs_days", "fm_days", "fc_days", "qc_days", "pending_days",
                    'assigned_to', 'completed_date', 'qc_mark',
                    'ageing',
                    'status',
                    'channel',
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    // function data_make()
    // {
    //     $request=DB::table('requestor_tickets')->get();

    //     foreach($request as $data)
    //     {
    //         $reqdata = array(
    //             'req_id' => $data->req_id,
    //             'created_by' => $data->created_by,
    //             'created_date' => $data->created_at,
    //             'assigned_to' =>  $data->assigned_to,
    //             'supervisor_id' => $data->supervisor_id,
    //             'dh_id' =>  $data->dh_id,
    //             'purchasebm_id'=> $data->purchasebm_id,
    //             'bh_id'=>$data->bh_id,
    //         );
    //         DB::table('new_requestor_tickets_mis')->insert($reqdata);

    //         $invoice=DB::table('invoices')->where('ticket_id',$data->req_id)->first();

    //         if($invoice)
    //         {
    //             $report=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->get();
    //             // dd($report);
    //             if($report)
    //             {
    //                 foreach($report as $val)
    //                 {
    //                     if($val->role == "scanner" )
    //                     {
    //                         $active=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->where('role','scanner')->first();
    //                         if($active)
    //                         {
    //                             $reqdata_update = array(
    //                                 'poqc_to_scaner' => $active->created_at,
    //                                 'assigned_to' =>  $active->user_id,
    //                                 'status' => 8,
    //                             );
    //                         }
    //                         else{
    //                             $reqdata_update = array(
    //                                 'poqc_to_scaner' => '',
    //                             );
    //                         }
    //                         DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //                     }
    //                     if($val->role == "Business-Manager" )
    //                     {
    //                         $active=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->where('role','Business-Manager')->first();
    //                         if($active)
    //                         {
    //                             $reqdata_update = array(
    //                                 'scaner_to_bm_date' => $active->created_at,
    //                                 'assigned_to' =>  $active->user_id,
    //                                 'status' => 9,
    //                             );
    //                         }
    //                         else{
    //                             $reqdata_update = array(
    //                                 'scaner_to_bm_date' => '',
    //                             );
    //                         }
    //                         DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //                     }
    //                     if($val->role == "Business-Approver" )
    //                     {
    //                         $active=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->where('role','Business-Approver')->first();
    //                         if($active)
    //                         {
    //                             $reqdata_update = array(
    //                                 'bm_to_ba_date' => $active->created_at,
    //                                 'assigned_to' =>  $active->user_id,
    //                                 'status' => 10,
    //                             );
    //                         }
    //                         else{
    //                             $reqdata_update = array(
    //                                 'bm_to_ba_date' => '',
    //                             );
    //                         }
    //                         DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //                     }
    //                     if($val->role == "Business-Manager" )
    //                     {
    //                         $active=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->where('role','Business-Manager')->first();
    //                         if($active)
    //                         {
    //                             $reqdata_update = array(
    //                                 'assigned_to' =>  $active->user_id,
    //                                 'ba_to_bm' => $active->created_at,
    //                                 'status' => 11,
    //                             );
    //                         }
    //                         else{
    //                             $reqdata_update = array(
    //                                 'ba_to_bm' => '',
    //                             );
    //                         }
    //                         DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //                     }
    //                     if($val->role == "Finance-sorter" )
    //                     {
    //                         $active=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->where('role','Finance-sorter')->first();
    //                         if($active)
    //                         {
    //                             $reqdata_update = array(
    //                                 'assigned_to' =>  $active->user_id,
    //                                 'bm_to_fs_date' => $active->created_at,
    //                                 'status' => 12,
    //                             );
    //                         }
    //                         else{
    //                             $reqdata_update = array(
    //                                 'bm_to_fs_date' => '',
    //                             );
    //                         }
    //                         DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //                     }
    //                     if($val->role == "Finance-Maker" )
    //                     {
    //                         $active=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->where('role','Finance-Maker')->first();
    //                         if($active)
    //                         {
    //                             $reqdata_update = array(
    //                                 'assigned_to' =>  $active->user_id,
    //                                 'fs_to_fm_date' => $active->created_at,
    //                                 'status' => 13,
    //                             );
    //                         }
    //                         else{
    //                             $reqdata_update = array(
    //                                 'fs_to_fm_date' => '',
    //                             );
    //                         }
    //                         DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //                     }
    //                     if($val->role == "Finance-Checker" )
    //                     {
    //                         $active=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->where('role','Finance-Checker')->first();
    //                         if($active)
    //                         {
    //                             $reqdata_update = array(
    //                                 'assigned_to' =>  $active->user_id,
    //                                 'fm_to_fc_date' => $active->created_at,
    //                                 'status' => 14,
    //                             );
    //                         }
    //                         else{
    //                             $reqdata_update = array(
    //                                 'fm_to_fc_date' => '',
    //                             );
    //                         }
    //                         DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //                     }
    //                     if($val->role == "QC" )
    //                     {
    //                         $active=DB::table('invoice_activities')->where('invoice_id',$invoice->id)->where('role','QC')->first();
    //                         if($active)
    //                         {
    //                             $reqdata_update = array(
    //                                 'assigned_to' =>  $active->user_id,
    //                                 'fc_to_qc_date' => $active->created_at,
    //                                 'status' => 15,
    //                                 'complete_date'=>$active->created_at,
    //                             );
    //                         }
    //                         else{
    //                             $reqdata_update = array(
    //                                 'fc_to_qc_date' => '',
    //                             );
    //                         }
    //                         DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //                     }


    //                 }
    //                 // $reqdata_update = array(
    //                 //     // 'poqc_to_scaner' => $report->scanner_rev_date,
    //                 //     // 'scaner_to_bm_date' => $report->bm_rev_date,
    //                 //     // 'bm_to_ba_date' => $report->ba_rev_date,
    //                 //     // 'ba_to_bm' =>  $report->bm1_rev_date,
    //                 //     // 'bm_to_fs_date' => $report->fs_rev_date,
    //                 //     // 'fs_to_fm_date' =>  $report->fm_rev_date,
    //                 //     // 'fm_to_fc_date'=> $report->fc_rev_date,
    //                 //     // 'fc_to_qc_date'=>$report->qc_rev_date,
    //                 // );
    //                 // DB::table('new_requestor_tickets_mis')->where('req_id',$data->req_id)->update($reqdata_update);
    //             }

    //         }
    //     }
    // }

    public function new_get_requestor_report_datefileterdataxlx_user(Request $req)
    {
        try {
            $get_processing_invoices = DB::table('new_requestor_tickets_mis')
                ->orderBy('id', 'DESC')
                ->get();

            return Datatables::of($get_processing_invoices)
                ->addIndexColumn()
                ->addColumn('req_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->req_id;
                    return $ticket_id . '';
                })
                ->addColumn('created_by', function ($get_processing_invoices) {
                    if($get_processing_invoices->created_by)
                    {
                        $create=User::where('id',$get_processing_invoices->created_by)->first();
                        $created_by = $create->name ;
                    }
                    else{
                        $created_by ="-";
                    }
                    return $created_by ;
                })
                ->addColumn('supervisor_id', function ($get_processing_invoices) {
                    if($get_processing_invoices->supervisor_id)
                    {

                        $create=User::where('id',$get_processing_invoices->supervisor_id)->first();
                        $supervisor_id = $create->name ;
                    }
                    else{
                        $supervisor_id ="-";
                    }
                    return $supervisor_id ;

                })->addColumn('dh_id', function ($get_processing_invoices) {
                    if($get_processing_invoices->dh_id)
                    {

                        $create=User::where('id',$get_processing_invoices->dh_id)->first();
                         $dh_id = $create->name  ;
                    }
                    else{
                        $dh_id = "-";

                    }
                    return $dh_id ;
                })->addColumn('purchasebm_id', function ($get_processing_invoices) {
                    if($get_processing_invoices->purchasebm_id)
                    {

                        $create=User::where('id',$get_processing_invoices->purchasebm_id)->first();
                        $purchasebm_id = $create->name ;
                    }
                    else{
                        $purchasebm_id = "-";
                    }
                    return $purchasebm_id ;
                })
                ->addColumn('bh_id', function ($get_processing_invoices) {
                    if($get_processing_invoices->bh_id)
                    {

                        $create=User::where('id',$get_processing_invoices->bh_id)->first();
                        $bh_id = $create->name ;
                    }
                    else{
                        $bh_id = "-";
                    }
                    return $bh_id ;
                })
                ->addColumn('created_date', function ($get_processing_invoices) {
                    $created_date = '';
                    $created_date .= $get_processing_invoices->created_date;
                    return $created_date . '';
                })
                ->addColumn('request_to_sup_date', function ($get_processing_invoices) {
                    $request_to_sup_date = '';
                    $request_to_sup_date .= $get_processing_invoices->request_to_sup_date;
                    return $request_to_sup_date . '';
                })->addColumn('sup_to_dh_date', function ($get_processing_invoices) {
                    $sup_to_dh_date = '';
                    $sup_to_dh_date .= $get_processing_invoices->sup_to_dh_date;
                    return $sup_to_dh_date . '';
                })->addColumn('dh_to_pbm_date', function ($get_processing_invoices) {
                    $dh_to_pbm_date = '';
                    $dh_to_pbm_date .= $get_processing_invoices->dh_to_pbm_date;
                    return $dh_to_pbm_date . '';
                })->addColumn('pbm_to_bh_date', function ($get_processing_invoices) {
                    $pbm_to_bh_date = '';
                    $pbm_to_bh_date .= $get_processing_invoices->pbm_to_bh_date;
                    return $pbm_to_bh_date . '';
                })->addColumn('pbm_to_dh_date', function ($get_processing_invoices) {
                    $pbm_to_dh_date = '';
                    $pbm_to_dh_date .= $get_processing_invoices->pbm_to_dh_date;
                    return $pbm_to_dh_date . '';
                })->addColumn('dh_to_bh_date', function ($get_processing_invoices) {
                    $dh_to_bh_date = '';
                    $dh_to_bh_date .= $get_processing_invoices->dh_to_bh_date;
                    return $dh_to_bh_date . '';
                })->addColumn('dh_to_pbm_return_date', function ($get_processing_invoices) {
                    $dh_to_pbm_return_date = '';
                    $dh_to_pbm_return_date .= $get_processing_invoices->dh_to_pbm_return_date;
                    return $dh_to_pbm_return_date . '';
                })->addColumn('pbm_to_poqu_date', function ($get_processing_invoices) {
                    $pbm_to_poqu_date = '';
                    $pbm_to_poqu_date .= ucfirst($get_processing_invoices->pbm_to_poqu_date);
                    return $pbm_to_poqu_date . '';
                })->addColumn('bh_to_pbm_date', function ($get_processing_invoices) {
                    $bh_to_pbm_date = '';
                    $bh_to_pbm_date .= ucfirst($get_processing_invoices->bh_to_pbm_date);
                    return $bh_to_pbm_date . '';
                })->addColumn('bh_to_poqc', function ($get_processing_invoices) {
                    $bh_to_poqc = '';
                    $bh_to_poqc .= ucfirst($get_processing_invoices->bh_to_poqc);
                    return $bh_to_poqc . '';
                })
                ->addColumn('poqc_to_scaner', function ($get_processing_invoices) {
                    $poqc_to_scaner = '';
                    $poqc_to_scaner .= ucfirst($get_processing_invoices->poqc_to_scaner);
                    return $poqc_to_scaner . '';
                })
                ->addColumn('supervisor_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->created_date != '') && ($get_processing_invoices->request_to_sup_date != '')){

                        $start = Carbon::parse($get_processing_invoices->created_date);
                        $end = Carbon::parse($get_processing_invoices->request_to_sup_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('sup_to_dh_days_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->request_to_sup_date != '') && ($get_processing_invoices->sup_to_dh_date != '')){

                        $start = Carbon::parse($get_processing_invoices->request_to_sup_date);
                        $end = Carbon::parse($get_processing_invoices->sup_to_dh_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('dh_to_pbm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->sup_to_dh_date != '') && ($get_processing_invoices->dh_to_pbm_date != '')){

                        $start = Carbon::parse($get_processing_invoices->sup_to_dh_date);
                        $end = Carbon::parse($get_processing_invoices->dh_to_pbm_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('pbm_to_bh_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->dh_to_pbm_date != '') && ($get_processing_invoices->pbm_to_bh_date != '')){

                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_date);
                        $end = Carbon::parse($get_processing_invoices->pbm_to_bh_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('pbm_to_dh_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->dh_to_pbm_date != '') && ($get_processing_invoices->pbm_to_dh_date != '')){

                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_date);
                        $end = Carbon::parse($get_processing_invoices->pbm_to_dh_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('dh_to_bh_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->pbm_to_dh_date != '') && ($get_processing_invoices->dh_to_bh_date != '')){

                        $start = Carbon::parse($get_processing_invoices->pbm_to_dh_date);
                        $end = Carbon::parse($get_processing_invoices->dh_to_bh_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('dh_to_pbm_return_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->pbm_to_dh_date != '') && ($get_processing_invoices->dh_to_pbm_return_date != '')){

                        $start = Carbon::parse($get_processing_invoices->pbm_to_dh_date);
                        $end = Carbon::parse($get_processing_invoices->dh_to_pbm_return_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('pbm_to_poqu_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->dh_to_pbm_return_date != '') && ($get_processing_invoices->pbm_to_poqu_date != '')){

                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_return_date);
                        $end = Carbon::parse($get_processing_invoices->pbm_to_poqu_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('bh_to_pbm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->dh_to_bh_date != '') && ($get_processing_invoices->bh_to_pbm_date != '')){

                        $start = Carbon::parse($get_processing_invoices->dh_to_bh_date);
                        $end = Carbon::parse($get_processing_invoices->bh_to_pbm_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('bh_to_poqc_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bh_to_pbm_date != '') && ($get_processing_invoices->pbm_to_poqu_date != '')){

                        $start = Carbon::parse($get_processing_invoices->bh_to_pbm_date);
                        $end = Carbon::parse($get_processing_invoices->pbm_to_poqu_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                //
                ->addColumn('scaner_to_bm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->poqc_to_scaner != '') && ($get_processing_invoices->scaner_to_bm_date != '')){

                        $start = Carbon::parse($get_processing_invoices->poqc_to_scaner);
                        $end = Carbon::parse($get_processing_invoices->scaner_to_bm_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('bm_to_ba_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->scaner_to_bm_date != '') && ($get_processing_invoices->bm_to_ba_date != '')){

                        $start = Carbon::parse($get_processing_invoices->scaner_to_bm_date);
                        $end = Carbon::parse($get_processing_invoices->bm_to_ba_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('ba_to_bm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bm_to_ba_date != '') && ($get_processing_invoices->ba_to_bm != '')){

                        $start = Carbon::parse($get_processing_invoices->bm_to_ba_date);
                        $end = Carbon::parse($get_processing_invoices->ba_to_bm);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('bm_to_fs_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->ba_to_bm != '') && ($get_processing_invoices->bm_to_fs_date != '')){

                        $start = Carbon::parse($get_processing_invoices->ba_to_bm);
                        $end = Carbon::parse($get_processing_invoices->bm_to_fs_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('fs_to_fm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bm_to_fs_date != '') && ($get_processing_invoices->fs_to_fm_date != '')){

                        $start = Carbon::parse($get_processing_invoices->bm_to_fs_date);
                        $end = Carbon::parse($get_processing_invoices->fs_to_fm_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('fm_to_fc_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->fs_to_fm_date != '') && ($get_processing_invoices->fm_to_fc_date != '')){

                        $start = Carbon::parse($get_processing_invoices->fs_to_fm_date);
                        $end = Carbon::parse($get_processing_invoices->fm_to_fc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('fc_to_qc_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->fm_to_fc_date != '') && ($get_processing_invoices->fc_to_qc_date != '')){

                        $start = Carbon::parse($get_processing_invoices->fm_to_fc_date);
                        $end = Carbon::parse($get_processing_invoices->fc_to_qc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                //
                ->addColumn('ageing', function ($get_processing_invoices) {
                    $assigned_to = '';

                    if (($get_processing_invoices->created_date != '') && ($get_processing_invoices->request_to_sup_date == '')  && ($get_processing_invoices->status != 15)) {

                        $start = Carbon::parse($get_processing_invoices->created_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->request_to_sup_date != '') && ($get_processing_invoices->sup_to_dh_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->request_to_sup_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->sup_to_dh_date != '') && ($get_processing_invoices->dh_to_pbm_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->sup_to_dh_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->dh_to_pbm_date != '') && ($get_processing_invoices->pbm_to_dh_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->pbm_to_dh_date != '') && ($get_processing_invoices->dh_to_pbm_return_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->pbm_to_dh_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->dh_to_bh_date != '') && ($get_processing_invoices->bh_to_pbm_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->dh_to_bh_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    }elseif (($get_processing_invoices->pbm_to_poqu_date != '') && ($get_processing_invoices->poqc_to_scaner != '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->pbm_to_poqu_date);
                        $end = Carbon::parse($get_processing_invoices->poqc_to_scaner);
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->dh_to_pbm_return_date != '') && ($get_processing_invoices->pbm_to_poqu_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_return_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }  elseif (($get_processing_invoices->pbm_to_poqu_date != '') && ($get_processing_invoices->poqc_to_scaner == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->pbm_to_poqu_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    //
                    elseif (($get_processing_invoices->poqc_to_scaner != '') && ($get_processing_invoices->scaner_to_bm_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->poqc_to_scaner);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->scaner_to_bm_date != '') && ($get_processing_invoices->bm_to_ba_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->scaner_to_bm_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->bm_to_ba_date != '') && ($get_processing_invoices->ba_to_bm == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->bm_to_ba_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->ba_to_bm != '') && ($get_processing_invoices->bm_to_fs_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->ba_to_bm);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->bm_to_fs_date != '') && ($get_processing_invoices->fs_to_fm_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->bm_to_fs_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->fs_to_fm_date != '') && ($get_processing_invoices->fm_to_fc_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->fs_to_fm_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->fm_to_fc_date != '') && ($get_processing_invoices->fc_to_qc_date == '')) {


                        $start = Carbon::parse($get_processing_invoices->fm_to_fc_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }

                })
                ->addColumn('current_status',function ($get_processing_invoices) {
                    $status ='';
                    if($get_processing_invoices->status == 2)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.'(Supervisor)</span>';
                    }
                    else if($get_processing_invoices->status == 3)
                    {
                        if($get_processing_invoices->purchasebm_id)
                        {
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $status .='<span class="badge badge-success font-size-12">'.$user->name.'(PBM)</span>';
                        }
                        else{
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $status .='<span class="badge badge-success font-size-12">'.$user->name.'(Division Head)</span>';
                        }
                    }
                    else if($get_processing_invoices->status == 4)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (Division Head)</span>';
                    }
                    else if($get_processing_invoices->status == 5)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.'(PBM)</span>';
                    }
                    else if($get_processing_invoices->status == 6)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.'(POQC)</span>';
                    }
                    else if($get_processing_invoices->status == 7)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (Scaner)</span>';
                    }
                    else if($get_processing_invoices->status == 8)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (BM)</span>';
                    }
                    else if($get_processing_invoices->status == 9)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (BA)</span>';
                    }
                    else if($get_processing_invoices->status == 10)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (BM)</span>';
                    }
                    else if($get_processing_invoices->status == 11)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (FS)</span>';
                    }
                    else if($get_processing_invoices->status == 12)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (FM)</span>';
                    }
                    else if($get_processing_invoices->status == 13)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'. $user->name.' (FC)</span>';
                    }
                    else if($get_processing_invoices->status == 14)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'. $user->name.'(QC)</span>';
                    }
                    else if($get_processing_invoices->status == 15)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">Ticket Complete</span>';
                    }
                    else{
                        // $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12"> Pending....</span>';
                    }
                    return $status .'';
                })
                ->addColumn('status',function ($get_processing_invoices) {
                    $status ='';
                    if($get_processing_invoices->status == 2)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">Supervisor_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 3)
                    {
                        if($get_processing_invoices->purchasebm_id)
                        {
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $status .='<span class="badge badge-success font-size-12">PBM_Pending</span>';
                        }
                        else{
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $status .='<span class="badge badge-success font-size-12">DH_Pending</span>';
                        }
                    }
                    else if($get_processing_invoices->status == 4)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">DH_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 5)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">PBM_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 6)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">POQC_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 7)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">Scaner_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 8)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">BM_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 9)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">BA_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 10)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">BM_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 11)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">FS_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 12)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">FM_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 13)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">FC_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 14)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">QC_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 15)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">Complete</span>';
                    }
                    else{
                        // $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12"> Pending....</span>';
                    }
                    return $status .'';
                })
                ->rawColumns(array(
                    'req_id',
                    'created_by',
                    'supervisor_id',
                    'dh_id',
                    'purchasebm_id',
                    'bh_id',
                    'created_date',
                    'request_to_sup_date',
                    'sup_to_dh_date',
                    'dh_to_pbm_date',
                    'pbm_to_bh_date',
                    'pbm_to_dh_date',
                    'dh_to_bh_date',
                    'dh_to_pbm_return_date',
                    'pbm_to_poqu_date',
                    'bh_to_pbm_date',
                    'bh_to_poqc',
                    'poqc_to_scaner',
                    'supervisor_days',
                    'sup_to_dh_days_diff',
                    'dh_to_pbm_date_diff',

                    'pbm_to_bh_date_diff',
                    'pbm_to_dh_date_diff',
                    'dh_to_bh_date_diff',
                    'dh_to_pbm_return_date_diff',
                    'pbm_to_poqu_date_diff',
                    'bh_to_pbm_date_diff',
                    'bh_to_poqc_diff',
                    'scaner_to_bm_date_diff',
                    'bm_to_ba_date_diff',
                    'ba_to_bm_date_diff',
                    'bm_to_fs_date_diff',
                    'fs_to_fm_date_diff',
                    'fm_to_fc_date_diff',
                    'fc_to_qc_date_diff',
                    'ageing',
                    'current_status',
                    'status',
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function new_get_requestor_report_emp_claims_user(Request $req)
    {
        try {
            $get_processing_invoices = DB::table('new_requestor_tickets_mis')
            ->leftJoin('invoices','invoices.ticket_id','=','new_requestor_tickets_mis.req_id')
            ->select('new_requestor_tickets_mis.*','invoices.ticket_id')
            ->where('invoices.category_id', '3')
            ->orderBy('id', 'DESC')
            ->get();
            // dd($get_processing_invoices);

            return Datatables::of($get_processing_invoices)
                ->addIndexColumn()
                ->addColumn('req_id', function ($get_processing_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_processing_invoices->req_id;
                    return $ticket_id . '';
                })
                ->addColumn('created_by', function ($get_processing_invoices) {
                    if($get_processing_invoices->created_by)
                    {
                        $create=User::where('id',$get_processing_invoices->created_by)->first();
                        $created_by = $create->name;
                    }
                    else{
                        $created_by ="-";
                    }
                    return $created_by ;
                })
                ->addColumn('supervisor_id', function ($get_processing_invoices) {
                    if($get_processing_invoices->supervisor_id)
                    {

                        $create=User::where('id',$get_processing_invoices->supervisor_id)->first();
                        $supervisor_id = $create->name;
                    }
                    else{
                        $supervisor_id ="-";
                    }
                    return $supervisor_id ;

                })->addColumn('dh_id', function ($get_processing_invoices) {
                    if($get_processing_invoices->dh_id)
                    {

                        $create=User::where('id',$get_processing_invoices->dh_id)->first();
                         $dh_id = $create->name;
                    }
                    else{
                        $dh_id = "-";

                    }
                    return $dh_id ;
                })->addColumn('purchasebm_id', function ($get_processing_invoices) {
                    if($get_processing_invoices->purchasebm_id)
                    {

                        $create=User::where('id',$get_processing_invoices->purchasebm_id)->first();
                        $purchasebm_id = $create->name;
                    }
                    else{
                        $purchasebm_id = "-";
                    }
                    return $purchasebm_id ;
                })
                ->addColumn('bh_id', function ($get_processing_invoices) {
                    if($get_processing_invoices->bh_id)
                    {

                        $create=User::where('id',$get_processing_invoices->bh_id)->first();
                        $bh_id = $create->name;
                    }
                    else{
                        $bh_id = "-";
                    }
                    return $bh_id ;
                })
                ->addColumn('created_date', function ($get_processing_invoices) {
                    $created_date = '';
                    $created_date .= $get_processing_invoices->created_date;
                    return $created_date . '';
                })
                ->addColumn('request_to_sup_date', function ($get_processing_invoices) {
                    $request_to_sup_date = '';
                    $request_to_sup_date .= $get_processing_invoices->request_to_sup_date;
                    return $request_to_sup_date . '';
                })->addColumn('sup_to_dh_date', function ($get_processing_invoices) {
                    $sup_to_dh_date = '';
                    $sup_to_dh_date .= $get_processing_invoices->sup_to_dh_date;
                    return $sup_to_dh_date . '';
                })->addColumn('dh_to_pbm_date', function ($get_processing_invoices) {
                    $dh_to_pbm_date = '';
                    $dh_to_pbm_date .= $get_processing_invoices->dh_to_pbm_date;
                    return $dh_to_pbm_date . '';
                })->addColumn('pbm_to_bh_date', function ($get_processing_invoices) {
                    $pbm_to_bh_date = '';
                    $pbm_to_bh_date .= $get_processing_invoices->pbm_to_bh_date;
                    return $pbm_to_bh_date . '';
                })->addColumn('pbm_to_dh_date', function ($get_processing_invoices) {
                    $pbm_to_dh_date = '';
                    $pbm_to_dh_date .= $get_processing_invoices->pbm_to_dh_date;
                    return $pbm_to_dh_date . '';
                })->addColumn('dh_to_bh_date', function ($get_processing_invoices) {
                    $dh_to_bh_date = '';
                    $dh_to_bh_date .= $get_processing_invoices->dh_to_bh_date;
                    return $dh_to_bh_date . '';
                })->addColumn('dh_to_pbm_return_date', function ($get_processing_invoices) {
                    $dh_to_pbm_return_date = '';
                    $dh_to_pbm_return_date .= $get_processing_invoices->dh_to_pbm_return_date;
                    return $dh_to_pbm_return_date . '';
                })->addColumn('pbm_to_poqu_date', function ($get_processing_invoices) {
                    $pbm_to_poqu_date = '';
                    $pbm_to_poqu_date .= ucfirst($get_processing_invoices->pbm_to_poqu_date);
                    return $pbm_to_poqu_date . '';
                })->addColumn('bh_to_pbm_date', function ($get_processing_invoices) {
                    $bh_to_pbm_date = '';
                    $bh_to_pbm_date .= ucfirst($get_processing_invoices->bh_to_pbm_date);
                    return $bh_to_pbm_date . '';
                })->addColumn('bh_to_poqc', function ($get_processing_invoices) {
                    $bh_to_poqc = '';
                    $bh_to_poqc .= ucfirst($get_processing_invoices->bh_to_poqc);
                    return $bh_to_poqc . '';
                })
                ->addColumn('poqc_to_scaner', function ($get_processing_invoices) {
                    $poqc_to_scaner = '';
                    $poqc_to_scaner .= ucfirst($get_processing_invoices->poqc_to_scaner);
                    return $poqc_to_scaner . '';
                })
                ->addColumn('supervisor_days', function ($get_processing_invoices) {
                    if (($get_processing_invoices->created_date != '') && ($get_processing_invoices->request_to_sup_date != '')){

                        $start = Carbon::parse($get_processing_invoices->created_date);
                        $end = Carbon::parse($get_processing_invoices->request_to_sup_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('sup_to_dh_days_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->request_to_sup_date != '') && ($get_processing_invoices->sup_to_dh_date != '')){

                        $start = Carbon::parse($get_processing_invoices->request_to_sup_date);
                        $end = Carbon::parse($get_processing_invoices->sup_to_dh_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('dh_to_pbm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->sup_to_dh_date != '') && ($get_processing_invoices->dh_to_pbm_date != '')){

                        $start = Carbon::parse($get_processing_invoices->sup_to_dh_date);
                        $end = Carbon::parse($get_processing_invoices->dh_to_pbm_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('pbm_to_bh_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->dh_to_pbm_date != '') && ($get_processing_invoices->pbm_to_bh_date != '')){

                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_date);
                        $end = Carbon::parse($get_processing_invoices->pbm_to_bh_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('pbm_to_dh_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->dh_to_pbm_date != '') && ($get_processing_invoices->pbm_to_dh_date != '')){

                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_date);
                        $end = Carbon::parse($get_processing_invoices->pbm_to_dh_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('dh_to_bh_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->pbm_to_dh_date != '') && ($get_processing_invoices->dh_to_bh_date != '')){

                        $start = Carbon::parse($get_processing_invoices->pbm_to_dh_date);
                        $end = Carbon::parse($get_processing_invoices->dh_to_bh_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('dh_to_pbm_return_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->pbm_to_dh_date != '') && ($get_processing_invoices->dh_to_pbm_return_date != '')){

                        $start = Carbon::parse($get_processing_invoices->pbm_to_dh_date);
                        $end = Carbon::parse($get_processing_invoices->dh_to_pbm_return_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('pbm_to_poqu_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->dh_to_pbm_return_date != '') && ($get_processing_invoices->pbm_to_poqu_date != '')){

                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_return_date);
                        $end = Carbon::parse($get_processing_invoices->pbm_to_poqu_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('bh_to_pbm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->dh_to_bh_date != '') && ($get_processing_invoices->bh_to_pbm_date != '')){

                        $start = Carbon::parse($get_processing_invoices->dh_to_bh_date);
                        $end = Carbon::parse($get_processing_invoices->bh_to_pbm_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('bh_to_poqc_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bh_to_pbm_date != '') && ($get_processing_invoices->pbm_to_poqu_date != '')){

                        $start = Carbon::parse($get_processing_invoices->bh_to_pbm_date);
                        $end = Carbon::parse($get_processing_invoices->pbm_to_poqu_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                //
                ->addColumn('scaner_to_bm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->poqc_to_scaner != '') && ($get_processing_invoices->scaner_to_bm_date != '')){

                        $start = Carbon::parse($get_processing_invoices->poqc_to_scaner);
                        $end = Carbon::parse($get_processing_invoices->scaner_to_bm_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('bm_to_ba_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->scaner_to_bm_date != '') && ($get_processing_invoices->bm_to_ba_date != '')){

                        $start = Carbon::parse($get_processing_invoices->scaner_to_bm_date);
                        $end = Carbon::parse($get_processing_invoices->bm_to_ba_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('ba_to_bm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bm_to_ba_date != '') && ($get_processing_invoices->ba_to_bm != '')){

                        $start = Carbon::parse($get_processing_invoices->bm_to_ba_date);
                        $end = Carbon::parse($get_processing_invoices->ba_to_bm);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('bm_to_fs_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->ba_to_bm != '') && ($get_processing_invoices->bm_to_fs_date != '')){

                        $start = Carbon::parse($get_processing_invoices->ba_to_bm);
                        $end = Carbon::parse($get_processing_invoices->bm_to_fs_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('fs_to_fm_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->bm_to_fs_date != '') && ($get_processing_invoices->fs_to_fm_date != '')){

                        $start = Carbon::parse($get_processing_invoices->bm_to_fs_date);
                        $end = Carbon::parse($get_processing_invoices->fs_to_fm_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('fm_to_fc_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->fs_to_fm_date != '') && ($get_processing_invoices->fm_to_fc_date != '')){

                        $start = Carbon::parse($get_processing_invoices->fs_to_fm_date);
                        $end = Carbon::parse($get_processing_invoices->fm_to_fc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                ->addColumn('fc_to_qc_date_diff', function ($get_processing_invoices) {
                    if (($get_processing_invoices->fm_to_fc_date != '') && ($get_processing_invoices->fc_to_qc_date != '')){

                        $start = Carbon::parse($get_processing_invoices->fm_to_fc_date);
                        $end = Carbon::parse($get_processing_invoices->fc_to_qc_date);
                        $ageing = $start->diffInDays($end);
                        $assigned_to = '';
                        $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';

                        return $assigned_to . '';
                    } else {
                        $assigned_to = '';

                        return $assigned_to . '';
                    }
                })
                //
                ->addColumn('ageing', function ($get_processing_invoices) {
                    $assigned_to = '';

                    if (($get_processing_invoices->created_date != '') && ($get_processing_invoices->request_to_sup_date == '')  && ($get_processing_invoices->status != 15)) {

                        $start = Carbon::parse($get_processing_invoices->created_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    } elseif (($get_processing_invoices->request_to_sup_date != '') && ($get_processing_invoices->sup_to_dh_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->request_to_sup_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->sup_to_dh_date != '') && ($get_processing_invoices->dh_to_pbm_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->sup_to_dh_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->dh_to_pbm_date != '') && ($get_processing_invoices->pbm_to_dh_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->pbm_to_dh_date != '') && ($get_processing_invoices->dh_to_pbm_return_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->pbm_to_dh_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    } elseif (($get_processing_invoices->dh_to_bh_date != '') && ($get_processing_invoices->bh_to_pbm_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->dh_to_bh_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    }elseif (($get_processing_invoices->pbm_to_poqu_date != '') && ($get_processing_invoices->poqc_to_scaner != '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->pbm_to_poqu_date);
                        $end = Carbon::parse($get_processing_invoices->poqc_to_scaner);
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                        // $assigned_to = '';
                        // $assigned_to .= '<span class="badge badge-soft-info font-size-12">' . $ageing . '</span>';
                        // return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->dh_to_pbm_return_date != '') && ($get_processing_invoices->pbm_to_poqu_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->dh_to_pbm_return_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }  elseif (($get_processing_invoices->pbm_to_poqu_date != '') && ($get_processing_invoices->poqc_to_scaner == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->pbm_to_poqu_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    //
                    elseif (($get_processing_invoices->poqc_to_scaner != '') && ($get_processing_invoices->scaner_to_bm_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->poqc_to_scaner);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->scaner_to_bm_date != '') && ($get_processing_invoices->bm_to_ba_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->scaner_to_bm_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->bm_to_ba_date != '') && ($get_processing_invoices->ba_to_bm == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->bm_to_ba_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->ba_to_bm != '') && ($get_processing_invoices->bm_to_fs_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->ba_to_bm);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->bm_to_fs_date != '') && ($get_processing_invoices->fs_to_fm_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->bm_to_fs_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->fs_to_fm_date != '') && ($get_processing_invoices->fm_to_fc_date == '') && ($get_processing_invoices->status != 15)) {


                        $start = Carbon::parse($get_processing_invoices->fs_to_fm_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }
                    elseif (($get_processing_invoices->fm_to_fc_date != '') && ($get_processing_invoices->fc_to_qc_date == '')) {


                        $start = Carbon::parse($get_processing_invoices->fm_to_fc_date);
                        $end = Carbon::parse(carbon::now());
                        $ageing = $start->diffInDays($end);
                        if ($ageing >= 0 && $ageing <= 3) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">0 to 3 days</span>';
                        } elseif ($ageing >= 4 && $ageing <= 7) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">4 to 7 days</span>';
                        } elseif ($ageing >= 7 && $ageing <= 14) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } elseif ($ageing >= 15 && $ageing <= 30) {
                            $assigned_to .= '<span class="badge badge-soft-info font-size-12">7 to 14days</span>';
                        } else {
                            $assigned_to .= '<span class="badge badge-soft-danger font-size-12">more than 14 Days</span>';
                        }
                        return $assigned_to . '';
                    }

                })
                ->addColumn('current_status',function ($get_processing_invoices) {
                    $status ='';
                    if($get_processing_invoices->status == 2)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.'(Supervisor)</span>';
                    }
                    else if($get_processing_invoices->status == 3)
                    {
                        if($get_processing_invoices->purchasebm_id)
                        {
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $status .='<span class="badge badge-success font-size-12">'.$user->name.'(PBM)</span>';
                        }
                        else{
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $status .='<span class="badge badge-success font-size-12">'.$user->name.'(Division Head)</span>';
                        }
                    }
                    else if($get_processing_invoices->status == 4)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (Division Head)</span>';
                    }
                    else if($get_processing_invoices->status == 5)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.'(PBM)</span>';
                    }
                    else if($get_processing_invoices->status == 6)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.'(POQC)</span>';
                    }
                    else if($get_processing_invoices->status == 7)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (Scaner)</span>';
                    }
                    else if($get_processing_invoices->status == 8)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (BM)</span>';
                    }
                    else if($get_processing_invoices->status == 9)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (BA)</span>';
                    }
                    else if($get_processing_invoices->status == 10)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (BM)</span>';
                    }
                    else if($get_processing_invoices->status == 11)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (FS)</span>';
                    }
                    else if($get_processing_invoices->status == 12)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (FM)</span>';
                    }
                    else if($get_processing_invoices->status == 13)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (FC)</span>';
                    }
                    else if($get_processing_invoices->status == 14)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">'.$user->name.' (QC)</span>';
                    }
                    else if($get_processing_invoices->status == 15)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">Ticket Complete</span>';
                    }
                    else{
                        // $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12"> Pending....</span>';
                    }
                    return $status .'';
                })
                ->addColumn('status',function ($get_processing_invoices) {
                    $status ='';
                    if($get_processing_invoices->status == 2)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">Supervisor_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 3)
                    {
                        if($get_processing_invoices->purchasebm_id)
                        {
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $status .='<span class="badge badge-success font-size-12">PBM_Pending</span>';
                        }
                        else{
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $status .='<span class="badge badge-success font-size-12">DH_Pending</span>';
                        }
                    }
                    else if($get_processing_invoices->status == 4)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">DH_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 5)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">PBM_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 6)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">POQC_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 7)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">Scaner_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 8)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">BM_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 9)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">BA_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 10)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">BM_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 11)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">FS_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 12)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">FM_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 13)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">FC_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 14)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">QC_Pending</span>';
                    }
                    else if($get_processing_invoices->status == 15)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12">Complete</span>';
                    }
                    else{
                        // $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $status .='<span class="badge badge-success font-size-12"> Pending....</span>';
                    }
                    return $status .'';
                })
                ->addColumn('channel',function ($get_processing_invoices) {
                    $channel ='';
                    if($get_processing_invoices->status == 2)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 3)
                    {
                        if($get_processing_invoices->purchasebm_id)
                        {
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                        }
                        else{
                            $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();

                            $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                        }
                    }
                    else if($get_processing_invoices->status == 4)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 5)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 6)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 7)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 8)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 9)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 10)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 11)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 12)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 13)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 14)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    else if($get_processing_invoices->status == 15)
                    {
                        $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-success font-size-12">Green Channel</span>';
                    }
                    else{
                        // $user=DB::table('users')->where('id',$get_processing_invoices->assigned_to)->first();
                        $channel .='<span class="badge badge-soft-warning font-size-12">Yellow Channel</span>';
                    }
                    return $channel .'';
                })

                ->rawColumns(array(
                    'req_id',
                    'created_by',
                    'supervisor_id',
                    'dh_id',
                    'purchasebm_id',
                    'bh_id',
                    'created_date',
                    'request_to_sup_date',
                    'sup_to_dh_date',
                    'dh_to_pbm_date',
                    'pbm_to_bh_date',
                    'pbm_to_dh_date',
                    'dh_to_bh_date',
                    'dh_to_pbm_return_date',
                    'pbm_to_poqu_date',
                    'bh_to_pbm_date',
                    'bh_to_poqc',
                    'poqc_to_scaner',
                    'supervisor_days',
                    'sup_to_dh_days_diff',
                    'dh_to_pbm_date_diff',

                    'pbm_to_bh_date_diff',
                    'pbm_to_dh_date_diff',
                    'dh_to_bh_date_diff',
                    'dh_to_pbm_return_date_diff',
                    'pbm_to_poqu_date_diff',
                    'bh_to_pbm_date_diff',
                    'bh_to_poqc_diff',
                    'scaner_to_bm_date_diff',
                    'bm_to_ba_date_diff',
                    'ba_to_bm_date_diff',
                    'bm_to_fs_date_diff',
                    'fs_to_fm_date_diff',
                    'fm_to_fc_date_diff',
                    'fc_to_qc_date_diff',
                    'ageing',
                    'current_status',
                    'status',
                    'channel',
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function get_misfilter(Request $req)
    {
        // dd($req->all());

        try {
            $get_pending_invoices = Invoice::select('*')->where('status', 100)
                ->whereBetween('completed_date', [$req->start, $req->end])
                // ->where('completed_date', '>=', $req->start)
                // ->where('completed_date', '<=', $req->end)
                ->where('status', '!=', 0)->get();

            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    if ($get_pending_invoices->priority == 1) {
                        $ticket_id .= '<b style="color:red">' . ucfirst($get_pending_invoices->ticket_id) . '</b><br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    } else {
                        $ticket_id .= ucfirst($get_pending_invoices->ticket_id) . '<br><span class="badge badge-soft-info font-size-12">INV NO:' . $get_pending_invoices->invoice_no . '</span>';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('sap_posting_date', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->sap_posting_date);
                    return $ticket_id . '';
                })
                ->addColumn('sap_posted_by', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $sap_posted_by = DB::table('users')->where('id', $get_pending_invoices->sap_posted_by)->first();
                    if (isset($sap_posted_by)) {
                        $ticket_id .= $sap_posted_by->name != null ? $sap_posted_by->name : '';
                    }
                    return $ticket_id . '';
                })
                ->addColumn('invoice_number', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->invoice_no);;
                    return $ticket_id . '';
                })
                ->addColumn('invoice_name', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->vendor_name);;
                    return $ticket_id . '';
                })
                ->addColumn('process_status', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->processstatus);;
                    return $ticket_id . '';
                })
                ->addColumn('invoice_amount', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->invoice_amount);;
                    return $ticket_id . '';
                })
                ->addColumn('tds_applicable', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= DB::table('checklists')->where('invoice_id', $get_pending_invoices->id)->where('checkbox_for', 9)->where('master_id', 77)->first()->checkbox_value;
                    return $ticket_id . '';
                })
                ->addColumn('invoice_type', function ($get_pending_invoices) {
                    if ($get_pending_invoices->invoice_type == 1) {
                        $invtype = "Reimbursement";
                    } elseif ($get_pending_invoices->invoice_type == 2) {
                        $invtype = "vendor_advance";
                    } elseif ($get_pending_invoices->invoice_type == 3) {
                        $invtype = "vendor payment";
                    } elseif ($get_pending_invoices->invoice_type == 4) {
                        $invtype = "Employee Advcance";
                    } else {
                        $invtype = "";
                    }
                    $ticket_id = '';
                    $ticket_id .= ucfirst($invtype);
                    return $ticket_id . '';
                })
                ->addColumn('qc_received_date', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= DB::table('invoice_activities')->where('invoice_id', $get_pending_invoices->id)->orwhere('req_id', $get_pending_invoices->id)->where('role', 'Finance-Maker')->first()->created_at;
                    return $ticket_id . '';
                })
                ->addColumn('uploaded_at', function ($get_pending_invoices) {
                    $uploaded_at = '';
                    $DateTime = $get_pending_invoices->updated_at;
                    $newDateTime = date('d-m-Y h:i A', strtotime($DateTime));
                    $uploaded_at .= $newDateTime;
                    return $uploaded_at . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    $status = '';
                    $status .= '<span class="badge badge-soft-success font-size-12">New</span>';
                    return $status . '';
                })
                ->addColumn('action', function ($get_pending_invoices) {
                    $action = '';
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $path1 = str_replace("/", "'\'", $path);
                    $addother = DB::table('other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $bmother = DB::table('bm_other_documents')->where('invoice_id', $get_pending_invoices->id)->get();
                    $other = array_merge($addother->toArray(), $bmother->toArray());
                    if (isset($other['0'])) {
                        $othr = '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_other_document(' . $get_pending_invoices->id . ');">+</a>';
                    } else {
                        $othr = "";
                    }
                    $action .= '<center>' . $othr . '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a>
                        <a style="cursor: pointer; padding: 5px; color: orange;" class="fa fa-edit edit" href="qc_view?invoice_id=' . $get_pending_invoices->id . '"></a><a style="cursor: pointer; padding: 5px;color:green;" onClick="show_feedback(' . $get_pending_invoices->id . ');" class="fa fa-comments" title="Assign invoice"></a></center>';
                    return $action . '';
                })
                ->rawColumns(array(
                    "invoice_id", "ticket_id", "uploaded_at", "status", "action", 'sap_posting_date', 'sap_posted_by', 'tds_applicable', 'invoice_type', 'qc_received_date', 'invoice_number', 'invoice_number', 'invoice_name', 'invoice_amount', 'process_status'
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function get_poqcmisfilter(Request $req)
    {
        //  dd($req->all());

        try {
            $get_pending_invoices = DB::table('requestor_tickets')->where('poqc_completed_date', '>=', $req->start)->where('poqc_completed_date', '<=', $req->end)->where('status', '!=', 0)->get();

            return Datatables::of($get_pending_invoices)
                ->addColumn('current_date', function ($get_pending_invoices) use ($req) {
                    $invoice_id = '';
                    $invoice_id .= $req->start . '-' . $req->end;
                    return $invoice_id . '';
                })
                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';

                    $ticket_id .= ucfirst($get_pending_invoices->req_id);

                    return $ticket_id . '';
                })
                ->addColumn('vendor_name', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->vendor_name);
                    return $ticket_id . '';
                })

                ->addColumn('po_number', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= $get_pending_invoices->po_number;
                    return $ticket_id . '';
                })
                ->addColumn('invoice_amount', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->vendor_amount);;
                    return $ticket_id . '';
                })
                ->addColumn('assigned_to', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= 'Scanner';
                    return $ticket_id . '';
                })
                ->addColumn('status', function ($get_pending_invoices) {
                    if ($get_pending_invoices->channel == 1) {
                        $poqc_Channel = "Green channel";
                    } elseif ($get_pending_invoices->channel == 2) {
                        $poqc_Channel = "Yellow channel";
                    } else {
                        $poqc_Channel = "Red channel";
                    }
                    $ticket_id = '';
                    $ticket_id .= $poqc_Channel;
                    return $ticket_id . '';
                })
                ->addColumn('observation', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= '';
                    return $ticket_id . '';
                })
                ->addColumn('qc_checked_on', function ($get_pending_invoices) {
                    $qc_checkon = DB::table('invoice_activities')->where('req_id', $get_pending_invoices->id)->where('role', 'PO-QC')->first();
                    $ticket_id = '';
                    $ticket_id .= isset($qc_checkon->created_at) ? $qc_checkon->created_at : 'NA';
                    return $ticket_id . '';
                })

                ->rawColumns(array(
                    'current_date', 'ticket_id', 'vendor_name', 'po_number', 'invoice_amount', 'assigned_to', 'status', 'observation', 'qc_checked_on'
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function qcreport_filter(Request $req)
    {

        try {
            $get_pending_invoices = Invoice::select('*')->where('status', 100)->whereBetween('completed_date', [$req->start, $req->end])

                ->where('status', '!=', 0)->get();
            // dd($get_pending_invoices);
            return Datatables::of($get_pending_invoices)

                ->addColumn('ticket_id', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ($get_pending_invoices->ticket_id);
                    return $ticket_id . '';
                })
                ->addColumn('current_assigne', function ($get_pending_invoices) {
                    $ticket_id = '';

                    $ticket_id .= (DB::table('users')->where('id', $get_pending_invoices->qc_id)->first()->name);
                    return $ticket_id . '';
                })
                ->addColumn('process_status', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->processstatus);
                    return $ticket_id . '';
                })
                ->addColumn('po_type', function ($get_processing_invoices) {
                    if ($get_processing_invoices->po_type == 1) {
                        $povalue = "Po";
                    } else {
                        $povalue = "Non-PO";
                    }
                    $invoice_id = '';
                    $invoice_id .= $povalue;
                    return $invoice_id . '';
                })
                ->addColumn('remarkfp', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->fs_to_fc != null ? $get_pending_invoices->fs_to_fc : 'Not Available');;
                    return $ticket_id . '';
                })
                ->addColumn('sap_po', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->sap_posting_date);
                    return $ticket_id . '';
                })
                ->addColumn('sap_grn', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->sap_posting_date);
                    return $ticket_id . '';
                })
                ->addColumn('sap_invoice', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->sap_posting_date);
                    return $ticket_id . '';
                })
                ->addColumn('sap_posting_date', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->sap_posting_date);
                    return $ticket_id . '';
                })
                ->addColumn('mvendor', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->invoice_name);
                    return $ticket_id . '';
                })
                ->addColumn('m_invoiceid', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->invoice_no);
                    return $ticket_id . '';
                })
                ->addColumn('m_invoiceamount', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->invoice_amount);
                    return $ticket_id . '';
                })
                ->addColumn('m_invoicedate', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->invoice_date);
                    return $ticket_id . '';
                })
                ->addColumn('sap_ir', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->sap_ir);
                    return $ticket_id . '';
                })

                ->addColumn('scan_date', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Scanner Assign Ticket%')->first();
                    $invoice_id = '';

                    if (isset($activities)) {
                        $invoice_id .= $activities->created_at != null ? $activities->created_at : "NA";
                    }
                    return $invoice_id . '';
                })

                ->addColumn('bm_to_ba', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Maker Assign Ticket%')->first();
                    if (empty($activities)) {

                        $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Manager Assign Ticket%')->first();
                    }
                    $invoice_id = '';
                    if (isset($activities)) {
                        $invoice_id .= $activities->created_at != null ? $activities->created_at : "NA";
                    }
                    return $invoice_id . '';
                })

                ->addColumn('ba_to_bh', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Approver Assign Ticket toUsha%')->first();
                    $invoice_id = '';
                    if (isset($activities)) {

                        $invoice_id .= $activities->created_at != null ? $activities->created_at : "NA";
                    }
                    return $invoice_id . '';
                })

                // Business-Manager Assign Ticket
                ->addColumn('bm_date_1', function ($get_processing_invoices) {

                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Approver Assign Ticket%')->first();
                    if (!empty($ba_activities)) {
                        $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Maker Assign Ticket%')->latest()->first();
                        // dd($activities);
                        if (empty($activities)) {

                            $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Manager Assign Ticket%')->latest()->first();
                        }
                    }
                    $invoice_id = '';
                    if (isset($activities)) {

                        $invoice_id .= $activities->created_at != null ? $activities->created_at : "NA";
                    }
                    return $invoice_id . '';
                })
                ->addColumn('bh_to_bm', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Head Assign Ticket%')->first();
                    $invoice_id = '';
                    if (isset($activities)) {

                        $invoice_id .= $activities->created_at != null ? $activities->created_at : "NA";
                    }
                    // dd($invoice_id);
                    return $invoice_id . '';
                })

                ->addColumn('ba_to_bm', function ($get_processing_invoices) {
                    $bhactivities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Approver Assign Ticket toUsha%')->first();

                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Business-Approver Assign Ticket%')->first();
                    $invoice_id = '';
                    if (isset($activities)) {

                        $invoice_id .= $bhactivities == null ? $activities->created_at : "NA";
                    }
                    return $invoice_id . '';
                })


                ->addColumn('bm_to_fs', function ($get_processing_invoices) {

                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Finance-sorter Reverted%')->first();
                    if (empty($activities)) {

                        $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'like', 'Finance-sorter Approved%')->first();
                    }

                    $invoice_id = '';
                    if (isset($activities)) {

                        $invoice_id .= $activities->created_at != null ? $activities->created_at : "NA";
                    }
                    return $invoice_id . '';
                })
                ->addColumn('fs_to_fm', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'LIKE', 'Finance-Maker approved Ticket%')->first();
                    $invoice_id = '';
                    if (isset($activities)) {

                        $invoice_id .= $activities->created_at != null ? $activities->created_at : "NA";
                    }
                    return $invoice_id . '';
                })
                ->addColumn('fm_to_fc', function ($get_processing_invoices) {
                    $activities = DB::table('invoice_activities')->where('invoice_id', $get_processing_invoices->id)->where('activity', 'LIKE', 'Finance-checker Approve Ticket%')->first();
                    $invoice_id = '';
                    if (isset($activities)) {

                        $invoice_id .= $activities->created_at != null ? $activities->created_at : "NA";
                    }
                    return $invoice_id . '';
                })
                ->addColumn('scanner_name', function ($get_processing_invoices) {

                    $invoice_id = '';
                    $scannername = DB::table('users')->where('id', $get_processing_invoices->scanner_id)->first();
                    if (isset($scannername)) {

                        $invoice_id .= $scannername->name != null ? $scannername->name : '';
                    }
                    return $invoice_id . '';
                })
                ->addColumn('bm_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $bm_name = DB::table('users')->where('id', $get_processing_invoices->bm_id)->first();
                    if (isset($bm_name)) {

                        $invoice_id .= $bm_name->name != null ? $bm_name->name : '';
                    }
                    return $invoice_id . '';
                })
                ->addColumn('ba_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $ba_name = DB::table('users')->where('id', $get_processing_invoices->ba_id)->first();

                    if (isset($ba_name)) {

                        $invoice_id .= $ba_name->name != null ? $ba_name->name : '';
                    }

                    return $invoice_id . '';
                })
                ->addColumn('fs_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $fs_name = DB::table('users')->where('id', $get_processing_invoices->fs_id)->first();

                    if (isset($fs_name)) {

                        $invoice_id .= $fs_name->name != null ? $fs_name->name : '';
                    }

                    return $invoice_id . '';
                })
                ->addColumn('fm_name', function ($get_processing_invoices) {
                    $invoice_id = '';
                    $fm_name = DB::table('users')->where('id', $get_processing_invoices->fm_id)->first();

                    if (isset($fm_name)) {

                        $invoice_id .= $fm_name->name != null ? $fm_name->name : '';
                    }

                    return $invoice_id . '';
                })

                ->rawColumns(array(
                    'ticket_id', 'current_assigne', 'process_status', 'po_type', 'remarkfp', 'sap_po', 'sap_grn', 'sap_invoice', 'sap_posting_date', 'mvendor', 'm_invoiceid', 'm_invoiceamount', 'm_invoicedate', 'sap_ir', 'scan_date', 'bm_to_ba', 'ba_to_bh', 'ba_to_bm', 'bh_to_bm', 'bm_to_fs', 'fs_to_fm', 'fm_to_fc', 'scanner_name', 'bm_name', 'ba_name', 'fs_name', 'fm_name'


                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    public function overall_misfilter(Request $req)
    {
        try {
            $get_pending_invoices = Invoice::select('*')->where('status', 100)
                ->whereBetween('completed_date', [$req->start, $req->end])
                // ->where('completed_date', '>=', $req->start)
                // ->where('completed_date', '<=', $req->end)
                ->get();

            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })

                ->addColumn('sap_posting_date', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->sap_posting_date);
                    return $ticket_id . '';
                })
                ->addColumn('qc_received_date', function ($get_pending_invoices) use ($req) {
                    $ticket_id = '';
                    $ticket_id .= $req->start;
                    return $ticket_id . '';
                })
                ->addColumn('total_count', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= Invoice::get()->count();
                    return $ticket_id . '';
                })
                ->addColumn('qc_count', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= Invoice::get()->count();
                    return $ticket_id . '';
                })
                ->addColumn('qc_covergae', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= Invoice::get()->count();
                    return $ticket_id . '';
                })
                ->addColumn('error_idenitified', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= Invoice::where('qc_verified', 2)->get()->count();
                    return $ticket_id . '';
                })
                ->addColumn('noofobservation', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= Invoice::where('qc_verified', 1)->get()->count();
                    return $ticket_id . '';
                })
                ->addColumn('rateofdefect', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= Invoice::get()->count();
                    return $ticket_id . '';
                })


                ->rawColumns(array(
                    "invoice_id", 'sap_posting_date', 'total_count', 'qc_count', 'qc_covergae', 'error_idenitified', 'noofobservation', 'rateofdefect', 'qc_received_date'
                ))
                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }
    public function addchecklst()
    {
        $cklstids = DB::table('checklists')->distinct('invoice_id')->get('invoice_id')->toArray();

        $check3 = [];
        $checid = [];
        foreach ($cklstids as $key => $cklstid) {
            array_push($checid, $cklstid->invoice_id);
            $cklstid_bm = DB::table('checklists')->where('invoice_id', $cklstid->invoice_id)->where('checkbox_for', 9)->count();
            array_push($check3, $cklstid_bm);
        }
        $updateid = [7, 8, 18, 17, 15];
        $masterid = [153];
        $masterdatas = DB::table('masters')->whereIn('id', $masterid)->get()->toArray();
        foreach ($updateid as $key => $updatevalue) {
            foreach ($masterdatas as $masterdata) {
                $data = [

                    'master_id' => $masterdata->id,
                    'checkbox_for' => $masterdata->master_for,
                    'checkbox_label' => $masterdata->master_value,
                    'checkbox_value' => $masterdata->checkbox_value1,
                    'weightage' => $masterdata->mark,
                    'invoice_id' => $updatevalue
                ];
                DB::table('checklists')->insert($data);
            }
        }

        dd('done');
    }
    public function poqc_approve(Request $req)
    {
        $requestor_tickets = Requestor::where('id', $req->ticket_id)->first();
        $data = array(
            'ticket_id' => $requestor_tickets->req_id,
            'invoice_id' => "INV-0",
            'document_name' => $requestor_tickets->req_id,
            'uploaded_by' => 58,
            'flow_status' => 1,
            'req_id' => $requestor_tickets->id,
            'req_quote1' => $requestor_tickets->quote1,
            'req_quote2' => $requestor_tickets->quote2,
            'req_quote3' => $requestor_tickets->quote3,
            'req_selectedquote' => $requestor_tickets->selected_quote,
            'req_podate' => $requestor_tickets->po_date,
            'req_ponumber' => $requestor_tickets->po_number,
            'req_povendorcode' => $requestor_tickets->vendor_code,
            'req_povendorname' => $requestor_tickets->vendor_name,
            'req_finalquote' => $requestor_tickets->final_quote,
            'req_poamount' => $requestor_tickets->vendor_amount,
            'vendor_gst' => $requestor_tickets->vendor_gst,
            'vendor_code' => $requestor_tickets->vendor_code,
            'vendor_name' => $requestor_tickets->vendor_name,
            'req_scannerreject' => 0,
            'req_poattachement' => $requestor_tickets->pofile,
            'category_id'=>2,
            'cab_req'=>$requestor_tickets->cab_req,
            'flight_req'=>$requestor_tickets->flight_req,
            'train_req'=>$requestor_tickets->train_req,
            'hotel_req'=>$requestor_tickets->hotel_req,
            'req_emp_id'=>$requestor_tickets->req_emp_id,
            'req_type'=>$requestor_tickets->request,
            'travel_remark'=>$requestor_tickets->travel_remark,
        );

        Invoice::updateOrCreate(['ticket_id' => $requestor_tickets->req_id], $data);
        $get_pending_invoices = Requestor::where('id', $req->ticket_id)->update([
            'status' => 7, 'assigned_to' => 58, 'rejected_byscanner' => null, 'rejected_by' => null, 'poqc_verified' => $req->poqc_Verified, 'channel' => $requestor_tickets->channel != 3 ? $req->channel : 3, 'poqc_completed_date' => date('Y-m-d')
        ]);
        $get= Requestor::where('id', $req->ticket_id)->get('req_id')->toarray();
        // dd( $get[0]['']);
        $request_mis=DB::table('new_requestor_tickets_mis')->where('req_id',$get[0]['req_id'])->update([ 'status' => 7,'assigned_to' => 58,'poqc_to_scaner'=>Carbon::now()->format('Y-m-d H:i:s')]);

        $user = User::find(Auth::id());
        $assgineduser = User::find(58);

        $data['user_name'] = ucfirst($user->name);
        // $data['subject'] = 'Ticket Assign';
        $data['assigned_by'] = $assgineduser->name;
        $data['subject'] = 'i-VIEW POQC request for ' . $requestor_tickets->req_id . ' ';
        $data['ticket_code'] = $requestor_tickets->req_id;
        $email = $assgineduser->email;
        $subject = "POQC Ticket Assigned";



        $reqdata = array(
            'req_id' => $req->ticket_id,
            'user_id' => Auth::id(),
            'role' => 'PO-QC',
            'activity' => 'PO-QC Approve Ticket to Scanner',
            'ticket_status' => 1,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($reqdata);
        DB::table('feedbacks')->insert(['feedback_type' => 1, 'feedback' => $req->feedback, 'invoice_id' => $req->ticket_id, 'assigned_by' => Auth::id()]);

        Mail::send('emails.ticket_notify', $data, function ($message) use ($data, $subject, $email) {
            //$message->from('noreply@hepl.com', 'No-Reply(i-VIEW)');
            $message->subject($data['subject']);
            $message->to($email);
        });
        return response()->json($get_pending_invoices);
    }


    // public function pendingticketscron()
    // {
    //     $assgineduser = DB::table('invoices')->select('id', 'assigned_to', 'ticket_id')->where('assigned_to', '!=', null)->where('status', '!=', 100)->where('deleted_at', null)->get();
    //     $requestorticketsuser = DB::table('requestor_tickets')->select('id', 'assigned_to', 'req_id')->where('assigned_to', '!=', null)->where('poqc_id', null)->get();
    //     $invticekts = $assgineduser->groupby('assigned_to')->toArray();
    //     $reqtickets = $requestorticketsuser->groupby('assigned_to')->toArray();
    //     //  dd($invticekts,$reqtickets);

    //     $user_pendingticks = [];
    //     foreach ($invticekts as $key => $invticekt) {
    //         $invtickarr = "";
    //         foreach ($invticekt as $invticekt_data) {
    //             $invtickarr .= $invticekt_data->ticket_id . ",";
    //         }
    //         array_push($user_pendingticks, [
    //             'user_id' => $key,
    //             'pending_tickets' => $invtickarr
    //         ]);
    //     }

    //     $userreq_pendingticks = [];
    //     foreach ($reqtickets as $key => $reqticket) {
    //         $reqticketarr = "";
    //         foreach ($reqticket as $reqticket_data) {
    //             $reqticketarr .= $reqticket_data->req_id . ",";
    //         }
    //         array_push($userreq_pendingticks, [
    //             'user_id' => $key,
    //             'pending_tickets' => $reqticketarr
    //         ]);
    //     }
    //     $pendingticksdata = array_merge($user_pendingticks, $userreq_pendingticks);

    //     // dd($user_pendingticks,$userreq_pendingticks,$pendingticksdata);

    //     foreach ($pendingticksdata as $key => $userreq_pendingtick) {
    //         // dd($user_pendingtick['user_id']);
    //         $userdetails = DB::table('users')->where('id', $userreq_pendingtick['user_id'])->first();
    //         if (isset($userdetails->email)) {
    //             $data['name'] = $userdetails->name;
    //             $data['pending_tickets'] = $userreq_pendingtick['pending_tickets'];
    //             $tomail = $userdetails->email;
    //             //  dd($data,$tomail);
    //             // Mail::send('emails.ticket_escalation', $data, function ($message) use ($tomail) {
    //             //     $message->from('noreply@hepl.com', 'i-view <iviewhelpdesk@hemas.in');
    //             //     $message->to($tomail)->subject('Ticket Escalation');
    //             // });
    //         }
    //     }
    // }

    public function supervisorticketscron()
    {
        $supervisorteam = DB::table('users')->where('deleted_at', null)->get()->groupBy('supervisor');
        $myteammembers = [];

        foreach ($supervisorteam as $key => $supervisormembers) {
            if ($key == 55) {
                $level2table = "<table class='styled-table'><thead><th>Invoice Approver Name</th><th>Ticket Pending </th></thead><tbody>";
                foreach ($supervisormembers as $supervisormember) {
                    //  if ($supervisormember->id == 54) {
                    // $get_processing_invoices = Invoice::select('id', 'assigned_to', 'ticket_id')->where('status', '!=', 0)->where('status', '!=', 1)->where('status', '>=', 1)->where('status', '!=', 100)->where('deleted_at', null)
                    //      ->orwhere('assigned_to_checker', $supervisormember->id)
                    //     ->orwhere('assigned_to', $supervisormember->id)->get()->toArray();


                    $get_processing_invoices = Invoice::select('id', 'assigned_to', 'ticket_id') //->where(function ($query) use($supervisormember){
                        // //     $query->where('status', '!=', 0)->where('status', '!=', 1)->where('status', '>=', 1)->where('status', '!=', 100)->where('deleted_at', null)->Where('assigned_to_checker', $supervisormember->id)->Where('assigned_to',null);
                        // // })
                        ->where(function ($query) use ($supervisormember) {
                            $query->where('status', '!=', 0)->where('status', '!=', 1)->where('status', '>=', 1)->where('status', '!=', 100)->where('deleted_at', null)->where('assigned_to', $supervisormember->id);
                        })
                        ->get()->toArray();









                    // $get_processing_invoices_checker = Invoice::select('id', 'assigned_to_checker as assigned_to', 'ticket_id')->where('status', '!=', 0)->where('assigned_to_checker', $supervisormember->id)->where('status', '!=', 100)
                    // ->where('assigned_to', null)
                    //     ->where('status', '!=', 1)
                    //     ->where('status', '>=', 1)->where('deleted_at', null)->get()->toArray();
                    // $mergedArray = array_merge($get_processing_invoices, $get_processing_invoices_checker);
                    $mergedGroupArray = (collect($get_processing_invoices)->groupBy('assigned_to'));
                    // dd($mergedGroupArray);

                    $teammember = DB::table('users')->find($supervisormember->id);

                    // $level2table .= "<tr><td>" . isset($teammember->name)?$teammember->name:'' . "</td><td>" . count($supervisormembers) . "</td></tr>";
                    if (!empty($mergedGroupArray->toArray())) {
                        $level2table .= "<tr><td>" . $teammember->name . "</td><td>" . count($mergedGroupArray->toArray()[$supervisormember->id]) . "</td></tr>";
                    } else {
                        $level2table .= "<tr><td>" . $teammember->name . "</td><td>0</td></tr>";
                    }
                    //  }
                }

                $level2table .= "</tbody></table>";
                $userdetail = DB::table('users')->find($key);
                if (isset($userdetail)) {
                    // $tomail = $userdetail->email;
                    // $tomail = 'sugumar.v@hepl.com';

                    $data['name'] = $userdetail->name;
                    $data['leveltable'] = $level2table;
                    Mail::send('emails.ticket_level1_escalation', $data, function ($message) use ($tomail, $userdetail) {
                        // $message->from('noreply@hepl.com', 'i-view <iviewhelpdesk@hemas.in');
                        $message->to($tomail)->subject('iVIEW-HEPL My-Team Tickets Pending ');
                    });
                }
            }
        }
    }
    public function pendingticketscron()
    {


        ////////////////////////////////////////////////////////////////////////////////////////////////
        $get_processing_invoices = Invoice::select('id', 'assigned_to', 'ticket_id')->where('status', '!=', 0)->where('status', '!=', 1)->where('status', '>=', 1)->where('status', '!=', 100)->where('deleted_at', null)->where('assigned_to_checker', null)->where('assigned_to', '!=', null)->get()->toArray();
        $get_processing_invoices_checker = Invoice::select('id', 'assigned_to_checker as assigned_to', 'ticket_id')->where('status', '!=', 0)->where('assigned_to_checker', '!=', null)->where('status', '!=', 100)->where('assigned_to', null)->where('status', '!=', 1)->where('status', '>=', 1)->where('deleted_at', null)->get()->toArray();
        $mergedArray = array_merge($get_processing_invoices, $get_processing_invoices_checker);
        $mergedGroupArray = (collect($mergedArray)->groupBy('assigned_to'));


        $to1emailarray = [];
        $to2emailarray = [];
        foreach ($mergedGroupArray as $key => $mergedGroupArray_value) {


            $level1table = "<table class='styled-table'><thead><th>Invoice Approver Name</th><th>Supervisor Name</th><th> Pending Tickets</th></thead><tbody>";
            // $level2table = "<table class='styled-table'><thead><th>S.NO</th><th>Invoice Approver Name</th><th>Supervisor Name</th><th>Ticket Pending 3 days</th></thead><tbody>";
            $level1bodytable = "";
            // $level2bodytable = "";
            $i = 1;
            foreach ($mergedGroupArray_value as $mergedGroupInnerArray_value) {

                $userdetail = DB::table('users')->find($key);

                if (isset($userdetail->id)) {
                    $level1bodytable = "<tr> <td>" . $userdetail->name . "</td><td>" . DB::table('users')->find($userdetail->supervisor)->name . "</td><td>" . count($mergedGroupArray_value) . "</td></tr>";
                }

                $i++;
            }

            $level1table .= $level1bodytable . "</tbody></table>";

            $l1contains = Str::contains($level1table, '<tr>');
            if ($l1contains == true) {
                $user1detail = DB::table('users')->find($key);
                if (isset($user1detail)) {
                    // $tomail = $user1detail->email;
                    // $tomail = 'sugumar.v@hepl.com';

                    $data['name'] = $user1detail->name;
                    $data['leveltable'] = $level1table;
                    if ($user1detail->email != null) {
                        Mail::send('emails.ticket_level1_escalation', $data, function ($message) use ($tomail, $user1detail) {
                            // $message->from('noreply@hepl.com', 'i-view <iviewhelpdesk@hemas.in');
                            $message->to($tomail)->cc([DB::table('users')->find($user1detail->supervisor)->email])->subject('iVIEW-HEPL Ticket Reminder');
                        });
                    }
                }
            }
        }
        // dd($myteammembers);

        // dd($to1emailarray, $to2emailarray);
    }

    public function pendingticketsremaindercron()
    {
        $get_processing_invoices = Requestor::select('id','req_id','updated_at','status','assigned_to','poqc_mail_status')->where('updated_at', '>=', Carbon::today() )->where('status', '!=', 0)->where('poqc_mail_status', '!=', 2)->where('status', '!=', 100)->where('assigned_to', 69)->get()->toArray();

        if(count($get_processing_invoices) > 0)
        {
            foreach($get_processing_invoices as $key => $poqc_invoice)
            {
                // dd($poqc_invoice);
                $updated_at = Carbon::parse($poqc_invoice['updated_at']);
                $current_time = Carbon::now();
                // Calculate the difference in minutes
                $diffInMinutes = $updated_at->diffInMinutes($current_time);
                $ticket_update = Requestor::where('id', '=', $poqc_invoice['id'])->first();
                if($diffInMinutes > 240)
                {
                    echo "purshoth".$diffInMinutes;
                    DB::table('requestor_tickets')->where('id', $poqc_invoice['id'])->update(array('poqc_mail_status' => 2));
                    $getusermail = DB::table('masters')->where('id', 174)->first();
                    $tomail = $getusermail->master_value;
                    $data['name'] = $getusermail->alias_name;
                    $data['invreqtickets'] = $poqc_invoice['req_id']." -  stayed in POQC inbox in or above 4 Hours,kindly check";
                    Mail::send('emails.ticket_escalation_remainder', $data, function ($message) use ($tomail) {
                                 $message->to($tomail)
                                // ->cc([DB::table('users')->find($user1detail->supervisor)->email])
                                ->bcc(['sugumar.v@hepl.com','vinoth.ms@hepl.com'])
                                ->subject('iVIEW-HEPL Ticket Reminder');
                            });

                }elseif($diffInMinutes > 180)
                {
                   if( $poqc_invoice['poqc_mail_status'] !=1)
                   {
                    echo "vera".$diffInMinutes;
                    DB::table('requestor_tickets')->where('id', $poqc_invoice['id'])->update(array('poqc_mail_status' => 1));
                    $getusermail = DB::table('masters')->where('id', 173)->first();
                    $tomail = $getusermail->master_value;
                    $data['name'] = $getusermail->alias_name;
                    $data['invreqtickets'] = $poqc_invoice['req_id']." - stayed in POQC inbox in or above 3 Hours,kindly check";
                    Mail::send('emails.ticket_escalation_remainder', $data, function ($message) use ($tomail) {
                                 $message->to($tomail)
                                // ->cc([DB::table('users')->find($user1detail->supervisor)->email])
                                ->bcc(['sugumar.v@hepl.com','vinoth.ms@hepl.com'])
                                ->subject('iVIEW-HEPL Ticket Reminder');
                            });
                   }
                }
                else
                {
                    echo "else".$diffInMinutes;
                }
            }
        }
        // dd( $get_processing_invoices);
        // dd( $get_processing_invoices['1']->updated_at->diffInMinutes(\Carbon\Carbon::now()));
        // Mail::send('emails.ticket_level1_escalation', $data, function ($message) use ($tomail, $user1detail) {
        //     // $message->from('noreply@hepl.com', 'i-view <iviewhelpdesk@hemas.in');
        //     $message->to($tomail)
        //     // ->cc([DB::table('users')->find($user1detail->supervisor)->email])
        //     ->subject('iVIEW-HEPL Ticket Reminder');
        // });
    }
    public function test()
    {
        // $positions=DB::table('osticket_info')->get()->toArray();
        // $jsoncreated_at=[];
        //     foreach($positions as $position){
        //         array_push([$position->id =>json_decode($position->assign_data,true)['created_at']],$jsoncreated_at);
        //     }

        // dd( $jsoncreated_at);

        $get_overdue_ticket1  =  DB::table('osticket_info')->where('assigned_to', "!=", null)->where('status', 1)->get();




        $overdue_arr1 = array();

        foreach ($get_overdue_ticket1 as $over_due_tick_val) {

            $assign_data = json_decode($over_due_tick_val->assign_data);

            $getOnlyDate = date('Y-m-d', strtotime($assign_data->created_at));

            $newDate = date('Y-m-d', strtotime($getOnlyDate . ' + 48 hours'));

            // echo "<pre>";print_r($getOnlyDate);

            array_push($overdue_arr1, $newDate);




            // $array = [2023-02-25];




            // echo "<pre>";print_r($overdue_arr1);

            // $get_my_pending_ticket = Osticket::where('assigned_to',"!=", null)->where('status', 1)->WhereJsonContains('assign_data->created_at', $array)

            // ->get();




            // dd($get_my_pending_ticket);






        }
        $get_overdue_ticket2 =  DB::table('osticket_info')->where('assigned_to', "!=", null)->where('status', 1)->get();


        $multiplied = $get_overdue_ticket2->map(function (int $item, int $key) {
            return $item * 2;
        });

        $multiplied->all();
    }


    public function business_maker_hold(Request $req)
    {

        $status = DB::table('invoices')->where('id', $req->id)->update(
            ['onhold_status' => 1]
        );
        $adata = array(
            'invoice_id' => $req->id,
            'user_id' => Auth::id(),
            'role' => 'Business-Maker',
            'activity' => 'Business-Maker Hold Ticket',
            'ticket_status' => 1,
            'remark' => $req->feedback,

        );
        DB::table('invoice_activities')->insert($adata);
        return 1;
    }

    function get_bmadditonaldoc(Request $req)
    {

        //         $bm_docs = DB::table('bm_other_documents')->where('invoice_id', $req->invoice_id)->get();
        //         $tabledata = '<table class="table table-bordered dt-responsive nowrap"style="border-collapse: collapse; border-spacing: 0; width: 100%;" id=""><thead class="bg-primary text-white" id="bm_additonaldoc_table"><tr>
        // <th class="text-center" scope="col">S.no</th>
        //         <th class="text-center" scope="col">Doc Name</th>
        //         <th class="text-center" scope="col">Actions</th>
        //     </tr>
        // </thead>
        // <tbody>';


        //         foreach ($bm_docs as $key => $bm_doc) {
        //             $tabledata .= '<tr>';
        //             $tabledata .= '<td>' . ($key + 1) . '</td>';
        //             $tabledata .= '<td>' . $bm_doc->document_name . '</td>';
        //             $path = $bm_doc->document_path . $bm_doc->document_name;
        //             $tabledata .= '<td><center><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_invoice(\'' . $path . '\', \'' . $bm_doc->document_name . '\');"></a><a style="cursor: pointer; padding: 5px;  color: red;" class="fa fa-times view pdf" title="View Activity" onClick="delete_adddoc(\'' . $bm_doc->id . '\')"></a>
        //             </center></td>';
        //             $tabledata .= '</tr>';
        //         }
        //         $tabledata .= '</tr></tbody></table>';

        //         // foreach()
        //         return  $tabledata;
        try {
            $get_pending_invoices = DB::table('bm_other_documents')->where('invoice_id', $req->invoice_id)->get();
            return Datatables::of($get_pending_invoices)
                ->addColumn('invoice_id', function ($get_pending_invoices) {
                    $invoice_id = '';
                    $invoice_id .= $get_pending_invoices->id;
                    return $invoice_id . '';
                })
                ->addColumn('document_name', function ($get_pending_invoices) {
                    $ticket_id = '';
                    $ticket_id .= ucfirst($get_pending_invoices->document_name);
                    return $ticket_id . '';
                })

                ->addColumn('action', function ($get_pending_invoices) {
                    $path = $get_pending_invoices->document_path . $get_pending_invoices->document_name;
                    $action = '';
                    $action .= '<center><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick="view_addinvoice(\'' . $path . '\', \'' . $get_pending_invoices->document_name . '\');"></a><a style="cursor: pointer; padding: 5px;  color: red;" class="fa fa-times view pdf" title="View Activity" onClick="delete_adddoc(\'' . $get_pending_invoices->id . '\')"></a></center>';
                    return $action . '';
                })
                ->rawColumns(array("invoice_id", 'document_name', "action"))
                ->addIndexColumn()

                ->make(true);
        } catch (QueryException $e) {
            echo "Bad Request";
            dd();
        }
    }

    function delete_bmadditonaldoc(Request $req)
    {
        DB::table('bm_other_documents')->where('id', $req->ticket_id)->delete();
        return 1;
    }


    // function upload_bmadditonaldoc(Request $req){
    //     // dd($req->all());
    //     if($req->hasFile('additionaldoc')) {
    //         $file = $req->file('additionaldoc');

    //         //you also need to keep file extension as well
    //         $name = $file->getClientOriginalName().'.'.$file->getClientOriginalExtension();

    //         //using the array instead of object
    //         $image['filePath'] = $name;
    //         $file->move(public_path().'/upload/bm_additionaldocs', $name);
    //      }
    // }
    public function upload_bmadditonaldoc(Request $request)
    {
        $image = $request->file('bm_additionaldocs');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('upload/bm_additionaldocs'), $new_name);
        if (!file_exists('upload/bm_additionaldocs/')) {
            mkdir('upload/bm_additionaldocs/', 0777, true);
        }
        $output_dir = 'upload/bm_additionaldocs/';
        $image_path = 'upload/bm_additionaldocs/';
        $output_path = $image_path;
        $data = [
            'invoice_id' => $request->invoice_id,
            'uploaded_by' => Auth::id(),
            'document_name' => $new_name,
            'document_orginal_name' => $new_name,
            'file_for' => "BM Attachment",
            'document_path' => $output_path
        ];
        DB::table('bm_other_documents')->insert($data);
        // foreach ($request->file('additionaldoc') as $image) {


        // $orgid = DB::table('organizations')->where('id',  Session::get('organization_id'))->first()->name;
        // $new_name = rand() . '.' . $image->getClientOriginalExtension();
        // $employee_id = Auth::id();
        // if (!file_exists('upload/bm_additionaldocs/' . $employee_id . '/')) {
        //     mkdir('upload/bm_additionaldocs/' . $employee_id . '/', 0777, true);
        // }
        // $output_dir = 'upload/bm_additionaldocs/' . $employee_id . '/';
        // $path= $image->move(public_path($output_dir), $new_name);
        // $image_url = $url . $image_path . $newfilename;



        // $data = array(
        //     'organization_id' =>  Session::get('organization_id'),
        //     'uploaded_by' => $employee_id,
        //     'uploaded_at' => carbon::now()->toDateTimeString(),
        //     'document_orginal_name' => $image->getClientOriginalName(),
        //     'document_name' => $new_name,
        //     'document_ext' => $image->getClientOriginalExtension(),
        //     'document_path' => $output_dir,
        //     'document_url' => $image_url,
        //     'flow_status' => 1,

        // );
        // DB::table('bm_other_documents')->insert($data);
        // $image->move(public_path($output_dir), $newfilename);
        // }
        return 1;
    }

    public function send_emails_to_users(){
        $users = User::where('email_status',0)->get();
        foreach ($users as $user){
            Mail::to($user->email)->send(new SendEmail($user->name, $user->email, '123'));
        }
        User::where('email_status',0)->update(['email_status'=>1]);
        return "Emails sent successfully!";
    }


    public function fc_ticketmovement(){
        $tickets = Invoice::where('status', '=', 7)
        ->where('assigned_to_checker', 54)->get();
        // dd(  $tickets);
        foreach ($tickets as $ticket){

          print_r( $ticket->id );

            $invoices = Invoice::find($ticket->id);
            // dd($invoices);
            $invoices->assigned_by = 54 ;
            $invoices->fc_id = 54 ;
            // $invoices->assigned_to = $req->fp_user;
            $invoices->assigned_to = 53;

            $invoices->fc_to_qc = "Ticket was moved by Admin Bulk Approve";
            // $invoices->qc_id = $req->fp_user;
            $invoices->qc_id = 53 ;

            $invoices->status = 8;
            $invoices->flow_status = 10;
            $invoices->processstatus = "Processed";
            $invoices->sap_posting_date = date('Y-m-d');
            $invoices->sap_posted_by = 54;
            $invoices->reverted_by = null;


            $invoices->save();
            $user = User::find(54);
            $assgineduser = User::find(53);

            $data['user_name'] = ucfirst($user->name);
            // $data['subject'] = 'Ticket Assign';
            $data['assigned_by'] = $assgineduser->name;
            // $data['assigned_by'] = $assgineduser->name;
            $data['subject'] = 'i-VIEW request for ' . $invoices->ticket_id . ' ';
            $email = $assgineduser->email;
            $subject = "Ticket Assigned";

            $adata = array(
                'invoice_id' => $ticket->id,
                'user_id' => Auth::id(),
                'role' => 'Finance-Checker',
                'activity' => 'Finance-checker Approve Ticket to' . $assgineduser->name . '(' . $email . ')',
                'ticket_status' => 1,
                'remark' => "Ticket was moved by Admin Bulk Approve",

            );
            DB::table('new_mis_report_formulation')->where('invoice_id', $ticket->id)->update(
                ['fc_proc_date' => date('Y-m-d h:i:s'), 'qc_rev_date' => date('Y-m-d h:i:s')]
            );
            $invoice=DB::table('invoices')->where('id',$ticket->id)->first();
            DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
                ['status' => 14,'assigned_to' =>  53,'fc_to_qc_date'=> Carbon::now()->format('Y-m-d')]
            );
            DB::table('invoice_activities')->insert($adata);

            }

         return "invoice moved successfully!";
    }



    public function QC_ticketcompleted(){
        $tickets = Invoice::where('status', '=', 8)
        ->where('assigned_to', 53)->get();
        // dd(  $tickets);
        foreach ($tickets as $ticket){
          print_r( $ticket->id );



         $updatestatus = DB::table('invoices')->where('id', $ticket->id)->first();
          DB::table('invoices')->where('id', $ticket->id)->update(["status" => "8", 'qcmark' => 100, 'completed_date' => date('Y-m-d'), 'qc_remark' => 'admin bulk approved', 'reverted_by' => null, 'channel' => $updatestatus->channel != 3 ? null : 3, 'qc_verified' => 1, 'qc_status' => 100]);

          $invoice=DB::table('invoices')->where('id',$ticket->id)->first();
          DB::table('new_requestor_tickets_mis')->where('req_id',$invoice->ticket_id)->update(
              ['status' => 15,'complete_date'=> Carbon::now()->format('Y-m-d')]
          );
          $adata = array(
              'invoice_id' => $ticket->id,
              'user_id' => 53,
              'role' => 'QC',
              'activity' => 'QC Approve Ticket',
              'ticket_status' => 1,
              'remark' => 'Ticket was moved by Admin Bulk Approve',

          );
          DB::table('invoice_activities')->insert($adata);





          $updatestatus = DB::table('invoices')->where('id', $ticket->id)->first();
          DB::table('invoices')->where('ticket_id', $updatestatus->ticket_id)->update(["status" => "100", 'qcmark' =>  'admin bulk approved', 'completed_date' => date('Y-m-d'),]);

          $adata = array(
              'invoice_id' => $ticket->id,
              'user_id' => 53,
              'role' => 'QC',
              'activity' => 'QC Approve Ticket',
              'ticket_status' => 1,
              'remark' => 'Ticket was moved by Admin Bulk Approve',

          );
          DB::table('invoice_activities')->insert($adata);

          DB::table('new_mis_report_formulation')->where('invoice_id', $ticket->id)->update(
              ['qc_proc_date' => date('Y-m-d h:i:s')]
          );



     }

         return "invoice moved successfully!";
    }

    // public function tickate_approve_12hrs()
    // {
    //     $twelveHrsTickate = DB::table('requestor_tickets')
    //         ->whereDate('created_at', '=', now()->toDateString())
    //         ->whereTime('created_at', '<=', now()->subHours(12)->toTimeString())
    //         ->get();
    //         dd(now()->format('h:i A'));
    // }











}
