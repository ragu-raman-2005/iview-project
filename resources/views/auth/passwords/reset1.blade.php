@extends('layouts.master-without-nav')
@section('title') Password Reset @endsection
@section('body')
{{-- <body style="background-color: #FFFFFF; --}}
    background-image: linear-gradient(180deg, #FFFFFF 0%, #6284FF 50%, #ff00d0 100%);
    ">
    <body style="background-color: #FFFFFF;
    background-image: linear-gradient(180deg, #FFFFFF 0%, #6284FF 50%, #ff00d0 100%);
    ">
@endsection
@section('content')
<div class="home-btn d-none d-sm-block">
</div>
<div class="account-pages my-5 pt-sm-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card overflow-hidden">
                    <div class="bg-login text-center">
                        <div class="bg-login-overlay"></div>
                        <div class="position-relative">
                            <h5 class="text-white font-size-20"></h5>
                            <p class="text-white-50 mb-0"></p>
                            <a href="index" class="logo logo-admin mt-4">
                                <img src="{{ url('images/iviewlogo.png') }}" alt="" height="30">
                            </a>
                        </div>
                    </div>
                    <center class="pt-sm-5">
                        <h5 style="color:black !important;" class="text-white font-size-20">Security !</h5>
                        <p style="color:black !important;" class="text-white-50 mb-0">Reset Your Password.</p>
                    </center>
                    <div class="card-body pt-1">
                        <div class="p-2">
                        <!-- {{-- <form method="POST" action="{{ route('password.update') }}"> --}} -->
                            <form action="{{url('changepassword')}}" method="post">

                            @csrf
                            <input type="hidden" name="token" value="{{ $token }}">
                            <div class="form-group">
                                <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label for="userpassword">{{ __('Confirm Password') }}</label>
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                            </div>
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary btn-block waves-effect waves-light">
                                        {{ __('Reset Password') }}
                                    </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

