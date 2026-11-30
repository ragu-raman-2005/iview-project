<?php
$role = Session::get('role');
$pbm_role = Session::get('pbm_role');
?>

<header id="page-topbar">
    <!-- <div class="navbar-header nav-bk"> -->
    {{-- <div class="navbar-header" style="background-color:#D4FFF0

    "> --}}
    {{-- <div class="navbar-header"
        style="background: linear-gradient(90deg, rgb(204 204 223) 8%, rgba(50,226,197,1) 86%, rgba(0,212,255,1) 100%);
    "> --}}
    <div class="navbar-header"
    style="background: linear-gradient(90deg, rgb(12 12 48) 8%, rgba(50,226,197,1) 86%, rgba(0,212,255,1) 100%);
">


        <div class="d-flex">
            <div class="navbar-brand-box">
                <a href="{{ url('home') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ asset('images/small_hepl.PNG') }}" alt="" height="20">
                    </span>
                    <span class="logo-lg">
                        <!-- <div class='flag'>

                        </div> -->

                        <img src="{{ asset('images/login-img.png') }}" alt="" height="18"
                            style="animation: wave 10s linear infinite">
                    </span>
                </a>
                <a href="{{ url('home') }}" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ asset('images/small_hepl.PNG') }}" alt="" height="40">
                    </span>

                    <!-- <img src="{{ asset('images/makesweet-7ismp3.gif') }}" alt="" height="100" style="animation: wave 10s linear infinite"> -->
                    <span class="logo-lg">
                        <img src="{{ asset('images/fix.svg') }}" alt="" height="65">
                        {{-- <img src="{{ asset('images/hsoftwhite.png') }}" alt="" height="35"> --}}

                    </span>
                    <!-- <span class="logo-lg ">
                        <div class='flag'>

                        </div>
                    </span> -->
                </a>
            </div>
            <button type="button" class="btn btn-sm px-3 font-size-16 d-lg-none header-item waves-effect waves-light"
                data-toggle="collapse" data-target="#topnav-menu-content">
                <i class="fa fa-fw fa-bars"></i>
            </button>
            <div class="topnav">
                <nav class="navbar navbar-light navbar-expand-lg topnav-menu">
                    <div class="collapse navbar-collapse" id="topnav-menu-content">
                        <ul class="navbar-nav">

                            @if ($role == 1)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none" href="{{ url('user-list') }}"
                                        role="button"><span > User Management</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('master-data') }}"
                                        role="button"><span> Masters</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"> <span > Activity</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('bh_budget') }}"
                                        role="button"><span > Budget Amount</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('report') }}"
                                        role="button"> <span > Report</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('delete-list') }}"
                                        role="button"> <span >
                                            Deleted Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('invoicereplacement') }}"
                                        role="button"> <span > Invoice Replacement</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('pbmreplacement') }}"
                                        role="button"> <span > PBM Replacement</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('holidayentry') }}"
                                        role="button"> <span > Holiday Entry</span> </a>
                                </li>
                            @elseif($role == 2)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"><span class=""><b> Dashboard </b></span></a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('scticket_list') }}"
                                        role="button"><span class="">
                                            <b>Upload</b> <span class="badge badge-danger badge-pill"
                                                id="menu-value1-count"></span></span></a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_bmuser') }}" role="button"><span
                                            class=""> <b>Processed Tickets</b></span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('delete-list') }}"
                                        role="button"> <span class="">
                                            <b>Deleted Tickets</b></span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"> <span class=""><b>Activity</b> </span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"><span class="">
                                            <b>Request form</b></span> </a>
                                </li>
                                @endif
                                @if(Auth::user()->id == 58)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('mis') }}"
                                        role="button"><span > MIS</span> </a>
                                </li>
                                @endif 
                                <!-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('mis') }}"
                                        role="button"> <b>MIS</b></a>
                                </li> -->
                            @elseif($role == 3)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span > Dashboard</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('/home') }}"
                                        role="button"> <span >
                                            Tickets <span class="badge badge-danger badge-pill"
                                                id="menu-value1-count"></span> </span></a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_bmuser') }}" role="button"><span
                                            > Processed Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"> <span >Activity </span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"><span >
                                            Request form </span> </a>
                                </li>
                                @endif
                                {{-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboard" role="button">
                                        Approve Inbox <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu active" aria-labelledby="topnav-dashboard">
                                        @if ($pbm_role == 155)
                                        <a href="{{ url('purchasebmtickets') }}" class="dropdown-item active">BuissnessHead</a>
                                        @endif
                                        @if (Auth::user()->is_divisonhead == 1)
                                        <a href="{{ url('divisionheadtickets') }}" class="dropdown-item">Approval
                                            Request Form-Divison Head</a>
                                            @endif

                                    </div>
                                </li> --}}

                                {{--
                                @if ($pbm_role == 155)
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle arrow-none "
                                            href="{{ url('purchasebmtickets') }}" role="button"> Approval
                                            Request Form-purchase </a>
                                    </li>
                                @endif
                                @if (Auth::user()->is_divisonhead == 1)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('divisionheadtickets') }}" role="button"> Approval
                                        Request Form-Divison Head </a>
                                </li>
                            @endif --}}
                            @elseif($role == 4)
                                {{-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('/home') }}" role="button"><span >
                                            Pending Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_bauser') }}" role="button"> <span
                                            > Processing Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('ba_rejected') }}" role="button"> <span
                                            > Rejected Tickets</span> </a>
                                </li> --}}
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span >Dashboard </span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('/home') }}"
                                        role="button"> <span >
                                            Tickets <span class="badge badge-danger badge-pill"
                                                id="menu-value1-count"></span></span></a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_bauser') }}" role="button"> <span
                                            > Processing Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"><span > Activity</span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"> <span
                                            >Request form </span> </a>
                                </li>
                                @endif
                                {{-- @if (Auth::user()->is_divisonhead == 1)
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle arrow-none "
                                            href="{{ url('divisionheadtickets') }}" role="button"> Approval
                                            Request Form-Divison Head </a>
                                    </li>
                                @endif --}}
                            @elseif($role == 11)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('home') }}"
                                        role="button"> <span > Overall Tickets</span> </a>
                                </li>
                            @elseif($role == 42)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span > Dashboard</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('/home') }}"
                                        role="button"> <span >
                                            Tickets <span class="badge badge-danger badge-pill"
                                                id="menu-value1-count"></span></span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_fsuser') }}" role="button"> <span
                                            > Processed Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"> <span > Activity</span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"><span >
                                            Request form</span> </a>
                                </li>
                                @endif
                                @if(Auth::user()->id == 96)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('mis') }}"
                                        role="button"><span > MIS</span> </a>
                                </li>
                                @endif
                            @elseif($role == 43)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span > Dashboard</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('/home') }}"
                                        role="button"><span >
                                            Tickets <span class="badge badge-danger badge-pill"
                                                id="menu-value1-count"></span></span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_fmuser') }}" role="button"><span
                                            > Processed Tickets</span> </a>
                                </li>
                                <!-- <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle arrow-none " href="{{ url('/financemanager_pending_tickets') }}" role="button"> <span  > Pending Tickets</span> </a>
                            </li> -->
                                {{-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('/on_hold_tickets') }}" role="button"><span
                                            > On-Hold Tickets</span> </a>
                                </li> --}}
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"> <span > Activity</span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"> <span >
                                            Request form</span> </a>
                                </li>
                                @endif
                                
                            @elseif($role == 44)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"><span >Dashboard </span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('/home') }}"
                                        role="button"> <span >
                                            Tickets <span class="badge badge-danger badge-pill"
                                                id="menu-value1-count"></span></span></a>
                                </li>

                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_fcuser') }}" role="button"><span
                                            > Processed Tickets</span> </a>
                                </li>
                                {{-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('/on_hold_tickets') }}" role="button"><span
                                            > On-Hold Tickets</span> </a>
                                </li> --}}
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"><span >Activity </span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"> <span
                                            >Request form </span> </a>
                                </li>
                                @endif
                            @elseif($role == 5)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span > Dashboard</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('/home') }}"
                                        role="button"> <span >
                                            Tickets <span class="badge badge-danger badge-pill"
                                                id="menu-value1-count"></span></span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_bauser') }}" role="button"><span
                                            > Processed Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('qc_completed_ticket') }}" role="button"> <span
                                            > Completed Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"> <span >Activity </span> </a>
                                </li>
                                
                            @elseif($role == 45)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span >Dashboard </span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('/home') }}"
                                        role="button"> <span >
                                            Tickets <span class="badge badge-danger badge-pill"
                                                id="menu-value1-count"></span></span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('misqc_processing') }}" role="button"> <span >
                                            QC MIS </span> </a>
                                </li>

                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_bauser') }}" role="button"><span
                                            > Processed Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('qc_completed_ticket') }}" role="button"> <span
                                            > Completed Tickets</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('my_activity') }}"
                                        role="button"> <span >Activity </span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"><span
                                            >Request form </span> </a>
                                </li>
                                @endif
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('mis') }}"
                                        role="button"><span > MIS</span> </a>
                                </li>
                            @endif
                            @if ($role == 154)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span > Dashboard</span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"> <span >
                                            Request form</span> </a>
                                </li>
                                @endif
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('processing_tickets_bauser') }}" role="button"><span
                                            > Processed Tickets</span> </a>
                                </li>
                                {{-- <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('divisionheadtickets') }}" role="button"> Approval
                                        Request Form-Divison Head </a>
                                </li> --}}
                            @endif


                            {{--  --}}
                              @if (($pbm_role != null || Auth::user()->is_divisonhead == 1 || Auth::user()->is_supervisor == 1 || $role == 5)&& $role != 11)


                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none" href="#"
                                        id="topnav-dashboard" role="button"><span >Inbox

                                            <span class="badge badge-danger badge-pill"
                                                id="menu-inbox-total"></span></span>
                                        <div class="arrow-down" style="color:black"></div>
                                    </a>
                                    <div class="dropdown-menu active" aria-labelledby="topnav-dashboard">

                                        @if ($role == 5)
                                            <a href="{{ url('bhrequestortickets') }}"
                                                class="dropdown-item active"><span >REQ Approval as
                                                    Business-Head <span class="badge badge-danger badge-pill"
                                                        id="menu-inbox-bh-req"></span></span></a>
                                        @endif

                                        @if ($pbm_role == 155)
                                            <a href="{{ url('purchasebmtickets') }}"
                                                class="dropdown-item active"><span > Approval as PO-BM
                                                    <span class="badge badge-danger badge-pill"
                                                        id="menu-inbox-pbm"></span></span></a>
                                        @endif

                                        @if (Auth::user()->is_divisonhead == 1)
                                            <a href="{{ url('divisionheadtickets') }}" class="dropdown-item"><span
                                                    >Approval
                                                    as
                                                    Divison-Head <span class="badge badge-danger badge-pill"
                                                        id="menu-inbox-dh"></span></span></a>
                                        @endif
                                        @if (Auth::user()->is_supervisor == 1)
                                            <a href="{{ url('approval_requestor_tickets') }}"
                                                class="dropdown-item"><span > Approval
                                                    My-Team <span class="badge badge-danger badge-pill"
                                                        id="menu-inbox-supervisor"></span></span></a>
                                        @endif

                                        <div class="dropdown d-inline-block" id="menu-inbox-roles-container">
                                        </div>

                                    </div>
                                </li>
                            @endif

                            @if (($pbm_role != null || Auth::user()->is_divisonhead == 1 || Auth::user()->is_supervisor == 1 || $role == 5)&& $role != 11)

                            <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none" href="{{ url('overall_ticket') }}"
                                        id="topnav-dashboard" role="button"><span >Over all Ticket
                                            <span class="badge badge-danger badge-pill"
                                                id=""></span></span>
                                     </a>
                            </li>
                            @endif

                            {{--  --}}








                            {{-- @if (Auth::user()->is_supervisor == 1)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('approval_requestor_tickets') }}" role="button">
                                        Request Inbox </a>
                                </li>
                            @endif --}}

                            @if ($role == 155)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span > Dashboard</span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"><span >
                                            Request form </span> </a>
                                </li>
                                @endif
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('purchasebmtickets') }}" role="button"> <span
                                            >Approval
                                            Request Form-purchase </span> </a>
                                </li>
                            @endif
                            @if ($role == 156)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"><span > Dashboard</span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"> <span >
                                            Request form</span> </a>
                                </li>
                                @endif
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('businessfinancetickets') }}" role="button"><span
                                            >Approval
                                            Request Form-Business-finance </span> </a>
                                </li>
                            @endif
                            @if ($role == 157)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span > Dashboard</span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"> <span
                                            >Request form </span> </a>
                                </li>
                                @endif
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('poqctickets') }}"
                                        role="button"> <span > Inbox</span><span
                                            class="badge badge-danger badge-pill"
                                            id="menu-req-invoice-count"></span></span>
                                    </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('poqcmis_processing') }}" role="button"><span
                                            >POQC-MIS </span>
                                    </a>
                                </li>
                            @endif
                            @if ($role == 158)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('dashboard') }}"
                                        role="button"> <span > Dashboard</span> </a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none " href="{{ url('utrtickets') }}"
                                        role="button"><span > UTR-Tickets</span> </a>
                                </li>
                                @if(Auth::user()->supervisor != '' && Auth::user()->supervisor != 0)
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('requestor_tickets') }}" role="button"> <span
                                            >Request form </span></a>
                                </li>
                                @endif
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle arrow-none "
                                        href="{{ url('utrcompeletedtickets') }}" role="button"> <span
                                            > UTR
                                            Completed</span> </a>
                                </li>
                            @endif

                        </ul>
                    </div>
                </nav>
            </div>
        </div>

        <div class="d-flex">
            <div class="dropdown d-inline-block d-lg-none ml-2">
                <button type="button" class="btn header-item noti-icon waves-effect"
                    id="page-header-search-dropdown" data-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <i class="mdi mdi-magnify"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                    aria-labelledby="page-header-search-dropdown">
                    <form class="p-3">
                        <div class="form-group m-0">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search ..."
                                    aria-label="Recipient's username">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit"><i
                                            class="mdi mdi-magnify"></i></button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="dropdown d-none d-lg-inline-block ml-1">
                <button type="button" class="btn header-item noti-icon waves-effect" data-toggle="fullscreen">
                    <i class="mdi mdi-fullscreen" style="color:black"></i>
                </button>
            </div>
            <!-- <div class="dropdown d-inline-block">
                <?php
                $role_set = Auth::user()->role_set;
                // $role = Auth::user()->role;
                $role = Session::get('role');
                $role_name = DB::table('masters')
                    ->where('id', $role)
                    ->first();
                ?>
                @if (strpos($role_set, ',') !== false)
                    <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="d-none d-xl-inline-block ml-1 h6 ">{{ ucfirst($role_name->master_value) }}
                        </span>
                        <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                    </button>
                @endif
                <?php
                    if( strpos($role_set, ',') !== false ) {
                        $role_array = explode(',',$role_set);
                    $role_key = array_search($role, $role_array, true);
                    if ($role_key !== false) {
                        unset($role_array[$role_key]);
                    }
                ?>
                <div class="dropdown-menu dropdown-menu-right">
                    <?php
                    foreach($role_array as $key=>$role_val){
                    $role_name = DB::table('masters')->where('id',$role_val)->first();
                ?>
                    <a class="dropdown-item" href="{{ url('session_restore/' . $role_val . '') }}"><i
                            class="bx bx-user font-size-16 align-middle mr-1"></i>
                        {{ ucfirst($role_name->master_value) }} </a>
                    <div class="dropdown-divider"></div>
                    <?php } ?>
                </div>
                <?php }  ?>
            </div> -->
            <div class="dropdown d-inline-block" id="notificationdiv">
                <!-- <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-notifications-dropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="mdi mdi-bell-outline"></i>
                    <span class="badge badge-danger badge-pill" id="notificationcount"></span>
                </button> -->
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                    aria-labelledby="page-header-notifications-dropdown">
                    <div class="p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h6 class="m-0"> Notifications </h6>
                            </div>
                            <div class="col-auto">
                                <a href="#!" class="small"> View All</a>
                            </div>
                        </div>
                    </div>
                    <div data-simplebar style="max-height: 230px;">
                        <a href="" class="text-reset notification-item">
                            <div class="media">
                                <div class="avatar-xs mr-3">
                                    <span class="avatar-title bg-primary rounded-circle font-size-16">
                                        <i class="bx bx-message-alt-dots"></i>
                                    </span>
                                </div>
                                <div class="media-body">
                                    <h6 class="mt-0 mb-1" id="notificationticket"></h6>
                                    <p class="mb-0" id="notificationtime"><i class="mdi mdi-clock-outline"></i>
                                    </p>
                                    <div class="font-size-12 text-muted"> Assigned by
                                        <soan class="mb-1" id="notificationassigned"> </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="p-2 border-top">
                        <a class="btn btn-sm btn-link font-size-14 btn-block text-center" href="javascript:void(0)">
                            <i class="mdi mdi-arrow-right-circle mr-1"></i> View More..
                        </a>
                    </div>
                </div>
            </div>
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{-- <img class="rounded-circle header-profile-user" src="{{asset('images/users/avatar-2.jpg')}}" alt="Header Avatar"> --}}

                    <img class="rounded-circle header-profile-user"
                        src="{{ asset(Auth::user()->profile_pic != null ? Auth::user()->profile_pic : 'images/users/avatar.png') }}"
                        alt="Header Avatar">


                    <span class="d-none d-xl-inline-block ml-1 h6 ">{{ ucfirst(Session::get('user_name')) }}</span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="{{ url('view_profile') }}"><i
                            class="bx bx-user font-size-16 align-middle mr-1"></i> View Profile</a>
                    <a class="dropdown-item" href="{{ url('password/reset') }}"><i
                            class="bx bx-user font-size-16 align-middle mr-1"></i> Change Password</a>

                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item text-danger" href="{{ url('logout') }}"><i
                            class="bx bx-power-off font-size-16 align-middle mr-1 text-danger"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>
</header>
<div id="startmodal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered justify-content-center " role="document">
        <div class="modal-content  border-0 mx-3">
            <div class="modal-body  p-0">
                <div class="card border-0">
                    <div class="card-header pb-0  bg-white">
                        <div class="row">
                            <div class="col-10">
                                <h6 class="font-weight-bold mt-2 text-center"
                                    style="color:blueviolet;padding-left:50px">&nbsp&nbsp&nbsp&nbspWelcome To Paysoft
                                    Portal </h6>
                            </div>
                            <div class="col-2 my-auto"> <span class="text-right"><button type="button"
                                        class="close" data-dismiss="modal" aria-label="Close"> <span
                                            aria-hidden="true">&times;</span> </button></span></div>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-muted text-left"> It's a collabrative tool,Invoice Documents have been
                            Review,Assign,Reject and Appove through paysoft</p>
                        <img src="https://spikesnv.files.wordpress.com/2011/07/image.png" class="img-fluid" />
                        <div class="row justify-content-center mt-4">
                            <div class="col-6"><button type="button"
                                    class="btn btn-outline-success btn-block font-weight-bold text-dark"
                                    data-dismiss="modal"
                                    style="
    border-color: blueviolet;border-radius:50px;border-width:thin;">Got
                                    it</button></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var waitForJQuery = setInterval(function() {
        if (typeof $ !== 'undefined') {
            clearInterval(waitForJQuery);
            $.ajax({
                url: '{{ url("get_menu_counts") }}',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.value1 > 0) { $('#menu-value1-count').text(data.value1); }
                    if (data.req_invoice_count > 0) { $('#menu-req-invoice-count').text(data.req_invoice_count); }
                    var inboxTotal = data.req_invoice_count + data.sumtotalinbox;
                    if (inboxTotal > 0) { $('#menu-inbox-total').text(inboxTotal); }
                    if (data.inbox_sub && data.inbox_sub.bh_req > 0) { $('#menu-inbox-bh-req').text(data.inbox_sub.bh_req); }
                    if (data.inbox_sub && data.inbox_sub.pbm > 0) { $('#menu-inbox-pbm').text(data.inbox_sub.pbm); }
                    if (data.inbox_sub && data.inbox_sub.dh > 0) { $('#menu-inbox-dh').text(data.inbox_sub.dh); }
                    if (data.inbox_sub && data.inbox_sub.supervisor > 0) { $('#menu-inbox-supervisor').text(data.inbox_sub.supervisor); }
                    var container = $('#menu-inbox-roles-container').empty();
                    if (data.inboxDetails && data.inboxDetails.length > 0) {
                        $.each(data.inboxDetails, function(i, item) {
                            var badge = item.count > 0 ? '<span class="badge badge-danger badge-pill">' + item.count + '</span>' : '';
                            container.append('<a href="{{ url("session_restore") }}/' + item.role_val + '" class="dropdown-item"><span>Approval as ' + item.role_name + badge + '</span></a>');
                        });
                    }
                }
            });
        }
    }, 50);
});
</script>
