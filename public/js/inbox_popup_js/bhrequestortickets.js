$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();
    $("#requestorform").validate();
    // get_overalltable();

}); 
 
 
//    function get_overalltable()
//    {
    var tempcsrf2 = $("#csrf_token").val();
    $("#overallticketajax").DataTable({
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
                text: "Download Excel",
                extend: "csv",
            },
        ],
        ajax: {
            url: "overallajax",
            type: "get",
            data: {
                _token: tempcsrf2,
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
                data: "processedby",
                name: "processedby",
            },
            {
                data: "action",
                name: "action",
            },
        ],
    });
// }
     
function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
}

function edit_requestor_bh(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#AssigninvoiceModal_bh").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "edit_reqform",
        dataType: "json",
        type: "get",
        success: function (data) {
            console.log(data);
             
            $("#ticket_id_bh").val(data.id);
            $("#request_name_bh").val(data.request);
            $("#bill_qty_bh").val(data.bill_qty);
            $("#vendor_quote_bh").val(data.vendorquote);
            $("#requirement_bh").val(data.requirement);
            $("#budget_value_bh").val(data.budget_value);
            $("#qty_bh").val(data.qty);
            $("#department_bh").val(data.department);
            $("#request_from_bh").val(data.request_from);
            
            $("iframe").attr("src", "about:blank");
            var initaldoc = data.attachment != null ? data.attachment : 'images/docimg.gif';
            window.resolveFileUrl(initaldoc).then(function(url) {
                $("iframe").attr("src", url);
            });

            $("#bhrequestorticket_number").text(data.req_id);
            nonquote = "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input class='form-check-input' type='radio' name='pickquote' value='nonquote' checked></td><td>nonquote</td>";
            if(data.nonquote!=null){
                $("#quotationdivoverall").show();

                $.map(data.nonquote, function (val, index) {
                    if (index == "file") {
                        nonquote +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                            val +
                            '","Non-Quote")></a></td>';
                    }else {
                        if (index == "perprice") {
                            nonquote += "<td ></td>";
                        } else {
                            nonquote += "<td >" + val + "</td>";
                        }
                    }
                });
                $('#perquantity').remove('th');
                $('#nonquoteperprice').remove('td');

                $("#nonquoteoverall").show();
                $("#nonquoteoverall").html(nonquote);

                $("#quote1rowoverall").hide();
                $("#quote2rowoverall").hide();
                $("#quote3rowoverall").hide();

            }else if ((data.quote1 != null)&&(data.nonquote == null)){
                $("#quote1rowoverall").show();
                $("#quote2rowoverall").show();
                $("#quote3rowoverall").show();
                $("#quotationdivoverall").show();
                $("#nonquoteoverall").hide();

                quote1 =
                    "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input class='form-check-input' type='radio' name='pickquote' value='quote1'></td><td>Quote-1</td>";
                quote2 =
                    "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input class='form-check-input' type='radio'  name='pickquote' value='quote2'></td><td>Quote-2</td>";

                $.map(data.quote1, function (val, index) {
                    console.log(index);
                    if (index == "file") {
                        console.log("" + val + "");
                        quote1 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                            val +
                            '","QUOTE-1") ></a></td>';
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
                            '","QUOTE-2")></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote2 += "<td>" + val.toFixed(2) + "</td>";
                        } else {
                            quote2 += "<td>" + val + "</td>";
                        }
                    }
                });

                if (data.quote3 != null) {
                    quote3 =
                        "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input class='form-check-input' type='radio'  name='pickquote' value='quote3'></td><td>Quote-3</td>";
                    $.map(data.quote3, function (val, index) {
                        if (index == "file") {
                            quote3 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                                val +
                                '","QUOTE-3")></a></td>';
                        } else {
                            if (index == "perprice") {
                                quote3 += "<td>" + val.toFixed(2) + "</td>";
                            } else {
                                quote3 += "<td>" + val + "</td>";
                            }
                        }
                    });
                    $("#quote3rowoverall").html(quote3);
                }

                $("#quote1rowoverall").html(quote1);
                $("#quote2rowoverall").html(quote2);

            }else{
                $("#quotationdivoverall").hide();
                $("#quote1rowoverall").hide();
                $("#quote2rowoverall").hide();
                $("#quote3rowoverall").hide();

            }
            // quote1 = "<td>Quote-1</td>";
            // quote2 = "<td>Quote-2</td>";
            // quote3 = "<td>Quote-3</td>";
            // $.map(data.quote1, function (val, index) {
            //     // console.log(index);
            //     if (index == "file") {
            //         quote1 +=
            //             '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
            //             val +
            //             '","QUOTE-1") ></a></td>';
            //     } else {
            //         if (index == "perprice") {
            //             quote1 += "<td>" + val.toFixed(2) + "</td>";
            //         } else {
            //             quote1 += "<td>" + val + "</td>";
            //         }
            //     }
            // });
            // $.map(data.quote2, function (val, index) {
            //     if (index == "file") {
            //         quote2 +=
            //             '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
            //             val +
            //             '","QUOTE-2")></a></td>';
            //     } else {
            //         if (index == "perprice") {
            //             quote2 += "<td>" + val.toFixed(2) + "</td>";
            //         } else {
            //             quote2 += "<td>" + val + "</td>";
            //         }
            //     }
            // });
            // if (data.quote3 != null) {
            //     quote3 = "<td>Quote-3</td>";

            //     $.map(data.quote3, function (val, index) {
            //         if (index == "file") {
            //             quote3 +=
            //                 '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
            //                 val +
            //                 '","QUOTE-3")></a></td>';
            //         } else {
            //             if (index == "perprice") {
            //                 quote3 += "<td>" + val.toFixed(2) + "</td>";
            //             } else {
            //                 quote3 += "<td>" + val + "</td>";
            //             }
            //         }
            //     });
            //     $("#quote3rowoverall").html(quote3);

            // }

            // $("#quote1rowoverall").html(quote1);
            // $("#quote2rowoverall").html(quote2);
            // console.log(data.request);
           

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
            }
            $("#requestor_name_bh").val(data.assigned_to);
            if (data.final_quote == "quote1") {
                $("#quote1rowoverall").css("background-color", "lightgreen");
            }
            if (data.final_quote == "quote2") {
                $("#quote2rowoverall").css("background-color", "lightgreen");
            }
            if (data.final_quote == "quote3") {
                $("#quote3rowoverall").css("background-color", "lightgreen");
            }
        },
    });
}

$("#bh_requestor_approve").click(function (e) {
 
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    Swal.fire({
        icon: "warning",
        title: "Are You Sure You want to Approved!!!",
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
                url: "bh_requestorapprove",
                data: {
                    _token: tempcsrf,
                    ticket_id: $("#ticket_id_bh").val(),
                    budgetvalue: $("#budget_value_bh").val(),
                    feedback: feedback,
                },
                beforeSend: function () {
                    $("#AssigninvoiceModal_bh").modal("hide");
                    normal();
                },
                success: function (data) {
                    console.log(data);
                    $("#AssigninvoiceModal_bh").modal("hide");

                    Swal.fire({
                        icon: "success",
                        text: "Approved Successfully👍",
                    });
                    var table1 = $("#bh_process_table").DataTable();
                    table1.ajax.reload();
                    window.location.reload();
                     
                },
            });
        }
    });
});

$("#bh_requestor_reject").click(function (e) {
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
                    url: "bhrejectrequest",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id_bh").val(),
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        $("#AssigninvoiceModal_bh").modal("hide");
                        normal();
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

// function view_invoice(arg) {
//     $("#myModal").modal("show");
//     var ttt = "" + window.location.href;
//     str = ttt.replace(/index.php.*$/, "");
//     var uuu = "" + str + "" + arg;
//     $("iframe").attr("src", uuu);
// }

function iframe_invoice(arg, arg1) {
    $("iframe").attr("src", '');
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
    $('#iframe_ticketid').text(arg1);
}
function view_invoice(arg) {
    $("iframe").val("src", '');
    $("#myModal_bhreq").modal("show");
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
function view_activity_new(id, id1) {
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
