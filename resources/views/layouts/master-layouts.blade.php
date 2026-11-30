<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title> @yield('title') | i-VIEW</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="Iview-Hepl This software operates on an expenses and requestor-based workflow system." name="description" />
    <meta content="Iview-Hepl" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <script>
        window.assetPath = "{{ asset('') }}";
    </script>
    {{-- <link rel="shortcut icon" href="{{asset('images/favicon.ico')}}"> --}}
    {{-- <link rel="shortcut icon" href="{{asset('images/hsoft.png')}}"> --}}
    <link rel="shortcut icon" href="{{ asset('images/fix.svg') }}">
    <link href="{{ URL::asset('/libs/datatables/datatables.min.css') }}" rel="stylesheet" type="text/css" />

    {{-- <link href="{{ URL::asset('/libs/sweetalert2/sweetalert2.min.css')}}" rel="stylesheet" type="text/css" /> --}}
    <link href="{{ asset('/css/custom/sweetalert2.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('libs/ckeditor/toolbarconfigurator/lib/codemirror/neo.css') }}">

    <style>
        #overlay {
            position: fixed;
            display: none;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0,0,0,0.5);
            z-index: 2;
            cursor: pointer;
          }

          #text{
            position: absolute;
            top: 50%;
            left: 50%;
            font-size: 50px;
            color: white;
            transform: translate(-50%,-50%);
            -ms-transform: translate(-50%,-50%);
          }
      </style>
    <style>
        .nav-bk {

            background: #40E0D0;

            background: -webkit-linear-gradient(to right, #40E0D0, #FF0080, #FF8C00);

            background: linear-gradient(to right, #40E0D0, #FF0080, #FF8C00);

        }

        #fixed-form-container {
            position: fixed;
            bottom: 0px;
            left: 3%;
            width: 94%;
            text-align: center;
            margin: 0;

        }

        #fixed-form-container .button:before {
            content: "+ ";
        }

        #fixed-form-container .expanded:before {
            content: "-";
        }

        #fixed-form-container .button {
            font-size: 1.1em;
            cursor: pointer;
            margin-left: auto;
            margin-right: auto;
            /* border: 2px solid #e25454; */
            border: blueviolet;

            -moz-border-radius: 5px;
            -webkit-border-radius: 5px;
            border-radius: 5px 5px 0px 0px;
            padding: 5px 20px 5px 20px;
            /* background-color: #e25454; */
            background-color: blueviolet;

            color: #fff;
            display: inline-block;
            text-align: center;
            text-decoration: none;
            -webkit-box-shadow: 4px 0px 5px 0px rgba(0, 0, 0, 0.3);
            -moz-box-shadow: 4px 0px 5px 0px rgba(0, 0, 0, 0.3);
            box-shadow: 4px 0px 5px 0px rgba(0, 0, 0, 0.3);
        }

        #fixed-form-container .body {
            background-color: #fff;
            border-radius: 5px;
            /* border: 2px solid #e25454; */
            border: blueviolet;

            margin-bottom: 16px;
            padding: 10px;
            -webkit-box-shadow: 4px 4px 5px 0px rgba(0, 0, 0, 0.3);
            -moz-box-shadow: 4px 4px 5px 0px rgba(0, 0, 0, 0.3);
            box-shadow: 4px 4px 5px 0px rgba(0, 0, 0, 0.3);
        }

        @media only screen and (min-width:768px) {
            #fixed-form-container .button {
                margin: 0;

            }

            #fixed-form-container {
                left: 20px;
                width: 390px;
                text-align: left;

            }

            #fixed-form-container .body {
                padding: 30px;
                border-radius: 0px 5px 5px 5px;
            }
        }
    </style>
    @include('layouts.head')

</head>
@yield('body')
@show

<body data-layout="horizontal" data-topbar="dark">
    {{-- <div id="overlay" onclick="off()">
        <div id="text"><img src="https://i.pinimg.com/originals/36/cb/f5/36cbf5433bf2102de6c4d0b2739af89f.gif" alt="Lamp" width="400" height="400">


        </div>
      </div> --}}

      {{-- <div style="padding:20px">
        <h2>Overlay with Text</h2>
        <button >Turn on overlay effect</button>
      </div> --}}


<!-- <body data-layout="horizontal" class="nav-bk"> -->

<div class="container-fluid">

    <div id="layout-wrapper">
        @include('layouts.hor-menu')
        <div class="main-content">
            <div class="page-content">
                @yield('content')
            </div>
            @include('layouts.footer')
        </div>
    </div>
</div>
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

{{-- <script>
    function on() {
      document.getElementById("overlay").style.display = "block";
    }

    function off() {
      document.getElementById("overlay").style.display = "none";
    }

    on();
    </script> --}}
</body>

</html>
