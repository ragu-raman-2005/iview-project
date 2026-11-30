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



function edit_invoice(arg) {
    $("#cab_division").empty();
    $("#flight_division").empty();
    $("#train_division").empty();
    $("#hotel_division").empty();
    $("#emp_division").empty();

    var tempcsrf = $("#csrf_token").val();
    $("#ticket_number").text("");
    $("#requestor_name").val("");
    $("#ticket_id").val("");
    $("#request_name").val("");
    $("#bill_qty").val("");
    $("#vendor_quote").val("");
    $("#requirement").val("");
    $("#budget_value").val("");
    $("#qty").val("");
    $("#department").val("");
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
            $('#travel_tbl').hide();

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


            $("#travel_remark").text(data.travel_remark);
            $("#ticket_number").text(data.req_id);
            $("#requestor_name").val(data.assigned_to);
            $("#ticket_id").val(data.id);
            $("#request_name").val(data.request);
            $("#bill_qty").val(data.bill_qty);
            $("#vendor_quote").val(data.vendorquote);
            $("#requirement").val(data.requirement);
            $("#budget_value").val(data.budget_value!=null?data.budget_value:'NA');
            $("#qty").val(data.qty!=null?data.qty:'NA');
            $("#department").val(data.department);
            $("#bill_emp").val(data.emp_bill);
            $("#com_emp").val(data.emp_com);
            $("#dep_emp").val(data.emp_dep);
            $("#id_emp").val(data.emp_id);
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
                    ticket_id: $("#ticket_id").val(),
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
                        ticket_id: $("#ticket_id").val(),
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


function view_invoice(arg, reqid) {
    $("#myModal").modal("hide");
    $("iframe").attr("src", "");
    var name = arg.split(".");
    if (name[1] == "txt") {
        Swal.fire({ icon: "info", text: "txt format not valid !!!" });
        return;
    }
    $("#requestticket_number").text(reqid);
    window.resolveFileUrl(arg).then(function(url) {
        $("#myModal").modal("show");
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



