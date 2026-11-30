
<div class="row text-center">

    <div class="col-xl-4 col-md-6">
        <div class="card plan-box">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="flex-1 me-3 text-center">
                        <!-- <h5>Today InProgress</h5> -->
                        <h5> Green-Channel</h5>

                    </div>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-people-carry h1 text-success"
                        style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                </div>
                <div class="mt-4 text-center">
                    <?php
                    // dd($inprogressCount);
                    ?>
                    <h1 class="m-0" style="width: 95%;" id="dashboard_onprogress">
                        {{ DB::table('requestor_tickets')->where('channel',1)->get()->count()}}
                    </h1>
                </div>

                <div class="text-center" style="margin-top:20px;">
                    {{-- <a href="javascript: void(0);" class="btn btn-warning waves-effect waves-light"
                        id="pending_btn" >More Info &nbsp;&nbsp;<i class="fas fa-arrow-circle-right"></i></a> --}}
                </div>

            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card plan-box">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="flex-1 me-3 text-center">
                        <!-- <h5>Today Completed </h5> -->
                        <h5>Yellow-Channel </h5>

                    </div>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-people-carry h1 text-warning"
                        style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                </div>

                <?php
                // dd($inprogressCount);
                ?>
                <div class="mt-4 text-center">
                    <h1 class="m-0" style="width: 95%;" id="dashboard_rejected">
                        {{ DB::table('requestor_tickets')->where('channel',2)->get()->count()}}
                    </h1>
                </div>

                <div class="text-center" style="margin-top:20px;">

                    {{-- <button id="reject_btn" class="btn btn-danger waves-effect waves-light">More Info &nbsp;&nbsp;<i
                            class="fas fa-arrow-circle-right"></i></button> --}}


                </div>

            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6">
        <div class="card plan-box">
            <div class="card-body p-4">
                <div class="d-flex align-items-start">
                    <div class="flex-1 me-3 text-center">
                        <!-- <h5>Today Total Request </h5> -->
                        <h5>Red-channel </h5>
                    </div>
                </div>
                <div class="ms-auto">
                    <i class="fas fa-people-carry h1 text-danger"
                    style="position:absolute; font-size:60px; right: 20px; top:60px; opacity:0.5;"></i>
                </div>
                <div class="mt-4 text-center">

                    <h1 class="m-0" style="width: 95%;" id="dashboard_completed">                       {{ DB::table('requestor_tickets')->where('channel',3)->get()->count()}}
                    </h1>
                </div>

                <div class="text-center" style="margin-top:20px;">
                    {{-- <button id="completed_btn" class="btn btn-primary waves-effect waves-light">More Info &nbsp;&nbsp;<i
                            class="fas fa-arrow-circle-right"></i></button> --}}
                </div>

            </div>
        </div>
    </div>

</div>
