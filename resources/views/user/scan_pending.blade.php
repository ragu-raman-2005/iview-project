@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/scan_pending.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <br>

    <input type="hidden" name="_token" id="js_csrf_token" value="{!! csrf_token() !!}">
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <div class="row">
        <!--Nav & Tabs -->
        <div class="col-12">
            <div class="card">
                <!-- Nav tabs -->
                <ul class="nav nav-pills nav-justified" role="tablist" style="">
                    <li class="nav-item waves-effect waves-light scantabactivity1">
                        <a class="nav-link tab_1 active scantab1" data-toggle="tab" href="#scanner_invoiceticketstab"
                            role="tab" style="padding:15px; border: 1px solid #ddd;">
                            <span class="d-block d-sm-none"></span>
                            <span class="d-none d-sm-block">
                                Invoice Tickets
                                <?php
                                // $invcount = $get_pending_invoices = DB::table('invoices')
                                //     ->where('uploaded_by', Auth::id())
                                //     ->where('status', 1)
                                //     ->where('deleted_at', null)
                                //     ->where('req_id', null)
                                //     // ->orwhere('status', 4)
                                //     ->orwhere('assigned_to', Auth::id())
                                //     ->where('company_id', '!=', null)
                                //     ->orderBy('created_at', 'desc')
                                //     ->count();

                                $variable = Auth::id();
                                $invcount = DB::table('invoices')
                                    ->orderBy('created_at', 'desc')
                                    ->where(function ($query) use ($variable) {
                                        $query
                                            ->where('uploaded_by', $variable)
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
                                        $query2
                                            ->where('company_id', '!=', null)
                                            ->where('assigned_to', Auth::id())
                                            ->where('deleted_at', null);
                                    })
                                    ->count();

                                ?>
                                <span class="badge badge-danger badge-pill"
                                    id="notificationcount">{{ $invcount }}</span>
                            </span>
                        </a>
                    </li>
                    <li class="nav-item waves-effect waves-light scantabactivity2">
                        <a class="nav-link tab_2 scantab2" data-toggle="tab" href="#scanner_requestticketstab"
                            role="tab" style="padding:15px; border: 1px solid #ddd;">
                            <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                            <span class="d-none d-sm-block">Request Tickets
                                <?php
                                //  $reqcount = DB::table('invoices')
                                //     ->where('uploaded_by', Auth::id())
                                //     ->where('status', 1)
                                //     ->where('req_id', '!=', null)
                                //     ->where('deleted_at', null)
                                //     ->where('req_scannerreject', '!=', 1)
                                //     ->where('payment_status', 0)
                                //     ->orwhere('status', 4)
                                //     ->orderBy('created_at', 'desc')
                                //     ->count();

                                // $reqcount =  DB::table('invoices')::where('uploaded_by', Auth::id())
                                // ->where(function ($query) {
                                //     $query->where('status', 1)
                                //     ->where('deleted_at', null)
                                //     ->where('req_id', '!=', null)
                                //     ->where('req_scannerreject', 0)
                                //     ->where('payment_status', 0);
                                // })
                                // ->orwhere(function ($query2) {
                                //     $query2->where('status', 1)
                                //     ->where('deleted_at', null)
                                //     ->where('req_id', '!=', null)
                                //     ->where('req_scannerreject', 0)
                                //     ->where('reverted_by','!=',null);
                                // })->count();

                                $reqcount = DB::table('invoices')
                                    ->where('uploaded_by', Auth::id())
                                    ->where('status', 1)
                                    ->where('deleted_at', null)
                                    ->where('req_id', '!=', null)
                                    ->where('req_scannerreject', 0)
                                    ->where('payment_status', 0)
                                    // ->orwhere('status', 4)
                                    ->orderBy('created_at', 'desc')
                                    ->count();

                                ?>
                                <span class="badge badge-danger badge-pill"
                                    id="notificationcount">{{ $reqcount }}</span>
                            </span>
                        </a>
                    </li>
                </ul>

                <!-- Tab panes -->
                <div class="tab-content p-3 text-muted">
                    <!--Invoice Tickets-->
                    <div class="tab-pane active" id="scanner_invoiceticketstab" role="tabpanel">
                        <div class="row">
                            <!-- Invoice-Modal -->
                            <div class="modal fade" id="AssigninvoiceModal_scanner" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
                                    role="document">
                                    <div class="modal-content">
                                        <div class="modal-header text-center">
                                            <h5 class="modal-title">Assign Ticket - <span
                                                    class="badge badge-soft-info font-size-12"
                                                    id="ticket_number">Processing</span> </h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="d-flex flex-row">
                                                <div class="p-2">
                                                    <input type="hidden" name="auth_id" id="auth_id"
                                                        value={{ Auth::id() }}>
                                                    <form class="needs-validation form_ticket_assign" novalidate=""
                                                        id="form_ticket_assign">
                                                        <input type="hidden" name="_token" id="csrf_token"
                                                            value="{!! csrf_token() !!}">
                                                        <input type="hidden" name="ticket_id" id="ticket_id">

                                                        <table class="table-sm table-bordered table-striped w-100">
                                                            <tr>
                                                                <td class="card-title">📌 Invoice_Number</td>
                                                                <td class="card-title text-center"><input type="text"
                                                                        class="form-control" id="invoice_number"
                                                                        name="invoice_number" placeholder="Invoice Number"
                                                                        value="" required="">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title">📌 Payment_Type</td>
                                                                <td class="card-title text-center">
                                                                    <select name="payment_type" id="payment_type"
                                                                        class="form-control" required>
                                                                        <option value="2" selected>Full Payment
                                                                        </option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title">📌 Invoice
                                                                    Type</td>
                                                                <td class="card-title text-center">
                                                                    <select name="invoice_type" id="invoice_type"
                                                                        class="form-control" required>
                                                                        <option value="0" disabled selected>
                                                                            ---Select---
                                                                        </option>
                                                                        <option value="1">Reimbursement</option>
                                                                        <option value="2">Vendor Advance</option>
                                                                        <option value="3">Vendor Payment</option>
                                                                        <option value="4">Employee Advance</option>
                                                                        <option value="5">NON-PO Vendor Payment
                                                                        </option>

                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr id="vendorgstapplicablediv">
                                                                <td class="card-title">📌 GST_Applicable</td>
                                                                <td class="card-title text-center">
                                                                    <select class="form-control"
                                                                        aria-label="Default select example"
                                                                        id="gst_applicable" name="gst_applicable"
                                                                        required>
                                                                        <option disabled selected value="0">
                                                                            ---Choose---
                                                                        </option>
                                                                        <option value="1">Yes</option>
                                                                        <option value="2">No</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title" id="empclaims_reqname">📌 Vendor
                                                                    Name</td>
                                                                <td class="card-title text-center">
                                                                    <input type="text" class="form-control"
                                                                        id="vendor_name" name="vendor_name"
                                                                        placeholder="vendor_name" value="" required>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td class="card-title" id="empclaims_reqpurpose">📌 Vendor
                                                                    code</td>
                                                                <td class="card-title text-center">
                                                                    <input type="text" class="form-control"
                                                                        id="vendor_code" name="vendor_code"
                                                                        placeholder="vendor_code" value="" required>
                                                                </td>
                                                            </tr>

                                                            <tr>
                                                                <td class="card-title">📌 Invoice Amount</td>
                                                                <td class="card-title text-center">
                                                                    <input type="number" class="form-control"
                                                                        id="invoice_amount" name="invoice_amount"
                                                                        placeholder="Invoice Amount" value=""
                                                                        required="" min=1>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title">📌 Invoice Date</td>
                                                                <td class="card-title text-center">
                                                                    <input type="date" class="form-control"
                                                                        id="invoice_date" name="invoice_date"
                                                                        placeholder="text" value="" required=""
                                                                        max="<?php echo date('Y-m-d'); ?>">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title">📌 Priority</td>
                                                                <td class="card-title text-center">
                                                                    <select name="priority" id="priority"
                                                                        class="form-control" required>
                                                                        <option value="" disabled selected>Select
                                                                            Priority
                                                                        </option>
                                                                        <option value="1">More Priority</option>
                                                                        <option value="0">Moderate Priority</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr id="approval_type_tr" style="display:none">
                                                                <td class="card-title">📌 Approval Type </td>
                                                                <td class="card-title text-center">
                                                                    <select name="approval_type" id="approval_type" class="form-control" required>
                                                                        <option disabled selected value="0">Select Approval</option>
                                                                        <option value="1">Pre Approval</option>
                                                                        <option value="2">Post Approval</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr class="non_po_type_tr" style="display:none">
                                                                <td class="card-title">📌 Company</td>
                                                                <td class="card-title text-center">
                                                                    <select name="gl_code" id="gl_code" required class="form-control">
                                                                        <option disabled selected>Select Type</option>
                                                                        <option value="HEPL">HEPL</option>
                                                                        <option value="CKPL">CKPL</option>
                                                                        <option value="CIPL">CIPL</option>
                                                                        <option value="CITPL">CITPL</option>
                                                                        <option value="STANCO">STANCO</option>
                                                                        <option value="SAPL">SAPL</option>
                                                                        <option value="EESHU">EESHU</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr class="non_po_type_tr" style="display:none">
                                                                <td class="card-title">📌 Cost Center</td>
                                                                <td class="card-title text-center">
                                                                    <select name="cost_center" id="cost_center" required class="form-control">
                                                                        <option disabled selected>Select Cost Center</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <?php $category_datas = DB::table('categories')
                                                                    ->get()
                                                                    ->toArray(); ?>
                                                                <td class="card-title">📌 Invoice Category</td>
                                                                <td class="card-title text-center">
                                                                    <!-- <select class="form-control required"
                                                                        name="category_assign" id="category_assign">
                                                                        <option value="" disabled selected>
                                                                            --Select---</option>
                                                                        @foreach ($category_datas as $category_data)
                                                                            <option value="{{ $category_data->id }}">
                                                                                {{ ucfirst($category_data->name) }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select> -->
                                                                    <input type="text" class="form-control" name="category_assign" id="cat_name" readonly>
                                                                    <!-- <input type="text" class="form-control" id="vendor_code" name="vendor_code" placeholder="vendor_code" value="" required=""> -->
                                                                </td>
                                                            </tr>
                                                            <tr class="billing_status_inv">
                                                                <td class="card-title">📌 Billing Category </td>
                                                                <td class="card-title text-center">
                                                                    <select class="form-control" aria-label="Default select example" id="billing_inv"
                                                                        name="billing_inv" required>
                                                                        <option disabled selected value="0">---Choose---</option>
                                                                        <option value="1">Non-Billable</option>
                                                                        <option value="2">Billable</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr id="po_inv">
                                                                <td class="card-title">📌 PO Number</td>
                                                                <td class="card-title text-center">
                                                                    <input type="text" class="form-control" id="po_number_inv" name="po_number_inv"
                                                                        placeholder="" value="" required>
                                                                    <span class="form-label float-right" id="ponumberstatus"><span>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title">👨‍✈️ Select BM user</td>
                                                                <td class="card-title text-center">


                                                                    <?php
                                                                    $user_datas1 = App\Models\User::where('role_set', '!=', null)
                                                                        ->get()
                                                                        ->toArray();
                                                                    $a = [];
                                                                    foreach ($user_datas1 as $user_datas11) {
                                                                        $role_set_arr = explode(',', $user_datas11['role_set']);
                                                                        if (in_array('3', $role_set_arr)) {
                                                                            $user_datas111 = $user_datas11;
                                                                            array_push($a, $user_datas111);
                                                                        }
                                                                    }
                                                                    $user_datas_uniq = App\Models\User::whereIn('role', [3])->where('deleted_at',null)
                                                                        ->get()
                                                                        ->toArray();

                                                                    $user_datas = array_unique(array_merge($user_datas_uniq, $a), SORT_REGULAR);

                                                                    ?>








                                                                    <?php
                                                                    // $user_datas = App\Models\User::whereIn('role', [3])
                                                                    //     ->orwhere('role_set', '!=', null)
                                                                    //     ->get()
                                                                    //     ->toArray();
                                                                    ?>

                                                                    @if (count($user_datas) == 1)
                                                                        <select class="form-control required"
                                                                            name="user_assign" id="user_assign" disabled>
                                                                            <option selected
                                                                                value="{{ $user_datas['0']['id'] }}">
                                                                                {{ $user_datas['0']['name'] }}</option>
                                                                        </select>
                                                                    @else
                                                                        <select class="form-control required"
                                                                            name="user_assign" id="user_assign">

                                                                            @foreach ($user_datas as $user_data)
                                                                                <?php $department = DB::table('department')
                                                                                    ->where('id', $user_data['department'])
                                                                                    ->first(); ?>
                                                                                @if (auth()->user()->id == 225)
                                                                                @if ($user_data['id'] == 97)

                                                                                <option value="{{ $user_data['id'] }}">
                                                                                    &#128110
                                                                                    {{ $user_data['name'] }}
                                                                                    <span
                                                                                        style="font-size: 4px; !important">
                                                                                        -
                                                                                        ({{ $department ? $department->name : '' }})
                                                                                    </span>
                                                                                </option>
                                                                                @endif
                                                                                @else
                                                                                <option value="" hidden>--Select---
                                                                                </option>
                                                                                <option value="{{ $user_data['id'] }}">
                                                                                    &#128110
                                                                                    {{ $user_data['name'] }}
                                                                                    <span
                                                                                        style="font-size: 4px; !important">
                                                                                        -
                                                                                        ({{ $department ? $department->name : '' }})
                                                                                    </span>
                                                                                </option>
                                                                                @endif
                                                                            @endforeach

                                                                        </select>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr id="bm_reason_data" style="display:none">
                                                                <td class="card-title">📌 BM-Reason</td>
                                                                <td class="card-title text-center">
                                                                    <input class="form-control" type="text"
                                                                        name="bm_remark" id="bm_remark">
                                                                </td>
                                                            </tr>
                                                            <tr id="scanner_remark_data" style="display: none">
                                                                <td class="card-title">📌 Scanner-Remark</td>
                                                                <td class="card-title text-center">
                                                                    <input class="form-control" type="text"
                                                                        name="bm_remark" id="bm_remark">
                                                                </td>
                                                            </tr>

                                                        </table>
                                                </div>
                                                <div class="p-2">
                                                    <h4 class="card-title mb-4 text-center">Preview-<span
                                                            class="badge badge-soft-info font-size-12"
                                                            id="iframe_ticketid">Initial Document<span></h4>
                                                    <iframe src="{{ asset('images/docimg.gif') }}" width='650px'
                                                        style="height:100%"frameborder='0'> </iframe>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <div id="checklist_not_filled_error" class="text-center"
                                                style="color:red;display:none">
                                                Please Fill the Ticket Check List</div>
                                            <button class="btn btn-success" id="form_ticket_assign_submit"
                                                type="submit">Assign</button>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Checklists-Modal -->
                            <div class="modal fade" id="ChecklistModal_scanner" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Ticket Check List -<span
                                                    class="badge badge-soft-info font-size-12"
                                                    id="checklist_ticket_number"></span></h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>

                                        </div>
                                        <div class="modal-body">
                                            <div class="table-responsive">
                                                {{-- Select Checklists :
                                                <select  class="form-control"
                                                required id="select_checklist">
                                                <option value="" disabled selected>
                                                    ---Select---
                                                </option>
                                                <option value="1" >
                                                   Employee Cliam Checklists
                                                </option>
                                                <option value="2" disabled>
                                                    Others
                                                </option>

                                            </select> --}}
                                                <form class="needs-validation" novalidate=""
                                                    id="scanner_checklist_form">
                                                    <input type="hidden" name="_token" id="csrf_token"
                                                        value="{!! csrf_token() !!}">
                                                    <input type="hidden" name="checkbox_ticket_id"
                                                        id="checkbox_ticket_id" value="">

                                                    <div class="row">
                                                        <div class="col-lg-12">

                                                            <div id="checklist_exist"></div>
                                                            <div id="checklist_not_exist">

                                                                <table class="table table-bordered dt-responsive nowrap"
                                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;display:none"
                                                                    id="others_checklists">
                                                                    <thead class="bg-primary text-white ">
                                                                        <tr>
                                                                            <th class="text-center" scope="col">S.no
                                                                            </th>
                                                                            <th class="text-center" scope="col">Value
                                                                            </th>
                                                                            <th class="text-center" scope="col">Yes
                                                                            </th>
                                                                            <th class="text-center" scope="col">No</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php $master_datas = App\Models\Master::where('master_for', 3)
                                                                            ->get()
                                                                            ->toArray(); ?>
                                                                        @foreach ($master_datas as $key => $master_data)
                                                                            <input id="scanner_checbox_name"
                                                                                name="scanner_checbox_name[]" hidden
                                                                                value="{{ $master_data['id'] }}">
                                                                            <tr>
                                                                                <th class="text-center" scope="col">
                                                                                    {{ $key + 1 }}</th>
                                                                                <th class="text-center" scope="col">
                                                                                    {{ $master_data['master_value'] }}
                                                                                </th>
                                                                                <th class="text-center" scope="col">
                                                                                    <div
                                                                                        class="form-check form-check-inline">
                                                                                        <input class="form-check-input"
                                                                                            type="radio"
                                                                                            name="{{ $master_data['master_value'] }}"
                                                                                            id="business_checkbox1"
                                                                                            value="{{ $master_data['checkbox_value1'] }}"
                                                                                            required>
                                                                                        <label class="form-check-label">
                                                                                            {{ $master_data['checkbox_value1'] }}
                                                                                        </label>
                                                                                    </div>
                                                                                </th>
                                                                                <th class="text-center" scope="col">
                                                                                    <div
                                                                                        class="form-check form-check-inline">
                                                                                        <input class="form-check-input"
                                                                                            type="radio"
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
                                                                            <th class="text-center" scope="col">S.no
                                                                            </th>
                                                                            <th class="text-center" scope="col">Value
                                                                            </th>
                                                                            <th class="text-center" scope="col">Yes
                                                                            </th>
                                                                            <th class="text-center" scope="col">No</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <?php $master_datas = App\Models\Master::where('master_for', 11)
                                                                            ->get()
                                                                            ->toArray(); ?>
                                                                        @foreach ($master_datas as $key => $master_data)
                                                                            <input id="scanner_checbox_name"
                                                                                name="scanner_checbox_name[]" hidden
                                                                                value="{{ $master_data['id'] }}">
                                                                            <tr>
                                                                                <th class="text-center" scope="col">
                                                                                    {{ $key + 1 }}</th>
                                                                                <th class="text-center" scope="col">
                                                                                    {{ $master_data['master_value'] }}
                                                                                </th>
                                                                                <th class="text-center" scope="col">
                                                                                    <div
                                                                                        class="form-check form-check-inline">
                                                                                        <input class="form-check-input"
                                                                                            type="radio"
                                                                                            name="{{ $master_data['master_value'] }}"
                                                                                            id="business_checkbox1"
                                                                                            value="{{ $master_data['checkbox_value1'] }}"
                                                                                            required>
                                                                                        <label class="form-check-label">
                                                                                            {{ $master_data['checkbox_value1'] }}
                                                                                        </label>
                                                                                    </div>
                                                                                </th>
                                                                                <th class="text-center" scope="col">
                                                                                    <div
                                                                                        class="form-check form-check-inline">
                                                                                        <input class="form-check-input"
                                                                                            type="radio"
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
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-success float-right" type="submit">Submit</button>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Page-Layouts starts-->
                            <div class="col-lg-5">
                                <div class="card">
                                    <div class="card-body" style="background-color: #f3f3f3;">
                                        <div class="mt-3 mb-4">
                                            <h4 class="card-title mb-4">Invoices Tickets </h4>
                                            <div class="d-flex">
                                                <div class="flex-fill">
                                                    <?php $company = DB::table('company')
                                                        ->get()
                                                        ->toArray(); ?>
                                                    <select name="selectcompany" id="selectcompany" class="form-control"
                                                        required>
                                                        <option value="" disabled selected>
                                                            ---Select---
                                                        </option>
                                                        @foreach ($company as $companie)
                                                            <option value={{ $companie->id }}>{{ $companie->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="flex-fill">
                                                    <select class="form-control required" name="select_category"
                                                        id="select_category" style="display:none">
                                                        <option value="" disabled selected>--Select---</option>
                                                        @foreach ($category_datas as $category_data)
                                                            <option value="{{ $category_data->id }}">
                                                                {{ ucfirst($category_data->name) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="flex-fill">
                                                    <select class="form-control required" name="media_type"
                                                        id="media_type" style="display:none">
                                                        <option value="" disabled selected>--Select---</option>
                                                        <option value="1" >Media</option>
                                                        <option value="2" >Non-Media</option>
                                                    </select>
                                                </div>
                                                <br>
                                                <div class="" style="float: right;display:none"
                                                    id="upload_invoice">
                                                    Upload New
                                                </div>
                                            </div>
                                            <br>
                                        </div>
                                        <table class="table table-bordered  nowrap text-center"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                            id="invoice_list" width="100%">
                                            <thead class="bg-primary text-white ">
                                                <tr>
                                                    <th class="text-center" scope="col">Ticket no.</th>
                                                    <th class="text-center" scope="col">Uploaded at</th>
                                                    <th class="text-center" scope="col">Status</th>
                                                    <th class="text-center" style="width: 145px;" scope="col">
                                                        Action</th>
                                                </tr>
                                            </thead>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="card">
                                    <div class="card-body" style="background-color: #f3f3f3;">
                                        <h4 class="card-title mb-4 text-center">Preview<span
                                                class="badge badge-soft-info font-size-12"
                                                id="scannerpending_ticketid"><span></h4>
                                        <iframe id="scanner_view_iframe" src="{{ asset('images/docimg.gif') }}" width='100%'
                                            style="height: 760px;"frameborder='0'> </iframe>
                                    </div>
                                </div>
                            </div>
                            <!-- Page-Layouts ends-->

                        </div>
                    </div>

                    <!--Requestor Tickets-->
                    <div class="tab-pane" id="scanner_requestticketstab" role="tabpanel">
                        <div class="row">
                            <!-- Requestor-Modal -->
                            <div class="modal fade" id="req_AssigninvoiceModal_scanner" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
                                role="document">
                                    <div class="modal-content">
                                        <div class="modal-header text-center">
                                            <h5 class="modal-title">Assign Ticket - <span
                                                    class="badge badge-soft-info font-size-12"
                                                    id="ticket_number">Processing</span> </h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="d-flex flex-row">
                                                <div class="p-2">
                                                    <h4 class="card-title float-right"></h4>
                                                    <input type="hidden" name="auth_id" id="auth_id"
                                                        value={{ Auth::id() }}>
                                                    <form class="needs-validation form_ticket_assign" novalidate=""
                                                        id="req_form_ticket_assign">
                                                        <input type="hidden" name="_token" id="csrf_token"
                                                            value="{!! csrf_token() !!}">
                                                        <input type="hidden" name="req_ticket_id" id="req_ticket_id">
                                                        <table class="table-sm table-bordered table-striped w-100">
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
                                                                <td class="card-title"> PO Date
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <input type="date" class="form-control"
                                                                        id="po_date" name="po_date"
                                                                        placeholder="po date" value=""
                                                                        required="" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr id="ponodiv" style="display:none">
                                                                <td class="card-title"> PO Number
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <input type="text" class="form-control"
                                                                        id="po_number" name="po_number"
                                                                        placeholder="po number" value=""
                                                                        required="" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr id="vendorcodediv" style="display:none">
                                                                <td class="card-title"> Vendor Code
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <input type="text" class="form-control"
                                                                        id="req_vendor_code" name="req_vendor_code"
                                                                        placeholder="vendor_code" value=""
                                                                        required="" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title"> Vendor Name
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <input type="text" class="form-control"
                                                                        id="req_vendor_name" name="req_vendor_name"
                                                                        placeholder="Vendor Name" value=""
                                                                        required="" readonly>
                                                                </td>
                                                            </tr>
                                                            <tr id="vendorpoamountdiv">
                                                                <td class="card-title"> PO
                                                                    Amount
                                                                </td>
                                                                <td class="card-title text-center">

                                                                    <input type="number" class="form-control"
                                                                        id="vendor_poamount" name="vendor_poamount"
                                                                        placeholder="PO Amount" value=""
                                                                        required="" readonly>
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
                                                                <td class="card-title"> Invoice
                                                                    Number
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <input type="text" class="form-control"
                                                                        id="invoice_number" name="invoice_number"
                                                                        placeholder="" value="" required="">
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title"> Payment
                                                                    Type
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <select name="payment_type" id="payment_type"
                                                                        class="form-control" required>
                                                                        <option value="" disabled selected>Select
                                                                            category
                                                                        </option>
                                                                        <option value="2">Full Payment</option>
                                                                        <option value="1">Partial Payment</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title"> Invoice
                                                                    Type
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <select name="req_invoice_type" id="req_invoice_type"
                                                                        class="form-control" required>
                                                                        <option value="0" disabled selected>
                                                                            ---Select---
                                                                        </option>
                                                                        <option value="1">Reimbursement</option>
                                                                        <option value="2">vendor advance</option>
                                                                        <option value="3">vendor payment
                                                                        </option>
                                                                        <option value="4">Employee Advance
                                                                        </option>

                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title"> Invoice
                                                                    Amount (Rs :<span id="req_balanceamount"
                                                                        style="color:red"></span>)
                                                                    </label><button style="color: green;border:none"
                                                                        onclick="partialamount(event)"><i
                                                                            class="fa fa-money"
                                                                            aria-hidden="true"></i></button>
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <input type="number" class="form-control"
                                                                        id="req_invoice_amount" name="req_invoice_amount"
                                                                        placeholder="" value="" required=""
                                                                        min=1>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title"> Invoice
                                                                    Date
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <input type="date" class="form-control"
                                                                        id="invoice_date" name="invoice_date"
                                                                        placeholder="" value="" required=""
                                                                        max="<?php echo date('Y-m-d'); ?>">
                                                                </td>
                                                            </tr>
                                                            <tr id="vendorgstapplicablediv">
                                                                <td class="card-title"> GST
                                                                    Applicable
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <select class="form-control"
                                                                        aria-label="Default select example"
                                                                        id="req_gst_applicable" name="req_gst_applicable"
                                                                        required>
                                                                        <option disabled selected value="0">
                                                                            ---Choose---
                                                                        </option>
                                                                        <option value="1">Yes</option>
                                                                        <option value="2">No</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td class="card-title"> Priority
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <select name="priority" id="priority"
                                                                        class="form-control" required>
                                                                        <option value="" disabled selected>Select
                                                                            Priority
                                                                        </option>
                                                                        <option value="1">More Priority</option>
                                                                        <option value="0">Moderate Priority</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <?php $category_datas = DB::table('categories')
                                                                    ->get()
                                                                    ->toArray(); ?>
                                                                <td class="card-title"> Invoice Category
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <select class="form-control required"
                                                                        name="category_assign" id="category_assign">
                                                                        <option value="" disabled selected>
                                                                            --Select---
                                                                        </option>
                                                                        @foreach ($category_datas as $category_data)
                                                                            <option value="{{ $category_data->id }}">
                                                                                {{ ucfirst($category_data->name) }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr id="approval_type_req" style="display:none">
                                                                <td class="card-title"> Approval Type </td>
                                                                <td class="card-title text-center">
                                                                    <select name="approval_type" id="approval_type" class="form-control" required>
                                                                        <option disabled selected value="0">Select Approval</option>
                                                                        <option value="1">Pre Approval</option>
                                                                        <option value="2">Post Approval</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr class="non_po_type_tr" style="display:none">
                                                                <td class="card-title"> Company</td>
                                                                <td class="card-title text-center">
                                                                    <select name="gl_code" id="gl_code_req" required class="form-control">
                                                                        <option disabled selected>Select Type</option>
                                                                        <option value="HEPL">HEPL</option>
                                                                        <option value="CKPL">CKPL</option>
                                                                        <option value="CIPL">CIPL</option>
                                                                        <option value="CITPL">CITPL</option>
                                                                        <option value="STANCO">STANCO</option>
                                                                        <option value="SAPL">SAPL</option>
                                                                        <option value="EESHU">EESHU</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr class="non_po_type_tr" style="display:none">
                                                                <td class="card-title"> Cost Center</td>
                                                                <td class="card-title text-center">
                                                                    <select name="cost_center" id="cost_center_req" required class="form-control">
                                                                        <option disabled selected>Select Cost Center</option>
                                                                    </select>
                                                                </td>
                                                            </tr>
                                                            <tr>

                                                                <?php
                                                                $user_datas1 = App\Models\User::where('role_set', '!=', null)
                                                                    ->get()
                                                                    ->toArray();
                                                                $a = [];
                                                                foreach ($user_datas1 as $user_datas11) {
                                                                    $role_set_arr = explode(',', $user_datas11['role_set']);
                                                                    if (in_array('3', $role_set_arr)) {
                                                                        $user_datas111 = $user_datas11;
                                                                        array_push($a, $user_datas111);
                                                                    }
                                                                }
                                                                $user_datas_uniq = App\Models\User::whereIn('role', [3])
                                                                    ->where('deleted_at',null)
                                                                    ->get()
                                                                    ->toArray();

                                                                $user_datas = array_unique(array_merge($user_datas_uniq, $a), SORT_REGULAR);
                                                                ?>
                                                                <?php
                                                                // $user_datas = App\Models\User::whereIn('role', [3])
                                                                //     ->orwhere('role_set', '!=', null)
                                                                //     ->get()
                                                                //     ->toArray();

                                                                // dd( $user_datas);
                                                                ?>
                                                                <td class="card-title"> Select BM User
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    @if (count($user_datas) == 1)
                                                                        <select class="form-control required"
                                                                            name="user_assign" id="user_assign" disabled>
                                                                            <option selected
                                                                                value="{{ $user_datas['0']['id'] }}">
                                                                                {{ $user_datas['0']['name'] }}</option>
                                                                        </select>
                                                                    @else
                                                                        <select class="form-control required"
                                                                            name="user_assign" id="user_assign">
                                                                            <option value="" hidden>--Select---
                                                                            </option>
                                                                            @foreach ($user_datas as $user_data)
                                                                                <?php $department = DB::table('department')
                                                                                    ->where('id', $user_data['department'])
                                                                                    ->first(); ?>
                                                                                <option value="{{ $user_data['id'] }}">
                                                                                    &#128110{{ $user_data['name'] }}
                                                                                    ({{ $department ? $department->name : '' }})
                                                                                </option>
                                                                            @endforeach
                                                                        </select>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            <tr id="bm_reason_data" style="display: none">
                                                                <td class="card-title"> BM-Reason
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <textarea class="form-control" id="bm_reason" name="bm_reason" disabled></textarea>

                                                                </td>
                                                            </tr>
                                                            <tr id="scanner_remark_data" style="display: none">
                                                                <td class="card-title"> Scanner-Remark
                                                                </td>
                                                                <td class="card-title text-center">
                                                                    <textarea class="form-control" id="scanner_remark" name="scanner_remark" required></textarea>
                                                                </td>
                                                            </tr>
                                                            <tr class="req_emp_detail" style="display:none">
                                                                <td class="card-title"> Travel Remark </td>
                                                                <td class="card-title text-center">
                                                                    <input type="text" class="form-control" id="travel_remark" name="travel_remark" placeholder="travel_remark" value="" readonly>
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
                                                </div>
                                                <div class="p-2">
                                                    <h4 class="card-title mb-4 text-center">Preview-<span
                                                            class="badge badge-soft-info font-size-12"
                                                            id="iframe_reqticketid">Initial Document<span></h4>
                                                    <iframe src="{{ asset('images/docimg.gif') }}" width='650px'
                                                        style="height:100%"frameborder='0'> </iframe>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <div id="req_checklist_not_filled_error" class="text-center"
                                                style="color:red;display:none">
                                                Please Fill the Ticket Check List</div>
                                            <button class="btn btn-success" id="req_form_ticket_assign_submit"
                                                type="submit">Assign</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Requestor Checklists-Modal -->
                            <div class="modal fade" id="req_ChecklistModal_scanner" tabindex="-1" role="dialog"
                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Ticket Check List -<span
                                                    class="badge badge-soft-info font-size-12"
                                                    id="req_checklist_ticket_number"></span></h5>
                                            <button type="button" class="close" data-dismiss="modal"
                                                aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <form class="needs-validation" novalidate="" id="scanner_reqchecklist_form">
                                                <input type="hidden" name="_token" id="csrf_token"
                                                    value="{!! csrf_token() !!}">
                                                <input type="hidden" name="req_checkbox_ticket_id"
                                                    id="req_checkbox_ticket_id" value="">
                                                <div class="table-responsive">
                                                    <div id="req_checklist_exist"></div>
                                                    <div id="req_checklist_not_exist">
                                                        <table class="table table-bordered dt-responsive nowrap"
                                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                            id="">
                                                            <thead class="bg-primary text-white ">
                                                                <tr>
                                                                    <th class="text-center" scope="col">S.no
                                                                    </th>
                                                                    <th class="text-center" scope="col">Value
                                                                    </th>
                                                                    <th class="text-center" scope="col">Yes
                                                                    </th>
                                                                    <th class="text-center" scope="col">No</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php $master_datas = App\Models\Master::where('master_for', 3)
                                                                    ->get()
                                                                    ->toArray(); ?>
                                                                @foreach ($master_datas as $key => $master_data)
                                                                    <input id="scanner_checbox_name"
                                                                        name="scanner_checbox_name[]" hidden
                                                                        value="{{ $master_data['id'] }}">
                                                                    <tr>
                                                                        <th class="text-center" scope="col">
                                                                            {{ $key + 1 }}</th>
                                                                        <th class="text-center" scope="col">
                                                                            {{ $master_data['master_value'] }}
                                                                        </th>
                                                                        <th class="text-center" scope="col">
                                                                            <div class="form-check form-check-inline">
                                                                                <input class="form-check-input"
                                                                                    type="radio"
                                                                                    name="{{ $master_data['master_value'] }}"
                                                                                    id="business_checkbox1"
                                                                                    value="{{ $master_data['checkbox_value1'] }}"
                                                                                    required>
                                                                                <label class="form-check-label">
                                                                                    {{ $master_data['checkbox_value1'] }}
                                                                                </label>
                                                                            </div>
                                                                        </th>
                                                                        <th class="text-center" scope="col">
                                                                            <div class="form-check form-check-inline">
                                                                                <input class="form-check-input"
                                                                                    type="radio"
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
                                                <?php $master_datas = App\Models\Master::where('master_for', 6)
                                                    ->get()
                                                    ->toArray(); ?>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-success float-right" type="submit">Submit</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Page-Layouts starts-->
                            <div class="col-lg-5">
                                <div class="card">
                                    <div class="card-body" style="background-color: #f3f3f3;">

                                        <div class="mt-3">

                                            <h4 class="card-title mb-4">Request Tickets
                                            </h4>
                                            <br>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered  nowrap text-center"
                                                style="border-collapse: collapse; border-spacing: 0; width: 100%;
                                                "
                                                id="req_invoice_list" width="100%">
                                                <thead class="bg-primary text-white ">
                                                    <tr>
                                                        <th class="text-center" scope="col">Ticket no.</th>
                                                        <th class="text-center" scope="col">PO NO</th>
                                                        <th class="text-center" scope="col">Vendor Name</th>
                                                        <th class="text-center" scope="col">Requirement</th>

                                                        <th class="text-center" style="width: 145px;" scope="col">
                                                            Action</th>
                                                        <th class="text-center" scope="col">Status</th>
                                                        <th class="text-center" scope="col">Uploaded at</th>
                                                    </tr>
                                                </thead>

                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="card">
                                    <div class="card-body" style="background-color: #f3f3f3;">
                                        <h4 class="card-title mb-4 text-center">Preview<span
                                                class="badge badge-soft-info font-size-12"
                                                id="scannerpending_reqticketid"><span></h4>
                                        <iframe src="{{ asset('images/docimg.gif') }}" width='100%'
                                            style="height: 760px;"frameborder='0'> </iframe>

                                    </div>
                                </div>
                            </div>
                            <!-- Page-Layouts ends-->
                        </div>
                    </div>
                </div>

            </div>
        </div>



        <!--Additional Uploads-->
        @foreach ($get_tickets as $ticket)
            <div class="modal fade" id="other_upload{{ $ticket->id }}" tabindex="-1" role="dialog"
                aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Other Documents<span class="badge badge-soft-info font-size-12"
                                    id="otherdocscanneticketid{{ $ticket->id }}"><span></h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div id="fileuploader{{ $ticket->id }}" class="col-12">Upload
                                <input type="hidden" id="other_invoice_id">
                            </div>
                            <div class="col-12 m-1" style="text-align:center">
                                <button id="extrabutton{{ $ticket->id }}" class="btn btn-success">submit</button>
                            </div>
                            <table class="table table-bordered dt-responsive nowrap mt-2 text-center"
                                style="border-collapse: collapse; border-spacing: 0; width: 100%; display:none"
                                id="other_documnet_table{{ $ticket->id }}">
                                <thead class="bg-primary text-white ">
                                    <tr>
                                        <th class="text-center" scope="col">ID</th>
                                        <th class="text-center" scope="col">Document Name</th>
                                        <th class="text-center" scope="col">Document Original Name</th>
                                        <th class="text-center" scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="other_tbody{{ $ticket->id }}">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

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

        <div id="myModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Attachment <span class="badge badge-soft-info font-size-12"
                                id="additonaldoc_ticketid">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <iframe src='' width='100%' style="height: 550px;" frameborder='0'>
                        </iframe>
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
                        <h5 class="modal-title" id="exampleModalLabel">Other Documents</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="card">
                            <div class="card-body" style="background-color: #f3f3f3;">
                                <h4 class="card-title mb-4"></h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">ID</th>
                                                <th class="text-center" scope="col">Document Name</th>
                                                <th class="text-center" scope="col">View</th>
                                            </tr>
                                        </thead>
                                        <tbody class="other_tbody">

                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!--PartialPayments Modal-->
        <div class="modal fade" id="partialpayment" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Previous Payment </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="mr-auto p-2">
                                <h6 class="float:left">Total PO Amount : Rs-<span
                                        class="badge badge-soft-danger font-size-12" id="totalpoamount">0</span></h6>
                            </div>
                            <div class="p-2">
                                <h6 class="float:right">Balance PO Amount :Rs-<span
                                        class="badge badge-soft-danger font-size-12" id="balancepoamount">0</span></h6>
                            </div>
                        </div>



                        <div class="table-responsive">
                            <table class="table table-bordered dt-responsive nowrap"
                                style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                                <thead class="bg-primary text-white ">
                                    <tr>
                                        <th class="text-center" scope="col">Invoice No</th>
                                        <th class="text-center" scope="col">Payment Date</th>
                                        <th class="text-center" scope="col">Invoice Amount</th>
                                    </tr>
                                </thead>
                                <tbody class="previousamt_tbody text-center">

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('/js/spinnerjs/modal-loading.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/custom/scan_pending.js') }}"></script>
@endsection
