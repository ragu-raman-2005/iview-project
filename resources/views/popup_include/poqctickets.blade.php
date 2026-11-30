 
    <br>
    <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">

    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
  
       
     <div class="row">
        <!-- Requestor Modal -->
        <div class="modal fade" id="AssigninvoiceModal_poqc" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h5 class="modal-title">Requestor Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex flex-row">
                            <div class="p-2">
                        <form class="needs-validation form_ticket_assign" enctype="multipart/form-data" novalidate=""
                            id="form_ticket_assign_poqc">
                            <input type="hidden" name="ticket_id" id="ticket_id_poqc">
                            <table class="table-sm table-bordered table-striped w-100">
                                <tr>
                                    <td class="card-title">📌 Requestor_From</td>

                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="request_from_poqc" placeholder="Requestor Name" value="" required=""
                                            readonly></td>
                                </tr>

                                <tr>
                                    <td class="card-title">📌 Last_Approver_Name</td>

                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="requestor_name_poqc" placeholder="Requestor Name" value="" required=""
                                            readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Request Type</td>

                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="request_name_poqc" name="request_name" placeholder="Request Name" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Bill of Quantity</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="bill_qty_poqc" name="bill_qty" placeholder="Bill Qty" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Vendor Quote</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="vendor_quote_poqc" name="vendor_quote" placeholder="Vendor Quote" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Requirement</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="requirement_poqc" name="requirement" placeholder="Requirement" value=""
                                            required="" readonly></td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Department</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="department_poqc" name="department"
                                            placeholder="department" value="" required="" readonly>
                                </tr>
                                {{-- <div class="col-md-12 form-group">
                                        <label class="form-label" for="validationCustom01">Department</label>
                                        <input type="text" class="form-control" id="department_poqc" name="department"
                                            placeholder="department" value="" required="" readonly>
                                    </div> --}}
                                <tr id="budgetdiv" style="display: none">
                                    <td class="card-title">📌 Budget value</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="budget_value_poqc" name="budget_value" placeholder="Budget value"
                                            value="" required="" readonly></td>
                                </tr>
                                <tr id="qtydiv" style="display: none">
                                    <td class="card-title">📌 Quantity</td>
                                    <td class="card-title text-center"><input type="text" class="form-control"
                                            id="qty_poqc" name="qty" placeholder="qty" value=""
                                            required="" readonly></td>
                                </tr>

                                <tr id="quote1tr" style="display:none">
                                    <td class="card-title">Quote-1</td>
                                    <td class="card-title text-center">

                                        <div class="row">
                                            <label class="form-label col-md-6 float-left">Quantity:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q1quantity_poqc" name="q1quantity">
                                            <label class="form-label col-md-6 float-left"> Brand:</label>
                                            <input type="text" class="form-control col-md-6" required=""
                                                id="q1brand_poqc" name="q1brand">
                                            <label class="form-label col-md-6 float-left"> Value:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q1value_poqc" name="q1value">
                                            <input type="file" class="form-control" required="" id="q1file_poqc"
                                                name="q1file">
                                        </div>

                                    </td>

                                </tr>
                                <tr id="quote2tr" style="display:none">
                                    <td class="card-title">Quote-2</td>
                                    <td class="card-title text-center">

                                        <div class="row">
                                            <label class="form-label col-md-6 float-left">Quantity:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q2quantity_poqc" name="q2quantity">
                                            <label class="form-label col-md-6 float-left"> Brand:</label>
                                            <input type="text" class="form-control col-md-6" required=""
                                                id="q2brand_poqc" name="q2brand">
                                            <label class="form-label col-md-6 float-left"> Value:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q2value_poqc" name="q2value">
                                            <input type="file" class="form-control" required="" id="q2file_poqc"
                                                name="q2file">
                                        </div>

                                    </td>
                                </tr>
                                <tr id="quote3tr" style="display:none">
                                    <td class="card-title">Quote-3</td>
                                    <td class="card-title text-center">

                                        <div class="row">
                                            <label class="form-label col-md-6 float-left">Quantity:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q3quantity_poqc" name="q3quantity">
                                            <label class="form-label col-md-6 float-left"> Brand:</label>
                                            <input type="text" class="form-control col-md-6" required=""
                                                id="q3brand_poqc" name="q3brand">
                                            <label class="form-label col-md-6 float-left"> Value:</label>
                                            <input type="number" class="form-control col-md-6" required=""
                                                id="q3value_poqc" name="q3value">
                                            <input type="file" class="form-control" required="" id="q3file_poqc"
                                                name="q3file">
                                        </div>

                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Quotations</td>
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
                                                    <th scope="col" id="perquantity"></th>

                                                </tr>
                                            </thead>
                                            <tbody id="" class="text-center text-dark">
                                                <tr id="quote1rowpoqc">
                                                </tr>
                                                <tr id="quote2rowpoqc">
                                                </tr>
                                                <tr id="quote3rowpoqc">
                                                </tr>
                                                <tr id="nonquotepoqc">
                                                </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>

                                <tr id="podatediv" style="display:none">
                                    <td class="card-title">📌 PO Date</td>
                                    <td class="card-title text-center">

                                        <input type="date" class="form-control" id="po_date_poqc" name="po_date"
                                            placeholder="po date" value="" required="" readonly>

                                    </td>
                                </tr>
                                <tr id="ponodiv" style="display:none">
                                    <td class="card-title">📌 PO Number</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="po_number_poqc" name="po_number"
                                            placeholder="po number" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="vendorcodediv" style="display:none">
                                    <td class="card-title">📌 Vendor Code</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_code_poqc" name="vendor_code"
                                            placeholder="vendor_code" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="vendorcodediv" style="display:none">
                                    <td class="card-title">📌 Vendor GST</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_gst_poqc" name="vendor_gst"
                                            placeholder="vendor_gst" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title">📌 Vendor Name</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_name_poqc" name="vendor_name"
                                            placeholder="vendor_name" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title"> 📌 PO Amount</td>
                                    <td class="card-title text-center">

                                        <input type="number" class="form-control" id="vendor_poamount_poqc"
                                            name="vendor_poamount" placeholder="PO Amount" value="" required=""
                                            readonly>
                                        <a style="cursor: pointer; padding: 5px;  color: blue;"
                                            class="fa fa-paperclip view pdf" title="View Attachment" href=""
                                            target="_blank" id="poqcattachemntview">&nbsp PO Attachment</a>

                                    </td>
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
                            <input type="submit" class="btn btn-success form_ticket_assign_submitt" id="pbm_approve"
                                placeholder="" style="color:#fff;" value="Approve" name="">
                            <input type="submit" class="btn btn-warning form_ticket_assign_submitt" id="pbm_observation"
                                placeholder="" style="color:#fff;" value="Observation Approve" name="">
                            <a class="btn btn-danger form_ticket_assign_submitt " id="poqc_reject"
                                style="color:#fff;"></i>Reject</a>
                        </center>
                        </form>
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

           </div>

