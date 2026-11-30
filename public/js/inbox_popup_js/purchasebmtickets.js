$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();

    const q1Btn = document.getElementById("q1file");
    const q2Btn = document.getElementById("q2file");
    const q3Btn = document.getElementById("q3file");
    const q4Btn = document.getElementById("pofile");
    // const q5Btn = document.getElementById("singlefile");
    const q5Btn = document.getElementById("nonquotefile");

    const fileChosen1 = document.getElementById("file-chosen1");
    const fileChosen2 = document.getElementById("file-chosen2");
    const fileChosen3 = document.getElementById("file-chosen3");
    const fileChosen4 = document.getElementById("file-chosen4");
    const fileChosen5 = document.getElementById("file-chosen5");

    q1Btn.addEventListener("change", function () {
        fileChosen1.textContent = this.files[0].name;
    });
    q2Btn.addEventListener("change", function () {
        fileChosen2.textContent = this.files[0].name;
    });
    q3Btn.addEventListener("change", function () {
        fileChosen3.textContent = this.files[0].name;
    });
    q4Btn.addEventListener("change", function () {
        fileChosen4.textContent = this.files[0].name;
    });
    q5Btn.addEventListener("change", function () {
        fileChosen5.textContent = this.files[0].name;
    });
});
var tempcsrf = $("#csrf_token").val();
$("#purchasebmrocess_table").DataTable({
    scrollX: true,
    order: [0, "Desc"],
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
    dom: "Bfrtip",
    buttons: [
        {
            text: "Download",
            extend: "csv",
        },
    ],
    ajax: {
        url: "purchasebmrocess_table",
        type: "get",
        data: {
            _token: tempcsrf,
        },
        beforeSend: function () {},
        error: function (xhr, error, thrown) {
            alert(error);
        },
    },

    columns: [
        {
            data: "ticket_id",
            name: "ticket_id",
        },
        {
            data: "request",
            name: "request",
        },
        {
            data: "ticketfrom",
            name: "ticketfrom",
        },
        {
            data: "billqty",
            name: "billqty",
        },
        {
            data: "vendorquote",
            name: "vendorquote",
        },
        {
            data: "requirement",
            name: "requirement",
        },
        {
            data: "budgetvalue",
            name: "budgetvalue",
        },

        {
            data: "qty",
            name: "qty",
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

function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
}

function edit_invoice_pbm(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#AssigninvoiceModal_pbm").modal("show");
    $("#form_ticket_assign")[0].reset();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "edit_reqform",
        dataType: "json",
        type: "get",
        success: function (data) {
            $("#pobmticket_number").text(data.req_id);
            if ((data.rejected_byscanner == 1 && data.quote1 != null)||(data.rejected_byscanner == 1 && data.nonquote != null)) {
                $("#checkquotecompleted").val(0);
            }
            if (
                (data.rejected_byscanner == null ||
                    data.rejected_byscanner == 0) &&
                data.quote1 != null
            ) {
                $("#checkquotecompleted").val(1);
            }
            if (
                (data.rejected_byscanner == null ||
                    data.rejected_byscanner == 0) &&
                data.quote1 == null
            ) {
                $("#checkquotecompleted").val(2);
            }
            nonquote = "<td>nonquote</td>";
            nonquoteedit = "";

            if (data.nonquote != null) {
                $("#quotationdiv").show();
                $("#quotetype_pbm").show();
                $.map(data.nonquote, function (val, index) {
                    if (index == "file") {
                        if (
                            data.rejected_byscanner == 1 ||
                            (data.rejected_by != null && data.po_date == null)
                        ) {
                            nonquoteedit +=
                                '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-edit view pdf" title="View Attachment" onClick=edit_reqinvoice("nonquote","' +
                                arg +
                                '") ></a>';
                        }
                        
                        nonquote +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '","Non-Quote")></a>' +
                            nonquoteedit +
                            "</td>";
                    } else {
                        if (index == "perprice") {
                            nonquote += "<td ></td>";
                        } else {
                            nonquote += "<td >" + val + "</td>";
                        }
                    }
                });

                $("#perquantity").remove("th");
                $("#nonquoteperprice").remove("td");

                $("#nonquotepbm").show();
                $("#nonquotepbm").html(nonquote);

                $("#quote1rowpbm").hide();
                $("#quote2rowpbm").hide();
                $("#quote3rowpbm").hide();
            } else {
                $("#quotationdiv").show();
                $("#quote1rowpbm").show();
                $("#quote2rowpbm").show();
                $("#quote3rowpbm").show();
                $("#nonquotepbm").hide();

                quote1 = "<td>Quote-1</td>";
                quote2 = "<td>Quote-2</td>";
                edit1 = "";
                edit2 = "";
                edit3 = "";
                $.map(data.quote1, function (val, index) {
                    if (index == "file") {
                        console.log("" + val + "");
                        quote = "quote1";
                        if (
                            data.rejected_byscanner == 1 ||
                            (data.rejected_by != null && data.po_date == null)
                        ) {
                            edit1 +=
                                '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-edit view pdf" title="View Attachment" onClick=edit_reqinvoice("' +
                                quote +
                                '","' +
                                arg +
                                '") ></a>';
                        }
                        quote1 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '") ></a>' +
                            edit1 +
                            "</td>";
                    } else {
                        if (index == "perprice") {
                            quote1 += "";
                        } else {
                            quote1 += "<td>" + val + "</td>";
                        }
                    }
                });

                $.map(data.quote2, function (val, index) {
                    if (index == "file") {
                        quote = "quote2";
                        if (
                            data.rejected_byscanner == 1 ||
                            (data.rejected_by != null && data.po_date == null)
                        ) {
                            edit2 +=
                                '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-edit view pdf" title="View Attachment" onClick=edit_reqinvoice("' +
                                quote +
                                '","' +
                                arg +
                                '") ></a>';
                        }
                        quote2 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '")></a>' +
                            edit2 +
                            "</td>";
                    } else {
                        if (index == "perprice") {
                            quote2 += "";
                        } else {
                            quote2 += "<td>" + val + "</td>";
                        }
                    }
                });

                if (data.quote3 != null) {
                    quote3 = "<td>Quote-3</td>";
                    $.map(data.quote3, function (val, index) {
                        if (index == "file") {
                            quote = "quote3";
                            if (
                                data.rejected_byscanner == 1 ||
                                (data.rejected_by != null &&
                                    data.po_date == null)
                            ) {
                                edit3 +=
                                    '<a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-edit view pdf" title="View Attachment" onClick=edit_reqinvoice("' +
                                    quote +
                                    '","' +
                                    arg +
                                    '") ></a>';
                            }
                            quote3 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                                val +
                                '")></a>' +
                                edit3 +
                                "</td>";
                        } else {
                            if (index == "perprice") {
                                quote3 += "";
                            } else {
                                quote3 += "<td>" + val + "</td>";
                            }
                        }
                    });

                    $("#quote3rowpbm").html(quote3);
                }

                $("#quote1rowpbm").html(quote1);
                $("#quote2rowpbm").html(quote2);
            }

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
            }
            if (data.po_date != null && data.po_number != null) {
                $("#vendorcodediv").show();
                $("#vendornamediv").show();
                $("#podatediv").show();
                $("#ponodiv").show();
                $("#pbmquotediv").show();
                $("#poamountdiv").show();
                $("#vendorgstdiv").show();
                $("#pofilediv").show();
                $("#vendorgstapplicablediv").show();

                if (data.rejected_byscanner != 1 || data.rejected_by != null) {
                    // $('#quote1tr').show();
                    // $('#quote2tr').show();
                    // $('#quote3tr').show();
                    $("#vendorcodediv").hide();
                    $("#vendornamediv").hide();
                    $("#vendorgstdiv").hide();
                    $("#podatediv").hide();
                    $("#ponodiv").hide();
                    // $('#pbmquotediv').hide();
                    $("#poamountdiv").hide();
                    $("#pofilediv").hide();
                    $("#vendorgstapplicablediv").hide();
                }
                $("#vendorcodediv").show();
                $("#vendornamediv").show();
                $("#podatediv").show();
                $("#ponodiv").show();
                $("#pbmquotediv").show();
                $("#poamountdiv").show();
                $("#vendorgstdiv").show();
                $("#pofilediv").show();
                $("#vendorgstapplicablediv").show();
            } else {
                $("#nonquotetr").hide();

                if (data.final_quote != null) {
                    if (
                        data.rejected_byscanner == 1 ||
                        data.rejected_by != null
                    ) {
                        // $('#quote1tr').show();
                        // $('#quote2tr').show();
                        // $('#quote3tr').show();
                        $("#vendorcodediv").hide();
                        $("#vendornamediv").hide();
                        $("#podatediv").hide();
                        $("#ponodiv").hide();
                        $("#pbmquotediv").show();
                        $("#poamountdiv").hide();
                        $("#vendorgstdiv").hide();
                        $("#pofilediv").hide();
                        $("#vendorgstapplicablediv").hide();
                    } else {
                        $("#quote1tr").hide();
                        $("#quote2tr").hide();
                        $("#quote3tr").hide();

                        $("#quotationtypetr").hide();

                        $("#vendorcodediv").show();
                        $("#vendornamediv").show();
                        $("#podatediv").show();
                        $("#ponodiv").show();
                        $("#pbmquotediv").show();
                        $("#poamountdiv").show();
                        $("#vendorgstdiv").show();
                        $("#pofilediv").show();
                        $("#vendorgstapplicablediv").show();
                    }
                } else {
                    $("#quote1tr").hide();
                    $("#quote2tr").hide();
                    $("#quote3tr").hide();

                    // $("#nonquotetr").show();
                    $("#quotationtypetr").show();

                    $("#vendorcodediv").hide();
                    $("#vendornamediv").hide();
                    $("#poamountdiv").hide();
                    $("#podatediv").hide();
                    $("#ponodiv").hide();
                    $("#pbmquotediv").hide();
                    $("#vendorgstdiv").hide();
                    $("#pofilediv").hide();
                    $("#vendorgstapplicablediv").hide();
                }
            }
            $("#requestor_name_pbm").val(data.assigned_to);
            $("#ticket_id_pbm").val(data.id);
            $("#request_name_pbm").val(data.request);
            $("#bill_qty_pbm").val(data.bill_qty);
            $("#vendor_quote_pbm").val(data.vendorquote);
            $("#requirement_pbm").val(data.requirement);
            $("#budget_value_pbm").val(data.budget_value);
            $("#qty_pbm").val(data.qty);
            $("#department_pbm").val(data.department);
            $("#request_from_pbm").val(data.request_from);

            // $("#quotationtypetr").hide();
            $("#po_date_pbm").val(data.po_date);
            $("#po_number_pbm").val(data.po_number);
            $("#vendor_code_pbm").val(data.vendor_code);
            $("#vendor_name_pbm").val(data.vendor_name);
            $("#vendor_poamount_pbm").val(data.vendor_amount);
            $("#quotetype_pbm").val(data.quote_type);
            // $('#quoterow').html(quote);

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
            }

            // if (data.rejected_byscanner == null) {

            if (data.final_quote == "quote1") {
                $("#quote1rowpbm").css("background-color", "lightgreen");
            }
            if (data.final_quote == "quote2") {
                $("#quote2rowpbm").css("background-color", "lightgreen");
            }
            if (data.final_quote == "quote3") {
                $("#quote3rowpbm").css("background-color", "lightgreen");
            }
            // }
        },
    });
}

$("#form_ticket_assign_purchasebm").submit(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
     if ($("#checkquotecompleted").val() == 2) {
        var fd = new FormData(this);
        fd.append("_token", $("#csrf_token").val());
        if ($("#quotetype_pbm").val() == null) {
            Swal.fire("Fields required!");
        }

        if ($("#quotetype_pbm").val() == 1) {
            if (
                $("#q1quantity").val() == "" ||
                $("#q2quantity").val() == "" ||
                $("#q1value").val() == "" ||
                $("#q2value").val() == "" ||
                $("#q1file").val() == "" ||
                $("#q2file").val() == "" ||
                $("#q1brand").val() == "" ||
                $("#q2brand").val() == ""
            ) {
                Swal.fire("Fields required!");
            } else {
                Swal.fire({
                    icon: "warning",
                    title: "Are You Sure You want to Approve!!!",
                    text: "Give Your Remark(Optional)",
                    input: "text",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Approve it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        var feedback = result.value;
                        fd.append("feedback", feedback);

                        // if (feedback.length == 0) {
                        //     Swal.fire("Please give Reason!");
                        // } else {
                            $.ajax({
                                method: "post",
                                url: "pbm_approve",
                                data: fd,
                                dataType: "JSON",
                                processData: false,
                                cache: false,
                                contentType: false,
                                beforeSend: function () {
                                    $("#AssigninvoiceModal_pbm").modal("hide");
                                    normal();
                                },
                                success: function (data) {
                                    console.log(data);
                                    $("#AssigninvoiceModal_pbm").modal("hide");

                                    Swal.fire({
                                        icon: "success",
                                        text: "Approved Successfully👍",
                                    });
                                    var table1 = $(
                                        "#purchasebmrocess_table"
                                    ).DataTable();
                                    table1.ajax.reload();
                                    window.location.reload();
                                },
                            });
                        // }
                    }
                });
            }
        } else if (($("#quotetype_pbm").val() == 2)&&($("#po_date_pbm").val()=='')) {
             if (
                // $("#nonquotequantity").val() == "" ||
                $("#nonquotebrand").val() == "" ||
                $("#nonquotevalue").val() == "" ||
                $("#nonquotefile").val() == ""
                // ||
                // $("#po_date").val() == "" ||
                // $("#po_number").val() == "" ||
                // $("#vendor_code").val() == "" ||
                // $("#vendor_name").val() == "" ||
                // $("#vendor_gst").val() == "" ||
                // $("#vendor_poamount").val() == "" ||
                // $("#pofile").val() == ""
            ) {
                Swal.fire("Fields required!");
            } else {
                Swal.fire({
                    icon: "warning",
                    title: "Are You Sure You want to Approve!!!",
                    text: "Give Your Remark(Optional)",
                    input: "text",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Approve it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        var feedback = result.value;
                        fd.append("feedback", feedback);

                        // if (feedback.length == 0) {
                        //     Swal.fire("Please give Reason!");
                        // } else {
                        $.ajax({
                            method: "post",
                            url: "pbm_approve",
                            data: fd,
                            dataType: "JSON",
                            processData: false,
                            cache: false,
                            contentType: false,
                            beforeSend: function () {
                                $("#AssigninvoiceModal_pbm").modal("hide");
                                normal();
                            },
                            success: function (data) {
                                console.log(data);
                                $("#AssigninvoiceModal_pbm").modal("hide");

                                Swal.fire({
                                    icon: "success",
                                    text: "Approved Successfully👍",
                                });
                                var table1 = $(
                                    "#purchasebmrocess_table"
                                ).DataTable();
                                table1.ajax.reload();
                                window.location.reload();
                            },
                        });
                        //}
                    }
                });
            }
        } else {


            if (
                // $("#nonquotequantity").val() == "" ||
                $("#po_date_pbm").val() == "" ||
                $("#po_number_pbm").val() == "" ||
                $("#vendor_code_pbm").val() == "" ||
                $("#vendor_name_pbm").val() == "" ||
                $("#vendor_gst").val() == "" ||
                $("#vendor_code_pbm").val() == "" ||
                $("#pofile").val() == ""
            ) {
                Swal.fire("Fields required!");
            } else {
                Swal.fire({
                    icon: "warning",
                    title: "Are You Sure You want to Approve!!!",
                    text: "Give Your Remark(Optional)",
                    input: "text",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Approve it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        var feedback = result.value;
                        fd.append("feedback", feedback);

                        // if (feedback.length == 0) {
                        //     Swal.fire("Please give Reason!");
                        // } else {
                        $.ajax({
                            method: "post",
                            url: "pbm_approve",
                            data: fd,
                            dataType: "JSON",
                            processData: false,
                            cache: false,
                            contentType: false,
                            beforeSend: function () {
                                $("#AssigninvoiceModal_pbm").modal("hide");
                                normal();
                            },
                            success: function (data) {
                                console.log(data);
                                $("#AssigninvoiceModal_pbm").modal("hide");

                                Swal.fire({
                                    icon: "success",
                                    text: "Approved Successfully👍",
                                });
                                var table1 = $(
                                    "#purchasebmrocess_table"
                                ).DataTable();
                                table1.ajax.reload();
                                window.location.reload();
                            },
                        });
                        //}
                    }
                });
            }
        }
    }

    if ($("#checkquotecompleted").val() == 1) {
        if (
            $("#po_date_pbm").val() == "" ||
            $("#po_number_pbm").val() == "" ||
            $("#vendor_code_pbm").val() == "" ||
            $("#vendor_name_pbm").val() == "" ||
            $("#vendor_gst").val() == "" ||
            $("#pofile").val() == ""
        ) {
            Swal.fire("Fields required!");
        } else {
            var fd = new FormData(this);
            fd.append("_token", $("#csrf_token").val());
            Swal.fire({
                icon: "warning",
                title: "Are You Sure You want to Approve!!!",
                text: "Give Your Remark(Optional)",
                input: "text",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Approve it!",
            }).then((result) => {
                if (result.isConfirmed) {
                    var feedback = result.value;
                    fd.append("feedback", feedback);
                    // if (feedback.length == 0) {
                    //         Swal.fire('Please give Reason!')
                    //     } else {
                    $.ajax({
                        method: "post",
                        url: "pbm_approve",
                        data: fd,
                        dataType: "JSON",
                        processData: false,
                        cache: false,
                        contentType: false,
                        beforeSend: function () {
                            $("#AssigninvoiceModal_pbm").modal("hide");
                            normal();
                        },
                        success: function (data) {
                            if (data == 1) {
                                $("#AssigninvoiceModal_pbm").modal("hide");

                                Swal.fire({
                                    icon: "success",
                                    text: "Approved Successfully👍",
                                });
                                var table1 = $(
                                    "#purchasebmrocess_table"
                                ).DataTable();
                                table1.ajax.reload();
                                window.location.reload();
                            } else {
                                $("#AssigninvoiceModal_pbm").modal("hide");

                                Swal.fire({
                                    icon: "danger",
                                    text: "Not Approved ",
                                });
                                var table1 = $(
                                    "#purchasebmrocess_table"
                                ).DataTable();
                                table1.ajax.reload();
                                window.location.reload();
                            }
                        },
                    });
                }
            });
        }
    }
    if ($("#checkquotecompleted").val() == 0) {
        var fd = new FormData(this);
        fd.append("_token", $("#csrf_token").val());
        Swal.fire({
            icon: "warning",
            title: "Are You Sure You want to Approve!!!",
            text: "Give Your Remark(Optional)",
            input: "text",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Approve it!",
        }).then((result) => {
            if (result.isConfirmed) {
                var feedback = result.value;
                fd.append("feedback", feedback);

                // if (feedback.length == 0) {
                //         Swal.fire('Please give Reason!')
                //     } else {
                $.ajax({
                    method: "post",
                    url: "pbm_approve",
                    data: fd,
                    dataType: "JSON",
                    processData: false,
                    cache: false,
                    contentType: false,
                    beforeSend: function () {
                        $("#AssigninvoiceModal_pbm").modal("hide");
                        normal();
                    },
                    success: function (data) {
                        if (data == 1) {
                            $("#AssigninvoiceModal_pbm").modal("hide");

                            Swal.fire({
                                icon: "success",
                                text: "Approved Successfully👍",
                            });
                            var table1 = $(
                                "#purchasebmrocess_table"
                            ).DataTable();
                            table1.ajax.reload();
                            window.location.reload();
                        } else {
                            $("#AssigninvoiceModal_pbm").modal("hide");

                            Swal.fire({
                                icon: "danger",
                                text: "Not Approved ",
                            });
                            var table1 = $(
                                "#purchasebmrocess_table"
                            ).DataTable();
                            table1.ajax.reload();
                            window.location.reload();
                        }
                    },
                });
            }
        });
    }
    if ($("#checkquotecompleted").val() == "") {
        Swal.fire("Fields required!");
    }
});

$("#pbm_reject").click(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    // if ($("#quotetype_pbm").val() == null) {
    //     Swal.fire("Fields required!");
    // } else {
    Swal.fire({
        icon: "warning",
        title: "Are You Sure You want to Reject!!!",
        text: "Give Your Remark(Must)",
        input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Reject it!",
    }).then((result) => {
        if (result.isConfirmed) {
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire("Please give Reason!");
            } else {
                $.ajax({
                    method: "post",
                    url: "pbm_rejectrequest",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id_pbm").val(),
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        $("#AssigninvoiceModal_pbm").modal("hide");
                        normal();
                    },
                    success: function (data) {
                        console.log(data);
                        $("#AssigninvoiceModal_pbm").modal("hide");

                        Swal.fire({
                            icon: "Rejected",
                            text: "Approved Successfully👍",
                        });
                        location.reload();
                    },
                });
            }
        }
    });
    // }
});

function view_invoice(arg) {
    $("#myModal").modal("show");
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}

function edit_checkbox(arg) {
    $("#ChecklistModal_businessmanager").modal("show");
    $("#bm_checklist_form").trigger("reset");
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoices_detailspobm",
        type: "get",
        success: function (data) {
            if (data.checklist.length !== 0) {
                $("#checklist_not_exist").hide();
                $("#checklist_exist").html(data.checklist);
            } else {
                $("#checklist_not_exist").show();
                $("#checklist_exist").html("");
            }
            $("#checklist_ticket_number").text(data.ticket["ticket_id"]);
            $("#checkbox_ticket_id").val(data.ticket["id"]);
            if (data.ticket["pobm_checklist"] == 1) {
                $("#checklistmodalfooter").attr("style", "display:none");
            }
        },
    });
}

function edit_reqinvoice(id, ticketid) {
    $("#myrequestorModal").modal("show");
    $("#reqticketid").val(ticketid);
    $("#quotenumber").text(id);
    $("#quotenumberreq").val(id);
}

$("#editreq_quoteform").submit(function (e) {
    e.preventDefault();
    var arg = $("#reqticketid").val();
    var formData = new FormData($(this)[0]);
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        method: "post",
        url: "edit_reqquote",
        data: formData,
        cache: false,
        contentType: false,
        processData: false,
        success: function (data) {
            console.log(data);
            if (data != "") {
                $("#myrequestorModal").modal("hide");
                quote1 = "<td>Quote-1</td>";
                quote2 = "<td>Quote-2</td>";
                quote3 = "<td>Quote-3</td>";
                nonquote = "<td>Non-Quote</td>";

                $.map(data.quote1, function (val, index) {
                    console.log(index);
                    if (index == "file") {
                        console.log("" + val + "");
                        quote = "quote1";
                        quote1 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '") ></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-edit view pdf" title="View Attachment" onClick=edit_reqinvoice("' +
                            quote +
                            '","' +
                            arg +
                            '") ></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote1 += "";
                        } else {
                            quote1 += "<td>" + val + "</td>";
                        }
                    }
                });
                $.map(data.quote2, function (val, index) {
                    if (index == "file") {
                        quote = "quote2";
                        quote2 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '")></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-edit view pdf" title="View Attachment" onClick=edit_reqinvoice("' +
                            quote +
                            '","' +
                            arg +
                            '") ></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote2 += "";
                        } else {
                            quote2 += "<td>" + val + "</td>";
                        }
                    }
                });
                $.map(data.quote3, function (val, index) {
                    if (index == "file") {
                        quote = "quote3";

                        quote3 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '")></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-edit view pdf" title="View Attachment" onClick=edit_reqinvoice("' +
                            quote +
                            '","' +
                            arg +
                            '") ></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote3 += "";
                        } else {
                            quote3 += "<td>" + val + "</td>";
                        }
                    }
                });
                $.map(data.nonquote, function (val, index) {
                    if (index == "file") {
                        quote = "nonquote";

                        nonquote +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '")></a><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-edit view pdf" title="View Attachment" onClick=edit_reqinvoice("' +
                            quote +
                            '","' +
                            arg +
                            '") ></a></td>';
                    } else {
                        if (index == "perprice") {
                            nonquote += "";
                        } else {
                            nonquote += "<td>" + val + "</td>";
                        }
                    }
                });

                $("#quote1rowpbm").html(quote1);
                $("#quote2rowpbm").html(quote2);
                $("#quote3rowpbm").html(quote3);
                $("#nonquotepbm").html(nonquote);
            }
            $("#editreq_quoteform")[0].reset();

            // location.reload();
        },
        error: function (data) {},
    });
});

$("#po_number_pbm").change(function () {
    var tempcsrf = $("#csrf_token").val();
    if ($("#po_number_pbm").val() != "") {
        $.ajax({
            method: "get",
            url: "checkponumber",
            data: {
                _token: tempcsrf,
                ponumber: $("#po_number_pbm").val(),
            },
            success: function (data) {
                if (data == 0) {
                    $("#ponumberstatus").text("PO Available");
                    $("#ponumberstatus").css({
                        color: "green",
                    });
                } else {
                    $("#ponumberstatus").text("Sorry,PO Already Exists");
                    $("#ponumberstatus").css({
                        color: "red",
                    });
                }
            },
        });
    }
});

$("#bm_checklist_form").submit(function (e) {
    var isvalid1 = $("#bm_checklist_form").valid();
    if (isvalid1) {
        $("#ChecklistModal_businessmanager").modal("hide");
        e.preventDefault();
        $.ajax({
            method: "post",
            url: "save_checklist_pobmuser",
            data: $("#bm_checklist_form").serialize(),
            success: function (data) {
                console.log(data);
                var table12 = $("#purchasebmrocess_table").DataTable();
                table12.ajax.reload();
                window.location.reload();
            },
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
    var tempcsrf = $("#csrf_token").val();
    $("#tracktimeline").html("");
    $.ajax({
        data: {
            _token: tempcsrf,
            // "ticket_id": id,
            req_invoice_id: id,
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

$("#quotetype_pbm").change(function (e) {
    if ($("#quotetype_pbm").val() == 1) {
        $("#nonquotetr").hide();
        $("#quote1tr").show();
        $("#quote2tr").show();
        $("#quote3tr").show();

        $("#vendorcodediv").hide();
        $("#vendornamediv").hide();
        $("#podatediv").hide();
        $("#ponodiv").hide();
        // $("#pbmquotediv").hide();
        $("#poamountdiv").hide();
        $("#vendorgstdiv").hide();
        $("#pofilediv").hide();
        $("#vendorgstapplicablediv").hide();
    } else {
        $("#nonquotetr").show();
        $("#quote1tr").hide();
        $("#quote2tr").hide();
        $("#quote3tr").hide();

        // $("#vendorcodediv").show();
        // $("#vendornamediv").show();
        // $("#podatediv").show();
        // $("#ponodiv").show();
        // // $("#pbmquotediv").show();
        // $("#poamountdiv").show();
        // $("#vendorgstdiv").show();
        // $("#pofilediv").show();
        // $("#vendorgstapplicablediv").show();
    }
});
