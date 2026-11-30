$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();
    $("#requestorform").validate();
    // get_overalltable();

});

var tempcsrf = $("#csrf_token").val();
    $("#bh_process_table").DataTable({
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
            url: "bh_process_table",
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

function edit_invoice(arg) {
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

            $("#ticket_id").val(data.id);
            $("#request_name").val(data.request);
            $("#bill_qty").val(data.bill_qty);
            $("#vendor_quote").val(data.vendorquote);
            $("#requirement").val(data.requirement);
            $("#budget_value").val(data.budget_value);
            $("#qty").val(data.qty);
            $("#department").val(data.department);
            $("#request_from").val(data.request_from);

            $("iframe").attr("src", "about:blank");

            var ttt = "" + window.location.href;
            str = ttt.replace(/index.php.*$/, "");
            initaldoc=data.attachment!=null?data.attachment:'images/docimg.gif'
            var uuu = "" + str + "/" + initaldoc;
            $("iframe").attr("src", uuu);

            $("#bhrequestorticket_number").text(data.req_id);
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

            }else if ((data.quote1 != null)&&(data.nonquote == null)){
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
            }

              // Travel Request start
              if(data.request == "Travel"){
                $('#travel_tbl').show();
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
                if(data.req_emp_id){
                    var emp_details = data.req_emp_id;
                    $.each(emp_details, function (index, value) {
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
            // Travel Request ends

            $("#travel_remark").text(data.travel_remark);

            $("#requestor_name").val(data.assigned_to);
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

            $("#requestor_date").val(normalTime);
            if (data.final_quote == "quote1") {
                $("#quote1row").css("background-color", "lightgreen");
            }
            if (data.final_quote == "quote2") {
                $("#quote2row").css("background-color", "lightgreen");
            }
            if (data.final_quote == "quote3") {
                $("#quote3row").css("background-color", "lightgreen");
            }
        },
    });
}

$("#bh_approve").click(function (e) {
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
                url: "bh_requestorapprove",
                data: {
                    _token: tempcsrf,
                    ticket_id: $("#ticket_id").val(),
                    budgetvalue: $("#budget_value").val(),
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

$("#bh_reject").click(function (e) {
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
                        ticket_id: $("#ticket_id").val(),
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
