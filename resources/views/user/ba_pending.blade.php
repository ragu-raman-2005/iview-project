@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <?php $bugamt = DB::table('masters')
        ->where('master_for', 10)
        ->first(); ?>
    <p style="text-align:center;color:blueviolet;animation: blink 3s linear infinite;font-weight:bold" class="blink"
        id="notes"><span style="color:red">*&nbsp&nbsp</span>Invoice Amount more than
        Rs:{{ $bugamt->checkbox_value1 }}/-
        Ticket move to Businness Head
        automatically -FYI 🌺🌻</p>

    <div class="row">

        <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
        <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>

        <!-- Invoice-Modal -->
        <div class="modal fade" id="AssigninvoiceModal_businessapprover" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h5 class="modal-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number_ba" data-toggle="tooltip" data-placement="right" title=""></span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2">
                        <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                        <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                        <input type="hidden" name="ticket_id_bm" id="ticket_id_bm" value="">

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
                                <td class="card-title text-center"><input type="date" class="form-control" id="po_date"
                                        name="po_date" placeholder="po date" value="" required="" readonly></td>
                            </tr>
                            <tr id="ponodiv" style="display:none">
                                <td class="card-title">📌 PO Number</td>
                                <td class="card-title text-center"><input type="text" class="form-control" id="po_number"
                                        name="po_number" placeholder="po number" value="" required="" readonly>
                                </td>
                            </tr>
                            <tr id="vendorcodediv" style="display:none">
                                <td class="card-title">📌 Vendor Code</td>
                                <td class="card-title text-center"><input type="text" class="form-control"
                                        id="vendor_code" name="vendor_code" placeholder="vendor_code" value=""
                                        required="" readonly></td>
                            </tr>
                            <tr id="vendornamediv" style="display:none">
                                <td class="card-title">📌 Vendor Name</td>
                                <td class="card-title text-center"><input type="text" class="form-control"
                                        id="vendor_name" name="vendor_name" placeholder="vendor_name" value=""
                                        required="" readonly></td>
                            </tr>
                            <tr id="paydiv" class="req_emp_detail" style="display: none">
                                <td class="card-title">📌 Payment Mode</td>
                                <td class="card-title text-center"><input type="text" class="form-control"
                                        id="paytype" name="paytype" placeholder="paytype" value=""
                                        readonly></td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Scanner</td>
                                <td class="card-title text-center" id="scanner_id" name="scanner_id">Arun</td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Business Maker</td>
                                <td class="card-title text-center" id="business_Maker_id" name="business_Maker_id">Ajay
                                </td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Category</td>
                                <td class="card-title text-center" id="category_id" name="category_id">Ajay</td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Ticket Number</td>
                                <td class="card-title text-center" id="ticket_id_ba" name="ticket_id_ba">#SK1235</td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Vendor Name</td>
                                <td class="card-title text-center" id="vendor_name_ba" name="vendor_name_ba"></td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Vendor Code</td>
                                <td class="card-title text-center" id="vendor_code_ba" name="vendor_code_ba"></td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Invoice Type</td>
                                <td class="card-title text-center" id="invoice_typeba" name="invoice_amount_ba"></td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Vendor GST</td>
                                <td class="card-title text-center" id="vendorgst_ba" name="vendorgst_ba"></td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Invoice Number</td>
                                <td class="card-title text-center" id="invoice_number_ba" name="invoice_number_ba">
                                    9001235
                                </td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Invoice Amount</td>
                                <td class="card-title text-center" id="invoice_amount_ba" name="invoice_amount_ba">
                                    6000000</td>
                            </tr>
                            <tr>
                                <td class="card-title">📌 Invoice Date</td>
                                <td class="card-title text-center" id="invoice_date_ba" name="invoice_date_ba">
                                </td>
                            </tr>

                            <tr id="ba_reject_remark" style="display: none">
                                <td class="card-title">👨‍✈️ BA-Reject Remark</td>
                                <td class="card-title text-center" id="ba_reject_remark_data"
                                    name="ba_reject_remark_data">
                                </td>
                            </tr>
                            <tr id="bh_reject_remark" style="display: none">
                                <td class="card-title">👨‍✈️ BH-Reject Remark</td>
                                <td class="card-title text-center" id="bh_reject_remark_data"
                                    name="bh_reject_remark_data">
                                </td>
                            </tr>
                            <tr id="bm_remark_data" style="display: none">
                                <td class="card-title">👨‍✈️ BM-Remark</td>
                                <td class="card-title text-center" id="bm_remark" name="bm_remark"></td>
                            </tr>
                            <tr id="bh_reason_data" style="display: none">
                                <td class="card-title">👨‍✈️ BH-Reason</td>
                                <td class="card-title text-center" id="bh_reason" name="bh_reason"></td>
                            </tr>
                            <tr id="bm_to_ba_data" style="display: none">
                                <td class="card-title">👨‍✈️ BM-Approver-Remark</td>
                                <td class="card-title text-center" id="bm_to_ba" name="bm_to_ba"></td>
                            </tr>
                            <tr id="ba_reason_data" style="display: none">
                                <td class="card-title">👨‍✈️ BA-Remark</td>
                                <td>
                                    <input class="form-control" type="text" id="ba_reason" name="ba_reason">
                                </td>
                            </tr>
                            <div id="bh_alert"></div>
                            <tr id="bh_box" style="display:none">
                                <?php
                                $user_datas1 = App\Models\User::where('role_set', '!=', null)
                                  ->where('deleted_at', null)
                                    ->get()
                                    ->toArray();
                                $a = [];
                                foreach ($user_datas1 as $user_datas11) {
                                    $role_set_arr = explode(',', $user_datas11['role_set']);
                                    if (in_array('5', $role_set_arr)) {
                                        $user_datas111 = $user_datas11;
                                        array_push($a, $user_datas111);
                                    }
                                }
                                $user_datas_uniq = App\Models\User::where('id', 44)
                                ->where('deleted_at', null)
                                    ->get()
                                    ->toArray();

                                $bh_datas = array_unique(array_merge($user_datas_uniq, $a), SORT_REGULAR);
                                ?>

                                <?php
                                //  $bh_datas = App\Models\User::whereIn('role', [5])
                                //     ->get()
                                //     ->toArray();

                                    ?>
                                <td class="card-title">👨‍✈️ Select Business Head</td>
                                <td class="card-title text-center" id="busniness_head" name="busniness_head">
                                    {{-- @if (count($bh_datas) == 1)
                                        {{ $bh_datas['0']['name'] }}
                                        <input type="hidden" id="bh_value" name="bh"
                                            value="{{ $bh_datas['0']['id'] }}">
                                    @else
                                        <select id="bh_value" name="bh" class="form-control">
                                            <option value="">Select Business Head</option>
                                            @foreach ($bh_datas as $bh_data)
                                                <option value="{{ $bh_data['id'] }}">{{ $bh_data['name'] }}</option>
                                            @endforeach
                                        </select>
                                    @endif --}}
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
                            {{-- <tr>
                                <?php $user_datas = App\Models\User::whereIn('role', [42])
                                    ->where('deleted_at', null)
                                    ->get()
                                    ->toArray(); ?>
                                @foreach ($user_datas as $user_data)
                                    <option value="{{ $user_data['id'] }}" >{{ $user_data['name'] }}</option>
                                @endforeach
                            </tr> --}}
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
                    <div class="modal-footer">
                        <form class="text-center needs-validation" novalidate="" id="ba_form">
                            <button class="btn btn-danger" type="submit" id="ba_reject">Reject</button>
                            <button class="btn btn-success" type="submit" id="ba_approve">Approve</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checklists-Modal -->
        <div class="modal fade" id="ChecklistModal_businessapprover" tabindex="-1" role="dialog"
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
                        <form class="needs-validation" novalidate="" id="ba_checklist_form">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="checkbox_ticket_id" id="checkbox_ticket_id" value="">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <?php $master_datas = App\Models\Master::where('master_for', 4)
                                                    ->get()
                                                    ->toArray(); ?>
                                                <div>
                                                    @foreach ($master_datas as $key => $master_data)
                                                        <div class="form-check form-check-inline">
                                                            <h6>{{ $key + 1 }}.</h6>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input id="ba_checbox_name" name="ba_checbox_name[]" hidden
                                                                value="{{ $master_data['id'] }}">{{ $master_data['master_value'] }}</input>
                                                        </div>

                                                        <div class="form-check form-check-inline">
                                                            <h6 id="business_checbox_name">
                                                                {{ $master_data['master_value'] }}</h6>
                                                        </div>

                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox1"
                                                                value="{{ $master_data['checkbox_value1'] }}">
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value1'] }}
                                                            </label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox2"
                                                                value=" {{ $master_data['checkbox_value2'] }}">
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value2'] }}
                                                            </label>
                                                        </div>

                                                        <br>
                                                    @endforeach
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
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
                        <h5 class="modal-title">View Activity-<span
                                class="badge badge-soft-info font-size-12"
                                id="myactivityticket_numbers"></span><span id="show_approval_type"></span></h5>
                        <button type="button" class="close"
                            data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <div class="col-12">
                            <div class="container">
                                <div id="timeline-1" class="">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-10 col-sm-offset-1">
                                            <div class="timeline-container">
                                                <div class="timeline-label">
                                                    <span
                                                        class="label label-primary arrowed-in-right label-lg">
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
                            id="bussiness_approver_table">
                            <thead class="p-2 bg-primary text-white text-center">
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
                    <h4 class="card-title mb-4">Preview<span class="badge badge-soft-info font-size-12"
                            id="bapending_ticketid"><span></h4>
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
    <script type="text/javascript" src="{{ URL::asset('js/custom/ba_pending.js') }}"></script>
@endsection
