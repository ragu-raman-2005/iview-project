$(document).ready(function () {
    $.fn.modal.Constructor.prototype._enforceFocus = function () {};

    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
    var tempcsrf = $("#csrf_token").val();
    // $("#bm_additonaldoc_table").DataTable();
});
var tempcsrf = $("#csrf_token").val();

$(document).ready(function () {
    $("#ticketdetailsby_scanner").hide();
    $("#bm_form").validate();
    $("#bm_checklist_form").validate();
    // $("#bussiness_manager_table").DataTable().ajax.reload();
    call_table();
    gl_code();
    // notification();
});

var tempcsrf = $("#csrf_token").val();
var table1 = $("#bussiness_manager_table").DataTable({
    scrollX: true,
    order: [1, "Desc"],
    lengthMenu: [[10], [10]],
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
        url: "get-tickets_bmuser",
        type: "GET",
        data: {
            _token: tempcsrf,
            auth_id: $("#auth_id").val(),
        },
    },
    columns: [
        {
            data: "ticket_id",
            name: "ticket_id",
        },
        {
            data: "uploaded_at",
            name: "uploaded_at",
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

$("#ticket_type").on("change", function () {
    var ticket_type = $(this).val();
    if (ticket_type == 1) {
        $("#ticketdetailsby_bm").show();
        $("#usrerselect").hide();
    } else {
        $("#ticketdetailsby_bm").hide();
        if (data.ticket[0].approval_type == 1 && data.ticket[0].category_id==3) {
            var ticketNo = data.ticket[0].ticket_id || '';
            if (ticketNo.startsWith('HEPL')) {
                $("#usrerselect_fm").show().find("input, select").prop("disabled", false);
                $("#usrerselect_fs").hide().find("input, select").prop("disabled", true);
            } else {
                $("#usrerselect_fs").show().find("input, select").prop("disabled", false);
                $("#usrerselect_fm").hide().find("input, select").prop("disabled", true);
            }
            $("#usrerselect").hide();
        }else{
            $("#usrerselect").show();
            $("#usrerselect_fs").hide().find("input, select").prop("disabled", true);
            $("#usrerselect_fm").hide().find("input, select").prop("disabled", true);
        }
        if (ticket_type == 2) {
            $(".form_ticket_assign_submit").show();
            $("#checklist_not_filled_error").hide();
        }
    }
});

$("#revertbtn").on("click", function () {
    var tempcsrf = $("#csrf_token").val();
    var id = $(this).attr("custom-data");
    $("#AssigninvoiceModal_businessmanager").modal("hide");
    Swal.fire({
        icon: "warning",
        title: "Are you sure to Revert this Invoice !",
        text: "Enter Your Feedback",
        input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Revert it!",
    }).then((result) => {
        if (result.isConfirmed) {
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire("Please give feedback!");
            } else {
                $.ajax({
                    method: "post",
                    url: "revert_invoice",
                    data: {
                        id: id,
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        normal();
                    },
                });
                var table12 = $("#bussiness_manager_table").DataTable();
                table12.ajax.reload();
                window.location.reload();
            }
        }
    });
});

$("#bm_form").submit(function (e) {
    e.preventDefault();
    console.log($('#ticket_status').val());
    var isvalid = $("#bm_form").valid();
    var isvalid1 = $("#bm_checklist_form").valid();
    var tempcsrf = $("#csrf_token").val();
    if ($("#uploadvalidation").val() == null) {
        $.alert({
            title: "Alert!",
            content: "Please choose vendor user !!!",
        });
    }
    console.log(isvalid, isvalid1);

    if($('#ticket_status').val()==2){
        if($('#usrerselect').is(':visible') && (!$('#assign_user_ba').val() || $('#assign_user_ba').val() == '')){
            Swal.fire({
                icon: "info",
                text: "Please Select the user !!!",
            });
        }else if(isvalid && isvalid1) {
            //     e.preventDefault();
                $("#AssigninvoiceModal_businessmanager").modal("hide");
                Swal.fire({
                    text: "Are you sure to Assign this Invoice !",
                    icon: "success",
                    text: "Enter Your Remark(Optional)",
                    input: "text",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Assign it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        var feedback = result.value;
                        $("#feedback").val(feedback);
                        $.ajax({
                            method: "post",
                            url: "assign-tickets_bmuser",
                            data: $("#bm_form").serialize(),
                            beforeSend: function () {
                                normal();
                            },
                            success: function (data) {
                                Swal.fire({
                                    icon: "success",
                                    text: "Invoice Assigned Successfully👍",
                                });
                                $("#bm_form").trigger("reset");
                                $("iframe").attr("src", "");
                                $("#AssigninvoiceModal_businessmanager").modal("hide");
                                var table12 = $("#bussiness_manager_table").DataTable();
                                table12.ajax.reload();
                                window.location.reload();
                            },
                        });
                    }
                });
                var table12 = $("#bussiness_manager_table").DataTable();
                table12.ajax.reload();
            }else{
                Swal.fire({
                    icon: "info",
                    text: "please check the fields ba!!!",
                });
            }


    }
    if($('#ticket_status').val()==4){
        if($('#usrerselect').is(':visible') && (!$('#assign_user_ba').val() || $('#assign_user_ba').val() == '')){
            Swal.fire({
                icon: "info",
                text: "Please Select the user !!!",
            });
        }else if(isvalid && isvalid1) {
            //     e.preventDefault();
                $("#AssigninvoiceModal_businessmanager").modal("hide");
                Swal.fire({
                    text: "Are you sure to Assign this Invoice !",
                    icon: "success",
                    text: "Enter Your Remark(Optional)",
                    input: "text",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Assign it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        var feedback = result.value;
                        $("#feedback").val(feedback);
                        $.ajax({
                            method: "post",
                            url: "assign-tickets_bmuser",
                            data: $("#bm_form").serialize(),
                            beforeSend: function () {
                                normal();
                            },
                            success: function (data) {
                                Swal.fire({
                                    icon: "success",
                                    text: "Invoice Assigned Successfully👍",
                                });
                                $("#bm_form").trigger("reset");
                                $("iframe").attr("src", "");
                                $("#AssigninvoiceModal_businessmanager").modal("hide");
                                var table12 = $("#bussiness_manager_table").DataTable();
                                table12.ajax.reload();
                                window.location.reload();
                            },
                        });
                    }
                });
                var table12 = $("#bussiness_manager_table").DataTable();
                table12.ajax.reload();
            }else{
                Swal.fire({
                    icon: "info",
                    text: "please check the fields ba!!!",
                });
            }


    }
    if(($('#ticket_status').val()==5)){
        if($('#assign_user_bm').val()==null){
            Swal.fire({
                icon: "info",
                text: "Please Select the user fs !!!",
            });
        }else if(isvalid && isvalid1) {
            //     e.preventDefault();
                $("#AssigninvoiceModal_businessmanager").modal("hide");
                Swal.fire({
                    text: "Are you sure to Assign this Invoice !",
                    icon: "success",
                    text: "Enter Your Remark(Optional)",
                    input: "text",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, Assign it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        var feedback = result.value;
                        $("#feedback").val(feedback);
                        $.ajax({
                            method: "post",
                            url: "assign-tickets_bmuser",
                            data: $("#bm_form").serialize(),
                            beforeSend: function () {
                                normal();
                            },
                            success: function (data) {
                                Swal.fire({
                                    icon: "success",
                                    text: "Invoice Assigned Successfully👍",
                                });
                                $("#bm_form").trigger("reset");
                                $("iframe").attr("src", "");
                                $("#AssigninvoiceModal_businessmanager").modal("hide");
                                var table12 = $("#bussiness_manager_table").DataTable();
                                table12.ajax.reload();
                                window.location.reload();
                            },
                        });
                    }
                });
                var table12 = $("#bussiness_manager_table").DataTable();
                table12.ajax.reload();
            }else{
                Swal.fire({
                    icon: "info",
                    text: "please check the fields !!!",
                });
            }

    }
});

function call_table() {}

function adddoc(arg) {
    var tempcsrf = $("#csrf_token").val();

    var table = $("#bm_additonaldoc_table").DataTable({
        scrollX: true,
        order: [1, "Desc"],
        lengthMenu: [[10], [10]],
        processing: true,
        searching: false, // Search Box will Be Disabled

        ordering: false, // Ordering (Sorting on Each Column)will Be Disabled

        info: true, // Will show "1 to n of n entries" Text at bottom

        lengthChange: false, // Will Disabled Record number per page
        dom: "lrtip",
        ajax: {
            url: "get_bmadditonaldoc",
            type: "GET",
            data: {
                _token: tempcsrf,
                auth_id: $("#auth_id").val(),
                invoice_id: arg,
            },
        },
        drawCallback: function (settings, start, end, max, total, pre) {
            // console.log(this.fnSettings().json); /* for json response you can use it also*/
            // alert(); // total number of rows
            $("#doccountfrombm").text(this.fnSettings().fnRecordsTotal());
        },
        columns: [
            {
                data: "DT_RowIndex",
                name: "DT_RowIndex",
                orderable: false,
                searchable: false,
            },

            // {
            //     data: "invoice_id",
            //     name: "invoice_id",
            // },
            {
                data: "document_name",
                name: "document_name",
            },

            {
                data: "action",
                name: "action",
            },
        ],
    });

    // var table_length=table.fnSettings().fnRecordsTotal();

    // var rowCount = $("#bm_additonaldoc_table tr").length;
    //  alert(table_length);
    //
}
// function bm_additonaldoc(id) {
//     alert(id);
//     $.ajax({
//         data: {
//             _token: tempcsrf,
//             invoice_id: id,
//         },
//         url: "get_bmadditonaldoc",
//         type: "get",
//         success: function (data) {
//             console.log(data);
//             $("#bm_additonaldoc_div").html(data);
//         },
//     });
//     // var tempcsrf = $("#csrf_token").val();

//     //     {
//     //     scrollX: true,
//     //     order: [1, "Desc"],
//     //     lengthMenu: [[10], [10]],
//     //     processing: true,
//     //     serverSide: false,
//     //     columnDefs: [
//     //         {
//     //             targets: "no-sort",
//     //             orderable: false,
//     //             searchable: true,
//     //         },
//     //     ],
//     //     ajax: {
//     //         url: "get_bmadditonaldoc",
//     //         type: "GET",
//     //         data: {
//     //             _token: tempcsrf,
//     //             auth_id: $("#auth_id").val(),
//     //         },
//     //     },
//     //     columns: [
//     //         {
//     //             data: "invoice_id",
//     //             name: "invoice_id",
//     //         },
//     //         // {
//     //         //     data: "uploaded_at",
//     //         //     name: "uploaded_at",
//     //         // },
//     //         {
//     //             data: "document_name",
//     //             name: "document_name",
//     //         },
//     //         {
//     //             data: "action",
//     //             name: "action",
//     //         },
//     //     ],
//     // });
// }

function view_invoice1() {
    $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
}

function view_invoice(arg, arg1, arg2) {
    $("#bmpending_ticketid").text(arg2);
    window.resolveFileUrl(arg).then(function(url) {
        $("#bmiframe").attr("src", url);
    });
}

function edit_invoice(arg) {
    var tempcsrf = $("#csrf_token").val();

    $("#bm_form").trigger("reset");
    $("#bussiness_manager_table").DataTable().ajax.reload();
    $("#AssigninvoiceModal_businessmanager").modal("show");
    // $("#bm_additonaldoc_table").DataTable().ajax.reload();
    $("#cab_division").empty();
    $("#flight_division").empty();
    $("#train_division").empty();
    $("#hotel_division").empty();
    $("#emp_division").empty();
    $("#bm_additonaldoc_table").DataTable().destroy();

    adddoc(arg);
    $("#bm_additonaldoc_table").DataTable().ajax.reload();

    // $("#bm_additonaldoc_table").DataTable().ajax.reload();

    // bm_additonaldoc(arg);

    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoice_details_bmuser",
        type: "get",
        success: function (data) {
            $('#travel_tbl').hide();
            console.log(data);
            
            $("#ticket_status").val(data.ticket[0].status);
            $("iframe").attr("src", "about:blank");
            var resolvedPath = (data.ticket[0]['document_path'] == null && data.ticket[0]['req_selectedquote'])
                ? JSON.parse(data.ticket[0]['req_selectedquote']).file
                : data.ticket[0]['document_path'] + data.ticket[0]['document_name'];
            window.resolveFileUrl(resolvedPath).then(function(url) {
                $("iframe").attr("src", url);
            });
            if(data.ticket[0].req_type == 1){
                $(".req_emp_detail").hide();
            }
            else if(data.ticket[0].req_type == 2){
                $(".req_emp_detail").hide();
            }
            else if(data.ticket[0].req_type == null){
                $(".req_emp_detail").hide();
            }
            if (data.ticket[0].req_podate != null) {
                $("#vendorcodediv").show();
                $("#vendornamediv").show();
                $("#podatediv").show();
                $("#ponodiv").show();
                $("#vendorpoamountdiv").show();
                $("#po_date").val(data.ticket[0].req_podate);
                $("#po_number").val(data.ticket[0].req_ponumber);
                $("#vendor_code").val(data.ticket[0].req_povendorcode);
                $("#vendor_name").val(data.ticket[0].req_povendorname);
                $('#vendor_poamount').val(data.ticket[0].req_poamount);
                $("#poqcattachemntview").attr("href", data.po_attachment_url || "");

                quote1 = "<td>Quote-1</td>";
                quote2 = "<td>Quote-2</td>";
                quote3 = "<td>Quote-3</td>";
                $.map(
                    jQuery.parseJSON(data.ticket[0].req_quote1),
                    function (val, index) {
                        if (index == "file") {
                            console.log("" + val + "");
                            quote1 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                                val +
                                '") ></a></td>';
                        } else {
                            quote1 += "<td>" + val + "</td>";
                        }
                    }
                );
                $.map(
                    jQuery.parseJSON(data.ticket[0].req_quote2),
                    function (val, index) {
                        if (index == "file") {
                            quote2 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                                val +
                                '")></a></td>';
                        } else {
                            quote2 += "<td>" + val + "</td>";
                        }
                    }
                );
                $.map(
                    jQuery.parseJSON(data.ticket[0].req_quote3),
                    function (val, index) {
                        if (index == "file") {
                            quote3 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                                val +
                                '")></a></td>';
                        } else {
                            quote3 += "<td>" + val + "</td>";
                        }
                    }
                );

                $("#quote1row").html(quote1);
                $("#quote2row").html(quote2);
                $("#quote3row").html(quote3);

                if (data.ticket[0].req_finalquote == "quote1") {
                    $("#quote1row").css("background-color", "lightgreen");
                }
                if (data.ticket[0].req_finalquote == "quote2") {
                    $("#quote2row").css("background-color", "lightgreen");
                }
                if (data.ticket[0].req_finalquote == "quote3") {
                    $("#quote3row").css("background-color", "lightgreen");
                }
            } else {
                $("#vendorpoamountdiv").hide();
                $("#vendorcodediv").hide();
                $("#vendornamediv").hide();
                $("#podatediv").hide();
                $("#ponodiv").hide();

                $("#quotationdiv").hide();
            }
            if (data.checklist == false) {
                $("#tickettypeshowstatus").hide();
            }
            if(data.ticket[0].req_type == 3){
                $('#travel_tbl').show();
                $(".req_emp_detail").show();
                if (data.ticket[0]["payment_mode"]) {
                    $("#paydiv").show();
                    let paymentText = "NA";
                    if (data.ticket[0]["payment_mode"] == 1) {
                        paymentText = "Manual";
                    } else if (data.ticket[0]["payment_mode"] == 2) {
                        paymentText = "Credit Card";
                    }
                    $("#paytype").val(paymentText);
                }else{
                    $("#paydiv").hide();
                }
               
                if (data.ticket[0].cab_req) {
                    var cab_details = data.ticket[0].cab_req; 
                    var cab_details_json = JSON.parse(cab_details);

                    $.each(cab_details_json, function (index, value) {
                       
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
                if (data.ticket[0].flight_req) {
                    var flight_details = data.ticket[0].flight_req;
                    var flight_details_json = JSON.parse(flight_details);
                    $.each(flight_details_json, function (index, value) {
                        
                        if(index == "flight_travel_type"){
                            $("#flight_travel_type").val(value);
                            if(value == "1"){
                                value="Round Trip";
                            }else{
                                value="One Way";
                            }
                        }
                        var flight_formatted_index = index.replace(/flight_/g, '').replace(/_/g, ' ')
                        .replace(/\b\w/g, f => f.toUpperCase());

                        $("#flight_division").append(
                           ("<span><label for=''><b>"+(flight_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>") 
                        );
                    });               
                }else{
                    $("#flight_division").append(
                        ("<span>NA</span>")
                        );
                }
    
                if (data.ticket[0].train_req) {
                    var train_details = data.ticket[0].train_req;
                    var train_details_json = JSON.parse(train_details);
                    $.each(train_details_json, function (index, value) {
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
                if (data.ticket[0].hotel_req) {
                    var hotel_details = data.ticket[0].hotel_req;
                    var hotel_details_json = JSON.parse(hotel_details);
                    $.each(hotel_details_json, function (index, value) {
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
                // if(data.ticket[0].req_emp_id){
                //     var emp_details = data.ticket[0].req_emp_id;
                //     var emp_details_json = JSON.parse(emp_details);

                //     $.each(emp_details_json, function (index, value) {
                       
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
                                <td>${emp.emp_name}</td>
                                <td>${emp.emp_id}</td>
                                <td>${emp.emp_dep}</td>
                                <td>${emp.emp_com}</td>
                                <td>${emp.emp_bill}</td>
                            </tr>
                        `;
                    });

                    empTable += `</tbody></table>`;

                    $("#emp_division").append(empTable);
                } else {
                    $("#emp_division").append("<span>NA</span>");
                }
            }
            $("#select_busniness_approver").html(data.select_ba);
            if(data.ticket[0].approval_type != null && data.ticket[0].approval_type != 0) {
                $("#approval_type_bm").val(data.ticket[0].approval_type);
                $("#approval_type_row").show();
            } else {
                $("#approval_type_row").hide();
            }
            $("#request_from").val(data.requestor["request_from"]);
            $("#bill_emp").val(data.requestor["emp_bill"]);
            $("#com_emp").val(data.requestor["emp_com"]);
            $("#dep_emp").val(data.requestor["emp_dep"]);
            $("#id_emp").val(data.requestor["emp_id"]);

            $("#ticket_number_bm").text(data.ticket[0]["ticket_id"]);
            $("#ticket_id_bm").val(data.ticket[0]["id"]);
            $("#ird").text(data.ird);
            $("#lfd").text(data.lfd);
            $("#tracktimeline").html(data.tracktimeline);
            $("#ticket_type").attr("disabled", false);
            $("#invoice_typebm").text(data.invoice_type);
            if (data.ticket[0]["scanner_gst_applicable"] == "1") {
                $("#vendorgst_bm").text("YES");
            } else {
                $("#vendorgst_bm").text("NO");
            }
            $("#vendor_name_bm").text(
                data.ticket[0]["vendor_name"] != null
                    ? data.ticket[0]["vendor_name"]
                    : data.ticket[0]["vendorname"]
            );
            if (data.ticket[0]["status"] == "5") {
                if (data.checklist == true) {
                    $(".form_ticket_assign_submit").show();
                    $("#checklist_not_filled_error").hide();
                } else {
                    $(".form_ticket_assign_submit").hide();
                    $("#checklist_not_filled_error").show();
                }
                $("#ticketdetailsby_bm").show();
                $("#ticketdetailsby_scanner").show();
                $("#usrerselect").hide();
                $("#scanner_id").text(data.scanner_name);
                $("#bm_id").text(data.bm_name);
                $("#ticket_type").val(1);
                $("#ticket_type").attr("disabled", true);

                if (data.bh_name !== "") {
                    $("#bh_data").show();
                    $("#bh_id").text(data.bh_name);
                } else {
                    $("#bh_data").hide();
                }

                if (data.ticket[0]["ba_reason"] == null) {
                    $("#ba_reason_data").hide();
                    $("#bm_remark_data").hide();
                } else {
                    $("#ba_reason_data").show();
                    $("#ba_reason").text(data.ticket[0]["ba_reason"]);
                    $("#bm_remark_data").show();
                }
                if (data.ticket[0]["ba_to_bm"] != null) {
                    $("#ba_to_bm_data").show();
                    $("#ba_to_bm").text(data.ticket[0]["ba_to_bm"]);
                } else {
                    $("#ba_to_bm_data").hide();
                }
                $("#category_id").text(data.category_name);
                $("#ticket_id").text(data.ticket[0]["ticket_id"]);
                $("#invoice_number_bm").text(data.ticket[0]["invoice_no"]);
                $("#vendor_name_bm").text(
                    data.ticket[0]["vendor_name"] != null
                        ? data.ticket[0]["vendor_name"]
                        : data.ticket[0]["vendorname"]
                );
                $("#invoice_amount_bm").text(data.ticket[0]["invoice_amount"]);
                $("#invoice_date_bm").text(data.ticket[0]["invoice_date"]);
                $("#revertbtn").attr("custom-data", data.ticket[0]["id"]);
            }
            if (data.ticket[0]["status"] < 3) {
                $(".form_ticket_assign_submit").show();
                $("#ba_to_bm_data").hide();
            }
            if (data.ticket[0]["status"] == "55") {
                $("#ticketdetailsby_bm").show();
                $("#ticketdetailsby_scanner").show();
                $("#usrerselect").hide();
                $("#scanner_id").text(data.scanner_name);
                $("#bm_id").text(data.bm_name);
                if (data.bh_name !== "") {
                    $("#bh_data").show();
                    $("#bh_id").text(data.bh_name);
                } else {
                    $("#bh_data").hide();
                }
                if (data.ticket[0]["fm_reason"] == null) {
                    $("#fm_reason_data").hide();
                    $("#bm_remark_data").hide();
                } else {
                    $("#fm_reason_data").show();
                    $("#bm_remark_data").show();
                    $("#fm_reason").text(data.ticket[0]["fm_reason"]);
                }
                if (data.ticket[0]["scanner_remark"] == null) {
                    $("#scanner_remark_data").hide();
                } else {
                    $("#scanner_remark_data").show();
                    $("#scanner_remark").text(data.ticket[0]["scanner_remark"]);
                }
                if (data.ticket[0]["bh_to_bm"]) {
                    $("#bh_to_bm_data").show();
                    $("#bh_to_bm").text(data.ticket[0]["bh_to_bm"]);
                } else {
                    $("#bh_to_bm_data").hide();
                }
                $("#category_id").text(data.category_name);
                $("#ticket_id").text(data.ticket[0]["ticket_id"]);
                $("#invoice_number_bm").text(data.ticket[0]["invoice_no"]);
                $("#vendor_name_bm").show();

                $("#invoice_amount_bm").text(data.ticket[0]["invoice_amount"]);
                $("#invoice_date_bm").text(data.ticket[0]["invoice_date"]);
                $("#revertbtn").attr("custom-data", data.ticket[0]["id"]);

                $("#sap_no_number").val(data.ticket[0]["sap_po"]);
                $("#sap_grn_number").val(data.ticket[0]["sap_grn"]);
                $("#gl_code").val(data.ticket[0]["gl_code"]);
                $("#cost_center").val(data.ticket[0]["cost_center"]);
                $("#vendor_code").val(data.ticket[0]["vendor_code"]);
                $("#vendor_name_bm").text(
                    data.ticket[0]["vendor_name"] != null
                        ? data.ticket[0]["vendor_name"]
                        : data.ticket[0]["vendorname"]
                );
                $("#sap_ir").val(data.ticket[0]["sap_ir"]);
            }
            if (
                data.ticket[0]["status"] == "2" ||
                data.ticket[0]["status"] == "4"
            ) {
                if (data.checklist == true) {
                    $(".form_ticket_assign_submit").show();
                    $("#checklist_not_filled_error").hide();
                } else {
                    var ticketyype = $("#ticket_type").val();
                    $(".form_ticket_assign_submit").hide();
                    $("#checklist_not_filled_error").show();
                }

                $("#ticketdetailsby_scanner").show();
                $("#ticketdetailsby_bm").hide();
                if (data.ticket[0].approval_type == 1 && data.ticket[0].category_id==3) {
                    var ticketNo = data.ticket[0].ticket_id || '';
                    if (ticketNo.startsWith('HEPL')) {
                        $("#usrerselect_fm").show().find("input, select").prop("disabled", false);
                        $("#usrerselect_fs").hide().find("input, select").prop("disabled", true);
                    } else {
                        $("#usrerselect_fs").show().find("input, select").prop("disabled", false);
                        $("#usrerselect_fm").hide().find("input, select").prop("disabled", true);
                    }
                    $("#usrerselect").hide();
                }else{
                    $("#usrerselect").show();
                    $("#usrerselect_fs").hide().find("input, select").prop("disabled", true);
                    $("#usrerselect_fm").hide().find("input, select").prop("disabled", true);
                }
                $("#scanner_id").text(data.scanner_name);
                $("#bm_id").text(data.bm_name);
                $("#category_id").text(data.category_name);
                $("#ticket_type").val("");
                $("#ba_to_bm_data").hide();

                if (data.ticket[0]["ba_reason"] == null) {
                    $("#ba_reason_data").hide();
                    $("#bm_remark_data").hide();
                } else {
                    $("#ba_reason_data").show();
                    $("#ba_reason").text(data.ticket[0]["ba_reason"]);
                    $("#bm_remark_data").show();
                }
                if (data.ticket[0]["bm_reason"] == null) {
                    $("#bm_reason_data").hide();
                } else {
                    $("#bm_reason_data").show();
                    $("#bm_reason").text(data.ticket[0]["bm_reason"]);
                }
                if (data.ticket[0]["scanner_remark"] == null) {
                    $("#scanner_remark_data").hide();
                } else {
                    $("#scanner_remark_data").show();
                    $("#scanner_remark").text(data.ticket[0]["scanner_remark"]);
                }
                if (data.bh_name !== "") {
                    $("#bh_data").show();
                    $("#bh_id").text(data.bh_name);
                } else {
                    $("#bh_data").hide();
                }
                $("#ticket_id").text(data.ticket[0]["ticket_id"]);
                $("#invoice_number_bm").text(data.ticket[0]["invoice_no"]);
                $("#vendor_name_bm").text(
                    data.ticket[0]["vendor_name"] != null
                        ? data.ticket[0]["vendor_name"]
                        : data.ticket[0]["vendorname"]
                );
                $("#invoice_amount_bm").text(data.ticket[0]["invoice_amount"]);
                $("#invoice_date_bm").text(data.ticket[0]["invoice_date"]);
                $("#revertbtn").attr("custom-data", data.ticket[0]["id"]);
            }
            if (
                data.ticket[0]["status"] == "5" ||
                data.ticket[0]["status"] == "55"
            ) {
                $("#fileuploader").hide();
            }
            var tempcsrf = $("#csrf_token").val();

            $("#fileuploader").uploadFile({
                url: "upload_preapproved_doc",
                formData: {
                    action: "upload_preapproved_doc",
                    _token: tempcsrf,
                    ticket_id: arg,
                },
                fileName: "myfile",
                acceptFiles: "image/*",
                showPreview: true,
                previewHeight: "100px",
                previewWidth: "100px",
                showDelete: true,
                onSuccess: function (files, data, xhr, pd) {
                    $("#uploadvalidation").val(data.rdata);
                },
                deleteCallback: function (data, pd) {
                    for (var i = 0; i < data.rdata.length; i++) {
                        $.post(
                            "preapproveddocdelete",
                            {
                                op: "delete",
                                otherdoc_id: data.rdata[i],
                                docpath: data.data.document_path,
                                docname: data.data.document_name,
                            },
                            function (resp, textStatus, jqXHR) {
                                $("#uploadvalidation").val("");
                            }
                        );
                    }
                    pd.statusbar.hide();
                },
            });
        },
    });
}

function edit_checkbox(arg) {
    var tempcsrf = $("#csrf_token").val();
    $("#ChecklistModal_businessmanager").modal("show");
    $("#bm_checklist_form").trigger("reset");
    $("#emp_claim_checklists").hide();
    $("#emp_claim_bulk_controls").hide();
    $("#others_checklists").hide();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoices_detailsbm",
        type: "get",
        success: function (data) {
            console.log(data);
            if (data.ticket["category_id"] == 3) {
                $("#emp_claim_checklists").show();
                $("#emp_claim_bulk_controls").show();
                $("#others_checklists").hide();
            } else {
                $("#emp_claim_checklists").hide();
                $("#emp_claim_bulk_controls").hide();
                $("#others_checklists").show();
            }
            if (data.checklist.length !== 0) {
                $("#checklist_not_exist").hide();
                $("#checklist_exist").html(data.checklist);
            } else {
                $("#checklist_not_exist").show();
                $("#checklist_exist").html("");
            }
            $("#checklist_ticket_number").text(data.ticket["ticket_id"]);
            $("#checkbox_ticket_id").val(data.ticket["id"]);
            $("#bussiness_manager_table").DataTable().ajax.reload();
        },
    });
}

$("#bm_checklist_form").submit(function (e) {
    var isvalid1 = $("#bm_checklist_form").valid();
    if (isvalid1) {
        $("#ChecklistModal_businessmanager").modal("hide");
        e.preventDefault();
        $.ajax({
            method: "post",
            url: "save_checklist_bmuser",
            // data:$(this).find(":input:not(:hidden)").serialize(),
            data: $("#bm_checklist_form").serialize(),
            success: function (data) {
                console.log(data);
                if (!$.trim(data)) {
                    $("#bussiness_manager_table").DataTable().ajax.reload();
                } else {
                    var errorchecklists = data.predefined_checlists;

                    // console.log(data.predefined_checlists);
                    Swal.fire({
                        html:
                            "<h3 class='card-title mb-4' style='color:red'>Employee Cliams Failed ! </h3><br>" +
                            data.predefined_checlists +
                            "</br>",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, Revert it!",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            var id = $("#checkbox_ticket_id").val();
                            // alert(id);
                            $.ajax({
                                method: "post",
                                url: "revert_invoice",
                                data: {
                                    id: id,
                                    feedback: errorchecklists,
                                },
                                beforeSend: function () {
                                    normal();
                                },
                            });
                            var table12 = $(
                                "#bussiness_manager_table"
                            ).DataTable();
                            table12.ajax.reload();
                            window.location.reload();
                        }
                    });
                }

                // if(data.predefined_checlists)
                // var table12 = $("#bussiness_manager_table").DataTable();
                // table12.ajax.reload();
                // window.location.reload();
            },
        });
    }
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
        $("#iframe_view_attachment").attr("src", url);
    });
}

function other_view(arg, arg1) {
    var a = arg;
    var b = arg1;
    var aa = "upload/invoice_document/'+a+'/'+b+'";

    cons;
    $("#others_download").attr("href", a).attr("download", true);

    $("#others_download").click();
}
$("#business_maker_hold").click(function (e) {
    var id = $("#revertbtn").attr("custom-data");
    Swal.fire({
        icon: "warning",
        title: "Are you sure to Hold this Invoice !",
        text: "Enter Your Feedback",
        input: "text",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, ON-Hold it!",
    }).then((result) => {
        if (result.isConfirmed) {
            console.log(result.value);
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire("Please give Reason!");
            } else {
                $.ajax({
                    method: "post",
                    url: "business_maker_hold",
                    data: {
                        _token: tempcsrf,
                        id: id,
                        feedback: feedback,
                    },
                    beforeSend: function () {
                        normal();
                    },
                    success: function (data) {
                        if (data == 1) {
                            Swal.fire({
                                icon: "success",
                                text: "Invoice Hold Successfully👍",
                            });
                            var table12 = $(
                                "#bussiness_approver_table"
                            ).DataTable();
                            table12.ajax.reload();
                            $("iframe").attr("src", "");
                            window.location.reload();
                        }
                    },
                });
            }
        }
    });
});

function revert_ticket(arg) {
    Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, revert it!",
    }).then((result) => {
        if (result.isConfirmed) {
            // $.ajax({
            //     data: {
            //         "_token": "{{ csrf_token() }}",
            //         "ticket_id": arg
            //     },
            //     url: "{{ url('get_invoice_revert_bmuser') }}",
            //     type: "post",
            //     success: function(data) {
            //         console.log(data);
            //         $("iframe").attr("src", '');
            //         var table12 = $('#bussiness_manager_table').DataTable();
            //         table12.ajax.reload();
            //     }

            // });
            Swal.fire("Deleted!", data.message, "success");
        }
    });
}

function notification() {
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
        },
        url: "get_notification",
        type: "get",
        success: function (data) {
            $("#notificationcount").text(data.count);
            $.each(data.details, function (key, value) {
                $("#notificationticket").text(value.ticket_id);
                $("#notificationassigned").text(value.assigned_by);
                $("#notificationtime").text(value.updated_at);
            });
        },
    });
}

$("#type").on("change", function () {
    var type = $(this).val();
    if (type == 1) {
        $(".po_type").show();
        $(".non_po_type").hide();
    } else {
        $(".po_type").hide();
        $(".non_po_type").show();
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
function delete_adddoc(id) {
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: id,
        },
        url: "delete_bmadditonaldoc",
        type: "post",
        success: function (data) {
            console.log(data);
            // $("#bm_additonaldoc_table").DataTable().ajax.reload();

            if (data == 1) {
                // Swal.fire("Deleted!", data.message, "success");
                $("#bm_additonaldoc_table").DataTable().ajax.reload();
            }
        },
    });
}
// $('#bm_additonaldoc_table').dataTable();
// $("#bm_additonaldoc_table").DataTable().ajax.reload();

$("#upload_bm_additonaldoc").submit(function (event) {
    event.preventDefault();
    var tempcsrf = $("#csrf_token").val();

    var formData = new FormData($(this)[0]);
    formData.append("_token", tempcsrf);
    formData.append("invoice_id", $("#ticket_id_bm").val());
    $.ajax({
        url: "upload_bmadditonaldoc",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function (result) {
            console.log(result);
            $("#bm_additonaldoc_table").DataTable().ajax.reload();
        },
        error: function (data) {
            // console.log(data);
        },
    });
});

function view_addinvoice(arg, arg2) {
    $("#iframeadddoc").attr("src", "");
    window.resolveFileUrl(arg).then(function(url) {
        $("#iframeadddoc").attr("src", url);
    });
}
// $('#bm_additonaldocModal').on('hidden.bs.modal', function () {
//     // $("#bm_additonaldoc_table").DataTable().destroy();
//     $("#bm_additonaldoc_div").html('');

//   })
$("#gl_code").on("change",function(){
    gl_code();
});
function gl_code()
{

    var tempcsrf = $("#csrf_token").val();
    var company=$("#gl_code").val();
        $.ajax({
            data: {
                tempcsrf:tempcsrf,
                company:company,
            },
            type: "POST",
            url: "get_cost_center",
            success: function (result) {
                $("#cost_center").html(result);
            }
        });
}

function bulkSelectEmpClaim(action) {
    const empClaimTable = document.getElementById('emp_claim_checklists');
    if (!empClaimTable) return;
    
    const radioInputs = empClaimTable.querySelectorAll('input[type="radio"]');
    
    radioInputs.forEach(radio => {
        if (action === 'yes' && radio.value.trim() === 'Yes') {
            radio.checked = true;
        } else if (action === 'no' && radio.value.trim() === 'No') {
            radio.checked = true;
        } else if (action === 'clear') {
            radio.checked = false;
        }
    });
}