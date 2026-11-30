@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom/view_profile.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">

    <div class="row">
        <div class="col-md-12 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="profile-widgets py-3">

                        <div class="text-center">
                            <div class="">
                                <div id="singleupload">Upload</div>
                                <img src="{{ asset(Auth::user()->profile_pic ? Auth::user()->profile_pic : 'images/users/avatar.png') }}"
                                    alt="" class="avatar-lg mx-auto img-thumbnail rounded-circle" id="my_image">

                                <div class="online-circle"><i class="fas fa-circle text-success"></i>
                                </div>

                            </div>
                            <div class="mt-3 ">

                                <?php $empname = DB::table('users')
                                    ->where('id', Auth::id())
                                    ->first();
                                if (Auth::user()->role == 1) {
                                    $role = 'Admin';
                                } elseif (Auth::user()->role == 2) {
                                    $role = 'Scanner';
                                } elseif (Auth::user()->role == 3) {
                                    $role = 'Business-Maker';
                                } elseif (Auth::user()->role == 4) {
                                    $role = 'Business-Approver';
                                } elseif (Auth::user()->role == 5) {
                                    $role = 'Business-Head';
                                } elseif (Auth::user()->role == 42) {
                                    $role = 'Finance-Sorter';
                                } elseif (Auth::user()->role == 43) {
                                    $role = 'Finance-Processor';
                                } elseif (Auth::user()->role == 44) {
                                    $role = 'Finance-checker';
                                } elseif (Auth::user()->role == 45) {
                                    $role = 'Quality-Controller';
                                } else {
                                    $role = 'Not-Available';
                                }
                                ?>
                                <a href="#" class="text-dark font-weight-medium font-size-16">{{ $empname->name }}</a>

                                <p class="text-body mt-1 mb-1">{{ $role }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



        </div>

        <div class="col-md-12 col-xl-9">


            <div class="card">
                <div class="card-body">


                    <!-- Tab panes -->
                    <div class="p-3 text-muted">

                        <h3 class="form-group"><span class="bx bx-user font-size-40 align-middle mr-1"></span>Profile</h3>
                        <div class="tab-pane" id="settings" role="tabpanel">
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="firstname">Employee ID</label>
                                        <input type="text" class="form-control" readonly id="firstname"
                                            placeholder={{ Auth::user()->employee_code }}>
                                    </div>
                                </div>

                            </div>
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="firstname">First Name</label>
                                        <input type="text" class="form-control" readonly id="firstname"
                                            placeholder={{ Auth::user()->name }}>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="lastname">Last Name</label>
                                        <input type="text" class="form-control" readonly id="lastname"
                                            placeholder="Enter last name">
                                    </div>
                                </div> <!-- end col -->
                            </div>


                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="useremail">Email Address</label>
                                        <input type="text" class="form-control" readonly id="firstname"
                                            placeholder={{ Auth::user()->email }}>
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="userpassword">Supervisor</label>
                                        <?php $supname = DB::table('users')
                                            ->where('id', Auth::user()->supervisor)
                                            ->first();
                                        ?>
                                        <input type="text" class="form-control" readonly id="userpassword"
                                            placeholder={{ $supname ? $supname->name : '' }}>
                                    </div>
                                </div> <!-- end col -->
                                <div class="col-md-6">
                                    <div class="form-group mb-0">
                                        <label for="userpassword">Division-Head</label>
                                        <?php $dhname = DB::table('users')
                                            ->where('id', Auth::user()->dh_id)
                                            ->first();
                                        ?>
                                        <input type="text" class="form-control" readonly id="userpassword"
                                            placeholder={{ $dhname ? $dhname->name : '' }}>
                                    </div>
                                </div> <!-- end col -->
                            </div>


                        </div>
                    </div>

                </div>
            </div>


        </div>


    </div>
@endsection
@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/view_profile.js') }}"></script>
@endsection
