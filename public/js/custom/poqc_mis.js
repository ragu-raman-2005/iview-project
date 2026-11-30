$(function () {
    var start = moment().subtract(29, "days");
    var end = moment();
    var overallstart = moment().subtract(29, "days");
    var overallend = moment();

    function cb(start, end) {
        $("#reportrange span").html(
            start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY")
        );
        var tempcsrf = $("#csrf_token").val();
        $("#poqcmis_table").DataTable().clear().destroy();
        $("#poqcmis_table").DataTable({
            scrollX: true,
            order: [1, "Desc"],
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
                url: "get_poqcmisfilter",
                type: "GET",
                data: {
                    _token: tempcsrf,
                    start: start.format("YYYY-MM-DD"),
                    end: end.format("YYYY-MM-DD"),
                },
            },
            columns: [
                {
                    data: "current_date",
                    name: "current_date",
                },
                {
                    data: "ticket_id",
                    name: "ticket_id",
                },
                {
                    data: "vendor_name",
                    name: "vendor_name",
                },
                {
                    data: "po_number",
                    name: "po_number",
                },

                {
                    data: "invoice_amount",
                    name: "invoice_amount",
                },

                {
                    data: "assigned_to",
                    name: "assigned_to",
                },
                {
                    data: "status",
                    name: "status",
                },

                {
                    data: "observation",
                    name: "observation",
                },
                {
                    data: "qc_checked_on",
                    name: "qc_checked_on",
                },
            ],
        });

        $(".buttons-html5").addClass("btn");
        $(".buttons-html5").addClass("btn-primary");
        $(".buttons-html5").addClass("btn-sm");
    }

    function overall_cb(overallstart, overallend) {
        $("#overllreportrange span").html(
            overallstart.format("MMMM D, YYYY") +
                " - " +
                overallend.format("MMMM D, YYYY")
        );
        var tempcsrf = $("#csrf_token").val();
        $("#overallquality_checkermis_table").DataTable().clear().destroy();

        var table2 = $("#overallquality_checkermis_table").DataTable({
            scrollX: true,
            order: [1, "Desc"],
            pageLength: 50,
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
                url: "overall_misfilter",
                type: "GET",
                data: {
                    _token: tempcsrf,
                    start: overallstart.format("YYYY-MM-DD"),
                    end: overallend.format("YYYY-MM-DD"),
                },
            },
            columns: [
                {
                    data: "sap_posting_date",
                    name: "sap_posting_date",
                },
                {
                    data: "qc_received_date",
                    name: "qc_received_date",
                },
                {
                    data: "total_count",
                    name: "total_count",
                },
                {
                    data: "qc_count",
                    name: "qc_count",
                },
                {
                    data: "qc_covergae",
                    name: "qc_covergae",
                },
                {
                    data: "error_idenitified",
                    name: "error_idenitified",
                },
                {
                    data: "noofobservation",
                    name: "noofobservation",
                },
                {
                    data: "rateofdefect",
                    name: "rateofdefect",
                },
            ],
        });

        $(".buttons-html5").addClass("btn");
        $(".buttons-html5").addClass("btn-primary");
        $(".buttons-html5").addClass("btn-sm");
    }

    $("#reportrange").daterangepicker(
        {
            startDate: moment(),
            endDate: moment(),
            ranges: {
                "Over All": [moment().startOf("year"), moment()],
                Today: [moment(), moment()],
                Yesterday: [
                    moment().subtract(1, "days"),
                    moment().subtract(1, "days"),
                ],
                "Last 7 Days": [moment().subtract(6, "days"), moment()],
                "Last 30 Days": [moment().subtract(29, "days"), moment()],
                "This Month": [
                    moment().startOf("month"),
                    moment().endOf("month"),
                ],
                "Last Month": [
                    moment().subtract(1, "month").startOf("month"),
                    moment().subtract(1, "month").endOf("month"),
                ],
            },
        },
        cb

    );

    $("#overllreportrange").daterangepicker(
        {
            startDate: moment(),
            endDate: moment(),
            ranges: {
                "Over All": [moment().startOf("year"), moment()],
                Today: [moment(), moment()],
                Yesterday: [
                    moment().subtract(1, "days"),
                    moment().subtract(1, "days"),
                ],
                "Last 7 Days": [moment().subtract(6, "days"), moment()],
                "Last 30 Days": [moment().subtract(29, "days"), moment()],
                "This Month": [
                    moment().startOf("month"),
                    moment().endOf("month"),
                ],
                "Last Month": [
                    moment().subtract(1, "month").startOf("month"),
                    moment().subtract(1, "month").endOf("month"),
                ],
            },
        },
        cb
    );

    cb(start, end);
    overall_cb(overallstart, overallend);
});

$(document).ready(function () {
    $("#poqcmis_table").DataTable();
    var tempcsrf = $("#csrf_token").val();

});

function view_invoice1() {
    $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
}

function view_invoice(arg, arg1) {
    $("#myModal").modal("hide");
    $("iframe").attr("src", "");
    window.resolveFileUrl(arg).then(function(url) {
        $("#myModal").modal("show");
        $("iframe").attr("src", url);
    });
}

function edit_invoice(arg) {
    $("#AssigninvoiceModal_qualitychecker").modal("show");
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "get_invoice_details_qualitychecker",
        type: "get",
        success: function (data) {
            $("#scanner_id").text(data.ticket[0]["uploaded_by"]);
            $("#assigned from").text(data.ticket[0]["assigned_by"]);
            $("#ticket_id_qc").text(data.ticket[0]["ticket_id"]);
            $("#invoice_number_qc").text(data.ticket[0]["invoice_no"]);
            $("#sap_po_qc").text(data.ticket[0]["sap_po"]);
            $("#sap_grn").text(data.ticket[0]["sap_grn"]);
            $("#vendor_code_qc").text(data.ticket[0]["vendor_code"]);
            $("#vendor_name_qc").text(data.ticket[0]["vendor_name"]);
            $("#sap_ir_qc").text(data.ticket[0]["sap_ir"]);
            $("#invoice_amount_qc").text(data.ticket[0]["invoice_amount"]);
            $("#invoice_date_qc").text(data.ticket[0]["invoice_date"]);
            $("#ticket_id_qc").val(data.ticket[0]["id"]);
            $("#vendorgst_qc").val(data.ticket[0]["vendor_gst"]);
            $("#ticket_number_qc").text(data.ticket[0]["ticket_id"]);
        },
    });
}

function edit_checkbox(arg) {
    $(".slide-in-checkbox").addClass("ssslide-in-checkbox");
    $(".slide-in-checkbox").toggleClass("show");
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "ticketdetails_scanner",
        type: "get",
        success: function (data) {
            $("#checklist_ticket_number").text(data.ticket["ticket_id"]);
            $("#checkbox_ticket_id").val(data.ticket["id"]);
        },
    });
}

$("#finanace_manager_approve").click(function (e) {
    e.preventDefault();
    alert($("#assign_user_fs").val());
    var tempcsrf = $("#csrf_token").val();
    $.ajax({
        method: "post",
        url: "fm_approve",
        data: {
            _token: tempcsrf,
            auth_id: $("#auth_id").val(),
            ticket_id: $("#ticket_id_fs").val(),
            fp_user: $("#assign_user_fs").val(),
        },
        success: function (data) {
            $("#AssigninvoiceModal_financemanager").modal("hide");
            var table12 = $("#finance_sorter_table").DataTable();
            table12.ajax.reload();
        },
    });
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
            alert(data);
            $("#feedbacktbody").html(data);
        },
    });
}
