@extends('layouts.master-layouts')
@section('title')
    Report
@endsection
@section('css')
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .table-striped>tbody>tr:nth-child(2n+1)>td,
        .table-striped>tbody>tr:nth-child(2n+1)>th {
            background-color: rgb(220, 222, 230);
        }
    </style>
@endsection
@section('content')
    <br>
    <div class="row">
        <div class="col-12">
            <div class="card" style="background-color: #f3f3f3;">
                <div class="card-body">
                    <!-- Nav tabs -->
                    
                    {{-- <ul class="nav nav-pills nav-justified" role="tablist" style="">
                        <li class="nav-item waves-effect waves-light">
                            <a class="nav-link tab_2 active" data-toggle="tab" href="#approved" role="tab"
                                style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">MIS REPORT</span>
                            </a>
                        </li>

                    </ul> --}}

                    <ul class="nav nav-pills nav-justified" role="tablist" style="">
                        <li class="nav-item waves-effect waves-light">
                            <a class="nav-link tab_2 active" data-toggle="tab" href="#approved" role="tab"
                                style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-block d-sm-none"><i class="fas fa-home"></i></span>
                                <span class="d-none d-sm-block">Invoice Tickets</span>
                            </a>
                        </li>
                        <li class="nav-item waves-effect waves-light tabactivity2" id="req">
                            <a class="nav-link tab_1" id="req_tickets" data-toggle="tab" href="#rejected" role="tab"
                                style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-block d-sm-none"><i class="far fa-user"></i></span>
                                <span class="d-none d-sm-block">Request Tickets</span>
                            </a>
                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <!-- <div class="tab-content p-3 text-muted">
                        <div class="tab-pane active" id="approved" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body p-3"
                                            style="background-color: #f3f3f3;"id="add_master_data_div">
                                            <div class="card-title d-flex align-items-center">
                                                <div><i class="lni lni-cogs me-1 font-22 text-primary"></i>
                                                </div>


                                                {{-- {{ DB::table('invoice_activities')->where('invoice_id', 2684)->first()->created_at }} --}}


                                                <h5 class="mb-0 text-primary">MIS REPORT</h5>

                                                {{-- (<span>
                                                    <h6 class="mb-0 text-danger">updated upto

                                                        {{ \Carbon\Carbon::parse(DB::table('mis_report')->select('created_at')->first()->created_at)->setTimezone('Asia/Kolkata') }}
                                                    </h6>
                                                </span>) --}}
                                            </div>
                                            <hr>

                                            <form class="row g-3" id="report_form">
                                                <input type="hidden" id="csrf_token" value="{!! csrf_token() !!}">
                                                <div class="col-md-4">
                                                    <label for="inputState" class="form-label">Report For </label>
                                                    <select id="report_for" name="report_for" class="form-control" required>
                                                        <option value="" hidden="">Report for...</option>
                                                        {{-- <option value="1">Date Wise Invoice Uploaded</option>
                                                        <option value="2">Date Between Invoice Uploaded</option>
                                                        <option value="3">User Wise Invoice Uploaded</option>
                                                        <option value="4">User Date Wise Invoice Uploaded</option>
                                                        <option value="5">User Date Between Invoice Uploaded</option> --}}
                                                        <option value="6">Over All</option>

                                                    </select>
                                                </div>

                                                <div id="report_card" style="display: none">
                                                    <div style="display: none" id="from_date_div">
                                                        <label for="">Select From Date</label>
                                                        <input type="date" name="from_date" id="from_date"
                                                            class="form-control">
                                                    </div>
                                                    <div style="display: none" id="to_date_div">
                                                        <label for="">Select To Date</label>
                                                        <input type="date" name="to_date" id="to_date"
                                                            class="form-control">
                                                    </div>
                                                    <div style="display: none" id="user_div">
                                                        <label for="">Select User</label>
                                                        <select type="date" name="user" id="user"
                                                            class="form-control">
                                                            <option value="" hidden="">Report for...</option>
                                                            @foreach ($user as $value)
                                                                <option value="{{ $value->id }}">{{ $value->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div style="display: none" id="report_submit_div">
                                                        <label for=""><br></label>
                                                        <center><a class="btn btn-primary text-light"
                                                                id="report_submit">Generate Report</a>
                                                        </center>
                                                    </div>

                                                </div>
                                            </form>
                                            <br>

                                            
                                            
                                            <div id="ticket_process_table_div">
                                                <table class="table table-bordered table-striped nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;display:none"
                                                    id="ticket_process_table">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">Ticket ID</th>
                                                            <th scope="col">Vendor Name</th>
                                                            <th scope="col">Vendor code</th>
                                                            <th scope="col">Invoice NO</th>
                                                            <th scope="col">Payment Type</th>
                                                            <th scope="col">Invoice Type</th>
                                                            <th scope="col">GST Applicable</th>
                                                            <th scope="col">Invoice Amount</th>
                                                            <th scope="col">Invoice Date</th>
                                                            <th scope="col">Type</th>
                                                            <th scope="col"> PO</th>
                                                            <th scope="col"> GRN</th>
                                                            <th scope="col">GL</th>
                                                            <th scope="col">Cost centre</th>
                                                            <th scope="col"> IR</th>
                                                            <th scope="col"> SAP Doc</th>
                                                            {{-- <th scope="col"> voucher No</th> --}}
                                                            <th scope="col">Scanner Name</th>
                                                            <th scope="col">Scanner Received Date</th>
                                                            <th scope="col">Scanner Processed Date</th>


                                                            <th scope="col">BM-L1 Name</th>
                                                            <th scope="col">BM-L1 Received Date</th>
                                                            <th scope="col">BM-L1 Processed Date</th>


                                                            <th scope="col">BA-1 Name</th>
                                                            <th scope="col">BA-1 Received Date</th>
                                                            <th scope="col">BA-1 Processed Date</th>

                                                            <th scope="col">BH Name</th>
                                                            <th scope="col">BH Received Date</th>
                                                            <th scope="col">BH Processed Date</th>



                                                            <th scope="col">BM-L2 Name</th>
                                                            <th scope="col">BM-L2 Received Date</th>
                                                            <th scope="col">BM-L2 Processed Date</th>

                                                            <th scope="col">FS Name</th>
                                                            <th scope="col">FS Received Date</th>
                                                            <th scope="col">FS Processed Date</th>

                                                            <th scope="col">FM Name</th>
                                                            <th scope="col">FM Received Date</th>
                                                            <th scope="col">FM Processed Date</th>


                                                            <th scope="col">FC Name</th>
                                                            <th scope="col">FC Received Date</th>
                                                            <th scope="col">FC Processed Date</th>


                                                            <th scope="col">QC Name</th>
                                                            <th scope="col">QC Received Date</th>
                                                            <th scope="col">QC Processed Date</th>

                                                            <th scope="col">SCANNER days</th>
                                                            <th scope="col">BM-1 days</th>
                                                            <th scope="col">BA days</th>
                                                            <th scope="col">BH days</th>
                                                            <th scope="col">BM-2 days</th>
                                                            <th scope="col">FS days</th>
                                                            <th scope="col">FM days</th>
                                                            <th scope="col">FC days</th>
                                                            <th scope="col">QC days</th>
                                                            <th scope="col">pending_days</th>
                                                           <th scope="col">Completed date</th>
                                                            <th scope="col">QC Marks</th>

                                                            <th scope="col">Ageing</th>


                                                            <th scope="col">Current Ticket</th>
                                                            <th scope="col">Status</th>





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
                    </div> -->
                    
                    <form class="row g-3" id="report_form">
                        <input type="hidden" id="csrf_token" value="{!! csrf_token() !!}">
                        <div class="col-md-4">
                            <label for="inputState" class="form-label">Report For </label>
                            <select id="report_for" name="report_for" class="form-control" required>
                                <option value="" hidden="">Report for...</option>
                                {{-- <option value="1">Date Wise Invoice Uploaded</option>
                                <option value="2">Date Between Invoice Uploaded</option>
                                <option value="3">User Wise Invoice Uploaded</option>
                                <option value="4">User Date Wise Invoice Uploaded</option>
                                <option value="5">User Date Between Invoice Uploaded</option> --}}
                                <option value="6">Over All</option>
                                <option value="7">Employee claims</option>

                            </select>
                        </div>

                        <div id="report_card" style="display: none">
                            <div style="display: none" id="from_date_div">
                                <label for="">Select From Date</label>
                                <input type="date" name="from_date" id="from_date"
                                    class="form-control">
                            </div>
                            <div style="display: none" id="to_date_div">
                                <label for="">Select To Date</label>
                                <input type="date" name="to_date" id="to_date"
                                    class="form-control">
                            </div>
                            <div style="display: none" id="user_div">
                                <label for="">Select User</label>
                                <select type="date" name="user" id="user"
                                    class="form-control">
                                    <option value="" hidden="">Report for...</option>
                                    @foreach ($user as $value)
                                        <option value="{{ $value->id }}">{{ $value->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div style="display: none"  id="report_submit_div">
                                <label for=""><br></label>
                                <center><a class="btn btn-primary text-light"
                                        id="report_submit">Generate Report</a>
                                </center>
                            </div>

                        </div>
                    </form>
                    <br>
                    <div class="tab-content p-3 text-muted">
                        <div class="tab-pane active" id="approved" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body p-3"
                                            style="background-color: #f3f3f3;"id="add_master_data_div">
                                            <div class="card-title d-flex align-items-center">
                                                <div><i class="lni lni-cogs me-1 font-22 text-primary"></i>
                                                </div>


                                                {{-- {{ DB::table('invoice_activities')->where('invoice_id', 2684)->first()->created_at }} --}}


                                                <h5 class="mb-0 text-primary">MIS REPORT</h5>

                                                {{-- (<span>
                                                    <h6 class="mb-0 text-danger">updated upto

                                                        {{ \Carbon\Carbon::parse(DB::table('mis_report')->select('created_at')->first()->created_at)->setTimezone('Asia/Kolkata') }}
                                                    </h6>
                                                </span>) --}}
                                            </div>
                                            <hr>

                                            <div id="ticket_process_table_div">
                                                <table class="table table-bordered table-striped text-nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;display:none"
                                                    id="ticket_process_table">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <!-- <th scope="col">company Name</th> -->
                                                            <th scope="col">Ticket ID</th>
                                                            <th scope="col">Vendor code</th>
                                                            <th scope="col">Vendor Name</th>
                                                            <th scope="col">GST Applicable</th>
                                                            <th scope="col">Invoice Amount</th>
                                                            <th scope="col">Invoice NO</th>
                                                            <th scope="col">Invoice Type</th>
                                                            <th scope="col">Invoice Date</th>
                                                            <th scope="col">Payment Type</th>
                                                            <th scope="col">Type</th>
                                                            <th scope="col">PO</th>
                                                            <th scope="col"> GRN</th>
                                                            <th scope="col">GL</th>
                                                            <th scope="col">Cost centre</th>
                                                            <th scope="col"> IR</th>
                                                            <th scope="col"> SAP Doc</th>
                                                            {{-- <th scope="col"> voucher No</th> --}}
                                                            <th scope="col">Scanner Name</th>
                                                            <th scope="col">Scanner Received Date</th>
                                                            <th scope="col">Scanner Processed Date</th>


                                                            <th scope="col">BM-L1 Name</th>
                                                            <th scope="col">BM-L1 Received Date</th>
                                                            <th scope="col">BM-L1 Processed Date</th>

                                                            <th scope="col">BM-L2 Name</th>
                                                            <th scope="col">BM-L2 Received Date</th>
                                                            <th scope="col">BM-L2 Processed Date</th>

                                                            <th scope="col">BA-1 Name</th>
                                                            <th scope="col">BA-1 Received Date</th>
                                                            <th scope="col">BA-1 Processed Date</th>

                                                            <th scope="col">BH Name</th>
                                                            <th scope="col">BH Received Date</th>
                                                            <th scope="col">BH Processed Date</th>

                                                            <th scope="col">FS Name</th>
                                                            <th scope="col">FS Received Date</th>
                                                            <th scope="col">FS Processed Date</th>

                                                            <th scope="col">FM Name</th>
                                                            <th scope="col">FM Received Date</th>
                                                            <th scope="col">FM Processed Date</th>


                                                            <th scope="col">FC Name</th>
                                                            <th scope="col">FC Received Date</th>
                                                            <th scope="col">FC Processed Date</th>


                                                            <th scope="col">QC Name</th>
                                                            <th scope="col">QC Received Date</th>
                                                            <th scope="col">QC Processed Date</th>

                                                            <th scope="col">SCANNER days</th>
                                                            <th scope="col">BM-1 days</th>
                                                            <th scope="col">BM-2 days</th>
                                                            <th scope="col">BA days</th>
                                                            <th scope="col">BH days</th>
                                                            <th scope="col">FS days</th>
                                                            <th scope="col">FM days</th>
                                                            <th scope="col">FC days</th>
                                                            <th scope="col">QC days</th>
                                                            <th scope="col">pending_days</th>
                                                            <th scope="col">Ageing</th>
                                                           <th scope="col">Completed date</th>
                                                            <th scope="col">QC Marks</th>
                                                            <th scope="col">Current Ticket</th>
                                                            <th scope="col">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="ticketblocktbody" class="text-center text-dark">
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div id="emp_claims_ticket_table_div">
                                                <table class="table table-bordered table-striped text-nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;display:none"
                                                    id="emp_claims_ticket_table">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                        <tr>
                                                        <th scope="col">S.No</th>
                                                            <!-- <th scope="col">company Name</th> -->
                                                            <th scope="col">Ticket ID</th>
                                                            <th scope="col">Vendor code</th>
                                                            <th scope="col">Vendor Name</th>
                                                            <th scope="col">GST Applicable</th>
                                                            <th scope="col">Invoice Amount</th>
                                                            <th scope="col">Invoice NO</th>
                                                            <th scope="col">Invoice Type</th>
                                                            <th scope="col">Invoice Date</th>
                                                            <th scope="col">Payment Type</th>
                                                            <th scope="col">Type</th>
                                                            <th scope="col">PO</th>
                                                            <th scope="col"> GRN</th>
                                                            <th scope="col">GL</th>
                                                            <th scope="col">Cost centre</th>
                                                            <th scope="col"> IR</th>
                                                            <th scope="col"> SAP Doc</th>
                                                            {{-- <th scope="col"> voucher No</th> --}}
                                                            <th scope="col">Scanner Name</th>
                                                            <th scope="col">Scanner Received Date</th>
                                                            <th scope="col">Scanner Processed Date</th>


                                                            <th scope="col">BM-L1 Name</th>
                                                            <th scope="col">BM-L1 Received Date</th>
                                                            <th scope="col">BM-L1 Processed Date</th>

                                                            <th scope="col">BM-L2 Name</th>
                                                            <th scope="col">BM-L2 Received Date</th>
                                                            <th scope="col">BM-L2 Processed Date</th>

                                                            <th scope="col">BA-1 Name</th>
                                                            <th scope="col">BA-1 Received Date</th>
                                                            <th scope="col">BA-1 Processed Date</th>

                                                            <th scope="col">BH Name</th>
                                                            <th scope="col">BH Received Date</th>
                                                            <th scope="col">BH Processed Date</th>

                                                            <th scope="col">FS Name</th>
                                                            <th scope="col">FS Received Date</th>
                                                            <th scope="col">FS Processed Date</th>

                                                            <th scope="col">FM Name</th>
                                                            <th scope="col">FM Received Date</th>
                                                            <th scope="col">FM Processed Date</th>


                                                            <th scope="col">FC Name</th>
                                                            <th scope="col">FC Received Date</th>
                                                            <th scope="col">FC Processed Date</th>


                                                            <th scope="col">QC Name</th>
                                                            <th scope="col">QC Received Date</th>
                                                            <th scope="col">QC Processed Date</th>

                                                            <th scope="col">SCANNER days</th>
                                                            <th scope="col">BM-1 days</th>
                                                            <th scope="col">BM-2 days</th>
                                                            <th scope="col">BA days</th>
                                                            <th scope="col">BH days</th>
                                                            <th scope="col">FS days</th>
                                                            <th scope="col">FM days</th>
                                                            <th scope="col">FC days</th>
                                                            <th scope="col">QC days</th>
                                                            <th scope="col">pending_days</th>
                                                           <th scope="col">Completed date</th>
                                                            <th scope="col">QC Marks</th>
                                                            <th scope="col">Current Ticket</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col">Channel</th>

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
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-body p-3"
                                            style="background-color: #f3f3f3;"id="add_master_data_div">
                                            <div class="card-title d-flex align-items-center">
                                                <div><i class="lni lni-cogs me-1 font-22 text-primary"></i>
                                                </div>
                                                <h5 class="mb-0 text-primary">MIS REPORT</h5>
                                            </div>
                                            <hr>
                                            <br>

                                            <div id="ticket_process" style="display:none">
                                                <table class="table table-bordered table-striped text-nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="request_ticket_process_table">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                    <tr>
                                                        <th class="text-center">S.No</th>
                                                        <th class="text-center">Ticket ID</th>
                                                        <!-- <th class="text-center">Vendor Quote</th> -->
                                                        <th class="text-center">Created By</th>
                                                        <th class="text-center">Supervisor</th>
                                                        <th class="text-center">DivisionHead (DH)</th>
                                                        <th class="text-center">Purchase Business Maker(PBM)</th>
                                                        <th class="text-center">BusinessHead (BH)</th>
                                                        <th class="text-center">Created Date</th>
                                                        <th class="text-center">Supervisor Recived Date</th>
                                                        <th class="text-center">DH Recived Date</th>
                                                        <th class="text-center">PBM Recived Date</th>

                                                        <th class="text-center">PBM to BH Recived Date</th>
                                                        <th class="text-center">PBM to DH Recived Date</th>

                                                        <th class="text-center">DH to BH Recived Date</th>

                                                        <th class="text-center">BH to PBM</th>
                                                        <th class="text-center">DH to PBM</th>
                                                        <th class="text-center">PBM to POQC</th>
                                                        <th class="text-center">POQC to Scaner</th>
                                                        
                                                        <th class="text-center">Scaner To BM Recived Date</th>
                                                        <th class="text-center">BM To BA Recived Date</th>
                                                        <th class="text-center">BA To BM Recived Date</th>
                                                        <th class="text-center">BM To FS Recived Date</th>
                                                        <th class="text-center">FS To FM Recived Date</th>
                                                        <th class="text-center">FM To FC Recived Date</th>
                                                        <th class="text-center">FC TO QC</th>
                                                        <!-- <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th> -->
                                                        <th>Supervisor Days</th>
                                                        <th>DH Days</th>
                                                        <th>PBM Days</th>
                                                        <th>PBM To BH Days</th>
                                                        <th>PBM To DH Days</th>
                                                        <th>DH To BH Days</th>
                                                        <th>DH To PBM Days</th>
                                                        <th>PBM To POQC Days</th>
                                                        <th>BH To PBM Days</th>
                                                        <th>BH To POQC Days</th>
                                                        <!--  -->
                                                        <th>Scaner To BM </th>
                                                        <th>BM To BA</th>
                                                        <th>BA To BM</th>
                                                        <th>BM To FS</th>
                                                        <th>FS To FM</th>
                                                        <th>FM To FC</th>
                                                        <th>FC TO QC</th>
                                                        <!--  -->
                                                        <th>Ageing</th>
                                                        <th>Current Ticket</th>
                                                        <th>Status</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody id="request_ticketblocktbody" class="text-center text-dark">
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div id="ticket_process_emp_claims" style="display:none">
                                                <table class="table table-bordered table-striped text-nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="request_emp_claims_ticket_table">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                    <tr>
                                                        <th class="text-center">S.No</th>
                                                        <th class="text-center">Ticket ID</th>
                                                        <!-- <th class="text-center">Vendor Quote</th> -->
                                                        <th class="text-center">Created By</th>
                                                        <th class="text-center">Supervisor</th>
                                                        <th class="text-center">DivisionHead (DH)</th>
                                                        <th class="text-center">Purchase Business Maker(PBM)</th>
                                                        <th class="text-center">BusinessHead (BH)</th>
                                                        <th class="text-center">Created Date</th>
                                                        <th class="text-center">Supervisor Recived Date</th>
                                                        <th class="text-center">DH Recived Date</th>
                                                        <th class="text-center">PBM Recived Date</th>

                                                        <th class="text-center">PBM to BH Recived Date</th>
                                                        <th class="text-center">PBM to DH Recived Date</th>

                                                        <th class="text-center">DH to BH Recived Date</th>

                                                        <th class="text-center">BH to PBM</th>
                                                        <th class="text-center">DH to PBM</th>
                                                        <th class="text-center">PBM to POQC</th>
                                                        <th class="text-center">POQC to Scaner</th>
                                                        
                                                        <th class="text-center">Scaner To BM Recived Date</th>
                                                        <th class="text-center">BM To BA Recived Date</th>
                                                        <th class="text-center">BA To BM Recived Date</th>
                                                        <th class="text-center">BM To FS Recived Date</th>
                                                        <th class="text-center">FS To FM Recived Date</th>
                                                        <th class="text-center">FM To FC Recived Date</th>
                                                        <th class="text-center">FC TO QC</th>
                                                        <!-- <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th>
                                                        <th class="text-center"></th> -->
                                                        <th>Supervisor Days</th>
                                                        <th>DH Days</th>
                                                        <th>PBM Days</th>
                                                        <th>PBM To BH Days</th>
                                                        <th>PBM To DH Days</th>
                                                        <th>DH To BH Days</th>
                                                        <th>DH To PBM Days</th>
                                                        <th>PBM To POQC Days</th>
                                                        <th>BH To PBM Days</th>
                                                        <th>BH To POQC Days</th>
                                                        <!--  -->
                                                        <th>Scaner To BM </th>
                                                        <th>BM To BA</th>
                                                        <th>BA To BM</th>
                                                        <th>BM To FS</th>
                                                        <th>FS To FM</th>
                                                        <th>FM To FC</th>
                                                        <th>FC TO QC</th>
                                                        <!--  -->
                                                        <th>Ageing</th>
                                                        <th>Current Ticket</th>
                                                        <th>Status</th>
                                                        <th>Channel</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody id="request_ticketblocktbody" class="text-center text-dark">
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
    {{-- <script src="{{ asset('/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('/libs/jquery-vectormap/jquery-vectormap.min.js') }}"></script>
    <script src="{{ asset('/js/pages/dashboard.init.js') }}"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
    <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.4/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
                            <script type="text/javascript" src="{{ URL::asset('js/custom/report.js') }}"></script>
                                                        @endsection
