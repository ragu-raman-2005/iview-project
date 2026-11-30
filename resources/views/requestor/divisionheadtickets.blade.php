@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h3 class="page-title mb-0 font-size-18">Division Head-Dashboard</h3>
            </div>
        </div>
    </div>
    @include('layouts.dashboard_divisionheadform')

    <div class="row">
        <!-- Requestor Modal -->
        <div class="modal fade" id="AssigninvoiceModal_dh" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h5 class="modal-title"> Requestor Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2">
                                <h4 class="card-title float-right"></h4>
                                <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                                <form class="needs-validation form_ticket_assign" novalidate="" id="form_ticket_assign">
                                    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                                    <input type="hidden" name="ticket_id" id="ticket_id">
                                    <table class="table-sm table-bordered table-striped w-100">
                                        <tr>
                                            <td class="card-title">📌 Requestor_From</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="request_from"
                                                    placeholder="Requestor From" value="" required="" readonly>
                                            </td>
                                        </tr>
                                        <tr id="empiddiv" class="req_emp_detail" style="display:none">
                                            <td class="card-title">📌 Requestor Employee ID</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="id_emp" name="id_emp"
                                                    placeholder="id_emp" value="" readonly>
                                            </td>
                                        </tr>
                                        <tr id="empcomdiv" class="req_emp_detail" style="display:none">
                                            <td class="card-title">📌 Requestor Employee Company</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="com_emp" name="com_emp"
                                                    placeholder="com_emp" value="" readonly>
                                            </td>
                                        </tr>
                                        <tr id="empdepdiv" class="req_emp_detail" style="display:none">
                                            <td class="card-title">📌 Requestor Employee Department</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="dep_emp" name="dep_emp"
                                                    placeholder="dep_emp" value="" readonly>
                                            </td>
                                        </tr>
                                        <tr id="empbilldiv" class="req_emp_detail" style="display:none">
                                            <td class="card-title">📌 Requestor Employee Billing</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="bill_emp" name="bill_emp"
                                                    placeholder="bill_emp" value="" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Last_Approver_Name</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="requestor_name"
                                                    placeholder="Requestor Name" value="" required="" readonly>

                                            </td>
                                        </tr>

                                        <tr>
                                            <td class="card-title">📌 Last Approver Date</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="requestor_date"
                                                    placeholder="Requestor Name" value="" required="" readonly>

                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Request Type</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="request_name"
                                                    name="invoice_number" placeholder="Request Name" value=""
                                                    required="" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Bill of Quantity</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="bill_qty"
                                                    name="invoice_name" placeholder="Bill Qty" value="" required=""
                                                    readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Vendor Quote</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="vendor_quote"
                                                    name="invoice_amount" placeholder="Vendor Quote" value=""
                                                    required="" readonly>

                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Requirement</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="requirement"
                                                    name="invoice_date" placeholder="Requirement" value=""
                                                    required="" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Department</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="department"
                                                    name="department" placeholder="department" value=""
                                                    required="" readonly>
                                            </td>
                                        </tr>
                                        <tr id="paydiv" class="req_emp_detail" style="display: none">
                                            <td class="card-title">📌 Payment Mode</td>
                                            <td class="card-title text-center"><input type="text" class="form-control"
                                                    id="paytype" name="paytype" placeholder="paytype" value=""
                                                    readonly></td>
                                        </tr>
                                        <tr id="budgetdiv" style="display:none">
                                            <td class="card-title">📌 Budget value</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="budget_value"
                                                    name="invoice_date" placeholder="Budget value" value=""
                                                    required="" readonly>
                                            </td>
                                        </tr>
                                        <tr id="qtydiv" style="display:none">
                                            <td class="card-title">📌 Quantity</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="qty"
                                                    name="invoice_date" placeholder="qty" value="" required=""
                                                    readonly>
                                            </td>
                                        </tr>
                                        <tr id="quotationdiv" style="display:none">
                                            <td class="card-title">📌 Quotations</td>
                                            <td class="card-title text-center">
                                                <table class="table-sm table-bordered table-striped w-100"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                    <thead>
                                                        <tr class="bg-primary text-white text-center">
                                                            <th scope="col">#</th>
                                                            <th scope="col">Quotation</th>
                                                            <th scope="col">Quantity</th>
                                                            <th scope="col">Brand</th>
                                                            <th scope="col">Price</th>
                                                            <th scope="col">File</th>
                                                            <th scope="col" id="perquantity">per/quantity</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="" class="text-center text-dark">

                                                        <tr id="quote1row">
                                                        </tr>
                                                        <tr id="quote2row">

                                                        </tr>
                                                        <tr id="quote3row">

                                                        </tr>
                                                        <tr id="nonquote">
                                                        </tr>

                                                    </tbody>
                                                </table>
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
                                                <tr id="emp_tr">
                                                    <td class="card-title">Travel Remark</td>
                                                    <td class="card-title text-center">
                                                        <div id="travel_remark"></div>
                                                    </td>
                                                </tr>
                                            </table>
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
                        <center>
                            <a class="btn btn-danger form_ticket_assign_submitt " id="dh_reject"
                                style="color:#fff;"></i>Reject</a>
                            <a class="btn btn-success form_ticket_assign_submitt" id="dh_approve"
                                style="color:#fff;"></i>Approve</a>
                        </center>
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
                                    <th class="text-center" scope="col">Created_by</th>
                                    <th class="text-center" scope="col">Created_at</th>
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
                                id="myactivityticket_numbers"></h5>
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
                        <iframe src={{ asset('images/docimg.gif') }} width='100%' style="height: 550px;" frameborder='0'> </iframe>
                    </div>
                </div>
            </div>
        </div>

        <!-- Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4 text-center">Tickets</h4>
                    <table class="table table-bordered  nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="dh_process_table">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th scope="col">Req_ID</th>
                                <th scope="col">Request_for</th>
                                <th scope="col">Request From</th>
                                <th scope="col">Bill Qty</th>
                                <th scope="col">Vendor Quote</th>
                                <th scope="col">Requirement</th>
                                <th scope="col">Budget Value</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="" class="text-center text-dark">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('/js/spinnerjs/modal-loading.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/custom/divisionheadtickets.js') }}"></script>
@endsection
