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

    <div class="row">
        <!-- IFrame Invoice-Modal -->
        <div class="modal fade" id="processingModal_scanner" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"> Invoice Preview - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <iframe src='' width='100%' style="height: 550px;" frameborder='0'> </iframe>
                    </div>
                </div>
            </div>
        </div>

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
        <div class="modal fade" id="view_other_documents" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Other Documents<span
                                class="badge badge-soft-info font-size-12"
                                id="bmpendingothrdocumentticketid">Processing</span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered dt-responsive nowrap text-center"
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

        <!-- Iframe Modal -->
        <div id="myModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Attachment <span class="badge badge-soft-info font-size-12"
                                id="bmprocessingticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <iframe src='' width='100%' style="height: 550px;" frameborder='0'>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>

        <!-- Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4">Processing Tickets</h4>
                    <div>
                        <table class="table table-bordered table-striped  nowrap"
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
                                    <th scope="col">Updated Date</th>


                                    <th scope="col">invoice_type</th>
                                    <th scope="col">SAP_IR</th>
                                    <th scope="col">SAP_REF</th>
                                    <th scope="col">Vendor_code</th>
                                    <th scope="col">GL_CODE</th>
                                    <th scope="col">Cost center</th>
                                    <th scope="col">Process Status</th>
                                    <th scope="col">SAP Posting date</th>




                                    <th scope="col"> Current Ticket Position</th>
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
@endsection
@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/processed_tickets_bm.js') }}"></script>
@endsection
