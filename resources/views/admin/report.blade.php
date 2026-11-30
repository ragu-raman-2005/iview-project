@extends('layouts.master-layouts')
@section('title')
    Report
@endsection
@section('css')
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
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
    <div class="col-12">
        <div class="card border-top border-0 border-4 border-primary">
            <div class="card-body p-5" id="add_master_data_div">
                <div class="card-title d-flex align-items-center">
                    <div><i class="lni lni-cogs me-1 font-22 text-primary"></i>
                    </div>
                    <h5 class="mb-0 text-primary">Report</h5>
                </div>
                <form class="row g-3" id="report_form">
                    <input type="hidden" id="csrf_token" value="{!! csrf_token() !!}">
                    <div class="col-md-4">
                        <label for="inputState" class="form-label">Report For </label>
                        <select id="report_for" name="report_for" class="form-control" required>
                            <option value="" hidden="">Report for...</option>
                            <option value="1">Date Wise Invoice Uploaded</option>
                            <option value="2">Date Between Invoice Uploaded</option>
                            <option value="3">User Wise Invoice Uploaded</option>
                            <option value="4">User Date Wise Invoice Uploaded</option>
                            <option value="5">User Date Between Invoice Uploaded</option>
                            <option value="6">Over All</option>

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
                                    <option value="" hidden="">Report for...</option>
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
                <div id="ticket_process_table_div">
                    <table class="table table-bordered dt-responsive nowrap ticket_process_table"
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
                                <th scope="col">Status</th>
                                {{-- <th scope="col">Actions</th> --}}
                            </tr>
                        </thead>
                        <tbody id="ticketblocktbody" class="text-center text-dark">
                        </tbody>
                    </table>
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
