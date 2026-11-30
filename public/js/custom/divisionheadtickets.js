$(document).ready(function () {
    $("#requestorform").validate();
    var tempcsrf = $("#csrf_token").val();

});

var tempcsrf = $("#csrf_token").val();
var table1 = $("#dh_process_table").DataTable({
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
        url: "dh_processtable",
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

function edit_invoice(arg) {
    $("#AssigninvoiceModal_dh").modal("show");

    $("#cab_division").empty();
    $("#flight_division").empty();
    $("#train_division").empty();
    $("#hotel_division").empty();
    $("#emp_division").empty();

    var tempcsrf = $("#csrf_token").val();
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



            nonquote = "<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input class='form-check-input' type='radio' name='pickquote' value='nonquote' checked></td><td>nonquote</td>";
            if(data.nonquote!=null){

                $("#quotationdiv").show();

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

                $("#nonquote").show();
                $("#nonquote").html(nonquote);

                $("#quote1row").hide();
                $("#quote2row").hide();
                $("#quote3row").hide();


            }else if ((data.quote1 != null)&&(data.nonquote == null)) {
                $("#quote1row").show();
                $("#quote2row").show();
                $("#quote3row").show();
                $("#quotationdiv").show();
                $("#nonquote").hide();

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
                    $("#quote3row").html(quote3);
                }

                $("#quote1row").html(quote1);
                $("#quote2row").html(quote2);
            }else{
                $("#quotationdiv").hide();
                $("#quote1row").hide();
                $("#quote2row").hide();
                $("#quote3row").hide();
            }
            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
                $(".req_emp_detail").hide();
            }
            if (data.request == "Recurring") {
                $(".req_emp_detail").hide();
            }

            // Travel Request start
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
            // Travel Request ends
             const date = new Date(data.updated_at);
            const options = {
                year: "numeric",
                month: "numeric",
                day: "numeric",
                hour: "numeric",
                minute: "numeric",
                second: "numeric",
              timeZone: "Asia/Kolkata" // Indian Standard Time
            };

            const normalTime = date.toLocaleString("en-US", options);

            $("#travel_remark").text(data.travel_remark);
            $("#ticket_number").text(data.req_id);
            $("#requestor_name").val(data.assigned_to);
            $("#requestor_date").val(normalTime);
            $("#ticket_id").val(data.id);
            $("#request_name").val(data.request);
            $("#bill_qty").val(data.bill_qty);
            $("#vendor_quote").val(data.vendorquote);
            $("#requirement").val(data.requirement);

            $("#department").val(data.department);
            $('#request_from').val(data.request_from);
            $("#budget_value").val(data.budget_value!=null?data.budget_value:'NA');
            $("#qty").val(data.qty!=null?data.qty:'NA');
            $("#bill_emp").val(data.emp_bill);
            $("#com_emp").val(data.emp_com);
            $("#dep_emp").val(data.emp_dep);
            $("#id_emp").val(data.emp_id);
        },
    });
}

$("#dh_approve").click(function (e) {
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    var selectedquote = $('input[name="pickquote"]:checked').val();
    if (typeof selectedquote === "undefined") {
        if (
            $("#quotationdiv").css("display") == "none" ||
            $("#quotationdiv").css("visibility") == "hidden"
        ) {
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
                        url: "dh_approve",
                        data: {
                            _token: tempcsrf,
                            ticket_id: $("#ticket_id").val(),
                            budgetvalue: $("#budget_value").val(),
                            selectedquote: selectedquote,
                            feedback: feedback,
                        },
                        beforeSend: function () {
                            $("#AssigninvoiceModal_dh").modal("hide");
                            normal();
                        },
                        success: function (data) {
                            console.log(data);
                            $("#AssigninvoiceModal_dh").modal("hide");
                            Swal.fire({
                                icon: "success",
                                text: "Approved Successfully👍",
                            });
                            var table1 = $("#dh_process_table").DataTable();
                            table1.ajax.reload();
                            window.location.reload();
                        },
                    });
                }
            });
        } else {
            Swal.fire("Please Select a Quote!");
        }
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
                $.ajax({
                    method: "post",
                    url: "dh_approve",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id").val(),
                        budgetvalue: $("#budget_value").val(),
                        selectedquote: selectedquote,
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        $("#AssigninvoiceModal_dh").modal("hide");
                        normal();
                    },
                    success: function (data) {
                        console.log(data);
                        $("#AssigninvoiceModal_dh").modal("hide");
                        Swal.fire({
                            icon: "success",
                            text: "Approved Successfully👍",
                        });

                        window.location.reload();
                    },
                });
            }
        });
    }
});

$("#dh_reject").click(function (e) {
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
                    url: "dh_rejectrequest",
                    data: {
                        _token: tempcsrf,
                        ticket_id: $("#ticket_id").val(),
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        $("#AssigninvoiceModal_dh").modal("hide");
                        normal();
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
                            window.location.reload();
                        }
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
