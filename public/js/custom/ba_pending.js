$(document).ready(function () {
    // Fix: Allow SweetAlert2 input to receive focus when Bootstrap modal is present
    $.fn.modal.Constructor.prototype._enforceFocus = function() {};

    $("#ba_checklist_form").validate();
    var tempcsrf = $("#csrf_token").val();
    var table1 = $("#bussiness_approver_table").DataTable({
        scrollX: true,
        order: [1, "asc"],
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
            url: "get-tickets_bauser",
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
            // {
            //     data: "received_at",
            //     name: "received_at",
            // },

            {
                data: "action",
                name: "action",
            },
            {
                data: "status",
                name: "status",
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

function view_invoice1() {
    $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
}

function view_invoice(arg, arg1) {
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}
// function view_invoice(arg, arg1) {
//     var ttt = "" + window.location.href;
//     str = ttt.replace(/index.php.*$/, "");
//     var uuu = "" + str + "/" + arg;
//     console.log(uuu);
//     $("iframe").attr("src", uuu);
// }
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

function edit_invoice(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#AssigninvoiceModal_businessapprover").modal("show");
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
        url: "get_invoice_details_bauser",
        type: "get",
        success: function (data) {
            console.log(data);
            $('#travel_tbl').hide();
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
            $("#bapending_ticketid").text(data.ticket[0]["ticket_id"]);
            $("#ird").text(data.ird);
            $("#lfd").text(data.lfd);
            $("#scanner_id").text(data.scanner);
            $("#business_Maker_id").text(data.bm);
            $("#category_id").text(data.category_name);
            $("#ticket_id_ba").text(data.ticket[0]["ticket_id"]);
            $("#ticket_number_ba").text(data.ticket[0]["ticket_id"]);

            $("#invoice_number_ba").text(data.ticket[0]["invoice_no"]);
            $("#vendor_name").text(data.ticket[0]["invoice_name"]);
            $("#sap_po_ba").text(data.ticket[0]["sap_no"]);
            $("#sap_grn").text(data.ticket[0]["sap_grn"]);
            $("#vendor_code_ba").text(data.ticket[0].vendor_code);
            $("#vendor_name_ba").text(data.ticket[0]["vendor_name"] != null
                    ? data.ticket[0]["vendor_name"]
                    : data.ticket[0]["vendorname"]);
            $("#sap_ir_ba").text(data.ticket[0]["sap_ir"]);
            $("#invoice_amount_ba").text(data.ticket[0]["invoice_amount"]);
            $("#invoice_typeba").text(data.invoice_type);
            $("#busniness_head").html(data.select_bh);
            if (data.ticket[0]["scanner_gst_applicable"] == "1") {
                $("#vendorgst_ba").text("YES");
            } else {
                $("#vendorgst_ba").text("NO");
            }

            if (data.budget == true && data.ticket[0]["bh_to_bm"] == null) {
                if((data.ticket[0]["approval_type"] == 2 && data.ticket[0]["category_id"] == 3)||(data.ticket[0]["approval_type"] == 2 && data.ticket[0]["category_id"] == 3)){
                    $("#bh_box").hide();
                }else{
                    $("#bh_box").show();
                }
            } else if (
                data.ticket[0]["bh_to_bm"] != null &&
                data.budget == true
            ) {
                $("#bh_box").hide();
            } else {
                $("#bh_box").hide();
            }


            if (data.saplbudget == true )
            {
                if((data.ticket[0]["approval_type"] == 2 && data.ticket[0]["category_id"] == 3)||(data.ticket[0]["approval_type"] == 2 && data.ticket[0]["category_id"] == 3)){
                    $("#bh_box").hide();
                }else{
                    $("#bh_box").show();
                }
            } else if(data.saplbudget == false ){
                $("#bh_box").hide();
            }

            // if (data.media_type = 1) {
            //     $("#bh_box").hide();
            // }

            // if (data.media_type = 2) {
            //     $("#bh_box").hide();
            // }

            if((data.budget == true && data.ticket[0]["bh_to_bm"] == null)&&data.media_type == null){
                if((data.ticket[0]["approval_type"] == 2 && data.ticket[0]["category_id"] == 3)||(data.ticket[0]["approval_type"] == 2 && data.ticket[0]["category_id"] == 3)){
                    $("#bh_box").hide();
                }else{
                    $("#bh_box").show();
                }
            } 
            if (data.ticket[0]["ba_reason"]) {
                $("#ba_reject_remark").show();
                $("#ba_reject_remark_data").text(data.ticket[0]["ba_reason"]);
            }
            if (data.ticket[0]["bh_remark"]) {
                $("#bh_reject_remark").show();
                $("#bh_reject_remark_data").text(data.ticket[0]["bh_remark"]);
            }
            if (data.ticket[0]["bm_remark"]) {
                $("#bm_remark_data").show();
                $("#bm_remark").text(data.ticket[0]["bm_remark"]);
            } else {
                $("#bm_remark_data").hide();
            }
            if (data.ticket[0]["bh_reason"] || data.ticket[0]["bh_to_bm"]) {
                $("#bh_reason_data").show();
                $("#ba_reason_data").show();
                $("#bh_reason").text(data.ticket[0]["bh_to_bm"]);
            } else {
                $("#bh_reason_data").hide();
                $("#ba_reason_data").hide();
            }
            if (data.ticket[0]["bm_to_ba"]) {
                $("#bm_to_ba_data").show();
                $("#bm_to_ba").text(data.ticket[0]["bm_to_ba"]);
            } else {
                $("#bm_to_ba_data").hide();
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
            }
            $("#invoice_date_ba").text(data.ticket[0]["invoice_date"]);
            $("#ticket_number_ba").text(data.ticket[0]["ticket_id"]);
            $("#ticket_id_bm").val(data.ticket[0]["id"]);
            $("#request_from").val(data.requestor["request_from"]);
            $("#bill_emp").val(data.requestor["emp_bill"]);
            $("#com_emp").val(data.requestor["emp_com"]);
            $("#dep_emp").val(data.requestor["emp_dep"]);
            $("#id_emp").val(data.requestor["emp_id"]);
        },
    });
}

$("#ba_approve").click(function (e) {
    var tempcsrf = $("#csrf_token").val();
    e.preventDefault();

    $("#AssigninvoiceModal_businessapprover").modal("hide");
    var bm_reason = $("#bm_reason").val();
    var reason;
    if (bm_reason) {
        reason = bm_reason;
    } else {
        reason = "";
    }

    Swal.fire({
        icon: "warning",
        title: "Are You Sure You want to Approve!!!",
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
                url: "ba_approve",
                data: {
                    _token: tempcsrf,
                    auth_id: $("#auth_id").val(),
                    ticket_id: $("#ticket_id_bm").val(),
                    fs_user: $("#assign_user_ba").val(),
                    bh_user: $("#bh_value").val(),
                    bm_reason: reason,
                    feedback: feedback,
                },

                beforeSend: function () {
                    normal();
                },
                success: function (data) {
                    Swal.fire({
                        icon: "success",
                        text: "Invoice Approved Successfully👍",
                    }).then(function () {
                        location.reload();
                    });

                    $("#AssigninvoiceModal_businessapprover").modal("hide");
                    var table12 = $("#bussiness_approver_table").DataTable();
                    table12.ajax.reload();
                    $("iframe").attr("src", "");
                },
            });
        }
    });
});

$("#ba_reject").click(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    var id = $("#ticket_id_bm").val();
    $("#AssigninvoiceModal_businessapprover").modal("hide");
    Swal.fire({
        icon: "warning",
        title: "Are you sure to Reject this Invoice !",
        text: "Enter Your Feedback",
        input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Reject it!",
    }).then((result) => {
        if (result.isConfirmed) {
            console.log(result.value);
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire("Please give Reason!");
            } else {
                $.ajax({
                    method: "post",
                    method: "post",
                    url: "ba_reject",
                    data: {
                        _token: tempcsrf,
                        auth_id: $("#auth_id").val(),
                        ticket_id: $("#ticket_id_bm").val(),
                        fs_user: $("#assign_user_ba").val(),
                        reason: feedback,
                    },
                    beforeSend: function () {
                        normal();
                    },
                    success: function (data) {
                        Swal.fire({
                            icon: "success",
                            text: "Invoice Reverted Successfully👍",
                        });
                        var table12 = $(
                            "#bussiness_approver_table"
                        ).DataTable();
                        table12.ajax.reload();
                        $("iframe").attr("src", "");
                    },
                });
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
            if(data.approval_type=="1") {
                showing_approval_type="-Pre Approval";
            }else if(data.approval_type=="2") {
                showing_approval_type="-Post Approval";
            }else{
                showing_approval_type="";
            }
            $('#show_approval_type').text(showing_approval_type);
            $("#tracktimeline").html(data.tracktimeline);
        },
    });
}
