<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title> @yield('title') | i-VIEW</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Iview-Hepl This software operates on an expenses and requestor-based workflow system." name="description" />
    <meta content="Iview-Hepl" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    {{-- <link rel="shortcut icon" href="{{asset('images/favicon.ico')}}"> --}}
    {{-- <link rel="shortcut icon" href="{{asset('images/hsoftfavicon.ico')}}"> --}}
    <link rel="shortcut icon" href="{{ asset('images/fix.svg') }}">
    
    @include('layouts.head')
</head>
@section('body')
@show
<body data-layout="detached" data-topbar="colored">

    <div id="preloader">
        <div id="status">
            <div class="spinner-chase">
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
                <div class="chase-dot"></div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div id="layout-wrapper">
            @include('layouts.topbar')
            @include('layouts.sidebar')
            <div class="main-content">
                <div class="page-content">
                    @yield('content')
                </div>
                @include('layouts.footer')
            </div>
        </div>
    </div>
    @include('layouts.right-sidebar')
    <script>
        window.AWS_AVAILABLE = {{ (int) env('AWS_AVAILABLE', 0) }};
        window.assetPath = '{{ asset('') }}';
        window.fileUrlEndpoint = '{{ url('file-url') }}';
        window.resolveFileUrl = function(path) {
            if (!path) return Promise.resolve('');
            if (!window.AWS_AVAILABLE) {
                return Promise.resolve(window.assetPath + path);
            }
            return $.get(window.fileUrlEndpoint, { path: path }).then(function(res) {
                return res.url;
            });
        };
    </script>
    @include('layouts.footer-script')

</body>
</html>
