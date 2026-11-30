@extends('layouts.master-without-nav')
@section('title') Re-Password @endsection
@section('body')
<body style="background-color: #9e9e9e45;">
{{-- <body style="background-color: #FFFFFF;background-image: linear-gradient(180deg, #FFFFFF 0%, #6284FF 50%, #ff00d0 100%);"> --}}
    @endsection
    @section('content')
    <div class="home-btn d-none d-sm-block">
        <a href="{{ url('/login') }}" class="text-dark"><i class="fas fa-home h2"></i></a>
    </div>
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card overflow-hidden" style="border-radius:50px;margin-top:30px">
                        <div class="bg-login text-center">
                            <div class="bg-login-overlay"></div>
                            <div class="position-relative">
                                <h5 class="text-white font-size-20"></h5>
                                <p class="text-white-50 mb-0"></p>
                                <a href="/home" class="logo logo-admin mt-4">
                                    <!-- <img src="/images/logo-sm-dark.png" alt="" height="30"> -->
                                    <img src="{{asset('images/iviewlogo.png')}}" alt="" height="55">
                                </a>
                            </div>
                        </div>
                        <center class="pt-sm-5">
                            <h5 style="color:black !important;" class="text-white font-size-20">Reset Password !</h5>
                            <p style="color:black !important;" class="text-white-50 mb-0">Re-Password with <b>HEPL-Paysoft<b></p>
                        </center>
                        <div class="card-body pt-4">
                            <div class="p-2">
                                @if (session('status'))
                                    <div class="alert alert-success" role="alert">
                                        {{ session('status') }}
                                    </div>
                                @endif
                                <form method="POST" class="form-horizontal" action="{{ route('password.email') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label for="useremail">Email</label>
                                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group row mb-0">
                                        <div class="col-12 text-right">
                                            <button class="btn btn-primary w-md waves-effect waves-light" style="border-radius:30px"type="submit">Reset</button>
                                        </div>
                                    </div>

                                </form>
                                 <div class="mt-5 text-center">
                        <p>Remember It ? <a href="{{ url('/') }}" class="font-weight-medium text-primary"> Sign In here</a> </p>
                    </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    @endsection
