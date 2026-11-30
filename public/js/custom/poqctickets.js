$(document).ready(function () {
    $("#requestorform").validate();
    var tempcsrf = $("#csrf_token").val();
});

var tempcsrf = $("#csrf_token").val();
$("#poqcrocess_table").DataTable({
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
        url: "poqc_processtable",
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

function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
}

function edit_invoice(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#AssigninvoiceModal_pbm").modal("show");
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
        url: "edit_reqform",
        dataType: "json",
        type: "get",
        success: function (data) {
            $('#travel_tbl').hide();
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

                $("#nonquote").show();
                $("#nonquote").html(nonquote);

                $("#quote1row").hide();
                $("#quote2row").hide();
                $("#quote3row").hide();


            }else{
                $("#quote1row").show();
                $("#quote2row").show();
                $("#quote3row").show();
                $("#nonquote").hide();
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


                $("#quote1row").html(quote1);
                $("#quote2row").html(quote2);

            }

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
                $(".req_emp_detail").hide();
            }
            if (data.request == "Recurring") {
                $(".req_emp_detail").hide();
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

            if(data.request == "Travel"){
                $('#travel_tbl').show();
                $(".req_emp_detail").show();
                if (data.payment_mode) {
                    $("#paydiv").show();
                    $("#paytype").val(data.payment_mode);
                }else{
                    $("#paydiv").hide();
                }
                if (data.cab_req) {
                    var cab_details = data.cab_req;
                    $.each(cab_details, function (index, value) {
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
                if (data.flight_req) {
                    var flight_details = data.flight_req;
                    $.each(flight_details, function (index, value) {
                        if(index == "flight_travel_type"){
                            $("#flight_travel_type").val(value);
                            if(value == "1"){
                                value="Round Trip";
                            }else{
                                value="One Way";
                            }
                        }
                        var flight_formatted_index = index.replace(/flight_/g, '')
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                        $("#flight_division").append(
                           ("<span><label for=''><b>"+(flight_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#flight_division").append(
                        ("<span>NA</span>")
                        );
                }

                if (data.train_req) {
                    var train_details = data.train_req;
                    $.each(train_details, function (index, value) {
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
                if (data.hotel_req) {
                    var hotel_details = data.hotel_req;
                    $.each(hotel_details, function (index, value) {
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
                // if(data.req_emp_id){
                //     var emp_details = data.req_emp_id;
                //     $.each(emp_details, function (index, value) {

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
                                <td>${emp.req_emp_name}</td>
                                <td>${emp.req_emp_id}</td>
                                <td>${emp.req_emp_department}</td>
                                <td>${emp.req_emp_company}</td>
                                <td>${emp.req_emp_billing}</td>
                            </tr>
                        `;
                    });

                    empTable += `</tbody></table>`;

                    $("#emp_division").append(empTable);
                } else {
                    $("#emp_division").append("<span>NA</span>");
                }
            }
            $("#requestor_name").val(data.assigned_to);
            $("#ticket_id").val(data.id);
            $("#travel_remark").text(data.travel_remark);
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
            $("#budget_value").val(data.budget_value!=null?data.budget_value:'NA');
            $("#qty").val(data.qty!=null?data.qty:'NA');
            $("#bill_emp").val(data.emp_bill);
            $("#com_emp").val(data.emp_com);
            $("#dep_emp").val(data.emp_dep);
            $("#id_emp").val(data.emp_id);

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
                $(".req_emp_detail").hide();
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

$("#form_ticket_assign").submit(function (e) {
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
                    ticket_id: $("#ticket_id").val(),
                    budgetvalue: $("#budget_value").val(),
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
                        ticket_id: $("#ticket_id").val(),
                        budgetvalue: $("#budget_value").val(),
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
                    ticket_id: $("#ticket_id").val(),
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
