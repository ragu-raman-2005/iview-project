$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();
    var table1 = $("#finance_checker_table").DataTable({
        scrollX: true,
        order: [1, "Desc"],
        pageLength: 10,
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
            url: "processing_invoice_finance_checker",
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
    $("#finanace_manger_form").validate();
});

function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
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
    $("#finanace_manger_form").trigger("reset");
    $("#cab_division").empty();
    $("#flight_division").empty();
    $("#train_division").empty();
    $("#hotel_division").empty();
    $("#emp_division").empty();
    $("#AssigninvoiceModal_financechecker").modal("show");
    $("#processstatus").val("");
    $("#sap_posting_date").val("");
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoice_details_financechecker",
        type: "get",
        success: function (data) {
            $('#travel_tbl').hide();

            $("iframe").attr("src", "about:blank");
            window.resolveFileUrl(data.ticket[0]["document_path"] + "/" + data.ticket[0]["document_name"]).then(function(url) {
                $("iframe").attr("src", url);
            });
            if (data.ticket[0].req_podate != null) {
                $("#fm_vendorcodediv").show();
                $("#fm_vendornamediv").show();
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
            $("#fcpending_ticketid").text(data.ticket[0]["ticket_id"]);
            $("#invoice_date_fc").text(data.ticket[0]["invoice_date"]);
            $("#ird").text(data.ird);
            $("#lfd").text(data.lfd);
            $("#scanner_id").text(data.scanner);
            $("#business_Maker_id").text(data.bm);
            if (data.ticket[0]["ba_id"] != null) {
                $("#ba_div").show();
                $("#ba_id").text(data.ba_name);
            } else {
                $("#ba_div").hide();
            }
            $("#fs_id").text(data.fs_name);
            $("#fm_id").text(data.fm_name);
            $("#category_id").text(data.category_name);
            $("#ticket_id_ba").text(data.ticket[0]["ticket_id"]);
            $("#invoice_number_fc").text(data.ticket[0]["ticket_id"]);
            $("#invoice_typefc").text(data.invoice_type);
            if (data.ticket[0]["scanner_gst_applicable"] == "1") {
                $("#vendorgst_fc").text("YES");
            } else {
                $("#vendorgst_fc").text("NO");
            }
            if (data.checklist == true) {
                $(".form_ticket_assign_submit").prop("disabled", false);
                $("#checklist_not_filled_error").hide();
            } else {
                $(".form_ticket_assign_submit").prop("disabled", true);
                $("#checklist_not_filled_error").show();
            }
            if (data.bh_name !== "") {
                $("#bh_data").show();
                $("#bh_id").text(data.bh_name);
            } else {
                $("#bh_data").hide();
            }
            if (data.ticket[0]["po_type"] == 2) {
                $(".po_type").hide();
                $(".non_po_type").show();
            } else {
                $(".po_type").show();
                $(".non_po_type").hide();
            }
            if (data.ticket[0]["fm_remark"] != null) {
                $("#fm_remark_data").show();
                $("#fm_remark").text(data.ticket[0]["fm_remark"]);
            } else {
                $("#fm_remark_data").hide();
            }
            if (data.ticket[0]["fs_to_fc"] != null) {
                $("#fs_to_fc_data").show();
                $("#fs_to_fc").text(data.ticket[0]["fs_to_fc"]);
            } else {
                $("#fs_to_fc_data").hide();
            }
            if (data.ticket[0]["fm_to_fc"] != null) {
                $("#fm_to_fc_data").show();
                $("#fm_to_fc").text(data.ticket[0]["fm_to_fc"]);
            } else {
                $("#fm_to_fc_data").hide();
            }
            if(data.ticket[0].req_type == 3){
                $('#travel_tbl').show();
               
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
                if(data.ticket[0].req_emp_id){
                    var emp_details = data.ticket[0].req_emp_id;
                    var emp_details_json = JSON.parse(emp_details);

                    $.each(emp_details_json, function (index, value) {
                       
                        $("#emp_division").append(
                            ("<input type='text' class='form-control' id='req_emp_list' value='"+value+ "' name='req_emp_list' placeholder='Enter Employee' value='' readonly  ></input>") 
                        );
                    });
                }else{
                    $("#emp_division").append(
                        ("<span>NA</span>") 
                     );
                }
            }
            $("#gl_code").text(data.ticket[0]["gl_code"]);
            $("#cost_center").text(data.ticket[0]["cost_center"]);
            $("#ticket_id_fc").text(data.ticket[0]["ticket_id"]);
            $("#sap_po_fc").text(data.ticket[0]["sap_po"]);
            $("#sap_grn").text(data.ticket[0]["sap_grn"]);
            $("#vendor_code_fc").text(data.ticket[0]["vendor_code"]);
            $("#vendor_name").text(data.ticket[0]["invoice_name"]);
            $("#sap_ir_fc").text(data.ticket[0]["sap_ir"]);
            $("#invoice_amount_fc").text(data.ticket[0]["invoice_amount"]);
            $("#invoice_date_fc").text(data.ticket[0]["invoice_date"]);
            $("#ticket_id_fc").val(data.ticket[0]["id"]);
            $("#sap_ref").text(data.ticket[0]["sap_ref"]);
            $("#ticket_number_fc").text(data.ticket[0]["ticket_id"]);
        },
    });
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

function edit_checkbox(arg) {
    $("#ChecklistModal_financechecker").modal("show");
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoices_detailsfc",
        type: "get",
        success: function (data) {
            console.log(data.checklist);
            $("#checklist_exist").html(data.checklist);
            $("#checklist_ticket_number").text(data.ticket["ticket_id"]);
            $("#checkbox_ticket_id").val(data.ticket["id"]);
        },
    });
}

$("#financechecker_checklist_form").submit(function (e) {
    e.preventDefault();
    $.ajax({
        method: "post",
        url: "save_checklist_financecheckeruser",
        data: $("#financechecker_checklist_form").serialize(),
        success: function (data) {
            console.log(data);
            var table12 = $("#finance_checker_table").DataTable();
            window.location.reload();
            table12.ajax.reload();
            $("#ChecklistModal_financechecker").modal("hide");
        },
    });
});

$("#finanace_checker_approve").click(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    var isvalid1 = $("#finanace_manger_form").valid();

    if (isvalid1) {
        Swal.fire({
            icon: "warning",
            title: "Are you sure to Assign this Invoice !",
            text: "Enter Your Feedback",
            input: "text",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Assign it!",
        }).then((result) => {
            if (result.isConfirmed) {
                var feedback = result.value;
                if (
                    $("#processstatus").find("option:selected").text() != null
                ) {
                    $.ajax({
                        method: "post",
                        url: "fc_approve",
                        data: {
                            _token: tempcsrf,
                            auth_id: $("#auth_id").val(),
                            ticket_id: $("#ticket_id_fc").val(),
                            fp_user: $("#assign_user_qc").val(),
                            processstatus: $("#processstatus")
                                .find("option:selected")
                                .text(),
                            sap_posting_date: $("#sap_posting_date").val(),
                            feedback: feedback,
                        },

                        beforeSend: function () {
                            normal();
                        },
                        success: function (data) {
                            Swal.fire({
                                icon: "success",
                                text: "Invoice Assigned Successfully👍",
                            });

                            var table12 = $(
                                "#finance_checker_table"
                            ).DataTable();
                            table12.ajax.reload();
                         $("#AssigninvoiceModal_financechecker").modal("hide");
                         window.location.reload();

                        },
                    });
                } else {
                    Swal.fire({
                        icon: "info",
                        text: "please check the fields",
                    });
                }
            }
        });
    }
});

$("#revertbtn").on("click", function () {
    var id = $("#ticket_id_fc").val();
    var tempcsrf = $("#csrf_token").val();
    $("#AssigninvoiceModal_financechecker").modal("hide");
    Swal.fire({
        icon: "warning",
        title: "Are you sure to Revert this Invoice !",
        text: "Enter Your Feedback",
        input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Revert it!",
    }).then((result) => {
        if (result.isConfirmed) {
            console.log(result.value);
            var feedback = result.value;

            if (feedback.length == 0) {
                Swal.fire("Please give feedback!");
            } else {
                $.ajax({
                    method: "post",
                    url: "revert_invoice_fc",
                    data: {
                        _token: tempcsrf,
                        id: id,
                        feedback: feedback,
                    },

                    beforeSend: function () {
                        normal();
                    },
                });
                var table12 = $("#finance_checker_table").DataTable();
                table12.ajax.reload();
                window.location.reload();
            }
        }
    });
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
    var tempcsrf = $("#csrf_token").val();
    $("#tracktimeline").html("");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: id,
        },
        url: "activity",
        type: "get",
        success: function (data) {
            $("#myActivityModal").modal("show");
            $("#myactivityticket_numbers").text(id1);
            $("#tracktimeline").html(data.tracktimeline);
        },
    });
}
