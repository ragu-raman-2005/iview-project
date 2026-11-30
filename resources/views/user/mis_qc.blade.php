@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <center>
        @include('layouts.dashboard_channel')
    </center>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
    <div class="row">

        <div class="col-12">
            <div class="card">
                <div class="card-body">

                    <!-- tabs starts -->
                    <ul class="nav nav-pills nav-justified" role="tablist" style="">
                        <li class="nav-item waves-effect waves-light scantabactivity1">
                            <a class="nav-link tab_1 active scantab1" data-toggle="tab" href="#mis_invoiceticketstab"
                                role="tab" style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-block d-sm-none"></span>
                                <span class="d-none d-sm-block">
                                    QC_MIS
                                </span>
                            </a>
                        </li>
                        <li class="nav-item waves-effect waves-light mistabactivity2">
                            <a class="nav-link tab_2 scantab2" data-toggle="tab" href="#mis_requestticketstab"
                                role="tab" style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">Overall-QC_MIS
                                </span>
                            </a>
                        </li>
                        <li class="nav-item waves-effect waves-light mistabactivity3">
                            <a class="nav-link tab_2 scantab2" data-toggle="tab" href="#mis_requestticketstab3"
                                role="tab" style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">QC_Report
                                </span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content p-3 text-muted">
                        <div class="tab-pane active" id="mis_invoiceticketstab" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">QC MIS</h4>
                                            <div style="display:none">
                                                 <button class="form-control col-1" id="buttonshare"
                                                    style="display:none"></span> <i class="fa fa-envelope"></i>&nbsp
                                                    Share</button>
                                            </div>
                                            <br>
                                            <div id="reportrange"
                                                style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%;"
                                                class="col-md-3 mb-4">
                                                <i class="fa fa-calendar"></i>&nbsp;
                                                <span></span> <i class="fa fa-caret-down"></i>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered  table-striped nowrap text-center"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="quality_checkermis_table">
                                                    <thead class="bg-primary text-white ">
                                                        <tr>
                                                            <th class="text-center" scope="col">Sap Posting Date</th>
                                                            <th class="text-center" scope="col">Ticket no.</th>
                                                            <th class="text-center" scope="col">Posted By</th>
                                                            <th class="text-center" scope="col">Invoice No</th>
                                                            <th class="text-center" scope="col">vendor Name</th>
                                                            <th class="text-center" scope="col">Invoice Value</th>
                                                            <th class="text-center" scope="col">TDS Applicable</th>
                                                            <th class="text-center" scope="col">Invoice Type</th>
                                                            <th class="text-center" scope="col">Process Status</th>
                                                            <th class="text-center" scope="col">QC Received Date</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="mis_requestticketstab" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">Overall QC MIS</h4>
                                            <div id="overllreportrange"
                                                style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%;"
                                                class="col-md-3 mb-4">
                                                <i class="fa fa-calendar"></i>&nbsp;
                                                <span></span> <i class="fa fa-caret-down"></i>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped nowrap text-center"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="overallquality_checkermis_table">
                                                    <thead class="bg-primary text-white ">
                                                        <tr>
                                                            <th class="text-center" scope="col">Current Date</th>
                                                            <th class="text-center" scope="col">QC Received Date</th>
                                                            <th class="text-center" scope="col">Total Count</th>
                                                            <th class="text-center" scope="col">QC Count</th>
                                                            <th class="text-center" scope="col">QC Coverage</th>
                                                            <th class="text-center" scope="col">No of Error Identified
                                                            </th>
                                                            <th class="text-center" scope="col">No.of observation</th>
                                                            <th class="text-center" scope="col">Rate of Defect</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane" id="mis_requestticketstab3" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">QC Report</h4>
                                            <div id="qcreportrange"
                                                style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%;"
                                                class="col-md-3 mb-4">
                                                <i class="fa fa-calendar"></i>&nbsp;
                                                <span></span> <i class="fa fa-caret-down"></i>
                                            </div>
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped nowrap text-center"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="overallquality_report_table">
                                                    <thead class="bg-primary text-white ">
                                                        <tr>
                                                            <th class="text-center" scope="col">Ticket no.</th>
                                                            <th class="text-center" scope="col">Current Assignee</th>
                                                            <th class="text-center" scope="col">Process Status</th>
                                                            <th class="text-center" scope="col">Document Type</th>
                                                            <th class="text-center" scope="col">Remark FP Processing</th>
                                                            <th class="text-center" scope="col">Sap PO</th>
                                                            <th class="text-center" scope="col">Sap GRN</th>
                                                            <th class="text-center" scope="col">Sap Invoice</th>
                                                            <th class="text-center" scope="col">Sap Posting Date</th>
                                                            <th class="text-center" scope="col">M_Vendor</th>
                                                            <th class="text-center" scope="col">M_InvoiceId</th>
                                                            <th class="text-center" scope="col">M_InvoiceAmount</th>
                                                            <th class="text-center" scope="col">M_InvoiceDate</th>
                                                            <th class="text-center" scope="col">IR_Number</th>
                                                            <th class="text-center" scope="col">Scanner Date</th>
                                                            <th class="text-center" scope="col">BM to BA</th>

                                                            <th class="text-center" scope="col">BA to BH</th>
                                                            <th class="text-center" scope="col">BH to BM</th>
                                                            <th class="text-center" scope="col">BA to BM</th>

                                                            <th class="text-center" scope="col">BM to FS</th>
                                                            <th class="text-center" scope="col">FS to FM</th>
                                                            <th class="text-center" scope="col">FM to FC</th>

                                                            <th class="text-center" scope="col">Scanner Name</th>
                                                            <th class="text-center" scope="col">BM Name</th>
                                                            <th class="text-center" scope="col">BA Name</th>
                                                            <th class="text-center" scope="col">FS Name</th>
                                                            <th class="text-center" scope="col">FM Name</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- tabs ends -->

                    <!-- Iframe Document-Modal -->
                    <div id="myModal" class="modal fade" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">View Attachment <span
                                            class="badge badge-soft-info font-size-12"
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
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="">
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
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/qc_mis.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/daterangepicker.min.js') }}"></script>
@endsection
