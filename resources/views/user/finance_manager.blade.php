@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom/custom_style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />

    <style>
        .form-control[readonly] {
            background-color: rgb(233, 227, 227) !important;
        }
    </style>
@endsection
@section('content')
    <br>
    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
    <div class="row">
        <!-- Invoice-Modal -->
        <div class="modal fade" id="AssigninvoiceModal_financemanager" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Assign Tickets - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number_fm" data-toggle="tooltip" data-placement="right" title=""></span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2">
                                <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                                <form class="needs-validation" novalidate="" id="finanace_manger_form">
                                    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                                    <input type="hidden" name="ticket_id_fm" id="ticket_id_fm" value="">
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
                                            <td class="card-title">📌 PO Date</td>
                                            <td class="card-title text-center"><input type="date" class="form-control"
                                                    id="po_date" name="po_date" placeholder="po date" value=""
                                                    required="" readonly></td>
                                        </tr>
                                        <tr id="ponodiv" style="display:none">
                                            <td class="card-title">📌 PO Number</td>
                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="po_number" name="po_number" placeholder="po number" value=""
                                                    required="" readonly></td>
                                        </tr>

                                        <tr id="vendorcodediv" style="display:none">
                                            <td class="card-title">📌 Vendor Code</td>
                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="vendor_code" name="vendor_code" placeholder="vendor_name"
                                                    value="" required="" readonly></td>
                                        </tr>
                                        <tr id="vendornamediv" style="display:none">
                                            <td class="card-title">📌 Vendor Name</td>
                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="vendor_name" name="vendor_name" placeholder="vendor_name"
                                                    value="" required="" readonly></td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Scanner</td>
                                            <td class="card-title text-center" id="scanner_id" name="scanner_id">Arun
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Business Maker</td>
                                            <td class="card-title text-center" id="business_Maker_id"
                                                name="business_Maker_id">
                                                Ajay
                                            </td>
                                        </tr>
                                        <tr id="ba_div" style="display: none">
                                            <td class="card-title">📌 Business Approver</td>
                                            <td class="card-title text-center" id="ba_id" name="ba_id">Ajay</td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Finance Sorter</td>
                                            <td class="card-title text-center" id="fs_id" name="fs_id">Ajay</td>
                                        </tr>
                                        <tr id="bh_data" style="display: none">
                                            <td class="card-title">📌 Business Head</td>
                                            <td class="card-title text-center" id="bh_id" name="bh_id">Arun</td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Category</td>
                                            <td class="card-title text-center" id="category_id" name="category_id">Ajay
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Ticket Number</td>
                                            <td class="card-title text-center" id="ticket_id_fs">#SK1235</td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Invoice Number</td>
                                            <td class="card-title text-center" id="invoice_number_fs">9001235</td>
                                        </tr>
                                        <tr class="non_po_type" style="display:none">
                                            <td class="card-title">📌 GL-Code</td>
                                            <td type="text" class="card-title text-center" id="gl_code"></td>
                                        </tr>
                                        <tr class="non_po_type" style="display:none">
                                            <td class="card-title">📌 Cost Center</td>
                                            <td type="text" class="card-title text-center" id="cost_center"></td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Invoice Type</td>
                                            <td class="card-title text-center" id="invoice_typefm"
                                                name="invoice_amount_fm"></td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Invoice Amount</td>
                                            <td class="card-title text-center" id="invoice_amount_fs">6000000</td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Vendor GST</td>
                                            <td class="card-title text-center" id="vendorgst_fm"></td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Invoice Date</td>
                                            <td class="card-title text-center" id="invoice_date_fs"></td>
                                        </tr>
                                        <?php $user_datas = App\Models\User::whereIn('role', [45])
                                        ->get()
                                        ->toArray();
                                    ?>
                                    <tr id="paydiv" class="req_emp_detail" style="display: none">
                                        <td class="card-title">📌 Payment Mode</td>
                                        <td class="card-title text-center"><input type="text" class="form-control"
                                                id="paytype" name="paytype" placeholder="paytype" value=""
                                                readonly></td>
                                    </tr>
                                    <tr>
                                        <td class="card-title">👨‍✈️ Select User</td>
                                        <td class="card-title text-center">
                                            @if (count($user_datas) == 1)
                                                {{ $user_datas['0']['name'] }}
                                                <input type="hidden" class="form-control required"
                                                    id="assign_user_qc" name="assign_user_qc"
                                                    value="{{ $user_datas[0]['id'] }}">
                                            @else
                                                <select class="form-control required" id="assign_user_qc"
                                                    name="assign_user_qc">
                                                    <option value="" hidden>--Select---</option>
                                                    @foreach ($user_datas as $user_data)
                                                        <option value="{{ $user_data['id'] }}">{{ $user_data['name'] }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="card-title">🔵 Process Status</td>
                                        <td class="card-title text-center">
                                            <select class="form-control required" name="processstatus"
                                                id="processstatus">
                                                <option value="0" selected disabled>--Select---</option>
                                                <option value="Processed">Processed</option>
                                                <option value="On-Hold">On-Hold</option>
                                                <option value="Pending">Pending</option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="card-title">📆 SAP Posting Date</td>
                                        <td class="card-title text-center">
                                            <input type="date" class="form-control" id="sap_posting_date"
                                                name="sap_posting_date" required="" max={{ date('Y-m-d') }}
                                                value="">
                                        </td>
                                    </tr>
                                        <tr>
                                            <td class="card-title">📌 SAP IR</td>
                                            <td class="card-title text-center" id="invoice_date_fs">
                                                <div id="sap_ir_error"></div>
                                                <input type="text" class="form-control" name="sap_ir" id="sap_ir"
                                                    required>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 SAP Refer no</td>
                                            <td class="card-title text-center" id="invoice_date_fs">
                                                <div id="sap_ir_error"></div>
                                                <input type="text" class="form-control" name="sap_ref" id="sap_ref"
                                                    required>
                                            </td>
                                        </tr>
                                        <tr id="bm_remark_data" style="display: none">
                                            <td class="card-title">📌 BM-Remark</td>
                                            <td class="card-title text-center" id="bm_remark" name="bm_remark">Arun</td>
                                        </tr>
                                        <tr id="fc_reason_data" style="display: none">
                                            <td class="card-title">📌 FC-Reason</td>
                                            <td class="card-title text-center" id="fc_reason" name="fc_reason">Arun</td>
                                        </tr>
                                        <tr id="fm_remark_data" style="display: none">
                                            <td class="card-title">📌 FM-Remark</td>
                                            <td class="card-title">
                                                <input class="form-control" type="text" id="fm_remark"
                                                    name="fm_remark">
                                            </td>
                                        </tr>
                                        <?php $user_datas = App\Models\User::whereIn('role', [44])
                                            ->get()
                                            ->toArray();

                                        ?>
                                        <tr id="fs_to_fm_data" style="display:none">
                                            <td class="card-title">📌 FS-Approver-Remark</td>
                                            <td class="card-title text-center" id="fs_to_fm" name="fs_to_fm">Arun</td>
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
                                        class="badge badge-soft-info font-size-12" id="iframe_ticketid">Initial
                                        Document<span></h4>
                                <iframe src="{{ asset('images/docimg.gif') }}" width='650px'
                                    style="height:100%"frameborder='0'> </iframe>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer  text-center">
                        <div id="checklist_not_filled_error" class="text-center" style="color:red;display:none">
                            Please Fill the Ticket Check List</div>
                        <br>
                        <div class="text-center">
                            <center>
                                <button class="btn btn-primary form_ticket_assign_submit" id="finanace_manager_approve"
                                    type="submit">Approve</button>
                                    <button class="btn btn-danger " id="finanace_manager_revert">Reject</button>

                                {{-- <button class="btn btn-warning " id="finanace_manager_hold" type="submit" hidden>On
                                    Hold</button> --}}
                            </center>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Checklists-Modal -->
        <div class="modal fade" id="ChecklistModal_financemanager" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Ticket Check List -<span
                                class="badge badge-soft-info font-size-12" id="checklist_ticket_number"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="financemanager_checklist_form">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="checkbox_ticket_id" id="checkbox_ticket_id" value="">
                            <div class="table-responsive">
                                <div id="checklist_exist"></div>
                                <div id="checklist_not_exist">
                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">S.no</th>
                                                <th class="text-center" scope="col">Value</th>
                                                <th class="text-center" scope="col">Yes</th>
                                                <th class="text-center" scope="col">No</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $master_datas = App\Models\Master::where('master_for', 8)
                                                ->get()
                                                ->toArray(); ?>
                                            @foreach ($master_datas as $key => $master_data)
                                                <input id="bm_checbox_name" name="fm_checbox_name[]" hidden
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
                                                                value=" {{ $master_data['checkbox_value2'] }}" required>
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
                        <div class="card">
                            <div class="card-body" style="background-color: #f3f3f3;">
                                <h4 class="card-title mb-4"></h4>
                                <div class="table-responsive">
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

                        <table class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                            <thead class="bg-primary text-white ">
                                <tr>
                                    <th class="text-center" scope="col">ID</th>
                                    <th class="text-center" scope="col">Document For</th>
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

        <!-- Page-Layouts starts-->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4">Latest Transactions</h4>
                    <div class="table-responsive">
                        <table class="table table-bordered  nowrap text-center"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="finance_manager_table">
                            <thead class="bg-primary text-white ">
                                <tr>
                                    <!-- <th class="text-center" scope="col" >S.No</th> -->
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
                            id="fmpending_ticketid"><span></h4>
                    <iframe src="{{ asset('images/docimg.gif') }}" width='100%'
                        style="height: 760px;"frameborder='0'> </iframe>
                </div>
            </div>
        </div>
        <!-- Page-Layouts ends-->

    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('/js/spinnerjs/modal-loading.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/custom/finance_manager.js') }}"></script>
@endsection
