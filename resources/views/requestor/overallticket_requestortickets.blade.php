@extends('layouts.master-layouts')

@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')

@include('popup_include.popupdivisionheadtickets')
@include('popup_include.popup_purchasebmtickets')
@include('popup_include.popup_approval_requestor_tickets')
@include('popup_include.ba_pending')
@include('popup_include.poqctickets')
@include('popup_include.bm_pending')
@include('popup_include.bh_pending')



    <br>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h3 class="page-title mb-0 font-size-18">Over all Ticket Dashboard</h3>
            </div>
        </div>
    </div>
  

    <div class="row">
        <!-- Requestor Modal -->
        <div class="modal fade" id="AssigninvoiceModal_bh" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h5 class="modal-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                                id="bhrequestorticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2">
                                <h4 class="card-title float-\7"></h4>
                                <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                                <form class="needs-validation form_ticket_assign" novalidate="" id="form_ticket_assign">
                                    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                                    <input type="hidden" name="ticket_id" id="ticket_id_bh">
                                    <table class="table-sm table-bordered table-striped w-100">
                                        <tr>
                                            <td class="card-title">📌 Requestor_Name</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="request_from_bh"
                                                    placeholder="Requestor From" value="" required="" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Last_Approver_Name</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="requestor_name_bh"
                                                    placeholder="Requestor Name" value="" required="" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Request Type</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="request_name_bh"
                                                    name="invoice_number" placeholder="Request Name" value=""
                                                    required="" readonly>
                                            </td>
                                        </tr>
                                        <!-- <tr>
                                            <td class="card-title">📌 Request Type</td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="request_name_bh"
                                                    name="invoice_name" placeholder="request_name" value="" required=""
                                                    readonly>
                                            </td>
                                        </tr> -->
                                        <tr>
                                            <td class="card-title">📌 Bill of Quantity </td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="bill_qty_bh"
                                                    name="invoice_name" placeholder="Bill Qty" value="" required=""
                                                    readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Vendor Quote </td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="vendor_quote_bh"
                                                    name="invoice_amount" placeholder="Vendor Quote" value=""
                                                    required="" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Requirement </td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="requirement_bh"
                                                    name="invoice_date" placeholder="Requirement" value=""
                                                    required="" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="card-title">📌 Department </td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="department_bh"
                                                    name="department" placeholder="department" value=""
                                                    required="" readonly>
                                            </td>
                                        </tr>
                                        <tr id="budgetdiv" style="display:none">
                                            <td class="card-title">📌 Budget value </td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="budget_value_bh"
                                                    name="invoice_date" placeholder="Budget value" value=""
                                                    required="" readonly>

                                            </td>
                                        </tr>
                                        <tr id="qtydiv" style="display:none">
                                            <td class="card-title">📌 Quantity </td>
                                            <td class="card-title text-center">
                                                <input type="text" class="form-control" id="qty_bh"
                                                    name="invoice_date" placeholder="qty" value="" required=""
                                                    readonly>

                                            </td>
                                        </tr>

                                        <tr id="quotationdivoverall" style="display:none">
                                            <td class="card-title">📌 Quotations</td>
                                            <td class="card-title text-center">
                                                <table class="table-sm table-bordered table-striped w-100"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                    <thead class="bg-primary text-center">
                                                        <tr class="bg-primary text-white text-center">
                                                            <th scope="col">#</th>
                                                            <th scope="col">Quotation</th>
                                                            <th scope="col">Quantity</th>
                                                            <th scope="col">Brand</th>
                                                            <th scope="col">Price</th>
                                                            <th scope="col">File</th>
                                                            <th scope="col">per/quantity</th>
                                                        </tr>
                                                    </thead>

                                                    <tbody id="" class="text-center text-dark">

                                                        <tr id="quote1rowoverall">
                                                        </tr>
                                                        <tr id="quote2rowoverall">

                                                        </tr>
                                                        <tr id="quote3rowoverall">

                                                        </tr>
                                                        <tr id="nonquoteoverall">
                                                        </tr>

                                                    </tbody>
                                                </table>
                                            </td>
                                        </tr>

                                    </table>
                                </form>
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
                            <a class="btn btn-danger form_ticket_assign_submitt " id="bh_requestor_reject"
                                style="color:#fff;"></i>Reject</a>
                            <a class="btn btn-success form_ticket_assign_submitt" id="bh_requestor_approve"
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
        <div id="myModal_bhreq" class="modal fade" tabindex="-1">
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

        <!-- Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4 text-center">Tickets</h4>
                    <table class="table table-bordered  nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="overallticketajax">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th scope="col">REQ_ID</th>
                                <th scope="col">Request_for</th>
                                <th scope="col">Bill Qty</th>
                                <th scope="col">Vendor Quote</th>
                                <th scope="col">Requirement</th>
                                <th scope="col">Budget Value</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Status</th>
                                <th scope="col">Ticket Processed By</th>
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
    <script type="text/javascript" src="{{ URL::asset('js/inbox_popup_js/bhrequestortickets.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/inbox_popup_js/divisionheadtickets.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/inbox_popup_js/purchasebmtickets.js') }}"></script>
     <script type="text/javascript" src="{{ URL::asset('js/inbox_popup_js/ba_pending.js') }}"></script>
     <script type="text/javascript" src="{{ URL::asset('js/inbox_popup_js/approval_requestor_tickets.js') }}"></script>
     <script type="text/javascript" src="{{ URL::asset('js/inbox_popup_js/poqctickets.js') }}"></script>
     <script type="text/javascript" src="{{ URL::asset('js/inbox_popup_js/bm_pending.js') }}"></script>
     <script type="text/javascript" src="{{ URL::asset('js/inbox_popup_js/bh_pending.js') }}"></script>


@endsection
