$(document).ready(function () {

    $("#financesorter_checklist_form").validate();
    var tempcsrf = $("#csrf_token").val();
    var table1 = $("#finance_sorter_table").DataTable({
        scrollX: true,
        order: [1, "Desc"],
        lengthMenu: [[10], [10]],
        processing: true,
        serverSide: false,
        columnDefs: [
            {
                targets: "no-sort",
                orderable: false,
                searchable: true,
            },
        ],
        ajax: {
            url: "processing_invoice_finance_sorter",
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
;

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
            console.log(data);
            $("#view_other_documents").modal("show");
            $(".other_tbody").html(data);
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
    $("#fspending_ticketid").text(arg1);
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}

function edit_invoice(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#AssigninvoiceModal_financesorter").modal("show");
    $("#cab_division").empty();
    $("#flight_division").empty();
    $("#train_division").empty();
    $("#hotel_division").empty();
    $("#emp_division").empty();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoice_details_financesorter",
        type: "get",
        beforeSend: function () {
            normal();
        },
        success: function (data) {
            $('#travel_tbl').hide();
            console.log(data);
             $("iframe").attr("src", "about:blank");
            window.resolveFileUrl(data.ticket[0]["document_path"] + "/" + data.ticket[0]["document_name"]).then(function(url) {
                $("iframe").attr("src", url);
            });
            if (data.ticket[0].req_podate != null) {
                $("#vendorcodediv").show();
                $("#vendornamediv").show();
                $("#podatediv").show();
                $("#ponodiv").show();

                $("#po_date").val(data.ticket[0].req_podate);
                $("#po_number").val(data.ticket[0].req_ponumber);
                $("#vendor_code").val(data.ticket[0].req_povendorcode);
                $("#vendor_name").val(data.ticket[0].req_povendorname);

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
            $("#fspending_ticketid").text(data.ticket[0]["ticket_id"]);
            $("#ird").text(data.ird);
            $("#lfd").text(data.lfd);
            $("#invoice_date_ba").text(data.ticket[0]["invoice_date"]);
            $("#ticket_number_fs").text(data.ticket[0]["ticket_id"]);
            $("#ticket_id_fs").val(data.ticket[0]["id"]);

            $("#scanner_id").text(data.scanner);
            $("#business_Maker_id").text(data.bm);
            $("#invoice_typefs").text(data.invoice_type);
            if (data.ticket[0]["ba_id"] != null) {
                $("#ba_div").show();
                $("#ba_id").text(data.ba_name);
            } else {
                $("#ba_div").hide();
            }
            $("#category_id").text(data.category_name);
            $("#ticket_id_ba").text(data.ticket[0]["ticket_id"]);
            $("#ticket_number_ba").text(data.ticket[0]["ticket_id"]);
            if (data.bh_name != "") {
                $("#bh_data").show();
                $("#bh_id").text(data.bh_name);
            } else {
                $("#bh_data").hide();
            }
            if (data.ticket[0]["bm_to_fs"]) {
                $("#bm_to_fs_data").show();
                $("#bm_to_fs").text(data.ticket[0]["bm_to_fs"]);
            } else {
                $("#bm_to_fs_data").hide();
            }

            $("#invoice_number_ba").text(data.ticket[0]["invoice_no"]);
            $("#vendor_name").text(data.ticket[0]["invoice_name"]);
            $("#sap_po_ba").text(data.ticket[0]["sap_no"]);
            $("#sap_grn").text(data.ticket[0]["sap_grn"]);
            $("#vendor_code_ba").text(data.ticket[0]["vendor_code"]);
            $("#sap_ir_ba").text(data.ticket[0]["sap_ir"]);
            $("#invoice_amount_ba").text(data.ticket[0]["invoice_amount"]);

            if (data.ticket[0]["scanner_gst_applicable"] == "1") {
                $("#vendorgst_fs").text("YES");
            } else {
                $("#vendorgst_fs").text("NO");
            }

            if (data.ticket[0]["po_type"] == 2) {
                $(".po_type").hide();
                $(".non_po_type").show();
            } else {
                $(".po_type").show();
                $(".non_po_type").hide();
            }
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
            $("#sap_no_number").text(data.ticket[0]["sap_po"]);
            $("#sap_grn_number").text(data.ticket[0]["sap_grn"]);
            $("#gl_code").text(data.ticket[0]["gl_code"]);
            $("#cost_center").text(data.ticket[0]["cost_center"]);
            $("#vendor_code").text(data.ticket[0]["vendor_code"]);
            $("#sap_ir").text(data.ticket[0]["sap_ir"]);

        },
    });
}

function edit_checkbox(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#ChecklistModal_financesorter").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoice_details_financesorter",
        type: "get",
        success: function (data) {
            $("#checklist_ticket_number").text(data.ticket[0]["ticket_id"]);
            $("#checkbox_ticket_id").val(data.ticket[0]["id"]);
        },
    });
}

$("#financesorter_checklist_form").submit(function (e) {
    var isvalid1 = $("#financesorter_checklist_form").valid();
    if (isvalid1) {
        e.preventDefault();
        $.ajax({
            method: "post",
            url: "save_checklist_financesorteruser",
            data: $("#financesorter_checklist_form").serialize(),
            success: function (data) {
                console.log(data);
                $("#ChecklistModal_financesorter").modal("hide");
            },
        });
    }
});

$("#finanace_sorter_form").submit(function (e) {
    e.preventDefault();
    var isvalid1 = $("#assign_user_fm").val();
    if (isvalid1 == null) {
        Swal.fire({
            icon: "info",
            text: "Please check the fields !!!",
        });
    }else{
        var tempcsrf = $("#csrf_token").val();
        $("#AssigninvoiceModal_financesorter").modal("hide");
        Swal.fire({
            icon: "warning",
            title: "Are you sure to Submit this Invoice !",
            text: "Enter Your Remark(Optional)",
            input: "text",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Submit it!",
        }).then((result) => {
            if (result.isConfirmed) {
                var feedback = result.value;
                $.ajax({
                    method: "post",
                    url: "fs_approve",
                    data: {
                        _token: tempcsrf,
                        auth_id: $("#auth_id").val(),
                        ticket_id: $("#ticket_id_fs").val(),
                        fc_user: $("#assign_user_fc").val(),
                        fm_user: $("#assign_user_fm").val(),
                        feedback: feedback,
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

                        var table12 = $("#finance_sorter_table").DataTable();
                        table12.ajax.reload();
                        window.location.reload();
                    },
                });
            }
        });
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
function deletereaso() {
    if ($("#deletereason").val() == "others") {
        $("#reason").show();
    } else {
        $("#reason").hide();
    }
}
$("#finanace_sorter_revert").click(function (e) {
    e.preventDefault();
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
                    url: "fs_reject",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id_fs").val(),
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
                        $("#AssigninvoiceModal_financesorter").modal("hide");

                        var table12 = $("#finance_sorter_table").DataTable();
                        table12.ajax.reload();
                        window.location.reload();
                    },
                });
            }
        }
    });
});
