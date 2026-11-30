@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h4 class="page-title mb-0 font-size-18">Dashboard</h4>
            </div>
        </div>
    </div>
    <input type="hidden" name="authid" id="authid" value={{ Auth::user()->role }}>
    <!-- Dynamic Dashboard on Role Basis  starts -->
    <?php
    switch (Auth::user()->role) {
        case 2:
            $heading1 = 'Scanner_Pending';
            $heading2 = 'Scanner_Deleted';
            $heading3 = 'Pending_for_BM';
            $heading4 = 'Pending_for_BA';
            $heading5 = 'Pending_for_FS';
            $heading6 = 'Pending_for_FM_FC';
            $heading7 = 'Pending_for_QC';
            $heading8 = 'Pending_for_Payment';
            $variable = Auth::id();
            $get_pending_invoices_count = DB::table('invoices')
                ->where(function ($query) use ($variable) {
                    $query->where('uploaded_by', $variable)
                        ->where('req_id', null)
                        //   ->where('reverted_by', '!=', 44)
                        ->where('status', 1)
                        ->where('deleted_at', null)
                        ->where('payment_status', 0)
                        // ->orwhere('status', 4)
                        // ->orwhere('assigned_to', Auth::id())
                        ->where('company_id', '!=', null)
                        ->orderBy('created_at', 'desc');
                })
                ->orwhere(function ($query2) {
                    $query2->where('company_id', '!=', null)->where('assigned_to', Auth::id())->where('deleted_at', null);
                })->count();

                $get_pending_req_invoices_count = DB::table('invoices')->where('uploaded_by', Auth::id())
                ->where('status', 1)
                ->where('deleted_at', null)
                ->where('req_id', '!=', null)
                ->where('req_scannerreject', 0)
                ->where('payment_status', 0)
                // ->orwhere('status', 4)
                ->count();

        $value1= $get_pending_invoices_count+$get_pending_req_invoices_count;
            // $value1 = DB::table('invoices')
            //     ->where('uploaded_by', Auth::id())
            //     ->where('scanner_id', null)
            //     ->where('bm_id', null)
            //     ->count();
            $value2 = DB::table('invoices')
                ->where('status', 0)
                ->count();
            $getvalue3 = DB::table('invoices')
                ->where('uploaded_by', Auth::id())
                ->where('scanner_id', '!=', null)
                ->where('bm_id', '!=', null)
                ->where('ba_id', null)
                ->get();
            $value31 = $getvalue3->where('status', 2)->count();
            $value32 = $getvalue3->where('status', 5)->count();
            $value3 = $value31 + $value32;
            $value4 = DB::table('invoices')
                ->where('uploaded_by', Auth::id())
                ->where('bm_id', '!=', null)
                ->where('ba_id', null)
                ->where('status', 3)
                ->count();
            $value5 = DB::table('invoices')
                ->where('bm_id', '!=', null)
                ->where('ba_id', '!=', null)
                ->where('fs_id', null)
                ->count();
            $value6 = DB::table('invoices')
                ->where('bm_id', '!=', null)
                ->where('ba_id', '!=', null)
                ->where('fs_id', '!=', null)
                ->where('status', 6)
                ->orwhere('status', 7)
                ->count();
            $value7 = DB::table('invoices')
                ->where('status', 8)
                ->where('fm_id', '!=', null)
                ->count();
            $value8 = DB::table('invoices')
                ->where('status', 100)
                ->count();
            break;
        case 3:
            $heading1 = 'BM_Pending';
            $heading2 = 'BM_Approved';
            $heading3 = 'BM_Rejected';
            $heading4 = 'BM_Overall';

            $variable1 = 3;
            $value1 = DB::table('invoices')
                ->where('assigned_to', '=', Auth::id())
                ->where('status', '!=', 0)
                ->where('deleted_at', null)
                ->where(function ($query) use ($variable1) {
                    $query
                        ->where('assigned_to', '=', Auth::id())
                        ->where('role_assigned', '=', $variable1)
                        ->orwhere('role_assigned', null);
                })
                ->count();

            // $value1 = DB::table('invoices')
            //     ->where('assigned_to', Auth::id())
            //     ->count();

            // $value21 = DB::table('invoices')
            //     ->where('bm_id', Auth::id())
            //     ->count();
            //     dd($value21);
            // $value22 = DB::table('invoices')
            //     ->where('bm_id', Auth::id())
            //     ->where('bh_id', '!=', null)
            //     ->where('ba_id', '!=', null)
            //     ->where('status', 5)
            //     ->count();
            // $value2 = $value21 + $value22;
             $value2 = DB::table('invoices')
                ->where('bm_id', Auth::id())
                ->where('bh_id', '!=', null)
                ->where('ba_id', '!=', null)
                ->count();
            // dd($value2);
            $value3 = DB::table('invoices')
                ->where('reverted_by', Auth::id())
                ->count();
            $value4 = $value2 + $value3;
            break;
        case 4:
            $heading1 = 'BA_Pending';
            $heading2 = 'BA_Approved';
            $heading3 = 'BA_Rejected';
            $heading4 = 'BA_Overall';

            $value1 = DB::table('invoices')
                ->where('assigned_to', Auth::id())
                ->where('bm_id', '!=', null)
                ->where('role_assigned', 4)
                ->where('status', '!=', 0)
                ->get()
                ->count();

            $value1 = DB::table('invoices')
                ->where('assigned_to', Auth::id())
                ->count();
            $value2 = DB::table('invoices')
                ->where('ba_id', Auth::id())
                // ->where('status', 5)
                ->count();
            $value3 = DB::table('invoices')
                ->where('reverted_by', Auth::id())
                ->where('rejected', 1)
                ->count();
            $value4 = $value2 + $value3;
            break;
        case 5:
            $heading1 = 'BH_Pending';
            $heading2 = 'BH_Approved';
            $heading3 = 'BH_Rejected';
            $heading4 = 'BH_Overall';

            $value1 = DB::table('invoices')
                ->where('assigned_to', Auth::id())
                ->where('bm_id', '!=', null)
                ->where('ba_id', '!=', null)
                ->where('status', '!=', 0)
                ->count();

            // $value1 = DB::table('invoices')
            //     ->where('assigned_to', Auth::id())
            //     ->count();
            $value2 = DB::table('invoices')
                ->where('bh_id', Auth::id())
                ->where('status', 5)
                ->count();
            $value3 = DB::table('invoices')
                ->where('reverted_by', Auth::id())
                ->count();
            $value4 = $value2 + $value3;
            break;
        case 42:
            $heading1 = 'FS_Pending';
            $heading2 = 'FS_Approved';
            $heading3 = 'FS_Rejected';
            $heading4 = 'FS_Overall';

            $value1 = DB::table('invoices')
                ->where('status', 5)
                ->where('deleted_at', null)

                ->where('assigned_to', Auth::id())
                ->count();
            //     ->count();
            // $value1 = DB::table('invoices')
            //     ->where('assigned_to', Auth::id())
            //     ->count();
            $value2 = DB::table('invoices')
                ->where('fs_id', Auth::id())
                ->where('status', 6)
                ->where('deleted_at', null)

                ->count();
            $value3 = DB::table('invoices')
                ->where('reverted_by', Auth::id())
                ->count();
            $value4 = $value2 + $value3;
            break;
        case 43:
            $heading1 = 'FM_Pending';
            $heading2 = 'FM_Approved';
            $heading3 = 'FM_Rejected';
            $heading4 = 'FM_Overall';

            $value1 = DB::table('invoices')
                ->where('status', 6)
                ->where('assigned_to', Auth::id())
                ->where('status', '!=', 0)
                ->where('deleted_at', null)

                ->count();

            // $value1 = DB::table('invoices')
            //     ->where('assigned_to', Auth::id())
            //     ->count();
            $value2 = DB::table('invoices')
                ->where('fm_id', Auth::id())
                ->where('status', 7)
                ->where('deleted_at', null)

                ->count();
            $value3 = DB::table('invoices')
                ->where('reverted_by', Auth::id())
                ->where('deleted_at', null)

                ->count();
            $value4 = $value2 + $value3;
            break;
        case 44:
            $heading1 = 'FC_Pending';
            $heading2 = 'FC_Approved';
            $heading3 = 'FC_Rejected';
            $heading4 = 'FC_Overall';
            $value1 = DB::table('invoices')
                ->where('assigned_to_checker', Auth::id())
                ->where('assigned_to', null)
                ->count();
            $value2 = DB::table('invoices')
                ->where('fc_id', Auth::id())
                ->where('status', 8)
                ->count();
            $value3 = DB::table('invoices')
                ->where('reverted_by', Auth::id())
                ->count();
            $value4 = $value2 + $value3;
            break;
        case 45:
            $heading1 = 'QC_Pending';
            $heading2 = 'QC_Approved';
            $heading3 = 'QC_Rejected';
            $heading4 = 'QC_Overall';
            $value1 = DB::table('invoices')
                ->where('qc_id', Auth::id())
                ->where('deleted_at', null)

                ->where('status', 8)
                ->count();
            $value2 = DB::table('invoices')
                ->where('qc_id', Auth::id())
                ->where('deleted_at', null)

                ->where('status', 100)
                ->count();
            $value3 = DB::table('invoices')
                ->where('reverted_by', Auth::id())
                ->where('deleted_at', null)

                ->count();
            $value4 = $value3 + $value2;
            break;
        case 158:
            $heading1 = 'UTR_Pending';
            $heading2 = 'UTR_Today_Payment Count';
            $heading3 = 'UTR_Overall_Payment Count';
            $value1 = DB::table('invoices')
                ->where('status', 100)
                ->count();
            $value2 = DB::table('invoices')
                ->where('status', 101)
                ->where('completed_date', date('Y-m-d'))
                ->count();
            $value3 = DB::table('invoices')
                ->where('status', 101)
                ->count();
            break;
        default:
            $approved = 0;
            $rejected = 0;
            $inprogressCount = 0;
    }

    ?>
    <div class="row text-center">
        @if (isset($heading1) == true)
            <div class="col-xl-3 col-md-6">
                <div class="card plan-box">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-1 me-3 text-center">
                                <h5> {{ $heading1 }}</h5>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <i class="fas fa-people-carry h1 text-warning"
                                style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="m-0" style="width: 95%;" id="dashboard_onprogress"> {{ $value1 }} </h1>
                        </div>
                        <div class="text-center" style="margin-top:20px;">
                            {{-- <a href="javascript: void(0);" class="btn btn-warning waves-effect waves-light"
                                id="{{ $heading1 }}">More Info &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if (isset($heading3) == true)
            <div class="col-xl-3 col-md-6">
                <div class="card plan-box">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-1 me-3 text-center">
                                <h5> {{ $heading3 }}</h5>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <i class="fas  fa-user-times h1 text-danger"
                                style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="m-0" style="width: 95%;" id="dashboard_rejected">{{ $value3 }} </h1>
                        </div>
                        <div class="text-center" style="margin-top:20px;">
                            {{-- <button id="{{ $heading3 }}" class="btn btn-danger waves-effect waves-light">More Info
                                &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></button> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if (isset($heading3) == true)
            <div class="col-xl-3 col-md-6">
                <div class="card plan-box">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-1 me-3 text-center">
                                <h5> {{ $heading2 }}</h5>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <i class="fas fa-thumbs-up h1 text-primary"
                                style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="m-0" style="width: 95%;" id="dashboard_completed"> {{ $value2 }} </h1>
                        </div>
                        <div class="text-center" style="margin-top:20px;">
                            {{-- <button id="{{ $heading2 }}" class="btn btn-primary waves-effect waves-light">More Info
                                &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></button> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if (isset($heading4) == true)
            <div class="col-xl-3 col-md-6">
                <div class="card plan-box">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-1 me-3 text-center">
                                <h5> {{ $heading4 }}</h5>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <i class="fas fa-stopwatch h1 text-info"
                                style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="m-0" style="width: 95%;" id="dashboard_totalrequest">{{ $value4 }}
                            </h1>
                        </div>
                        <div class="text-center" style="margin-top:20px;">
                            {{-- <a href="javascript: void(0);" class="btn btn-info waves-effect waves-light"
                                id="{{ $heading4 }}">More
                                Info &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if (isset($heading5) == true)
            <div class="col-xl-3 col-md-6">
                <div class="card plan-box">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-1 me-3 text-center">
                                <h5> {{ $heading5 }}</h5>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <i class="fas fa-people-carry h1 text-warning"
                                style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="m-0" style="width: 95%;" id="dashboard_onprogress">
                                {{ $value5 }} </h1>
                        </div>
                        <div class="text-center" style="margin-top:20px;">
                            {{-- <a href="javascript: void(0);" class="btn btn-warning waves-effect waves-light"
                                id="{{ $heading5 }}">More Info &nbsp;&nbsp;<i
                                    class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if (isset($heading6) == true)
            <div class="col-xl-3 col-md-6">
                <div class="card plan-box">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-1 me-3 text-center">
                                <h5> {{ $heading6 }}</h5>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <i class="fas  fa-user-times h1 text-danger"
                                style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="m-0" style="width: 95%;" id="dashboard_rejected">
                                {{ $value6 }}</h1>
                        </div>
                        <div class="text-center" style="margin-top:20px;">
                            {{-- <button id="{{ $heading6 }}" class="btn btn-danger waves-effect waves-light">More
                                Info &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></button> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if (isset($heading7) == true)
            <div class="col-xl-3 col-md-6">
                <div class="card plan-box">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-1 me-3 text-center">
                                <h5> {{ $heading7 }}</h5>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <i class="fas fa-thumbs-up h1 text-primary"
                                style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="m-0" style="width: 95%;" id="dashboard_completed">
                                {{ $value7 }} </h1>
                        </div>
                        <div class="text-center" style="margin-top:20px;">
                            {{-- <button id={{ $heading7 }} class="btn btn-primary waves-effect waves-light">More Info
                                &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></button> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if (isset($heading8) == true)
            <div class="col-xl-3 col-md-6">
                <div class="card plan-box">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-start">
                            <div class="flex-1 me-3 text-center">
                                <h5> {{ $heading8 }}</h5>
                            </div>
                        </div>
                        <div class="ms-auto">
                            <i class="fas fa-stopwatch h1 text-info"
                                style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                        </div>
                        <div class="mt-4 text-center">
                            <h1 class="m-0" style="width: 95%;" id="dashboard_totalrequest">
                                {{ $value8 }}
                            </h1>
                        </div>
                        <div class="text-center" style="margin-top:20px;">
                            {{-- <a href="javascript: void(0);" class="btn btn-info waves-effect waves-light"
                                id={{ $heading8 }}>More
                                Info &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></a> --}}
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <!--Dynamic Dashboard on Role Basis ends -->

    <!--  Dashboard Datatable -->
    {{-- <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4">Tickets</h4>

                    <div>
                        <!--Completed Date Range Filter Datatable-->
                        <div class="col-md-12" id="completeddaterangefilter">
                            <label for=""> Date Range Filter </label>
                            <div id="dashboard_reportrange"
                                style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%;"
                                class="col-md-3">
                                <i class="fa fa-calendar"></i>&nbsp;
                                <span></span> <i class="fa fa-caret-down"></i>
                            </div>
                        </div>
                        <br>
                        <table class="table table-bordered  nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="dashboard_table">
                            <thead class="p-2 bg-primary text-white text-center">
                                <tr>
                                    <th scope="col">S.No</th>
                                    <th scope="col">Ticket ID</th>
                                    <th scope="col">Invoice No</th>
                                    <th scope="col">Billing Name</th>
                                    <th scope="col">Billing Amount</th>
                                    <th scope="col">Billing Date</th>
                                    <th scope="col">Current Ticket Position</th>
                                    <th scope="col">scanner_days</th>
                                    <th scope="col">bm_days</th>
                                    <th scope="col">ba_days</th>
                                    <th scope="col">fs_days</th>
                                    <th scope="col">fm_days</th>
                                    <th scope="col">fc_days</th>
                                    <th scope="col">Aging</th>
                                    <th scope="col">Pending Days</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ticketblocktbody" class="text-center text-dark">
                            </tbody>
                        </table>
                    </div>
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
                </div>
            </div>
        </div>
    </div> --}}
@endsection
@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/dashboard.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/daterangepicker.min.js') }}"></script>
@endsection
