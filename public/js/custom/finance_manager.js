$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();
    var table1 = $("#finance_manager_table").DataTable({
        scrollX: true,
        order: [1, "Desc"],
        lengthMenu: [[10], [10]],
        processing: true,
        serverSide: false,
        ajax: {
            url: "processing_invoice_finance_manager",
            type: "GET",
            data: {
                _token: tempcsrf,
                auth_id: $("#auth_id").val(),
            },
        },
        columns: [
            {
                data: "ticket_id",
                name: "ticket_id",
            },
            {
                data: "uploaded_at",
                name: "uploaded_at",
            },
            {
                data: "status",
                name: "status",
            },
            {
                data: "action",
                name: "action",
            },
        ],
    });
    $(".tab_2").on("click", function () {
        table1.ajax.reload();
    });
});

function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
}

function view_other_document(id) {
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: id,
        },
        url: "get_bm_other_documents_table",
        type: "get",
        success: function (data) {
            $(".other_tbody").html(data);
            $("#view_other_documents").modal("show");
        },
    });
}

function view_invoice_other(arg, arg1) {
    $("#myModal").modal("show");
    window.resolveFileUrl(arg + arg1).then(function(url) {
        $("iframe").attr("src", url);
    });
}

function view_invoice1() {
    $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
}

function view_invoice(arg, arg1) {
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}

function edit_invoice(arg) {
    $("#AssigninvoiceModal_financemanager").modal("show");
    $("#sap_ref").val('');
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoice_details_financemanager",
        type: "get",
        success: function (data) {
            $('#travel_tbl').hide();

            $("iframe").attr("src", "about:blank");
            window.resolveFileUrl(data.ticket[0]["document_path"] + "/" + data.ticket[0]["document_name"]).then(function(url) {
                $("iframe").attr("src", url);
            });
            $("#ird").text(data.ird);
            $("#lfd").text(data.lfd);
            console.log(data);
            $("#ticket_id_fm").val(data.ticket[0]["id"]);

            if (data.ticket[0].req_podate != null) {
                // $('#quotationdiv').show();
                $('#fs_vendorcodediv').show();
                $('#fs_vendornamediv').show();

                $("#vendorcodediv").show();
                $("#vendornamediv").show();
                $("#podatediv").show();
                $("#ponodiv").show();

                $("#po_date").val(data.ticket[0].req_podate);
                $("#po_number").val(data.ticket[0].req_ponumber);
                $("#vendor_code").val(data.ticket[0].req_povendorcode);
                $("#vendor_name").val(data.ticket[0].req_povendorname);


                // $('#quote1tr').show();
                // $('#quote2tr').show();
                // $('#quote3tr').show();
                quote1 = "<td>Quote-1</td>";
                quote2 = "<td>Quote-2</td>";
                quote3 = "<td>Quote-3</td>";
                $.map(
                    jQuery.parseJSON(data.ticket[0].req_quote1),
                    function (val, index) {
                        if (index == "file") {
                            console.log("" + val + "");
                            quote1 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                                val +
                                '") ></a></td>';
                        } else {
                            quote1 += "<td>" + val + "</td>";
                        }
                    }
                );
                $.map(
                    jQuery.parseJSON(data.ticket[0].req_quote2),
                    function (val, index) {
                        if (index == "file") {
                            quote2 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                                val +
                                '")></a></td>';
                        } else {
                            quote2 += "<td>" + val + "</td>";
                        }
                    }
                );
                $.map(
                    jQuery.parseJSON(data.ticket[0].req_quote3),
                    function (val, index) {
                        if (index == "file") {
                            quote3 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                                val +
                                '")></a></td>';
                        } else {
                            quote3 += "<td>" + val + "</td>";
                        }
                    }
                );

                $("#quote1row").html(quote1);
                $("#quote2row").html(quote2);
                $("#quote3row").html(quote3);

                if (data.ticket[0].req_finalquote == "quote1") {
                    $("#quote1row").css("background-color", "lightgreen");
                }
                if (data.ticket[0].req_finalquote == "quote2") {
                    $("#quote2row").css("background-color", "lightgreen");
                }
                if (data.ticket[0].req_finalquote == "quote3") {
                    $("#quote3row").css("background-color", "lightgreen");
                }
            } else {
                $("#vendorcodediv").hide();
                $("#vendornamediv").hide();
                $("#podatediv").hide();
                $("#ponodiv").hide();

                $("#quotationdiv").hide();
            }
            $("#fmpending_ticketid").text(data.ticket[0]["ticket_id"]);

            if (data.checklist == true) {
                $(".form_ticket_assign_submit").show();
                $("#checklist_not_filled_error").hide();
            } else {
                $(".form_ticket_assign_submit").hide();
                $("#checklist_not_filled_error").show();
            }
            $("#scanner_id").text(data.scanner);
            $("#business_Maker_id").text(data.bm);
            if (data.ticket[0]["ba_id"] != null) {
                $("#ba_div").show();
                $("#ba_id").text(data.ba_name);
            } else {
                $("#ba_div").hide();
            }
            $("#fs_id").text(data.fs_name);
            $("#category_id").text(data.category_name);
            $("#ticket_id_ba").text(data.ticket[0]["ticket_id"]);
            $("#ticket_number_ba").text(data.ticket[0]["ticket_id"]);
            $("#invoice_typefm").text(data.invoice_type);
            if (data.ticket[0]["sap_ir"] == null) {
                $("#sap_ir").val("");
            } else {
                $("#sap_ir").val(data.ticket[0]["sap_ir"]);
            }
            if (data.bh_name !== "") {
                $("#bh_data").show();
                $("#bh_id").text(data.bh_name);
            } else {
                $("#bh_data").hide();
            }
            $("#ticket_id_fs").text(data.ticket[0]["ticket_id"]);
            $("#invoice_number_fs").text(data.ticket[0]["invoice_no"]);
            if (data.ticket[0]["fc_reason"] != null) {
                $("#fc_reason_data").show();
                $("#fm_remark_data").show();
                $("#fc_reason").text(data.ticket[0]["fc_reason"]);
            } else {
                $("#fc_reason_data").hide();
                $("#fm_remark_data").hide();
            }
            if (data.ticket[0]["bm_remark"] != null) {
                $("#bm_remark_data").show();
                $("#bm_remark").text(data.ticket[0]["bm_remark"]);
            } else {
                $("#bm_remark_data").hide();
            }
            if (data.ticket[0]["fs_to_fm"] != null) {
                $("#fs_to_fm_data").show();
                $("#fs_to_fm").text(data.ticket[0]["fs_to_fm"]);
            } else {
                $("#fs_to_fm_data").hide();
            }
            if (data.ticket[0]["po_type"] == 2) {
                $(".po_type").hide();
                $(".non_po_type").show();
            } else {
                $(".po_type").show();
                $(".non_po_type").hide();
            }
            $("#sap_po_fs").text(data.ticket[0]["sap_po"]);
            $("#sap_grn").text(data.ticket[0]["sap_grn"]);
            $("#gl_code").text(data.ticket[0]["gl_code"]);
            $("#cost_center").text(data.ticket[0]["cost_center"]);
            $("#vendor_code_fs").text(data.ticket[0]["vendor_code"]);
            $("#vendor_name_fs").text(data.ticket[0]["vendor_name"]);
            $("#invoice_amount_fs").text(data.ticket[0]["invoice_amount"]);
            $("#invoice_date_fs").text(data.ticket[0]["invoice_date"]);
            $("#ticket_id_fs").val(data.ticket[0]["id"]);

            if (data.ticket[0]["scanner_gst_applicable"] == "1") {
                $("#vendorgst_fm").text("YES");
            } else {
                $("#vendorgst_fm").text("NO");
            }
            if(data.ticket[0].req_type == 1){
                $(".req_emp_detail").hide();
            }
            else if(data.ticket[0].req_type == 2){
                $(".req_emp_detail").hide();
            }
            else if(data.ticket[0].req_type == null){
                $(".req_emp_detail").hide();
            }
            if (data.require_emp_detail) {
                var emp_details = data.require_emp_detail;

                var empTable = `
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Employee Name</th>
                                <th>Employee ID</th>
                                <th>Department</th>
                                <th>Company</th>
                                <th>Billing</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                $.each(emp_details, function (index, emp) {
                    empTable += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${emp.emp_name}</td>
                            <td>${emp.emp_id}</td>
                            <td>${emp.emp_dep}</td>
                            <td>${emp.emp_com}</td>
                            <td>${emp.emp_bill}</td>
                        </tr>
                    `;
                });

                empTable += `</tbody></table>`;

                $("#emp_division").append(empTable);
            } else {
                $("#emp_division").append("<span>NA</span>");
            }
            $("#request_from").val(data.requestor["request_from"]);
            $("#bill_emp").val(data.requestor["emp_bill"]);
            $("#com_emp").val(data.requestor["emp_com"]);
            $("#dep_emp").val(data.requestor["emp_dep"]);
            $("#id_emp").val(data.requestor["emp_id"]);
            if(data.ticket[0].req_type == 3){
                $('#travel_tbl').show();
                $(".req_emp_detail").show();
                if (data.ticket[0]["payment_mode"]) {
                    $("#paydiv").show();
                    let paymentText = "NA";
                    if (data.ticket[0]["payment_mode"] == 1) {
                        paymentText = "Manual";
                    } else if (data.ticket[0]["payment_mode"] == 2) {
                        paymentText = "Credit Card";
                    }
                    $("#paytype").val(paymentText);
                }else{
                    $("#paydiv").hide();
                }

                if (data.ticket[0].cab_req) {
                    var cab_details = data.ticket[0].cab_req;
                    var cab_details_json = JSON.parse(cab_details);

                    $.each(cab_details_json, function (index, value) {

                        if(index == "cab_travel_type"){
                            $("#cab_travel_type").val(value);
                            if(value == "1"){
                                value="Round Trip";
                            }else{
                                value="One Way";
                            }
                        }

                        var cab_formatted_index = index.replace(/cab_/g, '')
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                        $("#cab_division").append(
                           ("<span><label for=''><b>"+(cab_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#cab_division").append(
                        ("<span>NA</span>")
                    );
                }
                if (data.ticket[0].flight_req) {
                    var flight_details = data.ticket[0].flight_req;
                    var flight_details_json = JSON.parse(flight_details);
                    $.each(flight_details_json, function (index, value) {

                        if(index == "flight_travel_type"){
                            $("#flight_travel_type").val(value);
                            if(value == "1"){
                                value="Round Trip";
                            }else{
                                value="One Way";
                            }
                        }
                        var flight_formatted_index = index.replace(/flight_/g, '').replace(/_/g, ' ')
                        .replace(/\b\w/g, f => f.toUpperCase());

                        $("#flight_division").append(
                           ("<span><label for=''><b>"+(flight_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#flight_division").append(
                        ("<span>NA</span>")
                        );
                }

                if (data.ticket[0].train_req) {
                    var train_details = data.ticket[0].train_req;
                    var train_details_json = JSON.parse(train_details);
                    $.each(train_details_json, function (index, value) {
                        if(index == "train_travel_type"){
                            $("#train_travel_type").val(value);
                            if(value == "1"){
                                value="Round Trip";
                            }else{
                                value="One Way";
                            }
                        }
                        var train_formatted_index = index.replace(/train_/g, '')
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                        $("#train_division").append(
                           ("<span><label for=''><b>"+(train_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#train_division").append(
                        ("<span>NA</span>")
                     );
                }
                if (data.ticket[0].hotel_req) {
                    var hotel_details = data.ticket[0].hotel_req;
                    var hotel_details_json = JSON.parse(hotel_details);
                    $.each(hotel_details_json, function (index, value) {
                        if(index == "hotel_room_type"){
                            $("#hotel_room_type").val(value);
                            if(value == "1"){
                                value="Deluxe";
                            }else{
                                value="Super Deluxe";
                            }
                        }
                        var hotel_formatted_index = index.replace(/hotel_/g, '')
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                        $("#hotel_division").append(
                           ("<span><label for=''><b>"+(hotel_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#hotel_division").append(
                        ("<span>NA</span>")
                     );
                }
                // if(data.ticket[0].req_emp_id){
                //     var emp_details = data.ticket[0].req_emp_id;
                //     var emp_details_json = JSON.parse(emp_details);

                //     $.each(emp_details_json, function (index, value) {

                //         $("#emp_division").append(
                //             ("<input type='text' class='form-control' id='req_emp_list' value='"+value+ "' name='req_emp_list' placeholder='Enter Employee' value='' readonly  ></input>")
                //         );
                //     });
                // }else{
                //     $("#emp_division").append(
                //         ("<span>NA</span>")
                //      );
                // }
            }
            $("#ticket_number_fm").text(data.ticket[0]["ticket_id"]);
        },
    });
}

function edit_checkbox(arg) {
    $("#checklist_exist").html("");
    $("#ChecklistModal_financemanager").modal("show");
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoices_detailsfm",
        type: "get",
        success: function (data) {
            if (data.checklist.length !== 0) {
                $("#checklist_exist").html(data.checklist);
                $("#checklist_not_exist").hide();
            } else {
                $("#checklist_not_exist").show();
                $("#checklist_exist").html("");
            }
            $("#checklist_ticket_number").text(data.ticket["ticket_id"]);
            $("#checkbox_ticket_id").val(data.ticket["id"]);

        },
    });
}

$("#financemanager_checklist_form").submit(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        method: "post",
        url: "save_checklist_financemanageruser",
        data: $("#financemanager_checklist_form").serialize(),
        success: function (data) {
            var table12 = $("#finance_manager_table").DataTable();
            table12.ajax.reload();
            window.location.reload();
            $("#ChecklistModal_financemanager").modal("hide");
        },
    });
});

$("#finanace_manager_approve").click(function (e) {
    e.preventDefault();
    var fm_remark = $("#fm_remark").val();
    var sap_ir = $("#sap_ir").val();
    var tempcsrf = $("#csrf_token").val();

    if (sap_ir.length == 0) {
        $("#sap_ir_error").show();
        $("#sap_ir_error").html(
            '<label style="color:red">Field Is Required</label>'
        );
    } else {
        if (
            $("#processstatus").find("option:selected").text() != null
        ) {


        $("#sap_ir_error").hide();
        $("#AssigninvoiceModal_financemanager").modal("hide");
        Swal.fire({
            icon: "warning",
            title: "Are you sure to Approve this Invoice !",
            text: "Enter Your Remark(Optional)",
            input: "text",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Approve it!",
        }).then((result) => {
            if (result.isConfirmed) {
                var feedback = result.value;

                $.ajax({
                    method: "post",
                    url: "fm_approve",
                    data: {
                        _token: tempcsrf,
                        auth_id: $("#auth_id").val(),
                        ticket_id: $("#ticket_id_fs").val(),
                        // fp_user: $("#assign_user_fs").val(),
                        sap_ir: $("#sap_ir").val(),
                        sap_ref: $("#sap_ref").val(),
                        fp_user: $("#assign_user_qc").val(),
                        processstatus: $("#processstatus")
                            .find("option:selected")
                            .text(),
                        sap_posting_date: $("#sap_posting_date").val(),

                        fm_remark: fm_remark,
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        normal();
                    },
                    success: function (data) {
                        Swal.fire({
                            icon: "success",
                            text: "Invoice Approved Successfully👍",
                        });

                        var table12 = $("#finance_manager_table").DataTable();
                        table12.ajax.reload();
                        window.location.reload();
                    },
                });

            }
        });

    } else {
        Swal.fire({
            icon: "info",
            text: "please check the fields",
        });
    }
    }
});

function deletereaso() {
    if ($("#deletereason").val() == "others") {
        $("#reason").show();
    } else {
        $("#reason").hide();
    }
}

$("#finanace_manager_revert").click(function (e) {
    e.preventDefault();
    $("#AssigninvoiceModal_financemanager").modal("hide");
    Swal.fire({

        // text: "Are you sure to Reject this Invoice !",
        // icon: "warning",
        // input: "text",
        // showCancelButton: true,
        // confirmButtonColor: "#3085d6",
        // cancelButtonColor: "#d33",
        // confirmButtonText: "Yes, Reject it!",

        icon: "warning",
        title: "Are you sure to Revert this Invoice !",
        html: "<h4 class='card-title mb-4'>Are you sure to Revert this Invoice ! </h4>     <select class='form-control required' name='deletereason' id='deletereason'  onChange=deletereaso()> ><option value='Tax Invoice Not Mentioned'>Tax Invoice Not Mentioned</option><option value='Non-avaliablity of Seal and Manual Signature '>Non-avaliablity of Seal and Manual Signature </option><option value='Non-availability of Digital Signature'>Non-availability of Digital Signature</option><option value='Incorrect Billing Address'>Incorrect Billing Address</option><option value='Proforma invoice'>Proforma invoice</option><option value='Non-Availability of Signature panel'>Non-Availability of Signature panel</option><option value='Non-Availability of Vendor GST Number'>Non-Availability of Vendor GST Number</option><option value='Incorrect Invoice Tax Code'>Incorrect Invoice Tax Code</option><option value='Duplicate Invoice Copy'>Duplicate Invoice Copy</option><option value='Triplicate Invoice Copy'>Triplicate Invoice Copy</option><option value='others'>Others</option></select><br><textarea name='reason' id='reason' class='form-control' style='display:none'> </textarea>",
        text: "Enter Your Remark(Must)",
        // input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Revert it!",
    }).then((result) => {
        if (result.isConfirmed) {
            var feedback = result.value;
            var reasondetails;
            if ($("#deletereason").val() == "others") {
                reasondetails = $("#reason").val();
            } else {
                reasondetails = $("#deletereason").val();
            }
            var tempcsrf = $("#csrf_token").val();
            if (feedback.length == 0) {
                Swal.fire("Please give Reason!");
            } else {
                $.ajax({
                    method: "post",
                    url: "fm_reject",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id_fm").val(),
                        feedback: reasondetails,
                    },
                    beforeSend: function () {
                        normal();
                    },
                    success: function (data) {
                        Swal.fire({
                            icon: "success",
                            text: "Invoice Submitted Successfully👍",
                        });

                        $("iframe").attr("src", "");


                        window.location.reload();
                    },
                });
            }
        }
    });
});


$("#finanace_manager_hold").click(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();

    $("#AssigninvoiceModal_financemanager").modal("hide");
    Swal.fire({
        icon: "warning",
        title: "Are you sure to Hold On this Invoice !",
        input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Hold it!",
    }).then((result) => {
        if (result.isConfirmed) {
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire("Please give Reason!");
            } else {
                $.ajax({
                    method: "post",
                    url: "fm_onhold",
                    data: {
                        _token: tempcsrf,
                        auth_id: $("#auth_id").val(),
                        ticket_id: $("#ticket_id_fs").val(),
                        fp_user: $("#assign_user_fs").val(),
                        sap_ir: $("#sap_ir").val(),
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        normal();
                    },
                    success: function (data) {
                        Swal.fire({
                            icon: "success",
                            text: "Invoice Holded Successfully👍",
                        });

                        var table12 = $("#finance_manager_table").DataTable();
                        table12.ajax.reload();
                    },
                });
            }
        }
    });
});

$("#sap_ir").on("keyup", function () {
    var sap_ir = $("#sap_ir").val();
    if (sap_ir.length == 0) {
        $("#sap_ir_error").show();
    } else {
        $("#sap_ir_error").hide();
    }
});

function show_feedback(id) {
    $("#feedback_comments").modal("show");
    var tempcsrf = $("#js_csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: id,
        },
        url: "feedbacks",
        type: "get",
        success: function (data) {
            $("#feedbacktbody").html(data);
        },
    });
}


// ActivityFlow-html
function view_activity(id, id1) {
    var tempcsrf = $('#csrf_token').val();
    $("#tracktimeline").html('');
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": id
        },
        url: 'activity',
        type: "get",
        success: function(data) {
            $("#myActivityModal").modal('show');
            $('#myactivityticket_numbers').text(id1);
            if(data.approval_type=="1") {
                showing_approval_type="-Pre Approval";
            }else if(data.approval_type=="2") {
                showing_approval_type="-Post Approval";
            }else{
                showing_approval_type="";
            }
            $('#show_approval_type').text(showing_approval_type);
            $("#tracktimeline").html(data.tracktimeline);
        }
    });
}
