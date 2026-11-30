$(document).ready(function () {
    $("#requestorform").validate();
    var tempcsrf = $("#csrf_token").val();
    var table1 = $("#bf_process_table").DataTable({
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
        ajax: {
            url: "bf_process_table",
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
});

function edit_invoice(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#AssigninvoiceModal_bf").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "edit_reqform",
        dataType: "json",
        type: "get",
        success: function (data) {
            quote = "<td>Final Quote</td>";
            $.map(data.selected_quote, function (val, index) {
                console.log(index);
                if (index == "file") {
                    console.log("" + val + "");
                    quote +=
                        '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                        val +
                        '") ></a></td>';
                } else {
                    quote += "<td>" + val + "</td>";
                }
            });
            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
            }
            if (data.po_date != "null") {
                $("#vendorcodediv").show();
                $("#vendornamediv").show();
                $("#podatediv").show();
                $("#ponodiv").show();
            }
            $("#requestor_name").val(data.assigned_to);
            $("#ticket_id").val(data.id);
            $("#request_name").val(data.request);
            $("#bill_qty").val(data.bill_qty);
            $("#vendor_quote").val(data.vendorquote);
            $("#requirement").val(data.requirement);
            $("#budget_value").val(data.budget_value);
            $("#qty").val(data.qty);
            $("#quoterow").html(quote);
        },
    });
}

$("#bf_approve").click(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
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
            $.ajax({
                method: "post",
                url: "bf_approve",
                data: {
                    _token: tempcsrf,
                    ticket_id: $("#ticket_id").val(),
                    budgetvalue: $("#budget_value").val(),
                },
                success: function (data) {
                    console.log(data);
                    $("#AssigninvoiceModal_bf").modal("hide");
                    Swal.fire({
                        icon: "success",
                        text: "Approved Successfully👍",
                    });
                    var table1 = $("#bf_process_table").DataTable();
                    table1.ajax.reload();
                },
            });
        }
    });
});

$("#bfreject").click(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    Swal.fire({
        icon: "warning",
        title: "Are You Sure You want to Reject!!!",
        text: "Give Your Remark(Must)",
        input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Approve it!",
    }).then((result) => {
        if (result.isConfirmed) {
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire("Please give Reason!");
            } else {
                $.ajax({
                    method: "post",
                    url: "bfreject",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id").val(),
                    },
                    success: function (data) {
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
});

function view_invoice(arg) {
    $("#myModal").modal("show");
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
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
