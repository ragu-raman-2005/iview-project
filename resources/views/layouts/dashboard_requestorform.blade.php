<?php

switch (Auth::user()->role) {
    case 2:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;
    case 3:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;
    case 154:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;

    case 155:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;
    case 4:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;
    case 5:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;

        break;
    case 42:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;

        break;
    case 43:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;

        break;
    case 44:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;

        break;
    case 45:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;
        case 157:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;
        case 158:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;
        case  69:
        $createrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('supervisor_id', '!=', null)
            ->count();
        $deletedrequest = DB::table('requestor_tickets')
            ->where('requestor_id', Auth::id())
            ->where('deleted_by', Auth::id())
            ->count();
        $completedrequest = DB::table('requestor_tickets')
            ->join('invoices', 'requestor_tickets.id', '=', 'invoices.req_id')
            ->where('requestor_tickets.requestor_id', Auth::id())
            ->where('invoices.qc_id', '!=', null)
            ->count();
        $overallrequest = $createrequest;
        break;

    default:
        $approved = 0;
        $rejected = 0;
        $inprogressCount = 0;
}

?>
<div class="row text-center">

    <div class="col-xl-3 col-md-6">
        <div class="card plan-box">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="flex-1 me-3 text-center">
                        <!-- <h5>Today InProgress</h5> -->
                        <h5> Created</h5>

                    </div>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-people-carry h1 text-warning"
                        style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                </div>
                <div class="mt-4 text-center">
                    <?php
                    // dd($inprogressCount);
                    ?>
                    <h1 class="m-0" style="width: 95%;" id="dashboard_onprogress">
                        {{$createrequest}}
                    </h1>
                </div>

                <div class="text-center" style="margin-top:20px;">
                    {{-- <a href="javascript: void(0);" class="btn btn-warning waves-effect waves-light"
                        id="pending_btn">More Info &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></a> --}}
                </div>

            </div>
        </div>
    </div>


    <div class="col-xl-3 col-md-6">
        <div class="card plan-box">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="flex-1 me-3 text-center">
                        <!-- <h5>Today Completed </h5> -->
                        <h5>Deleted </h5>

                    </div>
                </div>
                <div class="ms-auto">
                    <i class="fas  fa-user-times h1 text-danger"
                        style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                </div>

                <?php
                // dd($inprogressCount);
                ?>
                <div class="mt-4 text-center">
                    <h1 class="m-0" style="width: 95%;" id="dashboard_rejected">{{$deletedrequest}} </h1>
                </div>

                <div class="text-center" style="margin-top:20px;">
{{--
                    <button id="reject_btn" class="btn btn-danger waves-effect waves-light">More Info &nbsp;&nbsp;<i
                            class="fas fa-arrow-circle-right"></i></button> --}}


                </div>

            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card plan-box">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="flex-1 me-3 text-center">
                        <!-- <h5>Today Total Request </h5> -->
                        <h5>Completed </h5>
                    </div>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-thumbs-up h1 text-primary"
                        style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                </div>
                <div class="mt-4 text-center">

                    <h1 class="m-0" style="width: 95%;" id="dashboard_completed"> {{ $completedrequest }}</h1>
                </div>

                <div class="text-center" style="margin-top:20px;">
                    {{-- <button id="completed_btn" class="btn btn-primary waves-effect waves-light">More Info &nbsp;&nbsp;<i
                            class="fas fa-arrow-circle-right"></i></button> --}}
                </div>

            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card plan-box">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="flex-1 me-3 text-center">
                        <!-- <h5>Total Overall Request</h5> -->
                        <h5> OverAll Request</h5>

                    </div>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-stopwatch h1 text-info"
                        style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                </div>
                <div class="mt-4 text-center">

                    <h1 class="m-0" style="width: 95%;" id="dashboard_totalrequest">{{ $overallrequest }}
                    </h1>
                </div>

                <div class="text-center" style="margin-top:20px;">
                    {{-- <a href="javascript: void(0);" class="btn btn-info waves-effect waves-light" id="total_btn">More
                        Info &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></a> --}}
                </div>

            </div>
        </div>
    </div>
</div>
