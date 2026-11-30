<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\DataTables;
use App\Models\Invoice;
use App\Models\Master;
use Session;
use Auth;
use DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
         
    }
    public function index(Request $request)
{
    $role = Session::get('role');
   

    if ($role == '1') {
        
        return view('admin/user_list');
    } else if ($role == '2') {
        $get_tickets = DB::table('invoices')->get();
        return view('user/scan_pending')->with('get_tickets', $get_tickets);
    } else if ($role == '3') {
        
        return view('user/bm_pending');
    } else if ($role == '5') {
        return view('user/bh_pending');
    } else if ($role == '4') {
        return view('user/ba_pending');
    } else if ($role == '11') {
        return view('user/viewoverallticket');
    } else if ($role == '42') {
        return view('user/finance_sorter');
    } else if ($role == '43') {
        return view('user/finance_manager');
    } else if ($role == '44') {
        return view('user/finance_checker');
    } else if ($role == '45') {
        return view('user/quality_checker');
    } else if ($role == '154') {
        return view('requestor/requestor_tickets');
    } else if ($role == '155') {
        return view('requestor/purchasebmtickets');
    } else if ($role == '156') {
        return view('requestor/businessfinancetickets');
    } else if ($role == '157') {
        return view('requestor/poqctickets');
    } else if ($role == '158') {
        return view('user/utrtickets');
    } else if ($role == '160') {
        return view('user/employees');
    } else {
        Auth::logout();
        return redirect('/login');
    }
}
    
    public function changepassword(Request $request)
    {
        //Change Password
        DB::table('users')->where('email', $request->email)->update([
            'password' => Hash::make($request->password),
            'is_pwdreset' => 1
        ]);
        return redirect('/');
    }
    public function my_activity(Type $var = null)
    {
        return view('admin/my_activity');
    }
    public function masterdata()
    {
        return view('admin/masterdata');
    }
    public function report() 
    {
        $user = User::get();
        return view('admin/report', compact('user'));
    }
    public function invoicereplacement() 
    {
        $user = User::get();
        return view('admin/invoicereplacement', compact('user'));
    }
    public function pbmreplacement()
    {
        return view('admin/pbmreplacement');
    }
    public function holidayentry()
    {
        return view('admin/holidays');
    }
    public function mis()
    {
        $user = User::get();
        return view('user/mis', compact('user'));
    }
    public function bh_budget(Type $var = null)
    {
        $budget_data = Master::where('master_for', 10)->get()->toArray();
        return view('admin/budget_data', compact('budget_data'));
    }
    public function ticket_list()
    {
        return view('admin/ticket_list');
    }
    public function delete_list()
    {
        return view('user/delete_list');
    }
    public function scticket_list()
    {
        $get_tickets = DB::table('invoices')->get();

        return view('user/scan_pending')->with('get_tickets', $get_tickets);
    }
    public function user_list()
    {
        return view('admin/user_list');
   }
    public function scan_pending()
    {

        return view('user/scan_pending');
    }
    public function ba_pending()
    {
        return view('user/ba_pending');
    }
    public function bm_pending()
    {
        return view('user/bm_pending');
    }

    public function bm_processing()
    {
        return view('user/processed_tickets_bm');
    }
    public function ba_processing()
    {
        return view('user/processed_tickets_ba');
    }
    public function ba_rejected()
    {
        return view('user/rejected_tickets_ba');
    }
    public function fs_processing()
    {
        return view('user/processed_tickets_fs');
    }
    public function fm_processing()
    {
        return view('user/processed_tickets_fm');
    }
    public function fc_processing()
    {
        return view('user/processed_tickets_fc');
    }
    public function financesorter_processing()
    {
        return view('user/finance_sorter');
    }
    public function financemanager_processing()
    {
        return view('user/finance_manager');
    }
    public function financechecker_processing()
    {
        return view('user/finance_checker');
    }
    public function qualitychecker_processing()
    {
        return view('user/quality_checker');
    }
    public function misqc_processing()
    {
        return view('user/mis_qc');
    }
    public function share_misqc_processing()
    {
        return view('user/share_mis_qc');
    }
    public function poqcmis_processing()
    {
        return view('requestor/poqc_mis');
    }


    public function scanner_pending_tickets()
    {
        return view('user/scanner_pending_tickets');
    }
    public function financesorter_pending_tickets()
    {
        return view('user/financesorter_pending_tickets');
    }
    public function financemanager_pending_tickets()
    {
        return view('user/financemanager_pending_tickets');
    }
    public function on_hold_tickets()
    {
        return view('user/on_hold_tickets');
    }
    public function qc_completed_ticket()
    {
        return view('user/qc_completed_ticket');
    }
    public function view_profile()
    {
        return view('user/view_profile');
    }
    public function requestor_tickets()
    {
        return view('requestor/requestor_tickets');
    }
    public function approval_requestor_tickets()
    {
        return view('requestor/approval_requestor_tickets');
    }
    public function divisionheadtickets()
    {
        return view('requestor/divisionheadtickets');
    }
    public function purchasebmtickets()
    {
        $get_tickets = DB::table('requestor_tickets')->get();

        return view('requestor/purchasebmtickets')->with('get_tickets', $get_tickets);
    }
    public function businessfinancetickets()
    {
        return view('requestor/businessfinancetickets');
    }
    public function bhrequestortickets()
    {
        return view('requestor/bh_requestortickets');
    }
    public function overall_ticket()
    {
        return view('requestor/overallticket_requestortickets');
    }
    public function poqctickets()
    {

        return view('requestor/poqctickets');
    }
    public function utrcompeletedtickets()
    {

        return view('user/paymentcompleted');
    }
    public function utrtickets()
    {
        return view('user/utrtickets');
    }
    public function session_restore(Request $request)
    {
        $request->session()->forget('role');
        $request->session()->put('role', $request->role);
        DB::table('users')->where('id', Auth::id())->update(['role' => $request->role,]);
        return redirect()->route('home');
    }

    public function getMenuCounts()
    {
        $role = Session::get('role');
        $userId = Auth::id();
        $user = Auth::user();
        $role_set = $user->role_set;

        // Main role count (value1)
        $value1 = $this->getRoleCount($role, $userId);

        // Requestor invoice count
        $req_invoice_count = DB::table('requestor_tickets')
            ->where('assigned_to', $userId)
            ->where('status', '!=', 0)
            ->count();

        // Inbox total from all roles
        $totalinbox = [];
        $inboxDetails = [];
        if (strpos($role_set, ',') !== false) {
            $role_array = explode(',', $role_set);
            foreach ($role_array as $role_val) {
                $pendingvalue = $this->getRoleCount($role_val, $userId);
                $totalinbox[] = $pendingvalue;
                $role_name = DB::table('masters')->where('id', $role_val)->first();
                $inboxDetails[] = [
                    'role_val' => $role_val,
                    'role_name' => $role_name ? ucfirst($role_name->master_value) : '',
                    'count' => $pendingvalue
                ];
            }
        }
        $sumtotalinbox = array_sum($totalinbox);

        // Inbox sub-counts
        $inbox_sub = [];
        if ($role == 5) {
            $inbox_sub['bh_req'] = DB::table('requestor_tickets')->where('assigned_to', $userId)->where('status', '!=', 0)->where('bh_id', 44)->count();
        }
        if (Session::get('pbm_role') == 155) {
            $inbox_sub['pbm'] = DB::table('requestor_tickets')->where('assigned_to', $userId)->where('status', '!=', 0)->where('dh_id', '!=', null)->count();
        }
        if ($user->is_divisonhead == 1) {
            $inbox_sub['dh'] = DB::table('requestor_tickets')->where('assigned_to', $userId)->where('dh_id', $userId)->where('status', '!=', 0)->count();
        }
        if ($user->is_supervisor == 1) {
            $inbox_sub['supervisor'] = DB::table('requestor_tickets')->where('assigned_to', $userId)->where('requestor_id', '!=', null)->where('status', '!=', 0)->where('dh_id', null)->count();
        }

        return response()->json([
            'value1' => $value1,
            'req_invoice_count' => $req_invoice_count,
            'sumtotalinbox' => $sumtotalinbox,
            'inboxDetails' => $inboxDetails,
            'inbox_sub' => $inbox_sub,
        ]);
    }

    private function getRoleCount($role, $userId)
    {
        switch ($role) {
            case 2:
                $count1 = DB::table('invoices')
                    ->where(function ($query) use ($userId) {
                        $query->where('uploaded_by', $userId)
                            ->where('req_id', null)
                            ->where('status', 1)
                            ->where('deleted_at', null)
                            ->where('payment_status', 0)
                            ->where('company_id', '!=', null);
                    })
                    ->orWhere(function ($query2) use ($userId) {
                        $query2->where('company_id', '!=', null)
                            ->where('assigned_to', $userId)
                            ->where('deleted_at', null);
                    })
                    ->count();
                $count2 = DB::table('invoices')
                    ->where('uploaded_by', $userId)
                    ->where('status', 1)
                    ->where('deleted_at', null)
                    ->where('req_id', '!=', null)
                    ->where('req_scannerreject', 0)
                    ->where('payment_status', 0)
                    ->count();
                return $count1 + $count2;
            case 3:
                return DB::table('invoices')
                    ->where('assigned_to', $userId)
                    ->where('status', '!=', 0)
                    ->where('deleted_at', null)
                    ->where(function ($query) use ($userId) {
                        $query->where('assigned_to', $userId)
                            ->where('role_assigned', 5)
                            ->orWhere('role_assigned', 3)
                            ->orWhere('role_assigned', null);
                    })
                    ->count();
            case 4:
                return DB::table('invoices')
                    ->where('assigned_to', $userId)
                    ->where('bm_id', '!=', null)
                    ->where('role_assigned', 4)
                    ->where('status', '!=', 0)
                    ->count();
            case 5:
                return DB::table('invoices')
                    ->where('assigned_to', $userId)
                    ->where('bm_id', '!=', null)
                    ->where('role_assigned', 5)
                    ->where('status', '!=', 0)
                    ->count();
            case 42:
                return DB::table('invoices')
                    ->where('status', 5)
                    ->where('deleted_at', null)
                    ->where('assigned_to', $userId)
                    ->count();
            case 43:
                return DB::table('invoices')
                    ->where('status', 6)
                    ->where('deleted_at', null)
                    ->where('assigned_to', $userId)
                    ->where('status', '!=', 0)
                    ->count();
            case 44:
                return DB::table('invoices')
                    ->where('deleted_at', null)
                    ->where('assigned_to_checker', $userId)
                    ->where('assigned_to', null)
                    ->count();
            case 45:
                return DB::table('invoices')
                    ->where('deleted_at', null)
                    ->where('qc_id', $userId)
                    ->where('status', 8)
                    ->count();
            case 158:
                return DB::table('invoices')
                    ->where('deleted_at', null)
                    ->where('status', 100)
                    ->count();
            default:
                return 0;
        }
    }
}
