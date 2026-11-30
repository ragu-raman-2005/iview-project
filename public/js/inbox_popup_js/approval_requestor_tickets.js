$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();
    $("#requestorform").validate();
    $("#singleupload").uploadFile({});
    var table1 = $("#approval_requestor_process_table").DataTable({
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
            url: "approval_requestor_process_table",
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
});

function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
}

$("#requestorform").submit(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    var isvalid1 = $("#requestorform").valid();
    if (isvalid1) {
        Swal.fire({
            icon: "warning",
            title: "Are you sure Send this Request-Form to Supervsior !",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Send to Supervisor 😊!",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    data: {
                        _token: tempcsrf,
                        request: $("#request").val(),
                        bill_qty: $("#bill_qty").val(),
                        vendorquote: $("#vendorquote").val(),
                        requirement: $("#RequirementTextarea1").val(),
                        budget_value: $("#budgetvalue").val(),
                        qty: $("#qty").val(),
                    },
                    url: "create_requestor_tickets",
                    type: "post",
                    beforeSend: function () {
                        $("#AssigninvoiceModal_scanner").modal("hide");
                        normal();
                    },
                    success: function (data) {
                        if (data == 1) {
                            Swal.fire({
                                icon: "success",
                                text: "Request Form Submit Successfully👍",
                            });
                            window.location.reload();
                        }
                        $("#requestorform").trigger("reset");
                        var table1 = $("#requestor_process_table").DataTable();
                        table1.ajax.reload();
                        $("#requestModal").modal("hide");
                    },
                });
            }
        });
    }
});

function edit_invoice_supervisor(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#ticket_number_sup").text("");
    $("#requestor_name_sup").val("");
    $("#ticket_id_sup").val("");
    $("#request_name_sup").val("");
    $("#bill_qty_sup").val("");
    $("#vendor_quote_sup").val("");
    $("#requirement_sup").val("");
    $("#budget_value_sup").val("");
    $("#qty_sup").val("");
    $("#department_sup").val("");
    $("#AssigninvoiceModal_scanner").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "edit_reqform",
        dataType: "json",
        type: "get",
        success: function (data) {
            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
            }
            $("#ticket_number_sup").text(data.req_id);
            $("#requestor_name_sup").val(data.assigned_to);
            $("#ticket_id_sup").val(data.id);
            $("#request_name_sup").val(data.request);
            $("#bill_qty_sup").val(data.bill_qty);
            $("#vendor_quote_sup").val(data.vendorquote);
            $("#requirement_sup").val(data.requirement);
            $("#budget_value_sup").val(data.budget_value!=null?data.budget_value:'NA');
            $("#qty_sup").val(data.qty!=null?data.qty:'NA');
            $("#department_sup").val(data.department);
        },
    });
}

// Superisor Approve
$("#supervisor_approve").click(function (e) {
    var tempcsrf = $("#csrf_token").val();
    e.preventDefault();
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
                url: "supervisor_approve",
                data: {
                    _token: tempcsrf,
                    ticket_id: $("#ticket_id_sup").val(),
                    auth_id: $("#auth_id").val(),
                    feedback: feedback,
                },
                beforeSend: function () {
                    $("#AssigninvoiceModal_scanner").modal("hide");
                    normal();
                },
                success: function (data) {
                    console.log(data);
                    if (data == 1) {
                        $("#AssigninvoiceModal_scanner").modal("hide");
                        Swal.fire({
                            icon: "success",
                            text: "Approved Successfully👍",
                        });
                        var table1 = $(
                            "#approval_requestor_process_table"
                        ).DataTable();
                        table1.ajax.reload();
                        window.location.reload();
                    } else {
                        $("#AssigninvoiceModal_scanner").modal("hide");
                        Swal.fire({
                            icon: "danger",
                            text: "Not Approved",
                        });
                        var table1 = $(
                            "#approval_requestor_process_table"
                        ).DataTable();
                        table1.ajax.reload();
                        window.location.reload();
                    }
                },
            });
        }
    });
});

// Superisor Reject
$("#supervisor_reject").click(function (e) {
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
        confirmButtonText: "Yes, Reject it!",
    }).then((result) => {
        if (result.isConfirmed) {
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire("Please give Reason!");
            } else {
                $.ajax({
                    method: "post",
                    url: "rejectrequest",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id_sup").val(),
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        $("#AssigninvoiceModal_scanner").modal("hide");
                    },
                    success: function (data) {
                        console.log(data);
                        if (data == 1) {
                            Swal.fire({
                                icon: "Rejected",
                                text: "Rejected Successfully👍",
                            });
                            location.reload();
                        } else {
                            Swal.fire({
                                icon: "Rejected",
                                text: "Rejected failed",
                            });
                            location.reload();
                        }
                    },
                });
            }
        }
    });
});


function view_invoice_approval(arg, reqid) {
    $("#myModal_approval").modal("hide");
    $("iframe").attr("src", "");
    var name = arg.split(".");
    if (name[1] == "txt") {
        Swal.fire({
            icon: "info",
            text: "txt format not valid !!!",
        });
        return;
    }
    $("#requestticket_number").text(reqid);
    $("#myModal_approval").modal("show");
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}

function view_invoice_overall(arg, arg1) {
    $("#myModal_approval").modal("hide");
    $("iframe").attr("src", "");
    var name = arg.split(".");
    if (name[1] == "txt") {
        Swal.fire({
            icon: "info",
            text: "txt format not valid !!!",
        });
        return;
    }
    $("#requestticket_number").text(arg1);
    $("#myModal_approval").modal("show");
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


// ActivityFlow-html
function view_activity(id, id1) {
    var tempcsrf = $('#csrf_token').val();
    $("#tracktimeline").html('');
    $.ajax({
        data: {
            "_token": tempcsrf,
            // "ticket_id": id,
            'req_invoice_id':id

        },
        url: 'activity',
        type: "get",
        success: function(data) {
            $("#myActivityModal").modal('show');
            $('#myactivityticket_numbers').text(id1);
            $("#tracktimeline").html(data.tracktimeline);
        }
    });
}



