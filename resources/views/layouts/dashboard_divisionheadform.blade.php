<?php
switch (Auth::user()->role) {
    case 2:
    $pendingrequest = DB::table('requestor_tickets')
            ->where('status',4)
            ->orwhere('status',2)
            ->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            ->orwhere('dh1_id', Auth::id())
            ->where('purchasebm_id', '!=', null)
            ->orwhere('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 3:

    $pendingrequest = DB::table('requestor_tickets')
                ->where(function ($query) {
                    $query->where('assigned_to', '=', Auth::id())->where('status',2);
                })
                ->orwhere(function ($query2) {
                    $query2->where('assigned_to', '=', Auth::id())->where('status',4);
                })->count();




    // $pendingrequest = DB::table('requestor_tickets')
    //         ->where('status',4)
    //         ->orwhere('status',2)
    //         ->where('assigned_to', Auth::id())
    //         ->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            // ->orwhere('dh1_id', Auth::id())
            // ->where('purchasebm1_id', '!=', null)
            ->where('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 154:
    $pendingrequest = DB::table('requestor_tickets')
            ->where('status',4)
            ->orwhere('status',2)
            ->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            ->orwhere('dh1_id', Auth::id())
            ->where('purchasebm_id', '!=', null)
            ->orwhere('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 155:
    $pendingrequest = DB::table('requestor_tickets')
            ->where('status',4)
            ->orwhere('status',2)
            ->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            ->orwhere('dh1_id', Auth::id())
            ->where('purchasebm_id', '!=', null)
            ->orwhere('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 4:

    $pendingrequest = DB::table('requestor_tickets')
            // ->where('status',4)
            // ->orwhere('status',2)
            ->where('assigned_to',Auth::id())
            ->where('dh_id', Auth::id())
            ->where('status', '!=', 0)
            ->count();
    // $pendingrequest = DB::table('requestor_tickets')
    //         ->where('status',4)
    //         ->orwhere('status',2)
    //         ->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            // ->orwhere('dh1_id', Auth::id())
            // ->where('purchasebm1_id', '!=', null)
            ->where('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 5:

    $pendingrequest = DB::table('requestor_tickets')
            // ->where('status',4)
            // ->orwhere('status',2)
            ->where('assigned_to',Auth::id())
            ->where('dh_id', Auth::id())
            ->where('status', '!=', 0)
            ->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            ->orwhere('dh1_id', Auth::id())
            ->where('purchasebm_id', '!=', null)
            ->where('purchasebm1_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 42:
    $pendingrequest = DB::table('requestor_tickets')
                ->where(function ($query) {
                    $query->where('assigned_to', '=', Auth::id())->where('status',2);
                })
                ->orwhere(function ($query2) {
                    $query2->where('assigned_to', '=', Auth::id())->where('status',4);
                })->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            ->orwhere('dh1_id', Auth::id())
            ->where('purchasebm_id', '!=', null)
            ->orwhere('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 43:
    $pendingrequest = DB::table('requestor_tickets')
                ->where(function ($query) {
                    $query->where('assigned_to', '=', Auth::id())->where('status',2);
                })
                ->orwhere(function ($query2) {
                    $query2->where('assigned_to', '=', Auth::id())->where('status',4);
                })->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            ->orwhere('dh1_id', Auth::id())
            ->where('purchasebm_id', '!=', null)
            ->orwhere('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 44:
    $pendingrequest = DB::table('requestor_tickets')
                ->where(function ($query) {
                    $query->where('assigned_to', '=', Auth::id())->where('status',2);
                })
                ->orwhere(function ($query2) {
                    $query2->where('assigned_to', '=', Auth::id())->where('status',4);
                })->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            ->orwhere('dh1_id', Auth::id())
            ->where('purchasebm_id', '!=', null)
            ->orwhere('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    case 45:
    $pendingrequest = DB::table('requestor_tickets')
                ->where(function ($query) {
                    $query->where('assigned_to', '=', Auth::id())->where('status',2);
                })
                ->orwhere(function ($query2) {
                    $query2->where('assigned_to', '=', Auth::id())->where('status',4);
                })->count();
        $approverequest = DB::table('requestor_tickets')
            ->where('dh_id', Auth::id())
            ->orwhere('dh1_id', Auth::id())
            ->where('purchasebm_id', '!=', null)
            ->orwhere('purchasebm_id', '!=', null)
            ->count();
        $rejectrequest = DB::table('requestor_tickets')
            ->where('rejected_by', Auth::id())
            ->count();
        $overallrequest = $approverequest + $rejectrequest;
        break;
    default:
        $pendingrequest = 0;
        $approverequest = 0;
        $rejectrequest = 0;
        $overallrequest = 0;
}

?>
<div class="row text-center">

    <div class="col-xl-3 col-md-6">
        <div class="card plan-box">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="flex-1 me-3 text-center">
                        <!-- <h5>Today InProgress</h5> -->
                        <h5> Pending</h5>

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
                        {{ $pendingrequest }}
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
                        <h5>Rejected </h5>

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
                    <h1 class="m-0" style="width: 95%;" id="dashboard_rejected">{{ $rejectrequest }} </h1>
                </div>

                <div class="text-center" style="margin-top:20px;">

                    {{-- <button id="reject_btn" class="btn btn-danger waves-effect waves-light">More Info &nbsp;&nbsp;<i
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
                        <h5>Approve </h5>
                    </div>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-thumbs-up h1 text-primary"
                        style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                </div>
                <div class="mt-4 text-center">

                    <h1 class="m-0" style="width: 95%;" id="dashboard_completed"> {{ $approverequest }}</h1>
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
