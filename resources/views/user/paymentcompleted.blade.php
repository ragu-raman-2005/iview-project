@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <br>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>

    <div class="row">
        <!-- Invoice-Modal -->
        <div class="modal fade" id="AssigninvoiceModal_financechecker" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-soft-warning">
                        <h5 class="modal-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number_fc" data-toggle="tooltip" data-placement="right" title=""></span>
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <h4 class="card-title float-right"></h4>
                        <div class="col-md-12 form-group" id="podatediv" style="display:none">
                            <label class="form-label" for="validationCustom01">PO Date</label>
                            <input type="date" class="form-control" id="po_date" name="po_date" placeholder="po date"
                                value="" required="" readonly>
                        </div>
                        <div class="col-md-12 form-group" id="ponodiv" style="display:none">
                            <label class="form-label" for="validationCustom01">PO Number</label>
                            <input type="text" class="form-control" id="po_number" name="po_number"
                                placeholder="po number" value="" required="" readonly>
                        </div>
                        <div class="col-md-12 form-group" id="vendorcodediv" style="display:none">
                            <label class="form-label" for="validationCustom01">Vendor Code</label>
                            <input type="text" class="form-control" id="vendor_code" name="vendor_code"
                                placeholder="vendor_code" value="" required="" readonly>
                        </div>
                        <div class="col-md-12 form-group" id="vendornamediv" style="display:none">
                            <label class="form-label" for="validationCustom01">Vendor Name</label>
                            <input type="text" class="form-control" id="vendor_name" name="vendor_name"
                                placeholder="vendor_name" value="" required="" readonly>
                        </div>
                        <div class="col-md-12 form-group" id="quotationdiv" style="display:none">
                            <table class="table table-bordered dt-responsive nowrap"
                                style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                <thead class="p-2 bg-primary text-white text-center">
                                    <tr>
                                        <th scope="col">Quotation</th>
                                        <th scope="col">Value</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Price</th>
                                        <th scope="col">File</th>
                                    </tr>
                                </thead>
                                <tbody id="" class="text-center text-dark">
                                    <tr id="quote1row">
                                    </tr>
                                    <tr id="quote2row">
                                    </tr>
                                    <tr id="quote3row">
                                    </tr>
                                </tbody>
                            </table>

                        </div>

                        <input type="hidden" name="ticket_id_fc" id="ticket_id_fc" value="">

                        <table class="table-sm table-bordered table-striped w-100">
                            <tr>
                                <td class="card-title">Scanner</td>
                                <td class="card-title text-center" id="scanner_id" name="scanner_id">Arun</td>
                            </tr>
                            <tr>
                                <td class="card-title">Business Maker</td>
                                <td class="card-title text-center" id="business_Maker_id" name="business_Maker_id">Ajay
                                </td>
                            </tr>
                            <tr id="ba_div" style="display: none">
                                <td class="card-title">Business Approver</td>
                                <td class="card-title text-center" id="ba_id" name="ba_id">Ajay</td>
                            </tr>
                            <tr>
                                <td class="card-title">Finance Sorter</td>
                                <td class="card-title text-center" id="fs_id" name="fs_id">Ajay</td>
                            </tr>
                            <tr>
                                <td class="card-title">Finance Maker</td>
                                <td class="card-title text-center" id="fm_id" name="fm_id">Ajay</td>
                            </tr>
                            <tr id="bh_data" style="display: none">
                                <td class="card-title">Business Head</td>
                                <td class="card-title text-center" id="bh_id" name="bh_id">Arun</td>
                            </tr>
                            <tr>
                                <td class="card-title">Category</td>
                                <td class="card-title text-center" id="category_id" name="category_id">Ajay</td>
                            </tr>
                            <tr>
                                <td class="card-title">Invoice Number</td>
                                <td class="card-title text-center" id="invoice_number_fc">9001235</td>
                            </tr>
                            <tr class="po_type" style="display:none">
                                <td class="card-title">SAP PO</td>
                                <td class="card-title text-center" id="sap_po_fc">4447912873</td>
                            </tr>
                            <tr class="po_type" style="display:none">
                                <td class="card-title">SAP GRN</td>
                                <td class="card-title text-center" id="sap_grn">987912873</td>
                            </tr>
                            <tr class="non_po_type" style="display:none">
                                <td class="card-title">GL-Code</td>
                                <td type="text" class="card-title text-center" id="gl_code"></td>
                            </tr>
                            <tr class="non_po_type" style="display:none">
                                <td class="card-title">Cost Center</td>
                                <td type="text" class="card-title text-center" id="cost_center"></td>
                            </tr>
                            <tr>
                                <td class="card-title">Vendor Code</td>
                                <td class="card-title text-center" id="vendor_code_fc">VEC0073</td>
                            </tr>
                            <tr>
                                <td class="card-title">Vendor Name</td>
                                <td class="card-title text-center" id="vendor_name">AIRTEL</td>
                            </tr>
                            <tr>
                                <td class="card-title">SAP IR</td>
                                <td class="card-title text-center" id="sap_ir_fc">987912873</td>
                            </tr>
                            <tr>
                                <td class="card-title">Invoice Amount</td>
                                <td class="card-title text-center" id="invoice_amount_fc">6000000</td>
                            </tr>
                            <tr>
                                <td class="card-title">Invoice Date</td>
                                <td class="card-title text-center" id="invoice_date_fc"></td>
                            </tr>
                            <tr id="fm_remark_data" style="display: none">
                                <td class="card-title">FM-Remark</td>
                                <td class="card-title" id="fm_remark" name="fm_remark">
                                    <input class="form-control" type="text" id="fm_remark" name="fm_remark">
                                </td>
                            </tr>
                            <tr id="fs_to_fc_data" style="display: none">
                                <td class="card-title">FS-Approver-Remark</td>
                                <td class="card-title text-center" id="fs_to_fc" name="fs_to_fc">Arun</td>
                            </tr>
                            <tr id="fm_to_fc_data" style="display: none">
                                <td class="card-title">FM-Approver-Remark</td>
                                <td class="card-title text-center" id="fm_to_fc" name="fm_to_fc">Arun</td>
                            </tr>
                        </table>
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
                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">ID</th>
                                                <th class="text-center" scope="col">Document For</th>
                                                <th class="text-center" scope="col">Document Name</th>
                                                <th class="text-center" scope="col">ACtion</th>
                                            </tr>
                                        </thead>
                                        <tbody style="text-align: center">
                                        </tbody>
                                    </table>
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
                        <h5 class="modal-title">View Attachment</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <iframe src='' width='100%' style="height: 550px;" frameborder='0'>
                        </iframe>
                    </div>
                </div>
            </div>
        </div>

        <!-- Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4">Payment Completed Tickets</h4>
                    <div>
                        <table class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="utr_completed_table">
                            <thead class="p-2 bg-primary text-white text-center">
                                <tr>
                                    <th scope="col">S.No</th>
                                    <th scope="col">Ticket ID</th>
                                    <th scope="col">Invoice No</th>
                                    <th scope="col">Billing Name</th>
                                    <th scope="col">Billing Amount</th>
                                    <th scope="col">Billing Date</th>
                                    <th scope="col"> UTR-NO</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="ticketblocktbody" class="text-center text-dark">
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>

    </div>
@endsection

@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/paymentcompleted.js') }}"></script>
@endsection
