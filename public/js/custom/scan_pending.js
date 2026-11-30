var tempcsrf = $("#js_csrf_token").val();
$(document).ready(function () {
    if (typeof $.session.get("scantab2") === "undefined") {
        $.session.set("scantab1", "scantab1");
        $(".scantabactivity1").tab("show");
        $(".scantab1").addClass("active");
        $(".scantab2").removeClass("active");
    } else {
        $.session.set("scantab2", "scantab2");

        $(".scantabactivity2").addClass("active");
        $(".scantab2").tab("show");
        $(".scantab1").removeClass("active");

    }

    $("#req_form_ticket_assign_submit").prop("disabled", true);

    $("#form_ticket_assign_submit").prop("disabled", true);
    $("#form_ticket_assign").validate({
        rules: {
            invoice_amount: {
                required: true,
                number: true,
            },
        },
        messages: {
            invoice_amount: {
                required: "Please Enter Number",
                number: "Please enter numbers Only",
            },
        },
    });

    $("#scanner_checklist_form").validate();

    var tempcsrf = $("#js_csrf_token").val();
    var auth_id = $("#auth_id").val();
    var tableothers = $("#tableothers").DataTable({});
    var table1 = $("#invoice_list").DataTable({
        scrollX: true,
        order: [0, "desc"],
        lengthMenu: [[10], [10]],
        processing: true,
        serverSide: false,
        // columnDefs: [ { type: 'uploaded_at', 'targets': [2] } ],

        // columnDefs: [
        //     {
        //         targets: "no-sort",
        //         orderable: false,
        //         searchable: true,
        //     },
        // ],
        ajax: {
            url: "get_pending_invoices",
            type: "GET",
            data: {
                _token: tempcsrf,
                auth_id: auth_id,
            },
            beforeSend: function () {},
            error: function (xhr, error, thrown) {
                // alert(error);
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

    //test
    var table2 = $("#req_invoice_list").DataTable({
        scrollX: true,
        order: [1, "desc"],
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
            url: "get_reqpending_invoices",
            type: "GET",
            data: {
                _token: tempcsrf,
                auth_id: auth_id,
            },
            beforeSend: function () {},
            error: function (xhr, error, thrown) {
                // alert(error);
            },
        },
        columns: [
            {
                data: "ticket_id",
                name: "ticket_id",
            },
            {
                data: "pono",
                name: "pono",
            },
            {
                data:"vendorname",
                name:"vendorname",
            },
            {
                data:"travel_remark",
                name:"travel_remark",
            },
            {
                data: "action",
                name: "action",
            },
            {
                data: "status",
                name: "status",
            },
            {
                data: "uploaded_at",
                name: "uploaded_at",
            },


        ],
    });

    $(".tab_1").on("click", function () {
        table1.ajax.reload();
    });

    $(".tab_2").on("click", function () {
        table2.ajax.reload();
    });

    $("#selectcompany").change(function (e) {
        var tempcsrf = $("#js_csrf_token").val();
        console.log($('#media_type').val());
        $('#select_category').show();
        $("#upload_invoice").hide();
        if ($('#select_category').val() == 2 && $('#selectcompany').val() == 3 ) {
            $("#media_type").show();
            if ($('#media_type').val() != null) {
                $("#upload_invoice").show();
            }
        }else if($('#select_category').val() != null){
            $("#media_type").hide();
            $("#upload_invoice").show();
            var extraObj = $("#upload_invoice").uploadFile({
                dataType: "json",
                url: "upload_invoice",
                fileName: "myfile",
                allowedTypes: "jpg,jpeg,png,gif,pdf",
                formData: {
                    action: "upload_invoice",
                    companyid: $("#selectcompany").val(),
                    media_type: $("#media_type").val(),
                    companyname: $("#selectcompany")
                        .find("option:selected")
                        .text()
                        .substr(0, 4),
                    categoryid:$('#select_category').val(),
                    _token: tempcsrf,
                },
                showDelete: false,
                showDone: false,
                multiple: false,
                dragDrop: false,
                maxFileCount: 10,
                showProgress: true,
                allowDuplicates: true, // Prevent duplicate files
                duplicateStrict: false, // Note sure?
                showPreview: true, // Show images preview
                previewWidth: "100px", // Set image preview width
                showFileCounter: false, // Hide the counting of files
                onSuccess: function () {
                    $(".ajax-file-upload-container").hide();
                    $("#invoice_list").DataTable().clear().destroy();
                    window.location.reload();
                },
                onError: function (files, status, errMsg, pd) {},
            });
            $("#upload_invoice input[type='file']").attr("accept", "image/*,.pdf").prop("required", true);
        }
    });

    $("#select_category").change(function (e) {
        var tempcsrf = $("#js_csrf_token").val();
        $('#select_category').show();
        if ($('#select_category').val() == 2 && $('#selectcompany').val() == 3) {
            $("#media_type").show();
            if ($("#media_type").val() == null) {
                $("#upload_invoice").hide();
            }
            return;
        } else{
            $("#upload_invoice").show();
            $("#media_type").hide();
        }
        
        var extraObj = $("#upload_invoice").uploadFile({
            dataType: "json",
            url: "upload_invoice",
            fileName: "myfile",
            allowedTypes: "jpg,jpeg,png,gif,pdf",
            formData: {
                action: "upload_invoice",
                companyid: $("#selectcompany").val(),
                media_type: $("#media_type").val(),
                companyname: $("#selectcompany")
                    .find("option:selected")
                    .text()
                    .substr(0, 4),
                categoryid:$('#select_category').val(),
                _token: tempcsrf,
            },
            showDelete: false,
            showDone: false,
            multiple: false,
            dragDrop: false,
            maxFileCount: 10,
            showProgress: true,
            allowDuplicates: true, // Prevent duplicate files
            duplicateStrict: false, // Note sure?
            showPreview: true, // Show images preview
            previewWidth: "100px", // Set image preview width
            showFileCounter: false, // Hide the counting of files
            onSuccess: function () {
                $(".ajax-file-upload-container").hide();
                $("#invoice_list").DataTable().clear().destroy();
                window.location.reload();
            },
            onError: function (files, status, errMsg, pd) {},
        });
        $("#upload_invoice input[type='file']").attr("accept", "image/*,.pdf").prop("required", true);
    });

    $("#media_type").change(function (e) {
        $("#upload_invoice").show();
        var tempcsrf = $("#js_csrf_token").val();
        var extraObj = $("#upload_invoice").uploadFile({
            dataType: "json",
            url: "upload_invoice",
            fileName: "myfile",
            allowedTypes: "jpg,jpeg,png,gif,pdf",
            formData: {
                action: "upload_invoice",
                companyid: $("#selectcompany").val(),
                media_type: $("#media_type").val(),
                companyname: $("#selectcompany")
                    .find("option:selected")
                    .text()
                    .substr(0, 4),
                categoryid:$('#select_category').val(),
                _token: tempcsrf,
            },
            showDelete: false,
            showDone: false,
            multiple: false,
            dragDrop: false,
            maxFileCount: 10,
            showProgress: true,
            allowDuplicates: true, // Prevent duplicate files
            duplicateStrict: false, // Note sure?
            showPreview: true, // Show images preview
            previewWidth: "100px", // Set image preview width
            showFileCounter: false, // Hide the counting of files
            onSuccess: function () {
                $(".ajax-file-upload-container").hide();
                $("#invoice_list").DataTable().clear().destroy();
                window.location.reload();
            },
            onError: function (files, status, errMsg, pd) {},
        });
        $("#upload_invoice input[type='file']").attr("accept", "image/*,.pdf").prop("required", true);
    });

});

function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
}

function add_documents(invoice_id, id) {
    var tempcsrf = $("#js_csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: invoice_id,
        },
        url: "get_other_documents_table",
        type: "get",
        success: function (data) {
            if (data !== "") {
                $(".other_tbody" + invoice_id).html(data);
                $("#other_documnet_table" + invoice_id).show();
            } else {
                $("#other_documnet_table" + invoice_id).hide();
            }
            $("#other_upload" + invoice_id).modal("show");
        },
    });
    var tempcsrf = $("#js_csrf_token").val();
    var extraObjj = $("#fileuploader" + invoice_id).uploadFile({
        dataType: "json",
        url: "other_upload",
        fileName: "file",
        allowedTypes: "jpg,jpeg,png,gif,pdf,xlsx,xls",
        formData: {
            action: "other_upload",
            _token: tempcsrf,
        },
        showDelete: false,
        showDone: false,
        multiple: true,
        dragDrop: true,
        maxFileCount: 10,
        showProgress: true,
        allowDuplicates: true, // Prevent duplicate files
        duplicateStrict: false, // Note sure?
        showPreview: true, // Show images preview
        previewWidth: "100px", // Set image preview width
        showFileCounter: false,
        extraHTML: function () {
            var html =
                "<div><b>File For:</b><input type='hidden' name='invoice_id' value='" +
                invoice_id +
                "' /><input class='form-control' type='text' name='tags' /> <br/>";
            html += "</div>";
            return html;
        },
        autoSubmit: false,
    });
    $("#fileuploader" + invoice_id + " input[type='file']").attr("accept", "image/*,.pdf,.xlsx,.xls").prop("required", true);
    $("#extrabutton" + invoice_id).click(function (e) {
        extraObjj.startUpload();
        var called = false;
        if (!called) {
            called = true;
            setTimeout(function () {
                //<-----This can be an ajax request but keep in mind to set called=false when you get response or when the function has successfully executed.
                getotherdoc(invoice_id);

                called = false;
            }, 1000);
        }
    });

    function getotherdoc(invoice_id) {
        var tempcsrf = $("#js_csrf_token").val();
        $.ajax({
            data: {
                _token: tempcsrf,
                invoice_id: invoice_id,
            },
            url: "get_other_documents_table",
            type: "get",
            success: function (data) {
                if (data !== "") {
                    $("#other_documnet_table" + invoice_id).show();
                    $(".other_tbody" + invoice_id).html(data);
                } else {
                    $("#other_documnet_table" + invoice_id).hide();
                }
                $("#other_upload" + invoice_id).modal("show");
                $(".ajax-file-upload-statusbar").hide();
            },
        });
    }
    $("#otherdocscanneticketid" + invoice_id).text(id);
}

function delete_otherdoc(id, invoice_id) {
    var tempcsrf = $("#js_csrf_token").val();
    Swal.fire({
        text: "Are you sure to delete this Invoice !",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                method: "DELETE",
                url: "otherdocdelete",
                data: {
                    _token: tempcsrf,
                    otherdoc_id: id,
                },
                success: function (data) {
                    $.ajax({
                        data: {
                            _token: tempcsrf,
                            invoice_id: invoice_id,
                        },
                        url: "get_other_documents_table",
                        type: "get",
                        success: function (data) {
                            if (data !== "") {
                                $("#other_documnet_table" + invoice_id).show();
                                $(".other_tbody" + invoice_id).html(data);
                            } else {
                                $("#other_documnet_table" + invoice_id).hide();
                            }
                            $("#other_upload" + invoice_id).modal("show");
                            $(".ajax-file-upload-statusbar").hide();
                        },
                    });

                    Swal.fire("Deleted!", "success");
                },
            });
        }
    });
}

function view_invoice_blank(id) {
    window.open("view_invoice_blank?id=" + id + "", "_blank");
}

function view_invoice1() {
    $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
}

function view_invoice(arg, arg1) {
    $("#scannerpending_ticketid").text(arg1);
    window.resolveFileUrl(arg).then(function(url) {
        $("#scanner_view_iframe").attr("src", url);
    });
}

function view_reqinvoice(arg, arg1) {
    $("#scannerpending_reqticketid").text(arg1);
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}
function additional_view_invoice(arg, arg1,arg2) {
    $("#additonaldoc_ticketid").text(arg2);
    $("#myModal").modal('show');
    window.resolveFileUrl(arg + arg1).then(function(url) {
        $("iframe").attr("src", url);
    });
}

function edit_invoice(arg) {
    var tempcsrf = $("#js_csrf_token").val();

    $("#AssigninvoiceModal_scanner").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "ticketdetails_scanner",
        type: "get",
        dataType: "json",
        success: function (data) {
            console.log(data);

            $("iframe").attr("src", "about:blank");
            window.resolveFileUrl(data.ticket["document_path"] + "/" + data.ticket["document_name"]).then(function(url) {
                $("iframe").attr("src", url);
            });
            // disabled -category_assign
            $('#category_assign').prop('disabled', true);

            $("#gl_code").on("change",function(){
                gl_code();
            });

            if(data.ticket["category_id"]!=null){
                $("#category_assign").val(data.ticket["category_id"]);
                $("#cat_name").val(data["category_id"]);
                $("#category_assign").attr('readonly',true);
                if(data.ticket["category_id"]==3){
                    $('#empclaims_reqname').text('📌 Cliam_Request_by');
                    $('#empclaims_reqpurpose').text('📌 Cliam _Purpose');
                }else{
                    $('#empclaims_reqname').text('📌 Vendor Name');
                    $('#empclaims_reqpurpose').text('📌 Vendor Code');
                }
            }
            if(data.ticket["category_id"]==3){
                $('#approval_type_tr').show();
                $('.non_po_type_tr').show();
            }else{
                $('#approval_type_tr').hide();
                $('.non_po_type_tr').hide();
            }


            if (
                data.ticket["revert_status"] == 1 ||
                data.ticket["invoice_no"] != null
            ) {
                $("#invoice_number").val(data.ticket["invoice_no"]);
                $("#invoice_name").val(data.ticket["invoice_name"]);
                $("#invoice_amount").val(data.ticket["invoice_amount"]);
                $("#invoice_date").val(data.ticket["invoice_date"]);
                $("#priority").val(data.ticket["priority"]);
                $("#approval_type").val(data.ticket["approval_type"]);
                // $("#category_assign").val(data.ticket["category_id"]);
                $("#user_assign").val(data.ticket["bm_id"]);
                $("#checklist_not_filled_error").hide();
                $("#form_ticket_assign_submit").prop("disabled", false);
                $("#invoice_number").attr("readonly", true);
                $("#invoice_name").attr("readonly", true);
                $('#bm_remark').val(data.ticket['bm_reason']);
            } else {
                if (data.ticket["scanner_checklists_status"] == 1) {
                    $("#form_ticket_assign_submit").prop("disabled", false);
                    $("#checklist_not_filled_error").hide();
                    $("#invoice_number").attr("readonly", false);

                    if (data.ticket.req_podate != null) {
                        $("#quotationdiv").show();
                        $("#invoice_name").attr("readonly", true);
                        $("#vendorcodediv").show();
                        $("#vendornamediv").show();
                        $("#podatediv").show();
                        $("#ponodiv").show();
                        $("#vendorpoamountdiv").show();
                        $("#vendor_poamount").val(data.ticket.req_poamount);
                        $("#po_date").val(data.ticket.req_podate);
                        $("#po_number").val(data.ticket.req_ponumber);
                        $("#vendor_code").val(data.ticket.req_povendorcode);
                        $("#invoice_name").val(data.ticket.req_povendorname);
                        $("#invoice_name").attr("readonly", true);
                        quote1 = "<td>Quote-1</td>";
                        quote2 = "<td>Quote-2</td>";
                        quote3 = "<td>Quote-3</td>";
                        $.map(
                            jQuery.parseJSON(data.ticket.req_quote1),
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
                            jQuery.parseJSON(data.ticket.req_quote2),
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
                            jQuery.parseJSON(data.ticket.req_quote3),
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

                        if (data.ticket.req_finalquote == "quote1") {
                            $("#quote1row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                        if (data.ticket.req_finalquote == "quote2") {
                            $("#quote2row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                        if (data.ticket.req_finalquote == "quote3") {
                            $("#quote3row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                    } else {
                        $("#invoice_name").attr("readonly", false);
                        $("#vendorcodediv").hide();
                        $("#vendornamediv").hide();
                        $("#podatediv").hide();
                        $("#ponodiv").hide();
                        $("#quotationdiv").hide();
                    }
                } else {
                    $("#form_ticket_assign_submit").prop("disabled", true);
                    $("#checklist_not_filled_error").show();
                    if (data.ticket.req_podate != null) {
                        $("#invoice_name").attr("readonly", true);
                        $("#quotationdiv").show();
                        $("#vendorcodediv").show();
                        $("#vendornamediv").show();
                        $("#podatediv").show();
                        $("#ponodiv").show();
                        $("#vendorpoamountdiv").show();

                        $("#vendor_poamount").val(data.ticket.req_poamount);

                        $("#po_date").val(data.ticket.req_podate);
                        $("#po_number").val(data.ticket.req_ponumber);
                        $("#vendor_code").val(data.ticket.req_povendorcode);
                        $("#invoice_name").val(data.ticket.req_povendorname);

                        quote1 = "<td>Quote-1</td>";
                        quote2 = "<td>Quote-2</td>";
                        quote3 = "<td>Quote-3</td>";
                        $.map(
                            jQuery.parseJSON(data.ticket.req_quote1),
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
                            jQuery.parseJSON(data.ticket.req_quote2),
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
                            jQuery.parseJSON(data.ticket.req_quote3),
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

                        if (data.ticket.req_finalquote == "quote1") {
                            $("#quote1row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                        if (data.ticket.req_finalquote == "quote2") {
                            $("#quote2row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                        if (data.ticket.req_finalquote == "quote3") {
                            $("#quote3row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                    } else {
                        $("#invoice_name").attr("readonly", false);

                        $("#vendorcodediv").hide();
                        $("#vendornamediv").hide();
                        $("#podatediv").hide();
                        $("#ponodiv").hide();

                        $("#quotationdiv").hide();
                    }
                }
            }
            $('#billing_inv').change(function() {
                var billingStatus = $(this).val();
                var poField = $('#po_number_inv');
                
                if (billingStatus == '2') { // Billable
                    poField.prop('readonly', false).prop('required', true);
                    poField.attr('pattern', '^[a-zA-Z0-9]+$');
                } else if (billingStatus == '1') { // Non-Billable
                    poField.prop('readonly', true).prop('required', false);
                    poField.removeAttr('pattern').removeAttr('title');
                    poField.val('');
                }
            });
            if (data.ticket["bm_reason"] != null) {
                $("#bm_reason_data").show();
                $("#scanner_remark_data").show();
                $("#bm_reason").text(data.ticket["bm_reason"]);
                $("#vendor_name").val(data.ticket["vendorname"]);
                $("#vendor_code").val(data.ticket["vendor_code"]);
                $("#invoice_type").val(data.ticket['invoice_type']);
            } else {
                $("#bm_reason_data").hide();
                $("#scanner_remark_data").hide();
            }
            if (data.ticket['scanner_gst_applicable']) {
                $("#gst_applicable").val(data.ticket['scanner_gst_applicable']);
            }


            $("#ticket_number").text(data.ticket["ticket_id"]);
            $("#ticket_id").val(data.ticket["id"]);
            $("#ird").text(data.ird);
            $("#lfd").text(data.lfd);
        },
    });
}

function gl_code()
{
    var tempcsrf = $("#csrf_token").val();
    var company=$("#gl_code").val();
    $.ajax({
        data: {
            _token:tempcsrf,
            company:company,
        },
        type: "POST",
        url: "get_cost_center",
        success: function (result) {
            $("#cost_center").html(result);
        }
    });
}
function gl_code_req()
{
    var tempcsrf = $("#csrf_token").val();
    var company=$("#gl_code_req").val();
    $.ajax({
        data: {
            _token:tempcsrf,
            company:company,
        },
        type: "POST",
        url: "get_cost_center",
        success: function (result) {
            $("#cost_center_req").html(result);
        }
    });
}
function edit_reqinvoice(arg) {
    var tempcsrf = $("#js_csrf_token").val();
    $("#req_balanceamount").text("");
    $("#req_invoice_amount").val("");
    $("#req_AssigninvoiceModal_scanner").modal("show");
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
        url: "ticketdetails_scanner",
        type: "get",
        dataType: "json",

        success: function (data) {
            // console.log(data.ticket);
            $('#travel_tbl').hide();
            $("iframe").attr("src", "about:blank");
            if (data.document_preview_path) {
                window.resolveFileUrl(data.document_preview_path).then(function(url) {
                    $("iframe").attr("src", url);
                });
            }
            $("#req_balanceamount").text(data.payment_balance);
            $("#req_editticket_id").val(data.ticket["id"]);
            if(data.ticket.req_type == 1){
                $(".req_emp_detail").hide();
            }
            else if(data.ticket.req_type == 2){
                $(".req_emp_detail").hide();
            }
            else if(data.ticket.req_type == null){
                $(".req_emp_detail").hide();
            }
            if (data.ticket["revert_status"] == 1) {
                $("#invoice_number").val(data.ticket["invoice_no"]);
                $("#invoice_name").val(data.ticket["invoice_name"]);
                $("#req_invoice_amount").val(data.ticket["invoice_amount"]);
                $("#invoice_date").val(data.ticket["invoice_date"]);
                $("#priority").val(data.ticket["priority"]);
                $("#approval_type").val(data.ticket["approval_type"]);
                $("#category_assign").val(data.ticket["category_id"]);
                $("#user_assign").val(data.ticket["bm_id"]);
                $("#req_checklist_not_filled_error").hide();
                $("#req_form_ticket_assign_submit").prop("disabled", false);
                $('#vendor_poamount').val(data.ticket['req_poamount']);
            } else {
                if (data.ticket["scanner_checklists_status"] == 1) {
                    $("#req_form_ticket_assign_submit").prop("disabled", false);
                    $("#req_checklist_not_filled_error").hide();
                    if (data.ticket.req_podate != null) {
                        $("#quotationdiv").show();
                        $("#invoice_name").attr("readonly", true);
                        $("#vendorcodediv").show();
                        $("#vendornamediv").show();
                        $("#podatediv").show();
                        $("#ponodiv").show();
                        $("#vendorpoamountdiv").show();
                        $("#vendor_poamount").val(data.ticket.req_poamount);
                        $("#po_date").val(data.ticket.req_podate);
                        $("#po_number").val(data.ticket.req_ponumber);
                        $("#vendor_code").val(data.ticket.req_povendorcode);
                        $("#invoice_name").val(data.ticket.req_povendorname);
                        $("#invoice_name").attr("readonly", true);

                        // $('#quote1tr').show();
                        // $('#quote2tr').show();
                        // $('#quote3tr').show();
                        quote1 = "<td>Quote-1</td>";
                        quote2 = "<td>Quote-2</td>";
                        quote3 = "<td>Quote-3</td>";
                        $.map(
                            jQuery.parseJSON(data.ticket.req_quote1),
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
                            jQuery.parseJSON(data.ticket.req_quote2),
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
                            jQuery.parseJSON(data.ticket.req_quote3),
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

                        if (data.ticket.req_finalquote == "quote1") {
                            $("#quote1row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                        if (data.ticket.req_finalquote == "quote2") {
                            $("#quote2row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                        if (data.ticket.req_finalquote == "quote3") {
                            $("#quote3row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                    } else {
                        // $('#invoice_name').prop('readonly', false);
                        $("#invoice_name").attr("readonly", false);

                        $("#vendorcodediv").hide();
                        $("#vendornamediv").hide();
                        $("#podatediv").hide();
                        $("#ponodiv").hide();
                        $("#quotationdiv").hide();
                    }
                } else {
                    $("#req_form_ticket_assign_submit").prop("disabled", true);
                    $("#req_checklist_not_filled_error").show();
                    if (data.ticket.req_podate != null) {
                        $("#invoice_name").attr("readonly", true);
                        $("#quotationdiv").show();
                        $("#vendorcodediv").show();
                        $("#vendornamediv").show();
                        $("#podatediv").show();
                        $("#ponodiv").show();
                        $("#vendorpoamountdiv").show();

                        $("#vendor_poamount").val(data.ticket.req_poamount);

                        $("#po_date").val(data.ticket.req_podate);
                        $("#po_number").val(data.ticket.req_ponumber);
                        $("#vendor_code").val(data.ticket.req_povendorcode);
                        $("#invoice_name").val(data.ticket.req_povendorname);
                        // $('#quote1tr').show();
                        // $('#quote2tr').show();
                        // $('#quote3tr').show();
                        quote1 = "<td>Quote-1</td>";
                        quote2 = "<td>Quote-2</td>";
                        quote3 = "<td>Quote-3</td>";
                        $.map(
                            jQuery.parseJSON(data.ticket.req_quote1),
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
                            jQuery.parseJSON(data.ticket.req_quote2),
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
                            jQuery.parseJSON(data.ticket.req_quote3),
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

                        if (data.ticket.req_finalquote == "quote1") {
                            $("#quote1row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                        if (data.ticket.req_finalquote == "quote2") {
                            $("#quote2row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                        if (data.ticket.req_finalquote == "quote3") {
                            $("#quote3row").css(
                                "background-color",
                                "lightgreen"
                            );
                        }
                    } else {
                        $("#invoice_name").attr("readonly", false);

                        $("#vendorcodediv").hide();
                        $("#vendornamediv").hide();
                        $("#podatediv").hide();
                        $("#ponodiv").hide();

                        $("#quotationdiv").hide();
                    }
                }
            }
            if (data.ticket["bm_reason"] != null) {
                $("#bm_reason_data").show();
                $("#scanner_remark_data").show();
                $("#bm_reason").text(data.ticket["bm_reason"]);
            } else {
                $("#bm_reason_data").hide();
                $("#scanner_remark_data").hide();
            }
            if(data.ticket.req_type == 3){
                $('#travel_tbl').show();
                $(".req_emp_detail").show();
                if (data.ticket["payment_mode"]) {
                    $("#paydiv").show();
                    let paymentText = "NA";
                    if (data.ticket["payment_mode"] == 1) {
                        paymentText = "Manual";
                    } else if (data.ticket["payment_mode"] == 2) {
                        paymentText = "Credit Card";
                    }
                    $("#paytype").val(paymentText);
                }else{
                    $("#paydiv").hide();
                }

                if (data.ticket.cab_req) {
                    var cab_details = data.ticket.cab_req;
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
                if (data.ticket.flight_req) {
                    var flight_details = data.ticket.flight_req;
                    // console.log(flight_details);
                    $.each(flight_details, function (index, value) {
                        // console.log(index);
                        if (flight_details.hasOwnProperty(index)) {
                            console.log(index + ": " + value);
                        }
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

                if (data.ticket.train_req) {
                    var train_details = data.ticket.train_req;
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
                if (data.ticket.hotel_req) {
                    var hotel_details = data.ticket.hotel_req;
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
                // if(data.ticket.req_emp_id){
                //     var emp_details = data.ticket.req_emp_id;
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
            $("#gl_code_req").on("change",function(){
                gl_code_req();
            });
            $("#category_assign").change(function() {
                if ($(this).val() == "3") {
                    $("#approval_type_req").show();
                    $('.non_po_type_tr').show();
                } else {
                    $("#approval_type_req").hide();
                    $("#approval_type_req").val('');
                    $('.non_po_type_tr').hide();
                }
            });
            $("#ticket_number").text(data.ticket["ticket_id"]);
            $("#req_ticket_id").val(data.ticket["id"]);
            $("#ird").text(data.ird);
            $("#lfd").text(data.lfd);
            $("#req_vendor_gst").val(data.ticket["vendor_gst"]);
            $("#req_vendor_name").val(data.ticket["vendor_name"]);
            $("#req_vendor_code").val(data.ticket["vendor_code"]);
            var poPath = data.ticket && data.ticket.req_poattachement ? data.ticket.req_poattachement : "";
            if (poPath) {
                window.resolveFileUrl(poPath).then(function (url) {
                    $("#poqcattachemntview").attr("href", url || "");
                });
            } else {
                $("#poqcattachemntview").attr("href", data.poattach || "");
            }
            $("#request_from").val(data["request_from_id"]);
            $("#bill_emp").val(data["emp_bill"]);
            $("#com_emp").val(data["emp_com"]);
            $("#dep_emp").val(data["emp_dep"]);
            $("#id_emp").val(data["emp_id"]);
            $("#travel_remark").val(data.ticket["travel_remark"]);
        },
    });
}

function edit_checkbox(arg) {
    var tempcsrf = $("#js_csrf_token").val();
    $("#ChecklistModal_scanner").modal("show");
    $('#emp_claim_checklists').hide();
    $('#emp_claim_bulk_controls').hide();
    $('#others_checklists').hide();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "ticketdetails_scanner",
        type: "get",
        success: function (data) {
            console.log(data);
            if(data.ticket["category_id"]==3){
                $('#emp_claim_checklists').show();
                $('#emp_claim_bulk_controls').show();
                $('#others_checklists').hide();
            }else{
                $('#emp_claim_checklists').hide();
                $('#emp_claim_bulk_controls').hide();
                $('#others_checklists').show();
            }
            if (data.checklist.length !== 0) {

                $("#checklist_exist").html(data.checklist);
                $("#checklist_not_exist").hide();
            } else {
                $("#checklist_not_exist").show();
                $("#checklist_exist").html("");
            }
            $("#checklist_ticket_number").text(data.ticket["ticket_id"]);
            $("#checkbox_ticket_id").val(data.ticket["id"]);
        },
    });
}

function edit_reqcheckbox(arg) {
    var tempcsrf = $("#js_csrf_token").val();
    $("#req_checklist_exist").html("");
    $("#req_ChecklistModal_scanner").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "ticketdetails_scanner",
        type: "get",
        success: function (data) {
            if (data.checklist.length !== 0) {
                $("#req_checklist_exist").html(data.checklist);
                $("#req_checklist_not_exist").hide();
            } else {
                $("#req_checklist_not_exist").show();
                $("#req_checklist_exist").html("");
            }
            $("#req_checklist_ticket_number").text(data.ticket["ticket_id"]);
            $("#req_checkbox_ticket_id").val(data.ticket["id"]);
        },
    });
}

function delete_invoice(arg) {
    var tempcsrf = $("#js_csrf_token").val();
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
                        $("iframe").attr("src", "");

                        var table12 = $("#invoice_list").DataTable();
                        table12.ajax.reload();
                    },
                });
            }
            Swal.fire("Deleted!", data.message, "success");
        }
    });
}

$("#scanner_checklist_form").submit(function (e) {
    e.preventDefault();
    var isvalid = $("#scanner_checklist_form").valid();
    if (isvalid) {
        $.ajax({
            method: "post",
            url: "save_checklist_scanner",
            data: $("#scanner_checklist_form").serialize(),
            success: function (data) {
                $("#ChecklistModal_scanner").modal("hide");
                var table2 = $("#invoice_list").DataTable();
                table2.ajax.reload();
            },
        });
    }
});

$("#scanner_reqchecklist_form").submit(function (e) {
    e.preventDefault();
    var isvalid = $("#scanner_reqchecklist_form").valid();
    if (isvalid) {
        $.ajax({
            method: "post",
            url: "save_reqchecklist_scanner",
            data: $("#scanner_reqchecklist_form").serialize(),

            success: function (data) {
                console.log(data);
                $("#req_ChecklistModal_scanner").modal("hide");
                var table2 = $("#req_invoice_list").DataTable();
                table2.ajax.reload();
            },
        });
    }
});

$("#form_ticket_assign_reverted").submit(function (e) {
    e.preventDefault();
    Swal.fire({
        text: "Are you sure to Assign this Invoice !",
        icon: "success",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, Assign it!",
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                method: "post",
                url: "assign-ticket2",
                data: $("#form_ticket_assign_reverted").serialize(),
                success: function (data) {
                    console.log(data);
                    $("#form_ticket_assign").trigger("reset");
                    $("iframe").attr("src", "");
                    $("#AssigninvoiceModal_scanner").modal("hide");
                    var table12 = $("#invoice_list").DataTable();
                    table12.ajax.reload();
                },
            });
            Swal.fire("Deleted!", data.message, "success");
        }
    });
});

$("#form_ticket_assign").submit(function (e) {
    e.preventDefault();
    var id = $("#ticket_id").val();
    var isvalid = $("#form_ticket_assign").valid();
    var isvalid1 = $("#scanner_checklist_form").valid();
    // $("#AssigninvoiceModal_scanner").modal("show");

    if (isvalid) {
        $.ajax({
            method: "post",
            url: "duplicate_invoice_check",
            data: $("#form_ticket_assign").serialize(),
            success: function (res) {
                if (res != 0) {
                    Swal.fire({
                        text: "This Informations Already Exists in Another Invoice!!!",
                        icon: "warning",
                        // showContinueButton: true,
                        showDenyButton: true,
                        showCancelButton: true,
                        confirmButtonText: "View",
                        denyButtonText: "Continue",
                        customClass: {
                            actions: "my-actions",
                            cancelButton: "order-1 right-gap",
                            confirmButton: "order-2",
                            denyButton: "order-3",
                            // continueButton:'order-3'
                        },
                        denyButtonColor: "#4bba32",
                    }).then((result) => {
                        if (result.isConfirmed) {
                            view_invoice_blank(res);
                        } else if (result.isCancel) {
                            $("#AssigninvoiceModal_scanner").modal("hide");
                        } else {

                            $("#form_ticket_assign_submit").prop(
                                "disabled",
                                true
                            );

                            $("#form_ticket_assign_submit").html(
                                `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Assiging...`
                            );
                            $.ajax({
                                method: "post",
                                url: "assign-ticket",
                                data: $("#form_ticket_assign").serialize(),
                                beforeSend: function () {
                                    normal();
                                },
                                success: function (data) {
                                    console.log(data);
                                    $("#form_ticket_assign").trigger("reset");
                                    $("iframe").attr("src", "");
                                    $("#AssigninvoiceModal_scanner").modal(
                                        "hide"
                                    );
                                    var table12 =
                                        $("#invoice_list").DataTable();
                                    table12.ajax.reload();
                                    Swal.fire({
                                        icon: "success",
                                        text: "Form Submit Successfully👍",
                                    });
                                },
                            });
                        }
                    });
                } else {



                    Swal.fire({

                        icon: "warning",
                        title: "Are You Sure You want to Approve!!!",
                        text: "Enter Your Remark(Optional)",
                        input: "text",
                        showCancelButton: true,
                        confirmButtonColor: "#3085d6",
                        cancelButtonColor: "#d33",
                        confirmButtonText: "Yes, Approve it!",

                        // text: "Are you sure to Assign this Invoice !",
                        // icon: "success",
                        // input:'text',
                        // showCancelButton: true,
                        // confirmButtonColor: "#3085d6",
                        // cancelButtonColor: "#d33",
                        // confirmButtonText: "Yes, Assign it!",
                    }).then((result) => {

                        if (
                            $("#vendor_poamount").val() >=
                                $("#invoice_amount").val() &&
                            $("#vendor_poamount").val() != null
                        ) {
                            if (result.isConfirmed) {
                                $.ajax({
                                    method: "post",
                                    url: "assign-ticket",
                                    data: $("#form_ticket_assign").serialize()+ "&feedback=" + result.value,
                                    beforeSend: function () {
                                        normal();
                                    },
                                    success: function (data) {
                                        // console.log(data);
                                        $("#form_ticket_assign_submit").prop(
                                            "disabled",
                                            false
                                        );
                                        // $("#form_ticket_assign_submit").html(
                                        //     `<span></span>Upload and Send`
                                        // );
                                        $("#form_ticket_assign").trigger(
                                            "reset"
                                        );
                                        $("iframe").attr("src", "");
                                        $("#AssigninvoiceModal_scanner").modal(
                                            "hide"
                                        );
                                        var table12 =
                                            $("#invoice_list").DataTable();
                                        table12.ajax.reload();
                                        Swal.fire({
                                            icon: "success",
                                            text: "Form Submit Successfully👍",
                                        });
                                    },
                                });
                            }

                            $("#invoice_amount").val("");
                            // window.location.reload();
                        } else if ($("#vendor_poamount").val() == "") {
                            if (result.isConfirmed) {
                                $.ajax({
                                    method: "post",
                                    url: "assign-ticket",
                                    data: $("#form_ticket_assign").serialize()+"&feedback=" + result.value,
                                    beforeSend: function () {
                                        normal();
                                    },
                                    success: function (data) {
                                        // console.log(data);
                                        $("#form_ticket_assign_submit").prop(
                                            "disabled",
                                            false
                                        );
                                        // $("#form_ticket_assign_submit").html(
                                        //     `<span></span>Upload and Send`
                                        // );
                                        $("#form_ticket_assign").trigger(
                                            "reset"
                                        );
                                        $("iframe").attr("src", "");
                                        $("#AssigninvoiceModal_scanner").modal(
                                            "hide"
                                        );
                                        var table12 =
                                            $("#invoice_list").DataTable();
                                        table12.ajax.reload();
                                        Swal.fire({
                                            icon: "success",
                                            text: "Form Submit Successfully👍",
                                        });
                                    },
                                });
                            }

                            $("#invoice_amount").val("");
                            // window.location.reload();
                        } else {
                            Swal.fire({
                                text: "Po value greater than Invoice Amount !",
                                icon: "info",
                            });
                            $("#invoice_amount").val("");
                        }
                    });



                }
            },
        });
    }
});

$("#req_form_ticket_assign_submit").click(function (e) {
    e.preventDefault();

    var id = $("#ticket_id").val();
    var isvalid = $("#req_form_ticket_assign").valid();
    var isvalid1 = $("#scanner_reqchecklist_form").valid();

    if (isvalid) {

    if (
        parseInt($("#vendor_poamount").val()) >=
        parseInt($("#req_invoice_amount").val())
    ) {

        Swal.fire({
            text: "Are you sure to Assign this Invoice !",
            icon: "success",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, Assign it!",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    method: "post",
                    url: "assign-ticket",
                    data: $("#req_form_ticket_assign").serialize(),
                    beforeSend: function () {
                        normal();
                    },
                    success: function (data) {
                        $("#form_ticket_assign_submit").prop("disabled", false);

                        $("#req_form_ticket_assign").trigger("reset");
                        $("iframe").attr("src", "");
                        $("#AssigninvoiceModal_scanner").modal("hide");
                        var table12 = $("#invoice_list").DataTable();
                         table12.ajax.reload();
                    },
                });
                Swal.fire({
                    icon: "success",
                    text: "Invoice Submit Successfully👍",
                }).then(function () {
                    location.reload();
                });
                $("#req_invoice_amount").val("");
             }
        });
        } else {
            Swal.fire({
                text: "Invoice Amount greater than PO Amount !",
                icon: "info",
            });
            $("#req_invoice_amount").val("");
        }

}
});

$("#AssigninvoiceModal_scanner").on("hidden.bs.modal", function () {
    $("#form_ticket_assign").trigger("reset");
});
$("#ChecklistModal_scanner").on("hidden.bs.modal", function () {
    $("#scanner_checklist_form").trigger("reset");
});

function view_other_document(id) {
    var tempcsrf = $("#js_csrf_token").val();

    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: id,
        },
        url: "get_other_documents_table",
        type: "get",
        success: function (data) {
            $(".other_tbody").html(data);
            $("#view_other_documents").modal("show");
        },
    });
}

function rejectreq_invoice(id) {
    var tempcsrf = $("#js_csrf_token").val();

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
                Swal.fire("Please give Reason!");
            }else{
                $.ajax({
                    data: {
                        _token: tempcsrf,
                        invoice_id: id,
                        feedback: feedback,
                    },
                    url: "reject_reqtickets",
                    type: "post",
                    success: function (data) {
                        console.log(data);
                        Swal.fire({
                            icon: "success",
                            text: "Invoice Revert by Scanner!👍",
                        });
                        window.location.reload();
                    },
                });
            }

        }
    });
}

function partialamount(e) {
    e.preventDefault();
    var tempcsrf = $("#js_csrf_token").val();

    $("#partialpayment").modal("show");
    $(".previousamt_tbody").html("");
    $("#totalpoamount").text("");
    $("#balancepoamount").text("");
    $(".previousamt_tbody").html("");
    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: $("#req_ticket_id").val(),
        },
        url: "get_partial_payment",
        type: "get",
        success: function (data) {
            console.log(data);
            $("#totalpoamount").text(data.totalpoamount);
            $("#balancepoamount").text(data.balancepoamount);
            $(".previousamt_tbody").html(data.paymenthistory);
        },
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

$(".scantab2").click(function (e) {
    e.preventDefault();
    $.session.set("scantab2", "scantab2");
    $.session.set("scantab1", "");
    $("iframe").attr("src", '');
    $("#scannerpending_ticketid").text('');


});
$(".scantab1").click(function (e) {
    e.preventDefault();
    $.session.set("scantab1", "scantab1");
    $.session.set("scantab2", "");
    $("iframe").attr("src", '');
    $("#scannerpending_ticketid").text('');
});


// ActivityFlow-html
function view_activity(id, id1) {
    var tempcsrf = $('#csrf_token').val();
    $("#tracktimeline").html('');
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": id
        },
        url: 'activity',
        type: "get",
        success: function(data) {
            $("#myActivityModal").modal('show');
            $('#myactivityticket_numbers').text(id1);
            if(data.approval_type=="1") {
                showing_approval_type="-Pre Approval";
            }else if(data.approval_type=="2") {
                showing_approval_type="-Post Approval";
            }else{
                showing_approval_type="";
            }
            $('#show_approval_type').text(showing_approval_type);
            $("#tracktimeline").html(data.tracktimeline);
        }
    });
}



// Requesor-ActivityFlow-html
function view_requesor_activity(id, id1) {
    console.log(id1);
    var tempcsrf = $('#csrf_token').val();
    $('#req_myactivityticket_numbers').text('');
    $("#requestortracktimeline").html('');
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": id
        },
        url: 'activity',
        type: "get",
        success: function(data) {
            $("#myActivityrequestorModal").modal('show');
            $('#req_myactivityticket_numbers').text(id1);
            if(data.approval_type=="1") {
                showing_approval_type="-Pre Approval";
            }else if(data.approval_type=="2") {
                showing_approval_type="-Post Approval";
            }else{
                showing_approval_type="";
            }
            $('#show_approval_type').text(showing_approval_type);
            $("#requestortracktimeline").html(data.tracktimeline);
        }
    });
}



function documnetdeletereq_invoice(id){
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": id
        },
        url: 'doc_reqinvoice_delete',
        type: "post",
        success: function(data) {
            // console.log(data);
            $("#req_invoice_list").DataTable().ajax.reload();
            // $("#myActivityrequestorModal").modal('show');
            // $('#req_myactivityticket_numbers').text(id1);
            // $("#requestortracktimeline").html(data.tracktimeline);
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


