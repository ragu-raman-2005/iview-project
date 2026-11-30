@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom/bm_pending.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <br>
    <div class="row">
        <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
        <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>

        <!-- Additonal Documents -->

        <div class="modal fade" id="bm_additonaldocModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true" style="background: rgb(0, 0, 0, 0.8); z-index: 100000;">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Upload - Additional Documents </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2">
                                <form id="upload_bm_additonaldoc" method="POST" action="">
                                    <input type="file" name="bm_additionaldocs" id="bm_additionaldocs">
                                    <input type="submit">
                                </form>



                                {{-- <form id="upload_bm_additonaldoc">
                        <input type="file" id="myFile" name="filename">
                        <input type="submit"> --}}
                                </form>
                                <br><br>
                                {{-- <div id="bm_additonaldoc_div">

                    </div> --}}
                                <table class="table table-bordered dt-responsive nowrap"
                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                    id="bm_additonaldoc_table">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th class="text-center" scope="col">S.no</th>
                                            <th class="text-center" scope="col">Doc Name</th>
                                            <th class="text-center" scope="col">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>


                                    </tbody>
                                </table>
                            </div>
                            <div class="p-2">
                                <iframe src="{{ asset('images/docimg.gif') }}" width='650px'
                                    style="height:100%"frameborder='0' id="iframeadddoc"> </iframe>
                            </div>

                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Invoice-Modal -->
        <div class="modal fade" id="AssigninvoiceModal_businessmanager" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number_bm" data-toggle="tooltip" data-placement="right" title=""></span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2">
                                <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                                <form class="needs-validation" novalidate="" id="bm_form" enctype="multipart/form-data">
                                    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                                    <input type="hidden" name="ticket_id_bm" id="ticket_id_bm" value="">
                                    <input type="hidden" name="feedback" id="feedback" value="">
                                    <input type="hidden" name="ticket_status" id="ticket_status" value="">

                                    <table class="table-sm table-bordered table-striped w-100"
                                        id="ticketdetailsby_scanner">
                                        <tr class="req_emp_detail" style="display:none">
                                            <td class="card-title"> Request From</td>

                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="request_from" placeholder="Requestor Name" value=""
                                                    readonly></td>
                                        </tr>
                                        <tr class="req_emp_detail" style="display:none">
                                            <td class="card-title"> Requestor Employee ID</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="id_emp" name="id_emp"
                                                    placeholder="id_emp" value="" readonly>
                                            </td>
                                        </tr>
                                        <tr class="req_emp_detail" style="display:none">
                                            <td class="card-title"> Requestor Employee Company</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="com_emp" name="com_emp"
                                                    placeholder="com_emp" value="" readonly>
                                            </td>
                                        </tr>
                                        <tr class="req_emp_detail" style="display:none">
                                            <td class="card-title"> Requestor Employee Department</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="dep_emp" name="dep_emp"
                                                    placeholder="dep_emp" value="" readonly>
                                            </td>
                                        </tr>
                                        <tr class="req_emp_detail" style="display:none">
                                            <td class="card-title"> Requestor Employee Billing</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="bill_emp" name="bill_emp"
                                                    placeholder="bill_emp" value="" readonly>
                                            </td>
                                        </tr>
                                        <tr id="podatediv" style="display:none">
                                            <td class="card-title">📌 PO Date</td>
                                            <td class="card-title text-center"><input type="date" class="form-control"
                                                    id="po_date" name="po_date" placeholder="po date" value=""
                                                    required="" readonly></td>
                                        </tr>
                                        <tr id="ponodiv" style="display:none">
                                            <td class="card-title">📌 PO Number</td>
                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="po_number" name="po_number" placeholder="po number"
                                                    value="" required="" readonly></td>
                                        </tr>
                                        <tr id="vendorcodediv" style="display:none">
                                            <td class="card-title">📌 Vendor Code</td>
                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="vendor_code" name="vendor_code" placeholder="vendor_code"
                                                    value="" required="" readonly></td>
                                        </tr>
                                        <tr id="vendornamediv" style="display:none">
                                            <td class="card-title">📌 Vendor Name</td>
                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="vendor_name" name="vendor_name" placeholder="vendor_name"
                                                    value="" required="" readonly></td>
                                        </tr>
                                        <tr id="vendorpoamountdiv" style="display:none">
                                            <td class="card-title"> PO
                                                Amount
                                            </td>
                                            <td class="card-title text-center">

                                                <input type="number" class="form-control"
                                                    id="vendor_poamount" name="vendor_poamount"
                                                    placeholder="PO Amount" value="" readonly>
                                                <a style="cursor: pointer;color: blue;"
                                                    class="fa fa-paperclip view pdf"
                                                    title="View Attachment" href=""
                                                    target="_blank" id="poqcattachemntview">
                                                    PO Attachment</a>
                                            </td>
                                        </tr>
                                        <tr id="paydiv" class="req_emp_detail" style="display: none">
                                            <td class="card-title">📌 Payment Mode</td>
                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="paytype" name="paytype" placeholder="paytype" value=""
                                                    readonly></td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Scanner</td>
                                            <td class="card-title text-center" id="scanner_id" name="scanner_id">Arun
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Business_Maker</td>
                                            <td class="card-title text-center" id="bm_id" name="bm_id">Arun</td>
                                        </tr>
                                        <tr id="bh_data" style="display: none">
                                            <td class="card-title">📌 Business Head</td>
                                            <td class="card-title text-center" id="bh_id" name="bh_id">Arun</td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Category</td>
                                            <td class="card-title text-center" id="category_id" name="category_id">Arun
                                            </td>
                                        </tr>
                                        <tr id="approval_type_row" style="display:none">
                                            <td class="card-title">📌 Approval Type</td>
                                            <td class="card-title text-center">
                                                <select class="form-control" id="approval_type_bm" name="approval_type_bm" disabled>
                                                    
                                                    <option value="1">Pre Approval</option>
                                                    <option value="2">Post Approval</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Ticket Number</td>
                                            <td class="card-title text-center" id="ticket_id" name="ticket_id">#SK1235
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Invoice Number</td>
                                            <td class="card-title text-center" id="invoice_number_bm"
                                                name="invoice_number_bm">9001235</td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Vendor Name</td>
                                            <td class="card-title text-center" id="vendor_name_bm" name="vendor_name_bm">
                                                9001235</td>
                                            <td class="card-title text-center on_hold_input" style="display: none"
                                                id="onhold_vendor_name_bm" name="vendor_name_bm"></td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Vendor GST</td>
                                            <td class="card-title text-center" id="vendorgst_bm" name="vendorgst_bm">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Invoice Type</td>
                                            <td class="card-title text-center" id="invoice_typebm"
                                                name="invoice_amount_bm"></td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Invoice Amount</td>
                                            <td class="card-title text-center" id="invoice_amount_bm"
                                                name="invoice_amount_bm">6000000</td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Invoice Date</td>
                                            <td class="card-title text-center" id="invoice_date_bm"
                                                name="invoice_date_bm"></td>
                                        </tr>
                                        <tr id="ba_to_bm_data" style="display:none">
                                            <td class="card-title">📌 BA-Approver-Remark</td>
                                            <td class="card-title text-center" id="ba_to_bm">Bm-Reason</td>
                                        </tr>
                                        <tr id="bh_to_bm_data" style="display:none">
                                            <td class="card-title">📌 BH-Approver-Remark</td>
                                            <td class="card-title text-center" id="bh_to_bm">Bm-Reason</td>
                                        </tr>
                                        <tr id="bm_reason_data" style="display:none">
                                            <td class="card-title">📌 Bm-Reason</td>
                                            <td class="card-title text-center" id="bm_reason">Bm-Reason</td>
                                        </tr>
                                        <tr id="scanner_remark_data" style="display:none">
                                            <td class="card-title">📌 Scanner-Remark</td>
                                            <td class="card-title text-center" id="scanner_remark">BA-Reason</td>
                                        </tr>
                                        <tr id="ba_reason_data" style="display:none">
                                            <td class="card-title">📌 BA-Reason</td>
                                            <td class="card-title text-center" id="ba_reason">BA-Reason</td>
                                        </tr>
                                        <tr id="fm_reason_data" style="display:none">
                                            <td class="card-title">📌 FM-Reason</td>
                                            <td class="card-title text-center" id="fm_reason">fm-Reason</td>
                                        </tr>
                                        <tr id="bm_remark_data" style="display:none">
                                            <td class="card-title">📌 BM-Remark</td>
                                            <td class="card-title text-center">
                                                <input class="form-control" type="text" name="bm_remark"
                                                    id="bm_remark">
                                            </td>
                                        </tr>
                                        <tr id="tickettypeshowstatus" style="display:none">
                                            <td class="card-title">👨‍✈️ Select Ticket Type</td>
                                            <td class="card-title">
                                                <select name="ticket_type" id="ticket_type" class="form-control"
                                                    required>
                                                    <option value="2" selected>New</option>
                                                </select>
                                            </td>
                                        </tr>                                       
                                        <td class="card-title">📌 Upload <br><span style="color:red">(Optional)</span>
                                        </td>
                                        <td class="card-title text-center">
                                            <a class="btn btn-info text-center text-white" data-toggle="modal"
                                                data-target="#bm_additonaldocModal">+ Additon Doc</a>&nbsp(<span
                                                style="font-size:15px;color:rgb(238, 11, 11)" id="doccountfrombm">0</span>
                                            Doc ADDED)
                                            {{-- <input type="file" class="form-control" id="uploadvalidation" name=""
                                            placeholder="" value="" required="" style=""> --}}
                                        </td>
                                        </tr>
                                        <tr id="usrerselect">
                                            <?php
                                            // $user_datas1 = App\Models\User::where('role_set', '!=', null)
                                            //     ->get()
                                            //     ->toArray();
                                            // $a = [];
                                            // foreach ($user_datas1 as $user_datas11) {
                                            //     $role_set_arr = explode(',', $user_datas11['role_set']);
                                            //     if (in_array('4', $role_set_arr)) {
                                            //         $user_datas111 = $user_datas11;
                                            //         array_push($a, $user_datas111);
                                            //     }
                                            // }
                                            // $user_datas_uniq = App\Models\User::whereIn('role', [4])
                                            //     ->get()
                                            //     ->toArray();

                                            // $user_datas = array_unique(array_merge($user_datas_uniq, $a), SORT_REGULAR);
                                            ?>
                                            <td class="card-title">👨‍✈️ Select BA User </td>
                                            <td class="card-title text-center" id="select_busniness_approver"
                                                name="select_busniness_approver">
                                                {{-- @if (count($user_datas) == 1)
                                                    {{ $user_datas['0']['name'] }}
                                                    <input type="hidden" name="assign_user_ba"
                                                        value="{{ $user_datas['0']['id'] }}">
                                                @else
                                                    <select class="form-control" id="assign_user_ba"
                                                        name="assign_user_ba" required>
                                                        <option selected disabled value="">Choose User</option>
                                                        @foreach ($user_datas as $user_data)
                                                            <?php
                                                            // $department = DB::table('department')
                                                            //     ->where('id', $user_data['department'])
                                                            //     ->first();
                                                            ?>
                                                            <option value="{{ $user_data['id'] }}">&#128110
                                                                {{ $user_data['name'] }}
                                                                <span style="font-size: 4px; !important"> -
                                                                    ({{ $department ? $department->name : '' }})
                                                                </span>
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif --}}
                                            </td>
                                        </tr>
                                        <tr id="usrerselect_fs" style="display:none">
                                            <?php $user_datas_fs = App\Models\User::whereIn('role', [42])
                                            ->where('deleted_at', null)
                                            ->get()
                                            ->toArray();
                                            ?>
                                            <td class="card-title">👨‍✈️ Select FS User </td>
                                            <td class="card-title text-center" id="select_fs"
                                                name="select_fs">
                                                @if (count($user_datas_fs) == 1)
                                                    <?php $department = DB::table('department')
                                                        ->where('id', $user_datas_fs['0']['department'])
                                                        ->first(); ?>
                                                    <input class="form-control"
                                                        value="{{ $user_datas_fs['0']['name'] }} - ({{ $department ? $department->name : '' }}) "
                                                        disabled>
                                                    <input type="hidden" name="assign_user_fs" id="assign_user_fs" disabled
                                                        value="{{ $user_datas_fs['0']['id'] }}">
                                                @else
                                                    <select class="form-control required" id="assign_user_fs"
                                                        name="assign_user_fs" disabled>
                                                        @foreach ($user_datas_fs as $user_data)
                                                            <?php $department = DB::table('department')
                                                                ->where('id', $user_data['department'])
                                                                ->first(); ?>
                                                            <option value="{{ $user_data['id'] }}">
                                                                {{ $user_data['name'] }}
                                                                <span style="font-size: 4px; !important"> -
                                                                    ({{ $department ? $department->name : '' }})
                                                                </span>
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr id="usrerselect_fm" style="display:none">
                                            <?php $user_datas_fm = App\Models\User::where('role', [43])
                                            ->where('deleted_at', null)
                                            ->get()
                                            ->toArray();
                                            ?>
                                            <td class="card-title">👨✈️ Select Finance Maker </td>
                                            <td class="card-title text-center">
                                                @if (count($user_datas_fm) == 1)
                                                    {{ $user_datas_fm['0']['name'] }}
                                                    <input type="hidden" name="assign_user_fm" id="assign_user_fm" disabled
                                                        value="{{ $user_datas_fm['0']['id'] }}">
                                                @else
                                                    <select class="form-control required" id="assign_user_fm"
                                                        name="assign_user_fm" disabled>
                                                        <option selected disabled value="">--Select---</option>
                                                        @foreach ($user_datas_fm as $user_data)
                                                            <option value="{{ $user_data['id'] }}">
                                                                {{ $user_data['name'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <table id="travel_tbl"  class="table-sm table-bordered table-striped w-100">
                                                <tr>
                                                    <th class="">
                                                        <label for=""><b>Cab </b></label>
                                                    </th>
                                                    <th  class="">
                                                        <label for=""><b>Flight </b></label>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td class="">
                                                        <div id="cab_division"></div>
                                                    </td>
                                                    <td  class="">
                                                        <div id="flight_division"></div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <th class="">
                                                        <label for=""><b>Train </b></label>
                                                    </th>
                                                    <th  class="">
                                                        <label for=""><b>Hotel </b></label>
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td class="">
                                                        <div id="train_division"></div>
                                                    </td>
                                                    <td  class="">
                                                        <div id="hotel_division"></div>
                                                    </td>
                                                </tr>
                                                <tr id="emp_tr">
                                                    <td class="card-title">Accompanied  Employees</td>
                                                    <td class="card-title text-center">
                                                        <div id="emp_division"></div>
                                                    </td>
                                                </tr>
                                            </table>                                  
                                        </tr>

                                    </table>
                                    <br>
                                    <div class="row" id="ticketdetailsby_bm" style="display: none">

                                        <div class="col-md-6 form-group" style="display:none">
                                            <label class="form-label" for="validationCustom01">Type</label>
                                            <input type="text" class="form-control" id="uploadvalidation"
                                                name="" placeholder="Non-PO" value="Non-PO" required=""
                                                readonly>
                                        </div>
                                        <div class="col-md-6 form-group non_po_type">
                                            <label class="form-label" for="validationCustom01">📌 Company</label>
                                            <select name="gl_code" id="gl_code" required="" class="form-control"
                                                placeholder="Select Type">
                                                <option disabled selected>Select Type</option>
                                                <option value="HEPL">HEPL</option>
                                                <option value="CKPL">CKPL</option>
                                                <option value="CIPL">CIPL</option>
                                                <option value="CITPL">CITPL</option>
                                                <option value="STANCO">STANCO</option>
                                                <option value="SAPL">SAPL</option>
                                                <option value="EESHU">EESHU</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6 form-group non_po_type">
                                            <label class="form-label" for="validationCustom01">📌 Cost Center</label>
                                            <select name="cost_center" id="cost_center" required=""
                                                class="form-control" placeholder="Select Type">
                                                <!-- <option disabled selected>Select Type</option>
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
                                                <option value="CK_Institution">CK_Institution</option> -->
                                            </select>
                                        </div>
                                        <?php $user_datas = App\Models\User::whereIn('role', [42])
                                            ->where('deleted_at', null)
                                            ->get()
                                            ->toArray();
                                        ?>
                                        <div class="col-md-6 form-group">
                                            <label class="form-label" for="validationCustom01"> 👨‍✈️ Select FS
                                                User</label>
                                            @if (count($user_datas) == 1)
                                                <?php $department = DB::table('department')
                                                    ->where('id', $user_datas['0']['department'])
                                                    ->first(); ?>
                                                <input class="form-control"
                                                    value="{{ $user_datas['0']['name'] }} - ({{ $department ? $department->name : '' }}) "
                                                    disabled>
                                                <input type="hidden" name="assign_user_bm" id="assign_user_bm"
                                                    value="{{ $user_datas['0']['id'] }}">
                                            @else
                                                <select class="form-control required" id="assign_user_bm"
                                                    name="assign_user_bm">
                                                    @foreach ($user_datas as $user_data)
                                                        <?php $department = DB::table('department')
                                                            ->where('id', $user_data['department'])
                                                            ->first(); ?>
                                                        <option value="{{ $user_data['id'] }}">
                                                            {{ $user_data['name'] }}
                                                            <span style="font-size: 4px; !important"> -
                                                                ({{ $department ? $department->name : '' }})
                                                            </span>
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @endif
                                        </div>
                                    </div>
                                    <br>
                            </div>
                            <div class="p-2">
                                <h4 class="card-title mb-4 text-center">Preview-<span
                                        class="badge badge-soft-info font-size-12" id="iframe_ticketid">Initial
                                        Document<span></h4>
                                <iframe src="{{ asset('images/docimg.gif') }}" width='650px'
                                    style="height:100%"frameborder='0'> </iframe>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <div id="checklist_not_filled_error" class="text-center" style="color:red;">Please
                            Fill the Ticket Check List</div>
                        <div class="row" id="form_ticket_assign_submit">
                            <a class="btn btn-warning " id="business_maker_hold"
                                style="color:#fff;">On-Hold</a>&nbsp;&nbsp;
                            <a class="btn btn-danger form_ticket_assign_submitt " id="revertbtn"
                                style="color:#fff;">Revert</a>
                            &nbsp;&nbsp; <button class="btn btn-success form_ticket_assign_submit" type="submit"
                                style="text-align: right;position: relative;margin-left: auto; color:#fff">Assign</button>
                        </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- Checklists-Modal -->
        <div class="modal fade" id="ChecklistModal_businessmanager" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Ticket Check List -<span
                                class="badge badge-soft-info font-size-12" id="checklist_ticket_number"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="needs-validation" novalidate="" id="bm_checklist_form">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="checkbox_ticket_id" id="checkbox_ticket_id" value="">
                            <div class="table-responsive">
                                <div id="checklist_exist"></div>
                                <div id="checklist_not_exist">
                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;display:none"
                                        id="others_checklists">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">S.no</th>
                                                <th class="text-center" scope="col">Value</th>
                                                <th class="text-center" scope="col">Yes</th>
                                                <th class="text-center" scope="col">No</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $master_datas = App\Models\Master::where('master_for', 4)
                                                ->get()
                                                ->toArray(); ?>
                                            @foreach ($master_datas as $key => $master_data)
                                                <input id="bm_checbox_name" name="bm_checbox_name[]" hidden
                                                    value="{{ $master_data['id'] }}">
                                                <tr>
                                                    <th class="text-center" scope="col">
                                                        {{ $key + 1 }}</th>
                                                    <th class="text-center" scope="col">
                                                        {{ $master_data['master_value'] }}</th>
                                                    <th class="text-center" scope="col">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox1"
                                                                value="{{ $master_data['checkbox_value1'] }}" required>
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value1'] }}
                                                            </label>
                                                        </div>
                                                    </th>
                                                    <th class="text-center" scope="col">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox2"
                                                                value=" {{ $master_data['checkbox_value2'] }}">
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value2'] }}
                                                            </label>
                                                        </div>
                                                    </th>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <div id="emp_claim_bulk_controls" style="display:none; margin-bottom: 10px;">
                                        <button type="button" class="btn btn-sm btn-success" onclick="bulkSelectEmpClaim('yes')">Bulk Yes</button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="bulkSelectEmpClaim('no')">Bulk No</button>
                                        <button type="button" class="btn btn-sm btn-secondary" onclick="bulkSelectEmpClaim('clear')">Clear All</button>
                                    </div>
                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;display:none"
                                        id="emp_claim_checklists">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">S.no</th>
                                                <th class="text-center" scope="col">Value</th>
                                                <th class="text-center" scope="col">Yes</th>
                                                <th class="text-center" scope="col">No</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $master_datas = App\Models\Master::where('master_for', 12)
                                                ->get()
                                                ->toArray(); ?>
                                            @foreach ($master_datas as $key => $master_data)
                                                <input id="bm_checbox_name" name="bm_checbox_name[]" hidden
                                                    value="{{ $master_data['id'] }}">
                                                <tr>
                                                    <th class="text-center" scope="col">
                                                        {{ $key + 1 }}</th>
                                                    <th class="text-center" scope="col">
                                                        {{ $master_data['master_value'] }}</th>
                                                    <th class="text-center" scope="col">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox1"
                                                                value="{{ $master_data['checkbox_value1'] }}" required>
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value1'] }}
                                                            </label>
                                                        </div>
                                                    </th>
                                                    <th class="text-center" scope="col">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox2"
                                                                value=" {{ $master_data['checkbox_value2'] }}">
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value2'] }}
                                                            </label>
                                                        </div>
                                                    </th>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-success" type="submit">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feedbacks-Modal -->
        <div class="modal fade" id="feedback_comments" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Feedbacks</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <table class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                            <thead class="bg-primary text-white ">
                                <tr>
                                    <th class="text-center" scope="col">Feedback</th>
                                    <th class="text-center" scope="col">created_by</th>
                                    <th class="text-center" scope="col">created_at</th>
                                </tr>
                            </thead>
                            <tbody class="other_tbody" id="feedbacktbody">
                            </tbody>
                        </table>

                    </div>
                </div>

            </div>
        </div>


        <!-- view-Activity -->
        <div id="myActivityModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Activity-<span class="badge badge-soft-info font-size-12"
                                id="myactivityticket_numbers"></span><span id="show_approval_type"></span></h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <div class="col-12">
                            <div class="container">
                                <div id="timeline-1" class="">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-10 col-sm-offset-1">
                                            <div class="timeline-container">
                                                <div class="timeline-label">
                                                    <span class="label label-primary arrowed-in-right label-lg">
                                                        <b>Ticket Flow</b>
                                                    </span>
                                                </div>

                                                <div class="timeline-items">


                                                    <div id="tracktimeline"></div>



                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <!-- Other Document-Modal -->
        <div class="modal fade" id="view_other_documents" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Other Documents <span
                                class="badge badge-soft-info font-size-12" id="bmotherdocpending_ticketid"><span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <table class="table table-bordered dt-responsive nowrap text-center"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                            <thead class="bg-primary text-white " style="width: 100%;">
                                <tr style="width: 100%;">
                                    <th class="text-center" scope="col">ID</th>
                                    <th class="text-center" scope="col">Document For</th>
                                    <th class="text-center" scope="col">Document Name</th>
                                    <th class="text-center" scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody class="other_tbody">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Iframe Document-Modal -->
        <div id="myModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Attachment <span class="badge badge-soft-info font-size-12"
                                id="bmprocessingticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <iframe id="iframe_view_attachment" src='' width='100%' style="height: 550px;" frameborder='0'>
                        </iframe>
                    </div>

                </div>
            </div>
        </div>

        <!-- Page-Layouts starts-->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4">Latest Transactions</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered  nowrap text-center"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                            id="bussiness_manager_table">
                            <thead class="bg-primary text-white ">
                                <tr>
                                    <th class="text-center" scope="col">Ticket no.</th>
                                    <th class="text-center" scope="col">Uploaded at</th>
                                    <th class="text-center" scope="col">Status</th>
                                    <th class="text-center" scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4 text-center">Preview<span class="badge badge-soft-info font-size-12"
                            id="bmpending_ticketid"><span></h4>
                    <iframe id="bmiframe" src="{{ asset('images/docimg.gif') }}" width='100%'
                        style="height: 760px;"frameborder='0'> </iframe>
                </div>
            </div>
        </div>
        <!-- Page-Layouts ends-->

    </div>
    <a id="others_download"></a>

@endsection
@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/bm_pending.js') }}"></script>
    <script src="{{ URL::asset('/js/spinnerjs/modal-loading.js') }}"></script>
@endsection
