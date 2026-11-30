$(function () {
    var start = moment().subtract(29, "days");
    var end = moment();
    var overallstart = moment().subtract(29, "days");
    var overallend = moment();
    var qcreportstart = moment().subtract(29, "days");
    var qcreportend = moment();
    var ttt = "" + window.location.href;

    var uuu =
        "" +
        ttt +
        "/" +
        "share_misqc_processing?start=2022-12-27&end=2023-01-25";
    const shareData = {
        title: "i-VIEW",
        text: "i-VIEW QC-MIS",
        url: uuu,
    };

    const btn = document.querySelector("#buttonshare");
    const resultPara = document.querySelector(".result");

    // Share must be triggered by "user activation"
    btn.addEventListener("click", async () => {
        try {
            await navigator.share(shareData);
            resultPara.textContent = "MDN shared successfully";
        } catch (err) {
            resultPara.textContent = `Error: ${err}`;
        }
    });

    function cb(start, end) {
        $("#reportrange span").html(
            start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY")
        );

        var tempcsrf = $("#csrf_token").val();
        $("#quality_checkermis_table").DataTable().clear().destroy();

        document.getElementById("buttonshare").style.display = "block";

        $("#quality_checkermis_table").DataTable({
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
                url: "get_misfilter",
                type: "GET",
                data: {
                    _token: tempcsrf,
                    start: start.format("YYYY-MM-DD"),
                    end: end.format("YYYY-MM-DD"),
                },
                // beforeSend: function() {},
                // error: function(xhr, error, thrown) {
                //     alert(error);
                // }
            },
            fnRowCallback: function (nRow, aData, iDisplayIndex) {
                // $("td:first", nRow).html(iDisplayIndex + 1);
                // return nRow;
            },
            columns: [
                // {
                //     data: 'invoice_id',
                //     name: 'invoice_id'
                // },

                {
                    data: "sap_posting_date",
                    name: "sap_posting_date",
                },
                {
                    data: "ticket_id",
                    name: "ticket_id",
                },
                {
                    data: "sap_posted_by",
                    name: "sap_posted_by",
                },
                {
                    data: "invoice_number",
                    name: "invoice_number",
                },

                {
                    data: "invoice_name",
                    name: "invoice_name",
                },

                {
                    data: "invoice_amount",
                    name: "invoice_amount",
                },
                {
                    data: "tds_applicable",
                    name: "tds_applicable",
                },

                {
                    data: "invoice_type",
                    name: "invoice_type",
                },
                {
                    data: "process_status",
                    name: "process_status",
                },
                {
                    data: "qc_received_date",
                    name: "qc_received_date",
                },
                // {
                //     data: "status",
                //     name: "status",
                // },
                // {
                //     data: "action",
                //     name: "action",
                // },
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
                url: "overall_misfilter",
                type: "GET",
                data: {
                    _token: tempcsrf,
                    start: overallstart.format("YYYY-MM-DD"),
                    end: overallend.format("YYYY-MM-DD"),
                },
                // beforeSend: function() {},
                // error: function(xhr, error, thrown) {
                //     alert(error);
                // }
            },
            fnRowCallback: function (nRow, aData, iDisplayIndex) {
                // $("td:first", nRow).html(iDisplayIndex + 1);
                // return nRow;
            },
            columns: [
                // {
                //     data: 'invoice_id',
                //     name: 'invoice_id'
                // },
                // "invoice_id", 'sap_posting_date', 'total_count','qc_count','qc_covergae','error_idenitified','noofobservation','rateofdefect','qc_received_date'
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

    function qcreportfilter(qcreportstart, qcreportend) {
        $("#qcreportrange span").html(
            qcreportstart.format("MMMM D, YYYY") +
                " - " +
                qcreportend.format("MMMM D, YYYY")
        );
        var tempcsrf = $("#csrf_token").val();
        $("#overallquality_report_table").DataTable().clear().destroy();

        var table2 = $("#overallquality_report_table").DataTable({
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
                url: "qcreport_filter",
                type: "GET",
                data: {
                    _token: tempcsrf,
                    start: qcreportstart.format("YYYY-MM-DD"),
                    end: qcreportend.format("YYYY-MM-DD"),
                },
                // beforeSend: function() {},
                // error: function(xhr, error, thrown) {
                //     alert(error);
                // }
            },
            fnRowCallback: function (nRow, aData, iDisplayIndex) {
                // $("td:first", nRow).html(iDisplayIndex + 1);
                // return nRow;
            },
            columns: [
                {
                    data: 'ticket_id',
                    name: 'ticket_id'
                },
                {
                    data: 'current_assigne',
                    name: 'current_assigne'
                },{
                    data: 'process_status',
                    name: 'process_status'
                },{
                    data: 'po_type',
                    name: 'po_type'
                },{
                    data: 'remarkfp',
                    name: 'remarkfp'
                },
                {
                    data: 'sap_po',
                    name: 'sap_po'
                },{
                    data: 'sap_grn',
                    name: 'sap_grn'
                },{
                    data: 'sap_invoice',
                    name: 'sap_invoice'
                },{
                    data: 'sap_posting_date',
                    name: 'sap_posting_date'
                },
                {
                    data: 'mvendor',
                    name: 'mvendor'
                },{
                    data: 'm_invoiceid',
                    name: 'm_invoiceid'
                },{
                    data: 'm_invoiceamount',
                    name: 'm_invoiceamount'
                },
                {
                    data: 'm_invoicedate',
                    name: 'm_invoicedate'
                },
                {
                    data: 'sap_ir',
                    name: 'sap_ir'
                },
                {
                    data: 'scan_date',
                    name: 'scan_date'
                }, {
                    data: 'bm_to_ba',
                    name: 'bm_to_ba'
                },
                {
                    data: 'ba_to_bh',
                    name: 'ba_to_bh'
                },
                {
                    data: 'bh_to_bm',
                    name: 'bh_to_bm'
                },
                {
                    data: 'ba_to_bm',
                    name: 'ba_to_bm'
                }, {
                    data: 'bm_to_fs',
                    name: 'bm_to_fs'
                },
                {
                    data: 'fs_to_fm',
                    name: 'fs_to_fm'
                },
                {
                    data: 'fm_to_fc',
                    name: 'fm_to_fc'
                },
              {
                    data: 'scanner_name',
                    name: 'scanner_name'
                },{
                    data: 'bm_name',
                    name: 'bm_name'
                },{
                    data: 'ba_name',
                    name: 'ba_name'
                },{
                    data: 'fs_name',
                    name: 'fs_name'
                },{
                    data: 'fm_name',
                    name: 'fm_name'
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
                "Last Year": [
                    moment().subtract(1, "year").startOf("year"),
                    moment().subtract(1, "year").endOf("year"),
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
                "Last Year": [
                    moment().subtract(1, "year").startOf("year"),
                    moment().subtract(1, "year").endOf("year"),
                ],
            },
        },
        overall_cb
    );

    $("#qcreportrange").daterangepicker(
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
                "Last Year": [
                    moment().subtract(1, "year").startOf("year"),
                    moment().subtract(1, "year").endOf("year"),
                ],
            },
        },
        qcreportfilter
    );

    cb(start, end);
    overall_cb(overallstart, overallend);
    qcreportfilter(overallstart, overallend);

});

$(document).ready(function () {
    $("#quality_checkermis_table").DataTable();
    $("#overallquality_checkermis_table").DataTable();
    $("#overallquality_report_table").DataTable();

    var tempcsrf = $("#csrf_token").val();
});

$(".mistabactivity2").click(function (e) {
    $("#overallquality_checkermis_table").DataTable().ajax.reload();
});
$(".mistabactivity3").click(function (e) {
    $("#overallquality_report_table").DataTable().ajax.reload();
});

$(".view").click(function (e) {
    e.preventDefault();

    if ($(this).hasClass("pdf")) {
        $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
    } else if ($(this).hasClass("excel")) {
        $("iframe").attr(
            "src",
            "https://view.officeapps.live.com/op/embed.aspx?src=http://www.learningaboutelectronics.com/Articles/Example.xlsx"
        );
    } else {
        $("iframe").attr("src", "assets/images/logo-sm-dark.png");
    }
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
