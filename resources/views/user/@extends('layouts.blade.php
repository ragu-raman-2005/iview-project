@extends('layouts.master-layouts')
@section('title')
    Report
@endsection
@section('css')
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <input type="hidden" id="csrf_token" value="{!! csrf_token() !!}">
    <!-- Iframe Document-Modal -->
    <div id="myModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">View Attachment</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <iframe src='' width='100%' style="height: 550px;" frameborder='0'> </iframe>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="page-title mb-0 font-size-18">Report-Data</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Report</a></li>
                    <li class="breadcrumb-item active">Report</li>
                </ol>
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

    <!--Datatable & Filter Forms-->
    <div class="col-12">
        <div class="card border-top border-0 border-4 border-primary">
            <div class="card-body p-5" id="add_master_data_div">
                <div class="card-title d-flex align-items-center">
                    <div><i class="lni lni-cogs me-1 font-22 text-primary"></i>
                    </div>
                    <h5 class="mb-0 text-primary">Report</h5>
                </div>

                <!-- Dropdown Filter Report-->
                <form class="row g-3" id="report_form">
                    <div class="col-md-4">
                        <label for="inputState" class="form-label">Report For </label>
                        <select id="report_for" name="report_for" class="form-control" required>
                            <option value="0" hidden="">Report for...</option>
                            {{-- <option value="1">Date Wise Invoice Uploaded</option>
                            <option value="2">Date Between Invoice Uploaded</option>
                            <option value="3">User Wise Invoice Uploaded</option>
                            <option value="4">User Date Wise Invoice Uploaded</option>
                            <option value="5">User Date Between Invoice Uploaded</option> --}}
                            <option value="6">Over All</option>
                            <option value="7">UTR</option>
                        </select>
                    </div>
                    <div class="card col-md-12" id="report_card" style="display: none">
                        <div class="card-body row">
                            <div class="col-md-3" style="display: none" id="from_date_div">
                                <label for="">Select From Date</label>
                                <input type="date" name="from_date" id="from_date" class="form-control">
                            </div>
                            <div class="col-md-3" style="display: none" id="to_date_div">
                                <label for="">Select To Date</label>
                                <input type="date" name="to_date" id="to_date" class="form-control">
                            </div>
                            <div class="col-md-3" style="display: none" id="user_div">
                                <label for="">Select User</label>
                                <select type="date" name="user" id="user" class="form-control">
                                    <option value="0" hidden="">Report for...</option>
                                    @foreach ($user as $value)
                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3" style="display: none;padding:0px" id="report_submit_div">
                                <label for=""> </label>
                                <center><a class="btn btn-primary px-5 text-light" id="report_submit">Generate Report</a>
                                </center>
                            </div>
                        </div>
                    </div>
                </form>

                <!--UTR Form-->
                <div class="col-4" id="utrdiv" style="display:none">
                    <label for="">UTR-Number </label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="UTR Number" aria-label="UTR Number"
                            aria-describedby="basic-addon2" id="utrnumber">
                        <div class="input-group-append">
                            <button class="btn btn-outline-secondary" type="button" id="utrsearch">Search</button>
                        </div>
                    </div>
                </div>

                <!-- Report Datatable-->
                <div class="card col-md-12" id="report_card_table" style="display:none">
                    <div class="card-body">
                        <table class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="report_table">
                            <thead class="p-2 bg-primary text-white text-center">
                                <tr>
                                    <th>S.No</th>
                                    <th>Ticket ID</th>
                                    <th>Uploaded at</th>
                                    <th>Last updated at</th>
                                    <th>Status (In progress / Completed)</th>
                                    <th>Current position</th>
                                </tr>
                            </thead>
                            <tbody id="report_table_body" class="text-center"></tbody>
                        </table>
                    </div>
                </div>

                <!--Completed Date Range Filter Datatable-->
                <div class="col-md-13" style="display:none" id="completeddaterangefilter">
                    <label for="">Completed Date Range Filter </label>
                    <div id="reportrange"
                        style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%;display:none"
                        class="col-md-3">
                        <i class="fa fa-calendar"></i>&nbsp;
                        <span></span> <i class="fa fa-caret-down"></i>
                    </div>
                </div>

                <!-- Ticket Process Datatable-->
                <div id="ticket_process_table_div">
                    <table class="table table-bordered table-striped nowrap ticket_process_table"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;display:none"
                        id="ticket_process_table">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th scope="col">S.No</th>
                                <th scope="col">Ticket ID</th>
                                <th scope="col">Ticket</th>
                                <th scope="col">PO Type</th>
                                <th scope="col">Vendor Code</th>
                                <th scope="col">Scan Date</th>
                                <th scope="col">BM Date</th>
                                <th scope="col">BM Date-1</th>
                                <th scope="col">BA Date</th>
                                <th scope="col">FS Date</th>
                                <th scope="col">FM Date</th>
                                <th scope="col">FC Date</th>
                                <th scope="col">Invoice No</th>
                                <th scope="col">Billing Name</th>
                                <th scope="col">Billing Amount</th>
                                <th scope="col">Billing Date</th>
                                <th scope="col">Current Ticket Position</th>
                                <th scope="col">UTR No</th>
                                {{-- <th scope="col">Status</th> --}}
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ticketblocktbody" class="text-center text-dark">
                        </tbody>
                    </table>
                </div>

                <!-- Ticket Process Datatable1-->
                <div id="ticket_process_table_div1" style="display: none">
                    <table class="table table-bordered table-striped nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;display:none"
                        id="ticket_process_table1">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th scope="col">S.No1</th>
                                <th scope="col">Ticket ID</th>
                                <th scope="col">Ticket</th>
                                <th scope="col">PO Type</th>
                                <th scope="col">Vendor Code</th>
                                <th scope="col">Scan Date</th>
                                <th scope="col">BM TO BA Date</th>
                                <th scope="col">BA Date</th>
                                <th scope="col">BM TO FS Date</th>
                                <th scope="col">FS Date</th>
                                <th scope="col">FM Date</th>
                                <th scope="col">FC Date</th>
                                <th scope="col">Invoice No</th>
                                <th scope="col">Billing Name</th>
                                <th scope="col">Billing Amount</th>
                                <th scope="col">Billing Date</th>
                                <th scope="col">Current Ticket Position</th>
                                <th scope="col">Overall Marks(100)</th>
                                <th scope="col">Ticket Remarks</th>
                                <th scope="col">UTR No</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ticketblocktbody1" class="text-center text-dark">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/mis.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/daterangepicker.min.js') }}"></script>
@endsection
