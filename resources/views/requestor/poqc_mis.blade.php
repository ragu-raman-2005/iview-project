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
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
    <center>
        @include('layouts.dashboard_poqcchannel')
    </center>
    <div class="row">
        <!-- Requestor Modal -->
        <div class="modal fade" id="AssigninvoiceModal_qualitychecker" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number_qc" data-toggle="tooltip" data-placement="right" title=""></span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <h4 class="card-title float-right"></h4>
                        <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                        <form class="needs-validation" novalidate="" id="qualitychecker_form">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="ticket_id_fm" id="ticket_id_fm" value="">
                            <table class="table-sm table-bordered table-striped w-100">
                                <tr>
                                    <td class="card-title">Scanner</td>
                                    <td class="card-title text-center" id="scanner_id">Arun</td>
                                </tr>
                                <tr>
                                    <td class="card-title ">Business Maker</td>
                                    <td class="card-title text-center" id="business_Maker_id">Ajay</td>
                                </tr>
                                <tr>
                                    <td class="card-title ">Ticket Number</td>
                                    <td class="card-title text-center" id="ticket_id_qc">#SK1235</td>
                                </tr>
                                <tr>
                                    <td class="card-title">Invoice Number</td>
                                    <td class="card-title text-center" id="invoice_number_qc">9001235</td>
                                </tr>
                                <tr>
                                    <td class="card-title ">Remarks</td>
                                    <td class="card-title text-center" id="remarks_qc">assigned</td>
                                </tr>
                                <tr>
                                    <td class="card-title ">SAP PO</td>
                                    <td class="card-title text-center" id="sap_po_qc">4447912873</td>
                                </tr>
                                <tr>
                                    <td class="card-title">SAP GRN</td>
                                    <td class="card-title text-center" id="sap_grn">987912873</td>
                                </tr>
                                <tr>
                                    <td class="card-title">Vendor GST</td>
                                    <td class="card-title text-center" id="vendorgst_qc"></td>
                                </tr>
                                <tr>
                                    <td class="card-title">Vendor Code</td>
                                    <td class="card-title text-center" id="vendor_code_qc">VEC0073</td>
                                </tr>
                                <tr>
                                    <td class="card-title ">Vendor Name</td>
                                    <td class="card-title text-center" id="vendor_name_qc">AIRTEL</td>
                                </tr>
                                <tr>
                                    <td class="card-title ">SAP IR</td>
                                    <td class="card-title text-center" id="sap_ir_qc">987912873</td>
                                </tr>
                                <tr>
                                    <td class="card-title">Invoice Amount</td>
                                    <td class="card-title text-center" id="invoice_amount_qc">6000000</td>
                                </tr>
                                <tr>
                                    <td class="card-title">Invoice Date</td>
                                    <td class="card-title text-center" id="invoice_date_qc"></td>
                                </tr>
                                <?php $user_datas = App\Models\User::whereIn('role', [44])
                                    ->get()
                                    ->toArray();
                                ?>
                            </table>
                            <br>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Checklists-Modal -->
        <div class="modal fade" id="ChecklistModal_financemanager" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Ticket Check List -<span
                                class="badge badge-soft-info font-size-12" id="checklist_ticket_number"></span></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form class="needs-validation" novalidate="" id="financesorter_checklist_form">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="checkbox_ticket_id" id="checkbox_ticket_id" value="">

                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body">

                                            <div class="row">
                                                <?php $master_datas = App\Models\Master::where('master_for', 4)
                                                    ->get()
                                                    ->toArray(); ?>
                                                <div>
                                                    @foreach ($master_datas as $key => $master_data)
                                                        <div class="form-check form-check-inline">
                                                            <h6>{{ $key + 1 }}.</h6>
                                                        </div>
                                                        <!-- <div class="form-check form-check-inline">
                                                                                    <h6 id="business_checbox_name">{{ $master_data['master_value'] }}</h6>
                                                                                </div> -->
                                                        <div class="form-check form-check-inline">
                                                            <input id="bm_checbox_name" name="bm_checbox_name[]" hidden
                                                                value="{{ $master_data['id'] }}">{{ $master_data['master_value'] }}</input>
                                                        </div>

                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox1"
                                                                value="{{ $master_data['checkbox_value1'] }}">
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value1'] }}
                                                            </label>
                                                        </div>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox2"
                                                                value=" {{ $master_data['checkbox_value2'] }}">
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value2'] }}
                                                            </label>
                                                        </div>

                                                        <br>
                                                    @endforeach
                                                </div>


                                            </div>
                                        </div>
                                    </div>
                                </div>


                            </div>
                            <button class="btn btn-success" type="submit">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <!-- Feedbacks-Modal -->
        <div class="modal fade" id="feedback_comments" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Feedbacks</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">Feedback</th>
                                                <th class="text-center" scope="col">created_by</th>
                                                <th class="text-center" scope="col">created_at</th>
                                            </tr>
                                        </thead>
                                        <tbody class="other_tbody" id="feedbacktbody">
                                        </tbody>
                                    </table>

                    </div>
                </div>

            </div>
        </div>


         <!-- view-Activity -->
         <div id="myActivityModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Activity-<span
                                class="badge badge-soft-info font-size-12"
                                id="myactivityticket_numbers"></h5>
                        <button type="button" class="close"
                            data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <div class="col-12">
                            <div class="container">
                                <div id="timeline-1" class="">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-10 col-sm-offset-1">
                                            <div class="timeline-container">
                                                <div class="timeline-label">
                                                    <span
                                                        class="label label-primary arrowed-in-right label-lg">
                                                        <b>Ticket Flow</b>
                                                    </span>
                                                </div>

                                                <div class="timeline-items">


                                                    <div id="tracktimeline"></div>



                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Iframe Document-Modal -->
        <div id="myModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Attachment <span class="badge badge-soft-info font-size-12"
                                id="bmprocessingticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <iframe src='' width='100%' style="height: 550px;" frameborder='0'> </iframe>
                    </div>

                </div>
            </div>
        </div>

        <!-- Other Document-Modal -->
        <div class="modal fade" id="view_other_documents" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Other Documents</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="card">
                            <div class="card-body" style="background-color: #f3f3f3;">
                                <h4 class="card-title mb-4"></h4>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">ID</th>
                                                <th class="text-center" scope="col">Document For</th>
                                                <th class="text-center" scope="col">Document Name</th>
                                                <th class="text-center" scope="col">View</th>
                                            </tr>
                                        </thead>
                                        <tbody class="other_tbody">
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4">POQC MIS</h4>
                    <div id="reportrange"
                        style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%;"
                        class="col-md-3 mb-4">
                        <i class="fa fa-calendar"></i>&nbsp;
                        <span></span> <i class="fa fa-caret-down"></i>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped  nowrap text-center"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="poqcmis_table">
                            <thead class="bg-primary text-white ">
                                <tr>
                                    <th class="text-center" scope="col">Current Date</th>
                                    <th class="text-center" scope="col">Ticket No</th>
                                    <th class="text-center" scope="col">vendor Name</th>
                                    <th class="text-center" scope="col">PO Numner</th>
                                    <th class="text-center" scope="col">Bill Amount</th>
                                    <th class="text-center" scope="col">Asssigned To</th>
                                    <th class="text-center" scope="col">Status</th>
                                    <th class="text-center" scope="col">Observation</th>
                                    <th class="text-center" scope="col">QC_checked om</th>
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
    <script type="text/javascript" src="{{ URL::asset('js/custom/poqc_mis.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/moment.min.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/daterangepicker.min.js') }}"></script>
@endsection
