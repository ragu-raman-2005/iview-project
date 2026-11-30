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
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">Invoice Tickets</h4>
                                            <div>
                                                <table class="table table-bordered  nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="ticket_process_overalltickets">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">Ticket ID</th>
                                                            <th scope="col">Invoice NO</th>
                                                            <th scope="col">Payment Type</th>
                                                            <th scope="col">Invoice Type</th>
                                                            <th scope="col">GST Applicable</th>
                                                            <th scope="col">Vendor Name</th>
                                                            <th scope="col">Vendor code</th>
                                                            <th scope="col">Invoice Amount</th>
                                                            <th scope="col">Invoice Date</th>
                                                            <th scope="col">Priority</th>
                                                            <th scope="col">GL</th>
                                                            <th scope="col">Cost centre</th>
                                                            <th scope="col"> IR</th>
                                                            <th scope="col"> SAP Doc</th>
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
                                
                                
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">Requestor Tickets</h4>
                                            <div>
                                                <table class="table table-bordered  nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="ticket_requestoractivity_overalltickets">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                        <tr>
                                                            <th scope="col">S.NO</th>
                                                            <th scope="col">Ticket ID</th>
                                                            <th scope="col">Request Type</th>
                                                            {{-- <th scope="col">Invoice No</th> --}}
                                                            <th scope="col">Billing Name</th>

                                                            <th scope="col">Billing Qty</th>

                                                            <th scope="col">Billing Amount</th>
                                                            <th scope="col">Billing Date</th>
                                                            <!-- <th scope="col"> Current Ticket Position</th> -->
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
