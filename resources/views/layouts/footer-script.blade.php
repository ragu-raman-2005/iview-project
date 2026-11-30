        {{-- <!-- JAVASCRIPT -->
        <script src="http://code.jquery.com/jquery-1.12.4.min.js"></script>

        <script src="{{ asset('js/easyNotify.js') }}"></script>
        <script src="{{ asset('js/dropzone.min.js') }}"></script>
        <script src="{{ asset('libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ asset('libs/bootstrap/bootstrap.min.js') }}"></script>
        <script src="{{ asset('libs/metismenu/metismenu.min.js') }}"></script>
        <script src="{{ asset('libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ asset('libs/node-waves/node-waves.min.js') }}"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
        <script src="{{ asset('external_assets/jquery-confirm.min.js') }}"></script>
        <script src="{{ asset('external_assets/jquery.uploadfile.min.js') }}"></script>
        <script src="{{ asset('external_assets/alert/alertify.js') }}"></script>
        <script src="{{ asset('external_assets/alert/alertify.min.js') }}"></script>
        <link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.12/css/jquery.dataTables.min.css" />
        <script src="//cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>
        @yield('script')
        <script src="{{ asset('js/app.min.js') }}"></script>
        <script src="{{ asset('js/confetti.min.js') }}"></script>
        <script src="{{ asset('libs/ckeditor/ckeditor.js') }}"></script>
        <link rel="stylesheet" href="{{ asset('libs/ckeditor/toolbarconfigurator/lib/codemirror/neo.css') }}">
        <script src="{{ asset('js/main.js') }}"></script>



        @yield('script-bottom') --}}



        <!-- JAVASCRIPT -->
        <script src="{{ URL::asset('libs/jquery/jquery.min.js') }}"></script>
        <script src="{{ URL::asset('libs/bootstrap/bootstrap.min.js') }}"></script>
        <script src="{{ URL::asset('libs/metismenu/metismenu.min.js') }}"></script>
        <script src="{{ URL::asset('libs/simplebar/simplebar.min.js') }}"></script>
        <script src="{{ URL::asset('libs/node-waves/node-waves.min.js') }}"></script>
        <script src="{{ asset('js/confetti.min.js') }}"></script>




        <!-- apexcharts -->
        <script src="{{ URL::asset('/libs/apexcharts/apexcharts.min.js') }}"></script>

        <!-- jquery.vectormap map -->
        <script src="{{ URL::asset('/libs/jquery-vectormap/jquery-vectormap.min.js') }}"></script>


        <!-- Required datatable js -->
        <script src="{{ URL::asset('/libs/datatables/datatables.min.js') }}"></script>
        <script src="{{ URL::asset('/libs/jszip/jszip.min.js') }}"></script>
        <script src="{{ URL::asset('/libs/pdfmake/pdfmake.min.js') }}"></script>

        <!-- Datatable init js -->
        <script src="{{ URL::asset('/js/pages/datatables.init.js') }}"></script>

        <!-- Sweet Alerts js -->
        {{-- <script src="{{ URL::asset('/libs/sweetalert2/sweetalert2.min.js') }}"></script> --}}
        <script src="{{ URL::asset('external_assets/sweetalert2@11.js') }}"></script>


        <!-- Sweet alert init js-->
        <script src="{{ URL::asset('/js/pages/sweet-alerts.init.js') }}"></script>



        <script src="{{ asset('external_assets/jquery.uploadfile.min.js') }}"></script>
        <script src="{{ asset('external_assets/jquery.session.min.js') }}"></script>
        <script src="{{ asset('external_assets/jquery.validate.min.js') }}"></script>

        <script src="{{ asset('js/main.js') }}"></script>

        <script src="{{ asset('libs/ckeditor/ckeditor.js') }}"></script>




        @yield('script')

        <!-- App js -->
        <script src="{{ URL::asset('js/app.min.js') }}"></script>

        {{-- <script>
            var allowPaste = function(e){
  e.stopImmediatePropagation();
  return true;
};
document.addEventListener('paste', allowPaste, true);
document.addEventListener('contextmenu', event => event.preventDefault());


            document.onkeydown = function(e) {
                    if (e.ctrlKey &&
                        (
                         e.keyCode === 85 ||
                         e.keyCode === 117)) {
                        return false;
                    } else {
                        return true;
                    }
            };
            $(document).keypress("u",function(e) {
              if(e.ctrlKey)
              {
            return false;
            }
            else
            {
            return true;
            }
            });
            </script> --}}

        @yield('script-bottom')
