@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    {{-- <link href="{{ asset('/css/custom/purchasebmtickets.css') }}" rel="stylesheet" type="text/css" /> --}}
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h3 class="page-title mb-0 font-size-18">Purchase BM-Dashboard</h3>

            </div>
        </div>
    </div>
    @include('layouts.dashboard_purchaseform')
    <div class="row">
        <!-- Iframe Modal -->
        <div class="modal fade" id="ChecklistModal_businessmanager" tabindex="-1" role="dialog"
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
                        <form class="needs-validation" novalidate="" id="bm_checklist_form">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="checkbox_ticket_id" id="checkbox_ticket_id" value="">
                            <div class="table-responsive">
                                <div id="checklist_exist"></div>
                                <div id="checklist_not_exist">
                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">S.no</th>
                                                <th class="text-center" scope="col">Value</th>
                                                <th class="text-center" scope="col">Yes</th>
                                                <th class="text-center" scope="col">No</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $master_datas = App\Models\Master::where('master_for', 11)
                                                ->get()
                                                ->toArray(); ?>
                                            @foreach ($master_datas as $key => $master_data)
                                                <input id="bm_checbox_name" name="bm_checbox_name[]" hidden
                                                    value="{{ $master_data['id'] }}">
                                                <tr>
                                                    <th class="text-center" scope="col">
                                                        {{ $key + 1 }}</th>
                                                    <th class="text-center" scope="col">
                                                        {{ $master_data['master_value'] }}</th>
                                                    <th class="text-center" scope="col">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox1"
                                                                value="{{ $master_data['checkbox_value1'] }}" required>
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value1'] }}
                                                            </label>
                                                        </div>
                                                    </th>
                                                    <th class="text-center" scope="col">
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio"
                                                                name="{{ $master_data['master_value'] }}"
                                                                id="business_checkbox2"
                                                                value=" {{ $master_data['checkbox_value2'] }}">
                                                            <label class="form-check-label">
                                                                {{ $master_data['checkbox_value2'] }}
                                                            </label>
                                                        </div>
                                                    </th>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                    </div>
                    <div class="modal-footer" id="checklistmodalfooter">
                        <button class="btn btn-success" type="submit">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <!-- Requestor Modal -->
        <div class="modal fade" id="AssigninvoiceModal_pbm" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header  text-center">
                        <h5 class="modal-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                                id="pobmticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2 overflow-scroll" >

                        <h4 class="card-title float-right"></h4>
                        <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                        <form class="needs-validation form_ticket_assign" enctype="multipart/form-data" novalidate=""
                            id="form_ticket_assign">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="ticket_id" id="ticket_id">
                            <table class="table-sm table-bordered table-striped w-100">
                                <tr>
                                    <td class="card-title">Requestor From</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="request_from" placeholder="Requestor Name" value="" required=""
                                            readonly></td>
                                </tr>
                                <tr id="empiddiv" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Requestor Employee ID</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="id_emp" name="id_emp"
                                            placeholder="id_emp" value="" readonly>
                                    </td>
                                </tr>
                                <tr id="empcomdiv" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Requestor Employee Company</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="com_emp" name="com_emp"
                                            placeholder="com_emp" value="" readonly>
                                    </td>
                                </tr>
                                <tr id="empdepdiv" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Requestor Employee Department</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="dep_emp" name="dep_emp"
                                            placeholder="dep_emp" value="" readonly>
                                    </td>
                                </tr>
                                <tr id="empbilldiv" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Requestor Employee Billing</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="bill_emp" name="bill_emp"
                                            placeholder="bill_emp" value="" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title">Last Approver Name</td>

                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="requestor_name" placeholder="Requestor Name" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">Request Type</td>

                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="request_name" name="request_name" placeholder="Request Name"
                                            value="" required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">Bill of Quantity</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="bill_qty" name="bill_qty" placeholder="Bill Qty" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">Vendor Quote</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="vendor_quote" name="vendor_quote" placeholder="Vendor Quote"
                                            value="" required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">Requirement</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="requirement" name="requirement" placeholder="Requirement" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">Department</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="department" name="department"
                                            placeholder="department" value="" required="" readonly>
                                    </td>
                                </tr>

                                <tr id="paydiv" class="req_emp_detail" style="display: none">
                                    <td class="card-title">Payment Mode</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="paytype" name="paytype" placeholder="paytype" value=""
                                            readonly></td>
                                </tr>

                                <tr id="budgetdiv" style="display: none">
                                    <td class="card-title">Budget value</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="budget_value" name="budget_value" placeholder="Budget value"
                                            value="" required="" readonly></td>
                                </tr>
                                <tr id="qtydiv" style="display: none">
                                    <td class="card-title">Quantity</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="qty" name="qty" placeholder="qty" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr id="paymentdiv" class="req_emp_detail" style="display: none">
                                    <td class="card-title">Payment Mode</td>
                                    <td class="card-title text-center">
                                        <select class="form-control" autocomplete="off" id="paymenttype"
                                            name="paymenttype" required>
                                            <option disabled selected  value="0">---Select Payment Type---</option>
                                            <option value="1">Manual</option>
                                            <option value="2">Credit Card</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr id="quotationtypetr">
                                    <td class="card-title">Quote Type</td>
                                    <td class="card-title text-center">

                                        <select class="form-control" autocomplete="off" id="quotetype"
                                            name="quotetype" required>
                                            <option disabled selected  value="0">---Select Type---</option>
                                            <option value="1">🟢 Quote-Basics</option>
                                            <option value="2">🔵 NON-Quote</option>
                                            <!-- <option value="3">🟠 Travel-Basics</option> -->
                                        </select>

                                    </td>
                                </tr>
                                <tr id="quote1tr" style="display:none">
                                    <td class="card-title">Quote-1<span style="color:red"> *</span></td>
                                    <td class="card-title text-center">

                                        <table class="table-sm table-bordered table-striped w-100">
                                            <tr>
                                                <td class="card-title">Quantity</td>
                                                <td class="card-title text-center">
                                                    <input type="number" class="form-control" required=""
                                                        id="q1quantity" name="q1quantity">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Brand</td>
                                                <td class="card-title text-center">
                                                    <input type="text" class="form-control" required=""
                                                        id="q1brand" name="q1brand">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Value</td>
                                                <td class="card-title text-center">
                                                    <input type="number" class="form-control" required=""
                                                        id="q1value" name="q1value">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Upload</td>
                                                <td class="card-title text-center">
                                                    <label for="q1file" class="uploadlabel"> <i class="fa fa-upload"
                                                            aria-hidden="true"></i> Upload
                                                    </label>
                                                    <input type="file" name="q1file" id="q1file" required
                                                        hidden />

                                                    <span id="file-chosen1">No file chosen</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr id="quote2tr" style="display:none">
                                    <td class="card-title">Quote-2<span style="color:red"> *</span></td>
                                    <td class="card-title text-center">
                                        <table class="table-sm table-bordered table-striped w-100">
                                            <tr>
                                                <td class="card-title">Quantity</td>
                                                <td class="card-title text-center">
                                                    <input type="number" class="form-control " required=""
                                                        id="q2quantity" name="q2quantity">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Brand</td>
                                                <td class="card-title text-center">
                                                    <input type="text" class="form-control " required=""
                                                        id="q2brand" name="q2brand">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Value</td>
                                                <td class="card-title text-center">
                                                    <input type="number" class="form-control " required=""
                                                        id="q2value" name="q2value">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Upload</td>
                                                <td class="card-title text-center">
                                                    <label for="q2file" class="uploadlabel"> <i class="fa fa-upload"
                                                            aria-hidden="true"></i> Upload
                                                    </label>
                                                    <input type="file" name="q2file" id="q2file" required
                                                        hidden />

                                                    <span id="file-chosen2">No file chosen</span>
                                                </td>
                                            </tr>
                                        </table>
                                        {{-- <div class="row">
                                            <label class="form-label col-md-6 float-left">Quantity:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q2quantity" name="q2quantity">
                                            <label class="form-label col-md-6 float-left"> Brand:</label>
                                            <input type="text" class="form-control col-md-6" required=""
                                                id="q2brand" name="q2brand">
                                            <label class="form-label col-md-6 float-left"> Value:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q2value" name="q2value">


                                            <label for="q2file" class="uploadlabel"> <i class="fa fa-upload"
                                                    aria-hidden="true"></i> Upload
                                            </label>
                                            <input type="file" name="q2file" id="q2file" required
                                                hidden />&nbsp&nbsp

                                            <span id="file-chosen2" class="mt-3">No file chosen</span>



                                        </div> --}}

                                    </td>
                                </tr>
                                <tr id="quote3tr" style="display:none">
                                    <td class="card-title">Quote-3<span style="color:red"> (optional)</span></td>
                                    <td class="card-title text-center">
                                        <table class="table-sm table-bordered table-striped w-100">
                                            <tr>
                                                <td class="card-title">Quantity</td>
                                                <td class="card-title text-center">
                                                    <input type="number" class="form-control " required=""
                                                        id="q3quantity" name="q3quantity">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Brand</td>
                                                <td class="card-title text-center">
                                                    <input type="text" class="form-control " required=""
                                                        id="q3brand" name="q3brand">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Value</td>
                                                <td class="card-title text-center">
                                                    <input type="number" class="form-control " required=""
                                                        id="q3value" name="q3value">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Upload</td>
                                                <td class="card-title text-center">
                                                    <label for="q3file" class="uploadlabel"> <i class="fa fa-upload"
                                                            aria-hidden="true"></i> Upload
                                                    </label>
                                                    <input type="file" name="q3file" id="q3file" required
                                                        hidden />

                                                    <span id="file-chosen3">No file chosen</span>
                                                </td>
                                            </tr>
                                        </table>

                                        {{-- <div class="row">
                                            <label class="form-label col-md-6 float-left">Quantity:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q3quantity" name="q3quantity">
                                            <label class="form-label col-md-6 float-left"> Brand:</label>
                                            <input type="text" class="form-control col-md-6" required=""
                                                id="q3brand" name="q3brand">
                                            <label class="form-label col-md-6 float-left"> Value:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q3value" name="q3value">

                                            <label for="q3file" class="uploadlabel"> <i class="fa fa-upload"
                                                    aria-hidden="true"></i> Upload
                                            </label>
                                            <input type="file" name="q3file" id="q3file" required
                                                hidden />&nbsp&nbsp

                                            <span id="file-chosen3" class="mt-3">No file chosen</span>
                                        </div> --}}

                                    </td>
                                </tr>
                                <tr id="nonquotetr" style="display:none">
                                    <td class="card-title">Non Quote</td>
                                    <td class="card-title">
                                        <table class="table-sm table-bordered table-striped w-100">
                                            <tr>
                                                <td class="card-title">Quantity</td>
                                                <td class="card-title text-center">
                                                    <input type="number" class="form-control " required=""
                                                        id="nonquotequantity" name="nonquotequantity">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Brand</td>
                                                <td class="card-title text-center">
                                                    <input type="text" class="form-control " required=""
                                                        id="nonquotebrand" name="nonquotebrand">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Value</td>
                                                <td class="card-title text-center">
                                                    <input type="number" class="form-control " required=""
                                                        id="nonquotevalue" name="nonquotevalue">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td class="card-title">Upload</td>
                                                <td class="card-title text-center">
                                                    <label for="nonquotefile" class="uploadlabel"> <i
                                                            class="fa fa-upload" aria-hidden="true"></i> Upload
                                                    </label>
                                                    <input type="file" name="nonquotefile" id="nonquotefile" required
                                                        hidden />

                                                    <span id="file-chosen5">No file chosen</span>
                                                </td>
                                            </tr>
                                        </table>

                                    </td>
                                <tr>
                                <tr id="pbmquotediv" style="display:none">
                                    <td class="card-title">Quotations</td>
                                    <td class="card-title text-center">
                                        <table class="table table-bordered dt-responsive nowrap"
                                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                            id="quotationtablelist">
                                            <thead>
                                                <tr class="bg-primary text-white text-center">
                                                    <th scope="col">Quotation</th>
                                                    <th scope="col">Quantity</th>

                                                    <th scope="col">Brand</th>
                                                    <th scope="col">Price</th>

                                                    <th scope="col">File</th>


                                                </tr>
                                            </thead>
                                            <tbody id="" class="text-center text-dark">
                                                {{-- <tr id="quoterow">
                                                </tr> --}}
                                                <tr id="quote1row">
                                                </tr>

                                                <tr id="quote2row">

                                                </tr>

                                                <tr id="quote3row">

                                                </tr>
                                                <tr id="nonquote">
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr id="podatediv" style="display:none">
                                    <td class="card-title">PO Date</td>
                                    <td class="card-title text-center">
                                        <input type="date" class="form-control" id="po_date" name="po_date"
                                            placeholder="po date" value="" required="">
                                    </td>
                                </tr>
                                <tr id="ponodiv" style="display:none">
                                    <td class="card-title">PO Number</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="po_number" name="po_number"
                                            placeholder="" value="" required="">
                                        <span class="form-label float-right" id="ponumberstatus"><span>
                                    </td>
                                </tr>
                                <tr id="vendorcodediv" style="display:none">
                                    <td class="card-title">Vendor Code</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_code" name="vendor_code"
                                            placeholder="" value="" required="">
                                    </td>
                                </tr>
                                <tr id="vendornamediv" style="display:none">
                                    <td class="card-title">Vendor Name</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_name" name="vendor_name"
                                            placeholder="" value="" required="">
                                    </td>
                                </tr>
                                <tr style="display:none">
                                    <td class="card-title">check quote completed</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="checkquotecompleted"
                                            name="checkquotecompleted" placeholder="" value="">
                                    </td>
                                </tr>
                                <tr id="vendorgstapplicablediv" style="display:none">
                                    <td class="card-title">GST Applicable</td>
                                    <td class="card-title text-center">
                                        <select class="form-control" aria-label="Default select example"
                                            id="vendor_applicable" name="vendor_applicable" required>
                                            <option disabled selected value="0">---Choose---</option>
                                            <option value="1">Yes</option>
                                            <option value="2">No</option>
                                        </select>

                                    </td>
                                </tr>
                                <tr id="poamountdiv" style="display:none">
                                    <td class="card-title">PO Amount</td>
                                    <td class="card-title text-center">
                                        <input type="number" class="form-control" id="vendor_poamount"
                                            name="vendor_poamount" placeholder="" value="" required="">
                                    </td>
                                </tr>
                                <tr id="pofilediv" style="display:none">
                                    <td class="card-title">PO Upload</td>
                                    <td class="card-title text-center">
                                        <label for="pofile" class="uploadlabel"> <i class="fa fa-upload"
                                                aria-hidden="true"></i> Upload
                                        </label>
                                        <input type="file" name="pofile" id="pofile" required hidden />&nbsp&nbsp

                                        <span id="file-chosen4" class="mt-3">No file chosen</span>
                                    </td>
                                </tr>
                                <tr>
                                    <table id="travel_tbl"  class="table-sm table-bordered table-striped w-100">
                                        <tr>
                                            <th class="">
                                                <label for=""><b>Cab :</b></label>
                                            </th>
                                            <th  class="">
                                                <label for=""><b>Flight :</b></label>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td class="">
                                                <div id="cab_division"></div>
                                            </td>
                                            <td  class="">
                                                <div id="flight_division"></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="">
                                                <label for=""><b>Train :</b></label>
                                            </th>
                                            <th  class="">
                                                <label for=""><b>Hotel :</b></label>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td class="">
                                                <div id="train_division"></div>
                                            </td>
                                            <td  class="">
                                                <div id="hotel_division"></div>
                                            </td>
                                        </tr>
                                        <tr id="emp_tr">
                                            <td class="card-title">Employees</td>
                                            <td class="card-title text-center">
                                                <div id="emp_division"></div>
                                            </td>
                                        </tr>
                                        <tr id="emp_tr">
                                            <td class="card-title">Travel Remarks</td>
                                            <td class="card-title text-center">
                                                <div id="travel_remark"></div>
                                            </td>
                                        </tr>
                                    </table>
                                </tr>
                            </table>
                        </div>
                        <div class="p-2">
                            <h4 class="card-title mb-4 text-center">Preview-<span
                                class="badge badge-soft-info font-size-12"
                                id="iframe_ticketid">Initial Document<span></h4>
                            <iframe src="{{ asset('images/docimg.gif') }}" width='650px'
                                style="height:100%"frameborder='0'> </iframe>
                        </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <center>
                            <a class="btn btn-danger form_ticket_assign_submitt " id="pbm_reject"
                                style="color:#fff;"></i>Reject</a>
                            <input type="submit" class="btn btn-success form_ticket_assign_submitt" id="pbm_approve"
                                placeholder="" style="color:#fff;" value="Approve" name="">
                        </center>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!-- view-Activity -->
        <div id="myActivityModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Activity-<span class="badge badge-soft-info font-size-12"
                                id="myactivityticket_numbers"></h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <div class="col-12">
                            <div class="container">
                                <div id="timeline-1" class="">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-10 col-sm-offset-1">
                                            <div class="timeline-container">
                                                <div class="timeline-label">
                                                    <span class="label label-primary arrowed-in-right label-lg">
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

                        <table class="table table-bordered  nowrap"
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

        <!-- Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4 text-center">Tickets</h4>
                    <table class="table table-bordered  nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="purchasebmrocess_table">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th scope="col">REQ_ID</th>
                                <th scope="col">Request_for</th>
                                <th scope="col">Request From</th>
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

        <!--Edit Quote-->
        <div id="myrequestorModal" class="modal fade">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Quotation <span class="badge badge-soft-info font-size-12"
                                id="quotenumber"></span> </h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form enctype="multipart/form-data" id="editreq_quoteform">
                            @csrf
                            <div class="form-group">
                                <input type="text" hidden class="form-control col-md-6" required=""
                                    id="quotenumberreq" name="quotenumber">
                                <input type="text" hidden class="form-control col-md-6" required=""
                                    id="reqticketid" name="reqticketid">
                                <label class="form-label col-md-6 float-left">Quantity:</label>
                                <input type="number" class="form-control col-md-6" required="" id="editquantity"
                                    name="editquantity">
                                <label class="form-label col-md-6 float-left"> Brand:</label>
                                <input type="text" class="form-control col-md-6" required="" id="editbrand"
                                    name="editbrand">
                                <label class="form-label col-md-6 float-left"> Value:</label>
                                <input type="number" class="form-control col-md-6" required="" id="editvalue"
                                    name="editvalue">
                                <input type="file" class="form-control" required="" id="editfile"
                                    name="editfile">
                                <br>
                                <button type="submit" class="form-control btn btn-primary float-right">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ URL::asset('/js/spinnerjs/modal-loading.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/custom/purchasebmtickets.js') }}"></script>
@endsection
