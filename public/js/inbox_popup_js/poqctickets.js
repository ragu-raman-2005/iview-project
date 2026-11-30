$(document).ready(function () {
    $("#requestorform").validate();
    var tempcsrf = $("#csrf_token").val();
});

 
function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
}

function edit_invoice_poqc(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#AssigninvoiceModal_poqc").modal("show");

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
            var initaldoc = data.attachment != null ? data.attachment : 'images/docimg.gif';
            window.resolveFileUrl(initaldoc).then(function(url) {
                $("iframe").attr("src", url);
            });

            // var uuu = "" + str + "/" + data.attachment;
            // $("iframe").attr("src", uuu);

            quote1 = "<td>Quote-1</td>";
            quote2 = "<td>Quote-2</td>";
            quote3 = "<td>Quote-3</td>";
            nonquote = "<td>nonquote</td>";

            if(data.nonquote!=null){
                $.map(data.nonquote, function (val, index) {
                    if (index == "file") {
                        nonquote +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                            val +
                            '","Non-Quote")></a></td>';
                    }
                     else {
                        if (index == "perprice") {
                            nonquote += "<td ></td>";
                        } else {
                            nonquote += "<td >" + val + "</td>";
                        }
                    }
                });

                $('#perquantity').remove('th');
                $('#nonquoteperprice').remove('td');

                $("#nonquotepoqc").show();
                $("#nonquotepoqc").html(nonquote);

                $("#quote1rowpoqc").hide();
                $("#quote2rowpoqc").hide();
                $("#quote3rowpoqc").hide();


            }else{
                $("#quote1rowpoqc").show();
                $("#quote2rowpoqc").show();
                $("#quote3rowpoqc").show();
                $("#nonquotepoqc").hide();
                $('#perquantity').remove('th');

                $('#quotationtablelist').find('thead tr').append('<th id="perquantity">PP/Q</th>');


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


                $("#quote1rowpoqc").html(quote1);
                $("#quote2rowpoqc").html(quote2);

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

                $("#po_date_poqc").val(data.po_date);
                $("#po_number_poqc").val(data.po_number);
                $("#vendor_code_poqc").val(data.vendor_code);
                $("#vendor_name_poqc").val(data.vendor_name);
                $("#vendor_poamount_poqc").val(data.vendor_amount);
            } else {
                $("#quote1tr").show();
                $("#quote2tr").show();
                $("#quote3tr").show();
            }
            $("#requestor_name_poqc").val(data.assigned_to);
            $("#ticket_id_poqc").val(data.id);
            $("#request_name_poqc").val(data.request);
            $("#bill_qty_poqc").val(data.bill_qty);
            $("#vendor_quote_poqc").val(data.vendorquote);
            $("#requirement_poqc").val(data.requirement);
            // $("#budget_value").val(data.budget_value);
            // $("#qty").val(data.qty);
            $("#department_poqc").val(data.department);
            $("#vendor_gst_poqc").val(data.vendor_gst);
            $("#poqcattachemntview").attr("href", data.poattachement);
            $("#request_from_poqc").val(data.request_from);
            $("#budget_value_poqc").val(data.budget_value!=null?data.budget_value:'NA');
            $("#qty_poqc").val(data.qty!=null?data.qty:'NA');

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
            }

            if (data.final_quote == "quote1") {
                $("#quote1rowpoqc").css("background-color", "lightgreen");
                $("#quote2rowpoqc").css("background-color", "white");
                $("#quote3rowpoqc").css("background-color", "white");

            }
            if (data.final_quote == "quote2") {
                $("#quote2rowpoqc").css("background-color", "lightgreen");
                $("#quote3rowpoqc").css("background-color", "white");
                $("#quote1rowpoqc").css("background-color", "white");

            }
            if (data.final_quote == "quote3") {
                $("#quote3rowpoqc").css("background-color", "lightgreen");
                $("#quote2rowpoqc").css("background-color", "white");
                $("#quote1rowpoqc").css("background-color", "white");

            }
        },
    });
}

$("#form_ticket_assign_poqc").submit(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    var fd = new FormData(this);
    fd.append("_token", tempcsrf);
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
                url: "poqc_approve",
                data: {
                    _token: tempcsrf,
                    ticket_id: $("#ticket_id_poqc").val(),
                    budgetvalue: $("#budget_value_poqc").val(),
                    feedback:feedback,
                    channel: 1,
                    poqc_Verified: 1,
                },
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
                    var table1 = $("#purchasebmrocess_table").DataTable();
                    table1.ajax.reload();
                    window.location.reload();
                },
            });
        }
    });
});

$("#pbm_observation").click(function (e) {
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
            if (feedback.length == 0) {
                Swal.fire("Please give Reason!");
            } else {
                $.ajax({
                    method: "post",
                    url: "poqc_approve",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id_poqc").val(),
                        budgetvalue: $("#budget_value_poqc").val(),
                        feedback:feedback,
                        channel: 2,
                        poqc_Verified: 2,
                    },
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
                        var table1 = $("#purchasebmrocess_table").DataTable();
                        table1.ajax.reload();
                        window.location.reload();
                    },
                });
            }
        }
    });
});

$("#poqc_reject").click(function (e) {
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
                url: "poqc_rejectrequest",
                data: {
                    _token: tempcsrf,
                    ticket_id: $("#ticket_id_poqc").val(),
                    feedback: feedback,
                    channel: 3,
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
});

function iframe_invoice(arg, arg1) {
    $("iframe").attr("src", '');
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
    $('#iframe_ticketid').text(arg1);
}
function view_invoice(arg) {
    $("iframe").val("src", '');
    $("#myModal").modal("show");
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}

function show_feedback(id) {
    // alert(id);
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
    // alert(id);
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
