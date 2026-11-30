@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <div class="row">
        <!-- Invoice-Modal -->
        <div class="modal fade" id="AssigninvoiceModal_bf" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-soft-warning text-center">
                        <h5 class="modal-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <h4 class="card-title float-right"></h4>
                        <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                        <form class="needs-validation form_ticket_assign" novalidate="" id="form_ticket_assign">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="ticket_id" id="ticket_id">
                            <div class="row">
                                <div class="col-md-12 form-group">
                                    <label class="form-label" for="validationCustom01">Requestor Name</label>
                                    <input type="text" class="form-control" id="requestor_name"
                                        placeholder="Requestor Name" value="" required="" readonly>
                                </div>
                                <div class="col-md-12 form-group">
                                    <label class="form-label" for="validationCustom01">Request Name</label>
                                    <input type="text" class="form-control" id="request_name" name="invoice_number"
                                        placeholder="Request Name" value="" required="" readonly>
                                </div>
                                <div class="col-md-12 form-group">
                                    <label class="form-label" for="validationCustom01">Bill of Quantity </label>
                                    <input type="text" class="form-control" id="bill_qty" name="invoice_name"
                                        placeholder="Bill Qty" value="" required="" readonly>
                                </div>
                                <div class="col-md-12 form-group">
                                    <label class="form-label" for="validationCustom01">Vendor Quote </label>
                                    <input type="text" class="form-control" id="vendor_quote" name="invoice_amount"
                                        placeholder="Vendor Quote" value="" required="" readonly>
                                </div>
                                <div class="col-md-12 form-group">
                                    <label class="form-label" for="validationCustom01">Requirement </label>
                                    <input type="text" class="form-control" id="requirement" name="invoice_date"
                                        placeholder="Requirement" value="" required="" readonly>
                                </div>
                                <div class="col-md-12 form-group" id="budgetdiv" style="display:none">
                                    <label class="form-label" for="validationCustom01">Budget value</label>
                                    <input type="text" class="form-control" id="budget_value" name="invoice_date"
                                        placeholder="Budget value" value="" required="" readonly>
                                </div>
                                <div class="col-md-12 form-group" id="qtydiv" style="display:none">
                                    <label class="form-label" for="validationCustom01">Quantity</label>
                                    <input type="text" class="form-control" id="qty" name="invoice_date"
                                        placeholder="qty" value="" required="" readonly>
                                </div>
                                <div class="col-md-12 form-group">
                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead class="p-2 bg-primary text-white text-center">
                                            <tr>
                                                <th scope="col">Quotation</th>
                                                <th scope="col">Price</th>
                                                <th scope="col">Quantity</th>
                                                <th scope="col">Value</th>
                                                <th scope="col">File</th>
                                            </tr>
                                        </thead>
                                        <tbody id="" class="text-center text-dark">
                                            <tr id="quoterow">
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-md-12 form-group" id="podatediv" style="display:none">
                                    <label class="form-label" for="validationCustom01">PO Date</label>
                                    <input type="text" class="form-control" id="po_date" placeholder="po date"
                                        value="" required="">
                                </div>
                                <div class="col-md-12 form-group" id="ponodiv" style="display:none">
                                    <label class="form-label" for="validationCustom01">PO Number</label>
                                    <input type="text" class="form-control" id="po_number" placeholder="po number"
                                        value="" required="">
                                </div>
                                <div class="col-md-12 form-group" id="vendorcodediv" style="display:none">
                                    <label class="form-label" for="validationCustom01">Vendor Code</label>
                                    <input type="text" class="form-control" id="vendor_code"
                                        placeholder="vendor_code" value="" required="">
                                </div>
                                <div class="col-md-12 form-group" id="vendornamediv" style="display:none">
                                    <label class="form-label" for="validationCustom01">Vendor Name</label>
                                    <input type="text" class="form-control" id="vendor_name"
                                        placeholder="vendor_name" value="" required="">
                                </div>
                            </div>
                            <center>
                                <a class="btn btn-danger form_ticket_assign_submitt " id="bfreject"
                                    style="color:#fff;"></i>Reject</a>
                                <a class="btn btn-success form_ticket_assign_submitt" id="bf_approve"
                                    style="color:#fff;"></i>Approve</a>
                            </center>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!--Iframe Document Modal-->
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

        <!--Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4 text-center">Tickets</h4>
                    <table class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="bf_process_table">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Request_for</th>
                                <th scope="col">Bill Qty</th>
                                <th scope="col">Vendor Quote</th>
                                <th scope="col">Requirement</th>
                                <th scope="col">Budget Value</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="" class="text-center text-dark">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/employees.js') }}"></script>
@endsection
