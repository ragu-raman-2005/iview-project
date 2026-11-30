var tempcsrf = $("#csrf_token").val();

var table1 = $("#ticket_process_bm_table").DataTable({
    scrollX: true,
    order: [0, "Desc"],
    pageLength: 10,
    processing: true,
    columnDefs: [
        {
            targets: "no-sort",
            orderable: false,
            searchable: true,
        },
    ],
    ajax: {
        url: "activity-list",
        type: "GET",
        data: {
            _token: tempcsrf,
            // 'auth_id': auth_id
        },
        beforeSend: function () {},
        error: function (xhr, error, thrown) {
            alert(error);
        },
    },
    fnRowCallback: function (nRow, aData, iDisplayIndex) {
        $("td:first", nRow).html(iDisplayIndex + 1);
        return nRow;
    },
    columns: [
        {
            data: "id",
            name: "id",
        },
        {
            data: "ticket_id",
            name: "ticket_id",
        },
        {
            data: "invoice_id",
            name: "invoice_id",
        },
        {
            data: "invoice_name",
            name: "invoice_name",
        },
        {
            data: "invoice_amount",
            name: "invoice_amount",
        },
        {
            data: "invoice_date",
            name: "invoice_date",
        },
        {
            data: "assigned_to",
            name: "assigned_to",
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

var table2 = $("#ticket_requestoractivity_table").DataTable({
    scrollX: true,
    order: [0, "Desc"],
    pageLength: 10,
    processing: true,
    columnDefs: [
        {
            targets: "no-sort",
            orderable: false,
            searchable: true,
        },
    ],
    ajax: {
        // url: 'activity-list',

        url: "requestor_activity_list",
        type: "GET",
        data: {
            _token: tempcsrf,
        },
        beforeSend: function () {},
        error: function (xhr, error, thrown) {
            alert(error);
        },
    },
    fnRowCallback: function (nRow, aData, iDisplayIndex) {
        $("td:first", nRow).html(iDisplayIndex + 1);
        return nRow;
    },
    columns: [
        {
            data: "id",
            name: "id",
        },
        {
            data: "ticket_id",
            name: "ticket_id",
        },
        {
            data: "request",
            name: "request",
        },
        {
            data: 'invoice_name',
            name: 'invoice_name',
        },

        {
            data: "bill_qty",
            name: "bill_qty",
        },
        {
            data: "vendorquote",
            name: "vendorquote",
        },
        {
            data: "invoice_date",
            name: "invoice_date",
        },

        {
            data: "assigned_to",
            name: "assigned_to",
        },

        {
            data: "action",
            name: "action",
        },
    ],
});

$(".tabactivity2").on("click", function () {
    table2.ajax.reload();
});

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

// Requesor-ActivityFlow-html
function view_requesor_activity(id, id1, id2) {
    var tempcsrf = $("#csrf_token").val();
    $("#req_myactivityticket_numbers").text("");
    $("#requestortracktimeline").html("");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: id,
            req_invoice_id: id2,
        },
        url: "activity",
        type: "get",
        success: function (data) {
            $("#myActivityrequestorModal").modal("show");
            $("#req_myactivityticket_numbers").text(id1);
            $("#requestortracktimeline").html(data.tracktimeline);
        },
    });
}

function view_invoice(arg, arg1, arg2) {
    $("#myModal").modal("hide");
    $("iframe").attr("src", "");
    $("#myactivityticket_number").text(arg2);
    window.resolveFileUrl(arg).then(function(url) {
        $("#myModal").modal("show");
        $("#invoice_view_iframe").attr("src", url);
    });
}

function view_invoice_activity(arg, arg1) {
    $("#myModal_requestor").modal("show");
    $("#req_activityattachment").text(arg1);
    var path = arg == '' ? 'images/docimg.gif' : arg;
    window.resolveFileUrl(path).then(function(url) {
        $("#requestor_view_iframe").attr("src", url);
    });
}

function iframe_invoice(arg, arg1) {
    $("iframe").attr("src", '');
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
    $('#iframe_ticketid').text(arg1);
}




function delete_invoice(arg) {
    var tempcsrf = $("#csrf_token").val();
    Swal.fire({
        text: "Are you sure to delete this Invoice !",
        icon: "warning",
        input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
    }).then((result) => {
        if (result.isConfirmed) {
            console.log(result.value);
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire("Please give feedback!");
            } else {
                $.ajax({
                    method: "DELETE",
                    url: "ticketdelete-scanner",
                    data: {
                        _token: tempcsrf,
                        ticket_id: arg,
                        feedback: feedback,
                    },
                    success: function (data) {
                        console.log(data);
                        var table12 = $("#ticket_process_bm_table").DataTable();
                        table12.ajax.reload();
                    },
                });
            }
            Swal.fire("Deleted!", data.message, "success");
        }
    });
}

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

function poqc_activity(arg, arg1) {
    var tempcsrf = $("#csrf_token").val();
    $("#ticket_number_poqc").text(arg1);

    $("#poqc_approvedform").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "edit_reqform",
        dataType: "json",
        type: "get",
        success: function (data) {
            $("iframe").attr("src", "about:blank");
            window.resolveFileUrl(data.attachment).then(function(url) {
                $("iframe").attr("src", url);
            });






            quote1 = "<td>Quote-1</td>";
            quote2 = "<td>Quote-2</td>";
            quote3 = "<td>Quote-3</td>";
            nonquote = "<td>nonquote</td>";

            if (data.nonquote != null) {
                $.map(data.nonquote, function (val, index) {
                    if (index == "file") {
                        nonquote +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '","Non-Quote")></a></td>';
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

                $("#nonquote").show();
                $("#nonquote").html(nonquote);

                $("#quote1row").hide();
                $("#quote2row").hide();
                $("#quote3row").hide();
            } else {
                $("#quote1row").show();
                $("#quote2row").show();
                $("#quote3row").show();
                $("#nonquote").hide();
                $("#perquantity").remove("th");

                $("#quotationtablelist")
                    .find("thead tr")
                    .append('<th id="perquantity">PP/Q</th>');

                $.map(data.quote1, function (val, index) {
                    console.log(index);
                    if (index == "file") {
                        console.log("" + val + "");
                        quote1 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                            val +
                            '","Quote-1") ></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote1 += "<td>" + val.toFixed(2) + "</td>";
                        } else {
                            quote1 += "<td>" + val + "</td>";
                        }
                    }
                });
                $.map(data.quote2, function (val, index) {
                    if (index == "file") {
                        quote2 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                            val +
                            '","Quote-2")></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote2 += "<td>" + val.toFixed(2) + "</td>";
                        } else {
                            quote2 += "<td>" + val + "</td>";
                        }
                    }
                });
                if (data.quote3 != null) {
                    $.map(data.quote3, function (val, index) {
                        if (index == "file") {
                            quote3 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                                val +
                                '","Quote-3")></a></td>';
                        } else {
                            if (index == "perprice") {
                                quote3 += "<td>" + val.toFixed(2) + "</td>";
                            } else {
                                quote3 += "<td>" + val + "</td>";
                            }
                        }
                    });
                    $("#quote3row").html(quote3);
                }

                $("#quote1row").html(quote1);
                $("#quote2row").html(quote2);
            }

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
            }
            if (data.po_date != "null") {
                $("#vendorcodediv").show();
                $("#vendornamediv").show();
                $("#podatediv").show();
                $("#ponodiv").show();
                $("#poamountdiv").show();

                $("#po_date").val(data.po_date);
                $("#po_number").val(data.po_number);
                $("#vendor_code").val(data.vendor_code);
                $("#vendor_name").val(data.vendor_name);
                $("#vendor_poamount").val(data.vendor_amount);
            } else {
                $("#quote1tr").show();
                $("#quote2tr").show();
                $("#quote3tr").show();
            }
            $("#requestor_name").val(data.assigned_to);
            $("#ticket_id").val(data.id);
            $("#request_name").val(data.request);
            $("#bill_qty").val(data.bill_qty);
            $("#vendor_quote").val(data.vendorquote);
            $("#requirement").val(data.requirement);
            // $("#budget_value").val(data.budget_value);
            // $("#qty").val(data.qty);
            $("#department").val(data.department);
            $("#vendor_gst").val(data.vendor_gst);
            $("#poqcattachemntview").attr("href", data.poattachement);
            $("#request_from").val(data.request_from);
            $("#budget_value").val(
                data.budget_value != null ? data.budget_value : "NA"
            );
            $("#qty").val(data.qty != null ? data.qty : "NA");

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
            }

            if (data.final_quote == "quote1") {
                $("#quote1row").css("background-color", "lightgreen");
                $("#quote2row").css("background-color", "white");
                $("#quote3row").css("background-color", "white");
            }
            if (data.final_quote == "quote2") {
                $("#quote2row").css("background-color", "lightgreen");
                $("#quote3row").css("background-color", "white");
                $("#quote1row").css("background-color", "white");
            }
            if (data.final_quote == "quote3") {
                $("#quote3row").css("background-color", "lightgreen");
                $("#quote2row").css("background-color", "white");
                $("#quote1row").css("background-color", "white");
            }
        },
    });
}


var table1 = $("#ticket_process_overalltickets").DataTable({
    scrollX: true,
    order: [0, "Desc"],
    pageLength: 10,
    processing: true,
    serverSide:true,
    columnDefs: [
        {
            targets: "no-sort",
            orderable: false,
            searchable: true,
        },
    ],
    ajax: {
        url: "activity-list",
        type: "GET",
        data: {
            _token: tempcsrf,
            // 'auth_id': auth_id
        },
        beforeSend: function () {},
        error: function (xhr, error, thrown) {
            alert(error);
        },
    },
    fnRowCallback: function (nRow, aData, iDisplayIndex) {
        $("td:first", nRow).html(iDisplayIndex + 1);
        return nRow;
    },
    columns: [
        { data: "id", name: "id" },
        { data: "ticket_id", name: "ticket_id" },
        { data: "invoice_no", name: "invoice_no" },
        { data: "payment_type", name: "payment_type" },
        { data: "invoice_type", name: "invoice_type" },
        { data: "gst_applicable", name: "gst_applicable" },
        { data: "vendor_name", name: "vendor_name" },
        { data: "vendor_code", name: "vendor_code" },
        { data: "invoice_amount", name: "invoice_amount" },
        { data: "invoice_date", name: "invoice_date" },
        { data: "priority", name: "priority" },
        { data: "gl", name: "gl" },
        { data: "cost_centre", name: "cost_centre" },
        { data: "sap_ir", name: "sap_ir" },
        { data: "sap_ref", name: "sap_ref" },
        { data: "action", name: "action" },
    ],
});

var table2 = $("#ticket_requestoractivity_overalltickets").DataTable({
    scrollX: true,
    order: [0, "Desc"],
    pageLength: 10,
    processing: true,
    serverSide:true,
    columnDefs: [
        {
            targets: "no-sort",
            orderable: false,
            searchable: true,
        },
    ],
    ajax: {
        // url: 'activity-list',

        url: "requestor_activity_list",
        type: "GET",
        data: {
            _token: tempcsrf,
        },
        beforeSend: function () {},
        error: function (xhr, error, thrown) {
            alert(error);
        },
    },
    fnRowCallback: function (nRow, aData, iDisplayIndex) {
        $("td:first", nRow).html(iDisplayIndex + 1);
        return nRow;
    },
    columns: [
        {
            data: "id",
            name: "id",
        },
        {
            data: "ticket_id",
            name: "ticket_id",
        },
        {
            data: "request",
            name: "request",
        },
        {
            data: 'invoice_name',
            name: 'invoice_name',
        },

        {
            data: "bill_qty",
            name: "bill_qty",
        },
        {
            data: "vendorquote",
            name: "vendorquote",
        },
        {
            data: "invoice_date",
            name: "invoice_date",
        },
        {
            data: "action",
            name: "action",
        },
    ],
});
