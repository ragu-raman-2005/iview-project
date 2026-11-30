@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>

    <div class="row">

        <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
        <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
        <div class="col-lg-12">
            <?php $values = parse_url($url);

            $host = explode('.',$values['host']);

            echo $host[1];?>
            <div class="card">

                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4">QC MIS</h4>

                    <div class="table-responsive">
                        <button id="buttonshare" style="display:none">share</button>

                        <table class="table table-bordered dt-responsive nowrap text-center"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                            id="quality_checkermis_table">
                            <thead class="bg-primary text-white ">
                                <tr>
                                    <th class="text-center" scope="col">Sap Posting Date</th>
                                    <th class="text-center" scope="col">Ticket no.</th>
                                    <th class="text-center" scope="col">Posted By</th>

                                    <th class="text-center" scope="col">Invoice No</th>
                                    <th class="text-center" scope="col">vendor Name</th>
                                    <th class="text-center" scope="col">Invoice Value</th>

                                    <th class="text-center" scope="col">TDS Applicable</th>
                                    <th class="text-center" scope="col">Invoice Type</th>
                                    <th class="text-center" scope="col">Process Status</th>

                                    <th class="text-center" scope="col">QC Received Date</th>

                                    <th class="text-center" scope="col">Status</th>
                                    <th class="text-center" scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>


    </div>



@endsection

@section('script')
    {{-- <script type="text/javascript" src="{{ URL::asset('js/custom/qc_mis.js') }}"></script> --}}
    <script type="text/javascript" src="{{ URL::asset('js/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/daterangepicker.min.js') }}"></script>
@endsection
