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
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                <tr id="podatediv" style="display:none">
                                    <td class="card-title">📌 PO Date</td>
                                    <td class="card-title text-center">
                                        <input type="date" class="form-control" id="po_date" name="po_date"
                                            placeholder="po date" value="" required="">
                                    </td>
                                </tr>
                                <tr id="ponodiv" style="display:none">
                                    <td class="card-title">📌 PO Number</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="po_number" name="po_number"
                                            placeholder="" value="" required="">
                                        <span class="form-label float-right" id="ponumberstatus"><span>
                                    </td>
                                </tr>
                                <tr id="vendorcodediv" style="display:none">
                                    <td class="card-title">📌 Vendor Code</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_code" name="vendor_code"
                                            placeholder="" value="" required="">
                                    </td>
                                </tr>
                                <tr id="vendornamediv" style="display:none">
                                    <td class="card-title">📌 Vendor Name</td>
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
                                    <td class="card-title">📌 GST Applicable</td>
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
                                    <td class="card-title">📌 PO Amount</td>
                                    <td class="card-title text-center">
                                        <input type="number" class="form-control" id="vendor_poamount"
                                            name="vendor_poamount" placeholder="" value="" required="">
                                    </td>
                                </tr>
                                <tr id="pofilediv" style="display:none">
                                    <td class="card-title">📌 PO Upload</td>
                                    <td class="card-title text-center">
                                        <label for="pofile" class="uploadlabel"> <i class="fa fa-upload"
                                                aria-hidden="true"></i> Upload
                                        </label>
                                        <input type="file" name="pofile" id="pofile" required hidden />&nbsp&nbsp

                                        <span id="file-chosen4" class="mt-3">No file chosen</span>
                                    </td>
                                </tr>