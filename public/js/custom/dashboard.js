var tempcsrf = $("#csrf_token").val();
$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();

    $(".buttons-html5").addClass("btn");
    $(".buttons-html5").addClass("btn-primary");
    $(".buttons-html5").addClass("btn-sm");
});
$(function () {
    var start = moment().subtract(29, "days");
    var end = moment();
    // var start = moment();
    // var end = moment();

    function cb(start, end) {
        var tempcsrf = $("#csrf_token").val();

        $("#dashboard_reportrange span").html(
            start.format("MMMM D, YYYY") + " - " + end.format("MMMM D, YYYY")
        );

        // console.log(start.format('YYYY-MM-DD'));
        $("#dashboard_table").dataTable().fnDestroy();

        var table1 = $("#dashboard_table").DataTable({
            scrollX: true,
            order: [0, "Desc"],
            pageLength: 10,
            processing: true,

            // "columnDefs": [{
            //     "targets": 'no-sort',
            //     "orderable": false,
            //     "searchable": true,
            // }],
            dom: "Bfrtip",
            buttons: [
                "excelHtml5",
                // 'csvHtml5',
                // 'pdfHtml5'
            ],
            ajax: {
                url: "get_invoice_dashboarduser",
                type: "GET",
                data: {
                    _token: tempcsrf,
                    start: start.format("YYYY-MM-DD"),
                    end: end.format("YYYY-MM-DD"),

                    // 'auth_id': auth_id
                },
                beforeSend: function () {},
                error: function (xhr, error, thrown) {
                    alert(error);
                },
            },
            fnRowCallback: function (nRow, aData, iDisplayIndex) {
                $("td:first", nRow).html(iDisplayIndex + 1);
                return nRow;
            },
            columns: [
                {
                    data: "ticket_id",
                    name: "ticket_id",
                },
                {
                    data: "ticket_id",
                    name: "ticket_id",
                },

                {
                    data: "invoice_id",
                    name: "invoice_id",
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
                    data: "invoice_date",
                    name: "invoice_date",
                },
                {
                    data: "assigned_to",
                    name: "assigned_to",
                },
                {
                    data: "scanner_days",
                    name: "scanner_days",
                },
                {
                    data: "bm_days",
                    name: "bm_days",
                },
                {
                    data: "ba_days",
                    name: "ba_days",
                },
                {
                    data: "fs_days",
                    name: "fs_days",
                },
                {
                    data: "fm_days",
                    name: "fm_days",
                },
                {
                    data: "fc_days",
                    name: "fc_days",
                },

                {
                    data: "ageing",
                    name: "ageing",
                },
                {
                    data: "pending_days",
                    name: "pending_days",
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
    }

    $("#dashboard_reportrange").daterangepicker(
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
});
if ($("#authid").val() == 2) {
    table1.column(8).visible(false);
    table1.column(9).visible(false);
    table1.column(10).visible(false);
    table1.column(11).visible(false);
    table1.column(12).visible(false);
}
if ($("#authid").val() == 3) {
    table1.column(9).visible(false);
    table1.column(10).visible(false);
    table1.column(11).visible(false);
    table1.column(12).visible(false);
}
if ($("#authid").val() == 4) {
    table1.column(10).visible(false);
    table1.column(11).visible(false);
    table1.column(12).visible(false);
}
if ($("#authid").val() == 42) {
    table1.column(11).visible(false);
    table1.column(12).visible(false);
}
if ($("#authid").val() == 43) {
    table1.column(12).visible(false);
}

function view_invoice(arg, arg1, arg2) {
    var name = arg.split(".");
    $("#bmprocessingticket_number").text(arg1);
    window.resolveFileUrl(arg).then(function(url) {
        $("#myModal").modal("show");
        $("iframe").attr("src", url);
    });
}

$(document).on("click", "#Pending_for_FM_FC", function (e) {
    var value = $(".dataTables_filter input").val("Pending for FM FC").keyup();
});
$(document).on("click", "#Scanner_Pending", function (e) {
    var value = $(".dataTables_filter input").val("Pending").keyup();
});
$(document).on("click", "#Pending_for_BM", function (e) {
    var value = $(".dataTables_filter input").val("Pending for BM").keyup();
});
$(document).on("click", "#Scanner_Deleted", function (e) {
    var value = $(".dataTables_filter input").val("Deleted").keyup();
});
$(document).on("click", "#Pending_for_BA", function (e) {
    var value = $(".dataTables_filter input").val("Pending for BA").keyup();
});
$(document).on("click", "#Pending_for_FS", function (e) {
    var value = $(".dataTables_filter input").val("Pending for FS").keyup();
});
$(document).on("click", "#Pending_for_QC", function (e) {
    var value = $(".dataTables_filter input").val("Pending for QC").keyup();
});
$(document).on("click", "#Pending_for_Payment", function (e) {
    var value = $(".dataTables_filter input")
        .val("Pending for Payment")
        .keyup();
});

$(document).on("click", "#BM_Pending", function (e) {
    var value = $(".dataTables_filter input").val("BM Pending").keyup();
});
$(document).on("click", "#BM_Approved", function (e) {
    var value = $(".dataTables_filter input").val("BM Approved").keyup();
});
$(document).on("click", "#BM_Rejected", function (e) {
    var value = $(".dataTables_filter input").val("BM Rejected").keyup();
});
$(document).on("click", "#BM_Overall", function (e) {
    var value = $(".dataTables_filter input").val("").keyup();
});

$(document).on("click", "#BA_Pending", function (e) {
    var value = $(".dataTables_filter input").val("BA_Pending").keyup();
});
$(document).on("click", "#BA_Approved", function (e) {
    var value = $(".dataTables_filter input").val("BA_Approved").keyup();
});
$(document).on("click", "#BA_Rejected", function (e) {
    var value = $(".dataTables_filter input").val("BA_Rejected").keyup();
});
$(document).on("click", "#BA_Overall", function (e) {
    var value = $(".dataTables_filter input").val("BA_Overall").keyup();
});

$(document).on("click", "#BH_Pending", function (e) {
    var value = $(".dataTables_filter input").val("BH_Pending").keyup();
});
$(document).on("click", "#BH_Approved", function (e) {
    var value = $(".dataTables_filter input").val("BH_Approved").keyup();
});
$(document).on("click", "#BH_Rejected", function (e) {
    var value = $(".dataTables_filter input").val("BH_Rejected").keyup();
});
$(document).on("click", "#BH_Overall", function (e) {
    var value = $(".dataTables_filter input").val("BH_Overall").keyup();
});

$(document).on("click", "#FS_Pending", function (e) {
    var value = $(".dataTables_filter input").val("FS_Pending").keyup();
});
$(document).on("click", "#FS_Approved", function (e) {
    var value = $(".dataTables_filter input").val("FS_Approved").keyup();
});
$(document).on("click", "#FS_Rejected", function (e) {
    var value = $(".dataTables_filter input").val("FS_Rejected").keyup();
});
$(document).on("click", "#FS_Overall", function (e) {
    var value = $(".dataTables_filter input").val("FS_Overall").keyup();
});

$(document).on("click", "#FC_Pending", function (e) {
    var value = $(".dataTables_filter input").val("FC_Pending").keyup();
});
$(document).on("click", "#FC_Approved", function (e) {
    var value = $(".dataTables_filter input").val("FC_Approved").keyup();
});
$(document).on("click", "#FC_Rejected", function (e) {
    var value = $(".dataTables_filter input").val("FC_Rejected").keyup();
});
$(document).on("click", "#FC_Overall", function (e) {
    var value = $(".dataTables_filter input").val("FC_Overall").keyup();
});

$(document).on("click", "#FM_Pending", function (e) {
    var value = $(".dataTables_filter input").val("FM_Pending").keyup();
});
$(document).on("click", "#FM_Approved", function (e) {
    var value = $(".dataTables_filter input").val("FM_Approved").keyup();
});
$(document).on("click", "#FM_Rejected", function (e) {
    var value = $(".dataTables_filter input").val("FM_Rejected").keyup();
});
$(document).on("click", "#FM_Overall", function (e) {
    var value = $(".dataTables_filter input").val("FM_Overall").keyup();
});

$(document).on("click", "#QC_Pending", function (e) {
    var value = $(".dataTables_filter input").val("QC_Pending").keyup();
});
$(document).on("click", "#QC_Approved", function (e) {
    var value = $(".dataTables_filter input").val("QC_Approved").keyup();
});
$(document).on("click", "#QC_Rejected", function (e) {
    var value = $(".dataTables_filter input").val("QC_Rejected").keyup();
});
$(document).on("click", "#QC_Overall", function (e) {
    var value = $(".dataTables_filter input").val("QC_Overall").keyup();
});

$(document).on("click", "#UTR_Pending", function (e) {
    var value = $(".dataTables_filter input").val("UTR Pending").keyup();
});
$(document).on("click", "#UTR_Today_Payment", function (e) {
    var value = $(".dataTables_filter input").val("UTR Today Payment").keyup();
});
$(document).on("click", "#UTR_Overall_Payment", function (e) {
    var value = $(".dataTables_filter input")
        .val("UTR Overall Payment")
        .keyup();
});
