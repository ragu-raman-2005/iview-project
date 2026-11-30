@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <!-- Feedbacks-Modal -->
                <div class="modal fade" id="feedback_comments" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Feedbacks</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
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
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-pills nav-justified" role="tablist" style="">
                        <li class="nav-item waves-effect waves-light">
                            <a class="nav-link tab_2 active" data-toggle="tab" href="#approved" role="tab"
                                style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">Invoice Tickets</span>
                            </a>
                        </li>
                        <li class="nav-item waves-effect waves-light tabactivity2">
                            <a class="nav-link tab_1" data-toggle="tab" href="#rejected" role="tab"
                                style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">Request Tickets</span>
                            </a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div class="tab-content p-3 text-muted">
                        <div class="tab-pane active" id="approved" role="tabpanel">
                            <div class="row">
                                <!-- Modal1 -->
                                <div class="modal fade" id="processingModal_scanner" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <input type="hidden" name="_token" id="csrf_token"
                                                    value="{!! csrf_token() !!}">

                                                <h5 class="modal-title"> Invoice Preview - <span
                                                        class="badge badge-soft-info font-size-12"
                                                        id="ticket_number">Processing</span> </h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <iframe src='' width='100%' style="height: 550px;"
                                                    frameborder='0'> </iframe>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal fade" id="view_other_documents" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Other Documents</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">

                                                <table class="table table-bordered dt-responsive nowrap text-center"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="">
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
                                <div id="myModal" class="modal fade" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">View Attachment<span
                                                        class="badge badge-soft-info font-size-12"
                                                        id="myactivityticket_number">Processing</span> </h5>
                                                <button type="button" class="close"
                                                    data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <iframe id = "invoice_view_iframe" src='' width='100%' style="height: 550px;"
                                                    frameborder='0'> </iframe>
                                            </div>

                                        </div>
                                    </div>
                                </div>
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
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">Invoice Tickets</h4>
                                            <div>
                                                <table class="table table-bordered  nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="ticket_process_bm_table">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">Ticket ID</th>
                                                            <th scope="col">Invoice No</th>
                                                            <th scope="col">Billing Name</th>
                                                            <th scope="col">Billing Amount</th>
                                                            <th scope="col">Billing Date</th>
                                                            <th scope="col">Current Ticket Position</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ticketblocktbody" class="text-center text-dark">
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="tab-pane" id="rejected" role="tabpanel">
                            <div class="row">
                                <!-- Modal1 -->
                                <div class="modal fade" id="processingModal_scanner" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <input type="hidden" name="_token" id="csrf_token"
                                                    value="{!! csrf_token() !!}">

                                                <h5 class="modal-title"> Invoice Preview - <span
                                                        class="badge badge-soft-info font-size-12"
                                                        id="ticket_number">Processing</span> </h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <iframe src='' width='100%' style="height: 550px;"
                                                    frameborder='0'> </iframe>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal fade" id="view_other_documents" tabindex="-1" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Other Documents</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">

                                                <table class="table table-bordered dt-responsive nowrap text-center"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="">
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
                                <div id="myModal_requestor" class="modal fade" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">View Attachment-<span
                                                        class="badge badge-soft-info font-size-12"
                                                        id="req_activityattachment">Processing</span> </h5>
                                                <button type="button" class="close"
                                                    data-dismiss="modal">&times;</button>
                                            </div>
                                            <div class="modal-body">
                                                <iframe id="requestor_view_iframe" src='' width='100%' style="height: 550px;"
                                                    frameborder='0'> </iframe>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div id="myActivityrequestorModal" class="modal fade" tabindex="-1">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">View Activity-<span
                                                        class="badge badge-soft-info font-size-12"
                                                        id="req_myactivityticket_numbers"></h5>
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


                                                                            <div id="requestortracktimeline">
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
                                </div>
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
                                <div class="modal fade" id="poqc_approvedform" role="dialog"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
                                    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable"
                                        role="document">
                                        <div class="modal-content">
                                            <div class="modal-header text-center">
                                                <h5 class="modal-title">Requestor Ticket - <span
                                                        class="badge badge-soft-info font-size-12"
                                                        id="ticket_number_poqc">Processing</span> </h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="d-flex flex-row">
                                                    <div class="p-2">
                                                        <form class="needs-validation form_ticket_assign"
                                                            enctype="multipart/form-data" novalidate=""
                                                            id="">
                                                            <input type="hidden" name="ticket_id" id="ticket_id">
                                                            <table class="table-sm table-bordered table-striped w-100">
                                                                <tr>
                                                                    <td class="card-title">📌 Requestor_From</td>
                                                                    <td class="card-title text-center"><input
                                                                            type="text" class="form-control"
                                                                            id="request_from" placeholder="Requestor Name"
                                                                            value="" required="" readonly></td>
                                                                </tr>

                                                                <tr>
                                                                    <td class="card-title">📌 Last_Approver_Name</td>
                                                                    <td class="card-title text-center"><input
                                                                            type="text" class="form-control"
                                                                            id="requestor_name"
                                                                            placeholder="Requestor Name" value=""
                                                                            required="" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="card-title">📌 Request Type</td>
                                                                    <td class="card-title text-center"><input
                                                                            type="text" class="form-control"
                                                                            id="request_name" name="request_name"
                                                                            placeholder="Request Name" value=""
                                                                            required="" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="card-title">📌 Bill of Quantity</td>
                                                                    <td class="card-title text-center"><input
                                                                            type="text" class="form-control"
                                                                            id="bill_qty" name="bill_qty"
                                                                            placeholder="Bill Qty" value=""
                                                                            required="" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="card-title">📌 Vendor Quote</td>
                                                                    <td class="card-title text-center"><input
                                                                            type="text" class="form-control"
                                                                            id="vendor_quote" name="vendor_quote"
                                                                            placeholder="Vendor Quote" value=""
                                                                            required="" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="card-title">📌 Requirement</td>
                                                                    <td class="card-title text-center"><input
                                                                            type="text" class="form-control"
                                                                            id="requirement" name="requirement"
                                                                            placeholder="Requirement" value=""
                                                                            required="" readonly></td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="card-title">📌 Department</td>
                                                                    <td class="card-title text-center">
                                                                        <input type="text" class="form-control"
                                                                            id="department" name="department"
                                                                            placeholder="department" value=""
                                                                            required="" readonly>
                                                                </tr>
                                                                {{-- <div class="col-md-12 form-group">
                                                            <label class="form-label" for="validationCustom01">Department</label>
                                                            <input type="text" class="form-control" id="department" name="department"
                                                                placeholder="department" value="" required="" readonly>
                                                        </div> --}}
                                                                <tr id="budgetdiv" style="display: none">
                                                                    <td class="card-title">📌 Budget value</td>
                                                                    <td class="card-title text-center"><input
                                                                            type="text" class="form-control"
                                                                            id="budget_value" name="budget_value"
                                                                            placeholder="Budget value" value=""
                                                                            required="" readonly></td>
                                                                </tr>
                                                                <tr id="qtydiv" style="display: none">
                                                                    <td class="card-title">📌 Quantity</td>
                                                                    <td class="card-title text-center"><input
                                                                            type="text" class="form-control"
                                                                            id="qty" name="qty"
                                                                            placeholder="qty" value=""
                                                                            required="" readonly></td>
                                                                </tr>

                                                                <tr id="quote1tr" style="display:none">
                                                                    <td class="card-title">Quote-1</td>
                                                                    <td class="card-title text-center">

                                                                        <div class="row">
                                                                            <label
                                                                                class="form-label col-md-6 float-left">Quantity:</label>
                                                                            <input type="number"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q1quantity"
                                                                                name="q1quantity">
                                                                            <label class="form-label col-md-6 float-left">
                                                                                Brand:</label>
                                                                            <input type="text"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q1brand"
                                                                                name="q1brand">
                                                                            <label class="form-label col-md-6 float-left">
                                                                                Value:</label>
                                                                            <input type="number"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q1value"
                                                                                name="q1value">
                                                                            <input type="file" class="form-control"
                                                                                required="" id="q1file"
                                                                                name="q1file">
                                                                        </div>

                                                                    </td>

                                                                </tr>
                                                                <tr id="quote2tr" style="display:none">
                                                                    <td class="card-title">Quote-2</td>
                                                                    <td class="card-title text-center">

                                                                        <div class="row">
                                                                            <label
                                                                                class="form-label col-md-6 float-left">Quantity:</label>
                                                                            <input type="number"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q2quantity"
                                                                                name="q2quantity">
                                                                            <label class="form-label col-md-6 float-left">
                                                                                Brand:</label>
                                                                            <input type="text"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q2brand"
                                                                                name="q2brand">
                                                                            <label class="form-label col-md-6 float-left">
                                                                                Value:</label>
                                                                            <input type="number"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q2value"
                                                                                name="q2value">
                                                                            <input type="file" class="form-control"
                                                                                required="" id="q2file"
                                                                                name="q2file">
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                                <tr id="quote3tr" style="display:none">
                                                                    <td class="card-title">Quote-3</td>
                                                                    <td class="card-title text-center">

                                                                        <div class="row">
                                                                            <label
                                                                                class="form-label col-md-6 float-left">Quantity:</label>
                                                                            <input type="number"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q3quantity"
                                                                                name="q3quantity">
                                                                            <label class="form-label col-md-6 float-left">
                                                                                Brand:</label>
                                                                            <input type="text"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q3brand"
                                                                
                                                                                name="q3brand">
                                                                            <label class="form-label  col-md-6 float-left">
                                                                                Value:</label>
                                                                            <input type="number"
                                                                                class="form-control col-md-6"
                                                                                required="" id="q3value"
                                                                                name="q3value">
                                                                            <input type="file" class="form-control"
                                                                                required="" id="q3file"
                                                                                name="q3file">
                                                                        </div>

                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="card-title">📌 Quotations</td>
                                                                    <td class="card-title text-center">
                                                                        <table
                                                                            class="table table-bordered dt-responsive nowrap"
                                                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                                            id="quotationtablelist">
                                                                            <thead>
                                                                                <tr
                                                                                    class="bg-primary text-white text-center">
                                                                                    <th scope="col">Quotation</th>
                                                                                    <th scope="col">Quantity</th>
                                                                                    <th scope="col">Brand</th>
                                                                                    <th scope="col">Price</th>
                                                                                    <th scope="col">File</th>
                                                                                    <th scope="col" id="perquantity">
                                                                                    </th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody id=""
                                                                                class="text-center text-dark">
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

                                                                        <input type="date" class="form-control"
                                                                            id="po_date" name="po_date"
                                                                            placeholder="po date" value=""
                                                                            required="" readonly>

                                                                    </td>
                                                                </tr>
                                                                <tr id="ponodiv" style="display:none">
                                                                    <td class="card-title">📌 PO Number</td>
                                                                    <td class="card-title text-center">
                                                                        <input type="text" class="form-control"
                                                                            id="po_number" name="po_number"
                                                                            placeholder="po number" value=""
                                                                            required="" readonly>
                                                                    </td>
                                                                </tr>
                                                                <tr id="vendorcodediv" style="display:none">
                                                                    <td class="card-title">📌 Vendor Code</td>
                                                                    <td class="card-title text-center">
                                                                        <input type="text" class="form-control"
                                                                            id="vendor_code" name="vendor_code"
                                                                            placeholder="vendor_code" value=""
                                                                            required="" readonly>
                                                                    </td>
                                                                </tr>
                                                                <tr id="vendorcodediv" style="display:none">
                                                                    <td class="card-title">📌 Vendor GST</td>
                                                                    <td class="card-title text-center">
                                                                        <input type="text" class="form-control"
                                                                            id="vendor_gst" name="vendor_gst"
                                                                            placeholder="vendor_gst" value=""
                                                                            required="" readonly>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="card-title">📌 Vendor Name</td>
                                                                    <td class="card-title text-center">
                                                                        <input type="text" class="form-control"
                                                                            id="vendor_name" name="vendor_name"
                                                                            placeholder="vendor_name" value=""
                                                                            required="" readonly>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td class="card-title"> 📌 PO Amount</td>
                                                                    <td class="card-title text-center">

                                                                        <input type="number" class="form-control"
                                                                            id="vendor_poamount" name="vendor_poamount"
                                                                            placeholder="PO Amount" value=""
                                                                            required="" readonly>
                                                                        <a style="cursor: pointer; padding: 5px;  color: blue;"
                                                                            class="fa fa-paperclip view pdf"
                                                                            title="View Attachment" href=""
                                                                            target="_blank" id="poqcattachemntview">&nbsp
                                                                            PO Attachment</a>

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

                                                </form>

                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">Requestor Tickets</h4>
                                            <div>
                                                <table class="table table-bordered  nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="ticket_requestoractivity_table">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                        <tr>
                                                            <th scope="col">S.NO</th>
                                                            <th scope="col">Ticket ID</th>
                                                            <th scope="col">Type</th>
                                                            {{-- <th scope="col">Invoice No</th> --}}
                                                            <th scope="col">Billing Name</th>

                                                            <th scope="col">Billing Qty</th>

                                                            <th scope="col">Billing Amount</th>
                                                            <th scope="col">Billing Date</th>
                                                            <th scope="col"> Current Ticket Position</th>
                                                            {{-- <th scope="col">Status</th> --}}
                                                            <th scope="col">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ticketblocktbody" class="text-center text-dark">
                                                    </tbody>
                                                </table>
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
@endsection
@section('script')
    {{-- <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ URL::asset('/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ URL::asset('/libs/jquery-vectormap/jquery-vectormap.min.js') }}"></script>
    <script src="{{ URL::asset('/js/pages/dashboard.init.js') }}"></script>
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js">
    </script> --}}
    <script type="text/javascript" src="{{ URL::asset('js/custom/my_activity.js') }}"></script>
@endsection
