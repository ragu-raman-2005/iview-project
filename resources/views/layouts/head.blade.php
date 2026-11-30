        @yield('css')
        <!-- App css -->
        <link href="{{ asset('/css/bootstrap-dark.min.css') }}" id="bootstrap-dark" rel="stylesheet" type="text/css" />
        <link href="{{ asset('/css/bootstrap.min.css') }}" id="bootstrap-light" rel="stylesheet" type="text/css" />
        <link href="{{ asset('/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('/css/app-rtl.min.css') }}" id="app-rtl" rel="stylesheet" type="text/css" />
        <link href="{{ asset('/css/app-dark.min.css') }}" id="app-dark" rel="stylesheet" type="text/css" />
        <link href="{{ asset('/css/app.min.css') }}" id="app-light" rel="stylesheet" type="text/css" />
        {{-- <link href="{{asset('/css/dropzone.css')}}" id="app-light" rel="stylesheet" type="text/css" /> --}}
        {{-- <link rel="stylesheet" href="{{ asset('external_assets/jquery-confirm.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('external_assets/uploadfile.css') }}" />
        <link rel="stylesheet" href="{{ asset('external_assets/alert/css/alertify.css') }}" />
        <link rel="stylesheet" href="{{ asset('external_assets/alert/css/alertify.min.css') }}" />
        <link rel="stylesheet" href="{{ asset('external_assets/alert/css/alertify.rtl.css') }}" />
        <link rel="stylesheet" href="{{ asset('external_assets/alert/css/alertify.rtl.min.css') }}" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> --}}
        <style>
            @media (min-width: 100px){
                .topnav .dropdown:hover > .dropdown-menu {
    display: block !important;
}

            }

            .ajax-file-upload {
                font-family: Arial, Helvetica, sans-serif;
                font-size: 16px;
                font-weight: bold;
                padding: 15px 20px;
                cursor: pointer;
                line-height: 20px;
                height: 25px;
                margin: 0 10px 10px 0;
                display: inline-block;
                background: #fff;
                border: 1px solid #e8e8e8;
                color: #888;
                text-decoration: none;
                border-radius: 3px;
                -webkit-border-radius: 3px;
                -moz-border-radius: 3px;
                -moz-box-shadow: 0 2px 0 0 #e8e8e8;
                -webkit-box-shadow: 0 2px 0 0 #e8e8e8;
                box-shadow: 0 2px 0 0 #e8e8e8;
                padding: 6px 10px 4px 10px;
                color: #fff;
                background: #773cd5;
                border: none;
                -moz-box-shadow: 0 2px 0 0 #13648d;
                -webkit-box-shadow: 0 2px 0 0 #13648d;
                box-shadow: 0 2px 0 0 #13648d;
                vertical-align: middle;
                border-radius: 50px;
            }
        </style>
