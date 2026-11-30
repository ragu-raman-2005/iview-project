@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">

    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h3 class="page-title mb-0 font-size-18">PO QC-Dashboard</h3>

            </div>
        </div>
    </div>
    @include('layouts.dashboard_poqcform')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h3 class="page-title mb-0 font-size-18">Channel-Dashboard</h3>

            </div>
        </div>
    </div>
    {{-- @include('layouts.dashboard_req_channel') --}}
    <div class="row">
        <!-- Requestor Modal -->
        <div class="modal fade" id="AssigninvoiceModal_pbm" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document" >
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h5 class="modal-title">Requestor Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2">
                        <form class="needs-validation form_ticket_assign" enctype="multipart/form-data" novalidate=""
                            id="form_ticket_assign">
                            <input type="hidden" name="ticket_id" id="ticket_id">
                            <table class="table-sm table-bordered table-striped w-100">
                                <tr>
                                    <td class="card-title">📌 Requestor_From</td>

                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="request_from" placeholder="Requestor Name" value="" required=""
                                            readonly></td>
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

                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="requestor_name" placeholder="Requestor Name" value="" required=""
                                            readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Request Type</td>

                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="request_name" name="request_name" placeholder="Request Name" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Bill of Quantity</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="bill_qty" name="bill_qty" placeholder="Bill Qty" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Vendor Quote</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="vendor_quote" name="vendor_quote" placeholder="Vendor Quote" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Requirement</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="requirement" name="requirement" placeholder="Requirement" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Department</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="department" name="department"
                                            placeholder="department" value="" required="" readonly>
                                </tr>
                                <tr id="paydiv" class="req_emp_detail" style="display: none">
                                    <td class="card-title">📌 Payment Mode</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="paytype" name="paytype" placeholder="paytype" value=""
                                            readonly></td>
                                </tr>
                                {{-- <div class="col-md-12 form-group">
                                        <label class="form-label" for="validationCustom01">Department</label>
                                        <input type="text" class="form-control" id="department" name="department"
                                            placeholder="department" value="" required="" readonly>
                                    </div> --}}
                                <tr id="budgetdiv" style="display: none">
                                    <td class="card-title">📌 Budget value</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="budget_value" name="budget_value" placeholder="Budget value"
                                            value="" required="" readonly></td>
                                </tr>
                                <tr id="qtydiv" style="display: none">
                                    <td class="card-title">📌 Quantity</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="qty" name="qty" placeholder="qty" value=""
                                            required="" readonly></td>
                                </tr>

                                <tr id="quote1tr" style="display:none">
                                    <td class="card-title">Quote-1</td>
                                    <td class="card-title text-center">

                                        <div class="row">
                                            <label class="form-label col-md-6 float-left">Quantity:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q1quantity" name="q1quantity">
                                            <label class="form-label col-md-6 float-left"> Brand:</label>
                                            <input type="text" class="form-control col-md-6" required=""
                                                id="q1brand" name="q1brand">
                                            <label class="form-label col-md-6 float-left"> Value:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q1value" name="q1value">
                                            <input type="file" class="form-control" required="" id="q1file"
                                                name="q1file">
                                        </div>

                                    </td>

                                </tr>
                                <tr id="quote2tr" style="display:none">
                                    <td class="card-title">Quote-2</td>
                                    <td class="card-title text-center">

                                        <div class="row">
                                            <label class="form-label col-md-6 float-left">Quantity:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q2quantity" name="q2quantity">
                                            <label class="form-label col-md-6 float-left"> Brand:</label>
                                            <input type="text" class="form-control col-md-6" required=""
                                                id="q2brand" name="q2brand">
                                            <label class="form-label col-md-6 float-left"> Value:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q2value" name="q2value">
                                            <input type="file" class="form-control" required="" id="q2file"
                                                name="q2file">
                                        </div>

                                    </td>
                                </tr>
                                <tr id="quote3tr" style="display:none">
                                    <td class="card-title">Quote-3</td>
                                    <td class="card-title text-center">

                                        <div class="row">
                                            <label class="form-label col-md-6 float-left">Quantity:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q3quantity" name="q3quantity">
                                            <label class="form-label col-md-6 float-left"> Brand:</label>
                                            <input type="text" class="form-control col-md-6" required=""
                                                id="q3brand" name="q3brand">
                                            <label class="form-label col-md-6 float-left"> Value:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q3value" name="q3value">
                                            <input type="file" class="form-control" required="" id="q3file"
                                                name="q3file">
                                        </div>

                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Quotations</td>
                                    <td class="card-title text-center">
                                        <table class="table table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                            id="quotationtablelist">
                                            <thead>
                                                <tr class="bg-primary text-white text-center">
                                                    <th scope="col">Quotation</th>
                                                    <th scope="col">Quantity</th>
                                                    <th scope="col">Brand</th>
                                                    <th scope="col">Price</th>
                                                    <th scope="col">File</th>
                                                    <th scope="col" id="perquantity"></th>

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

                                <tr id="podatediv" style="display:none">
                                    <td class="card-title">📌 PO Date</td>
                                    <td class="card-title text-center">

                                        <input type="date" class="form-control" id="po_date" name="po_date"
                                            placeholder="po date" value="" required="" readonly>

                                    </td>
                                </tr>
                                <tr id="ponodiv" style="display:none">
                                    <td class="card-title">📌 PO Number</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="po_number" name="po_number"
                                            placeholder="po number" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="vendorcodediv" style="display:none">
                                    <td class="card-title">📌 Vendor Code</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_code" name="vendor_code"
                                            placeholder="vendor_code" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="vendorcodediv" style="display:none">
                                    <td class="card-title">📌 Vendor GST</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_gst" name="vendor_gst"
                                            placeholder="vendor_gst" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Vendor Name</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_name" name="vendor_name"
                                            placeholder="vendor_name" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title"> 📌 PO Amount</td>
                                    <td class="card-title text-center">

                                        <input type="number" class="form-control" id="vendor_poamount"
                                            name="vendor_poamount" placeholder="PO Amount" value="" required=""
                                            readonly>
                                        <a style="cursor: pointer; padding: 5px;  color: blue;"
                                            class="fa fa-paperclip view pdf" title="View Attachment" href=""
                                            target="_blank" id="poqcattachemntview">&nbsp PO Attachment</a>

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
                            <input type="submit" class="btn btn-success form_ticket_assign_submitt" id="pbm_approve"
                                placeholder="" style="color:#fff;" value="Approve" name="">
                            <input type="submit" class="btn btn-warning form_ticket_assign_submitt" id="pbm_observation"
                                placeholder="" style="color:#fff;" value="Observation Approve" name="">
                            <a class="btn btn-danger form_ticket_assign_submitt " id="poqc_reject"
                                style="color:#fff;"></i>Reject</a>
                        </center>
                        </form>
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
                        <iframe src='' width='100%' style="height: 550px;" frameborder='0'> </iframe>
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
                                id="myactivityticket_numbers"></h5>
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

        <!-- Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4 text-center">Tickets</h4>
                    <table class="table table-bordered  nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="poqcrocess_table">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th scope="col">REQ_ID</th>
                                <th scope="col">Request_for</th>
                                {{-- <th scope="col">Request From</th> --}}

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
    <script type="text/javascript" src="{{ URL::asset('js/custom/poqctickets.js') }}"></script>
@endsection
