$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();
});

$("#report_submit").click(function (e) {
    // alert(1);
    // request();
    var tempcsrf = $("#csrf_token").val();

    if ($("#report_for").val() == 6) {
        $("#ticket_process_table").show();
        $("#emp_claims_ticket_table").hide();
        $("#ticket_process_table").dataTable().fnDestroy();
        var i = 1;
        $("#request_ticket_process_table").dataTable().fnDestroy();

        $("#ticket_process_table").DataTable({

            scrollX: true,
            order: [0, "Desc"],
            pageLength: 10,
            processing: true,
            dom: "lBfrtip",
            buttons: ["excel"],
            columnDefs: [
                {
                    targets: "no-sort",
                    orderable: false,
                    searchable: true,
                },
            ],
            fnRowCallback: function (nRow, aData, iDisplayIndex) {
                $("td:first", nRow).html(iDisplayIndex + 1);
                return nRow;
            },

            // scrollX: true,
            // aLengthMenu: [
            //     [25, 50, 100, 200, -1],
            //     [25, 50, 100, 200, "All"],
            // ],
            // // iDisplayLength: -1,
            // // pageLength: 10,

            processing: true,
            // serverSide: true,
            // dom: "lBfrtip",
            // buttons: ["excel"],
            // exportOptions: {
            //     columns: ":not(:last-child)",
            // },
            // // aoColumnDefs: [
            // //     { bSortable: false },
            // //     { bSearchable: false},
            // // ],
            ajax: {
                url: "new_get_report_datefileterdataxlx_user",
                type: "post",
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
                    data: "id",
                    name: "id",
                },
                // {
                //     data: "companyname",
                //     name: "companyname",
                // },
                {
                    data: "ticketid",
                    name: "ticketid",
                },
                {
                    data: "vendor_code",
                    name: "vendor_code",
                },
                {
                    data: "vendor_name",
                    name: "vendor_name",
                },
                {
                    data: "gst_applicable",
                    name: "gst_applicable",
                },
                {
                    data: "invoice_amount",
                    name: "invoice_amount",
                },
                {
                    data: "invoice_no",
                    name: "invoice_no",
                },
                
                {
                    data: "invoice_type",
                    name: "invoice_type",
                },
                {
                    data: "invoice_date",
                    name: "invoice_date",
                },
                {
                    data: "payment_type",
                    name: "payment_type",
                },
                {
                    data: "type",
                    name: "type",
                },
                {
                    data: "sap_po",
                    name: "sap_po",
                },
                {
                    data: "sap_grn",
                    name: "sap_grn",
                },
                {
                    data: "gl",
                    name: "gl",
                },
                {
                    data: "cost_centre",
                    name: "cost_centre",
                },
                {
                    data: "sap_ir",
                    name: "sap_ir",
                },
                {
                    data: "sap_ref",
                    name: "sap_ref",
                },

                {
                    data: "scanner_name",
                    name: "scanner_name",
                },
                {
                    data: "scanner_rev_date",
                    name: "scanner_rev_date",
                },
                {
                    data: "scanner_proc_date",
                    name: "scanner_proc_date",
                },

                {
                    data: "bm_l1_name",
                    name: "bm_l1_name",
                },
                {
                    data: "bm_li_rev_date",
                    name: "bm_li_rev_date",
                },
                {
                    data: "bm_l1_proc_date",
                    name: "bm_l1_proc_date",
                },
                {
                    data: "bm_l2_name",
                    name: "bm_l2_name",
                },
                {
                    data: "bm_l2_rev_date",
                    name: "bm_l2_rev_date",
                },
                {
                    data: "bm_l2_proc_date",
                    name: "bm_l2_proc_date",
                },
                {
                    data: "ba1_name",
                    name: "ba1_name",
                },
                {
                    data: "ba1_rev_date",
                    name: "ba1_rev_date",
                },
                {
                    data: "ba1_proc_date",
                    name: "ba1_proc_date",
                },

                {
                    data: "bh_name",
                    name: "bh_name",
                },
                {
                    data: "bh_rev_date",
                    name: "bh_rev_date",
                },
                {
                    data: "bh_proc_date",
                    name: "bh_proc_date",
                },
                {
                    data: "fs_name",
                    name: "fs_name",
                },
                {
                    data: "fs_rev_date",
                    name: "fs_rev_date",
                },
                {
                    data: "fs_proc_date",
                    name: "fs_proc_date",
                },

                {
                    data: "fm_name",
                    name: "fm_name",
                },
                {
                    data: "fm_rev_date",
                    name: "fm_rev_date",
                },
                {
                    data: "fm_proc_date",
                    name: "fm_proc_date",
                },

                {
                    data: "fc_name",
                    name: "fc_name",
                },
                {
                    data: "fc_rev_date",
                    name: "fc_rev_date",
                },
                {
                    data: "fc_proc_date",
                    name: "fc_proc_date",
                },

                {
                    data: "qc_name",
                    name: "qc_name",
                },
                {
                    data: "qc_rev_date",
                    name: "qc_rev_date",
                },
                {
                    data: "qc_proc_date",
                    name: "qc_proc_date",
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
                    data: "bm1_days",
                    name: "bm1_days",
                },
                {
                    data: "ba1_days",
                    name: "ba1_days",
                },
                {
                    data: "bh_days",
                    name: "bh_days",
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
                    data: "qc_days",
                    name: "qc_days",
                },
                {
                    data: "pending_days",
                    name: "pending_days",
                },
                {
                    data: "ageing",
                    name: "ageing",
                },
                {
                    data: "completed_date",
                    name: "completed_date",
                },
                {
                    data: "qc_mark",
                    name: "qc_mark",
                },
                {
                    data: "assigned_to",
                    name: "assigned_to",
                },
                {
                    data: "status",
                    name: "status",
                },
               

                // fm_release_date
            ],
        });

       request();
    }else if($("#report_for").val() == 7){
        $("#ticket_process_table").hide();
        $("#emp_claims_ticket_table").show();

        $("#emp_claims_ticket_table").dataTable().fnDestroy();
        var i = 1;
        $("#request_ticket_process_table").dataTable().fnDestroy();

        $("#emp_claims_ticket_table").DataTable({
            scrollX: true,
            order: [0, "Desc"],
            pageLength: 10,
            processing: true,
            dom: "lBfrtip",
            buttons: ["excel"],
            columnDefs: [
                {
                    targets: "no-sort",
                    orderable: false,
                    searchable: true,
                },
            ],
            fnRowCallback: function (nRow, aData, iDisplayIndex) {
                $("td:first", nRow).html(iDisplayIndex + 1);
                return nRow;
            },
            processing: true,
            ajax: {
                url: "new_get_report_employee_claims",
                type: "post",
                data: {
                    _token: tempcsrf,
                    report_value: $("#report_for").val(),
                },
                beforeSend: function () {},
                error: function (xhr, error, thrown) {
                    alert(error);
                },
            },

            columns: [
                // { data: "DT_RowIndex", name: "DT_RowIndex" },
                {
                    data: "id",
                    name: "id",
                },
                // {
                //     data: "companyname",
                //     name: "companyname",
                // },
                {
                    data: "ticketid",
                    name: "ticketid",
                },
                {
                    data: "vendor_code",
                    name: "vendor_code",
                },
                {
                    data: "vendor_name",
                    name: "vendor_name",
                },
                {
                    data: "gst_applicable",
                    name: "gst_applicable",
                },
                {
                    data: "invoice_amount",
                    name: "invoice_amount",
                },
                {
                    data: "invoice_no",
                    name: "invoice_no",
                },
                
                {
                    data: "invoice_type",
                    name: "invoice_type",
                },
                {
                    data: "invoice_date",
                    name: "invoice_date",
                },
                {
                    data: "payment_type",
                    name: "payment_type",
                },
                {
                    data: "type",
                    name: "type",
                },
                {
                    data: "sap_po",
                    name: "sap_po",
                },
                {
                    data: "sap_grn",
                    name: "sap_grn",
                },
                {
                    data: "gl",
                    name: "gl",
                },
                {
                    data: "cost_centre",
                    name: "cost_centre",
                },
                {
                    data: "sap_ir",
                    name: "sap_ir",
                },
                {
                    data: "sap_ref",
                    name: "sap_ref",
                },

                {
                    data: "scanner_name",
                    name: "scanner_name",
                },
                {
                    data: "scanner_rev_date",
                    name: "scanner_rev_date",
                },
                {
                    data: "scanner_proc_date",
                    name: "scanner_proc_date",
                },

                {
                    data: "bm_l1_name",
                    name: "bm_l1_name",
                },
                {
                    data: "bm_li_rev_date",
                    name: "bm_li_rev_date",
                },
                {
                    data: "bm_l1_proc_date",
                    name: "bm_l1_proc_date",
                },
                {
                    data: "bm_l2_name",
                    name: "bm_l2_name",
                },
                {
                    data: "bm_l2_rev_date",
                    name: "bm_l2_rev_date",
                },
                {
                    data: "bm_l2_proc_date",
                    name: "bm_l2_proc_date",
                },
                {
                    data: "ba1_name",
                    name: "ba1_name",
                },
                {
                    data: "ba1_rev_date",
                    name: "ba1_rev_date",
                },
                {
                    data: "ba1_proc_date",
                    name: "ba1_proc_date",
                },
                {
                    data: "bh_name",
                    name: "bh_name",
                },
                {
                    data: "bh_rev_date",
                    name: "bh_rev_date",
                },
                {
                    data: "bh_proc_date",
                    name: "bh_proc_date",
                },
                {
                    data: "fs_name",
                    name: "fs_name",
                },
                {
                    data: "fs_rev_date",
                    name: "fs_rev_date",
                },
                {
                    data: "fs_proc_date",
                    name: "fs_proc_date",
                },
                {
                    data: "fm_name",
                    name: "fm_name",
                },
                {
                    data: "fm_rev_date",
                    name: "fm_rev_date",
                },
                {
                    data: "fm_proc_date",
                    name: "fm_proc_date",
                },

                {
                    data: "fc_name",
                    name: "fc_name",
                },
                {
                    data: "fc_rev_date",
                    name: "fc_rev_date",
                },
                {
                    data: "fc_proc_date",
                    name: "fc_proc_date",
                },
                {
                    data: "qc_name",
                    name: "qc_name",
                },
                {
                    data: "qc_rev_date",
                    name: "qc_rev_date",
                },
                {
                    data: "qc_proc_date",
                    name: "qc_proc_date",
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
                    data: "bm1_days",
                    name: "bm1_days",
                },
                {
                    data: "ba1_days",
                    name: "ba1_days",
                },
                {
                    data: "bh_days",
                    name: "bh_days",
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
                    data: "qc_days",
                    name: "qc_days",
                },
                {
                    data: "pending_days",
                    name: "pending_days",
                },
                {
                    data: "completed_date",
                    name: "completed_date",
                },
                {
                    data: "qc_mark",
                    name: "qc_mark",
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
                    data: "channel",
                    name: "channel",
                },

            ],
        });
        


       request_emp_claims();
    }
});

function request(){
    var tempcsrf = $("#csrf_token").val();
    $('#ticket_process_emp_claims').css('display','none');

    $('#ticket_process').show();

    $("#request_ticket_process_table").dataTable().fnDestroy();

    $("#request_ticket_process_table").DataTable({
        scrollX: true,
        order: [0, "Desc"],
        pageLength: 10,
        // processing: true,
        dom: "lBfrtip",
        buttons: ["excel"],
        columnDefs: [
            {
                targets: "no-sort",
                orderable: false,
                searchable: true,
            },
        ],
        processing: true,
        // serverSide: true,
        ajax: {
            url: "new_get_requestor_report_datefileterdataxlx_user",
            type: "post",
            data: {
                _token: tempcsrf,
            },
            beforeSend: function () {},
            error: function (xhr, error, thrown) {
                alert(error);
            },
        },
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex" },
            {
                data: "req_id",
                name: "req_id",
            },
            {
                data: "created_by",
                name: "created_by",
            },

            {
                data: "supervisor_id",
                name: "supervisor_id",
            },
            {
                data: "dh_id",
                name: "dh_id",
            },
            {
                data: "purchasebm_id",
                name: "purchasebm_id",
            },
            {
                data: "bh_id",
                name: "bh_id",
            },
            {
                data: "created_date",
                name: "created_date",
            },
            {
                data: "request_to_sup_date",
                name: "request_to_sup_date",
            },
            {
                data: "sup_to_dh_date",
                name: "sup_to_dh_date",
            },
            {
                data: "dh_to_pbm_date",
                name: "dh_to_pbm_date",
            },
            {
                data: "pbm_to_bh_date",
                name: "pbm_to_bh_date",
            },
            {
                data: "pbm_to_dh_date",
                name: "pbm_to_dh_date",
            },
            {
                data: "dh_to_bh_date",
                name: "dh_to_bh_date",
            },

            {
                data: "bh_to_pbm_date",
                name: "bh_to_pbm_date",
            },
            {
                data: "dh_to_pbm_return_date",
                name: "dh_to_pbm_return_date",
            },
            {
                data: "pbm_to_poqu_date",
                name: "pbm_to_poqu_date",
            },
            {
                data: "poqc_to_scaner",
                name: "poqc_to_scaner",
            },
            {
                data: "scaner_to_bm_date",
                name: "scaner_to_bm_date",
            },
            {
                data: "bm_to_ba_date",
                name: "bm_to_ba_date",
            },
            {
                data: "ba_to_bm",
                name: "ba_to_bm",
            },
            {
                data: "bm_to_fs_date",
                name: "bm_to_fs_date",
            },
            {
                data: "fs_to_fm_date",
                name: "fs_to_fm_date",
            },
            {
                data: "fm_to_fc_date",
                name: "fm_to_fc_date",
            },
            {
                data: "fc_to_qc_date",
                name: "fc_to_qc_date",
            },
            {
                data: "supervisor_days",
                name: "supervisor_days",
            },
            {
                data: "sup_to_dh_days_diff",
                name: "sup_to_dh_days_diff",
            },
            {
                data: "dh_to_pbm_date_diff",
                name: "dh_to_pbm_date_diff",
            },
            {
                data: "pbm_to_bh_date_diff",
                name: "pbm_to_bh_date_diff",
            },
            {
                data: "pbm_to_dh_date_diff",
                name: "pbm_to_dh_date_diff",
            },
            {
                data: "dh_to_bh_date_diff",
                name: "dh_to_bh_date_diff",
            },
            {
                data: "dh_to_pbm_return_date_diff",
                name: "dh_to_pbm_return_date_diff",
            },
            {
                data: "pbm_to_poqu_date_diff",
                name: "pbm_to_poqu_date_diff",
            },
            {
                data: "bh_to_pbm_date_diff",
                name: "bh_to_pbm_date_diff",
            },
            {
                data: "bh_to_poqc_diff",
                name: "bh_to_poqc_diff",
            },

            {
                data: "scaner_to_bm_date_diff",
                name: "scaner_to_bm_date_diff",
            },
            {
                data: "bm_to_ba_date_diff",
                name: "bm_to_ba_date_diff",
            },
            {
                data: "ba_to_bm_date_diff",
                name: "ba_to_bm_date_diff",
            },
            {
                data: "bm_to_fs_date_diff",
                name: "bm_to_fs_date_diff",
            },
            {
                data: "fs_to_fm_date_diff",
                name: "fs_to_fm_date_diff",
            },
            {
                data: "fm_to_fc_date_diff",
                name: "fm_to_fc_date_diff",
            },
            {
                data: "fc_to_qc_date_diff",
                name: "fc_to_qc_date_diff",
            },

            {
                data:"ageing",
                name:"ageing",
            },
            {
                data: "current_status",
                name: "current_status",
            },
            {
                data: "status",
                name: "status",
            },
            // fm_release_date
        ],
    });
}

// $("#req_tickets").click(function(){
//     $('#request_ticket_process_table').hide();
//     $('#request_emp_claims_ticket_table').hide();
// });
  


function request_emp_claims(){
    $('#ticket_process').css('display','none');
    $('#ticket_process_emp_claims').show();
    var tempcsrf = $("#csrf_token").val();
    $("#request_emp_claims_ticket_table").dataTable().fnDestroy();
    $("#request_emp_claims_ticket_table").DataTable({
        scrollX: true,
        order: [0, "Desc"],
        pageLength: 10,
        dom: "lBfrtip",
        buttons: ["excel"],
        columnDefs: [
            {
                targets: "no-sort",
                orderable: false,
                searchable: true,
            },
        ],
        processing: true,
        ajax: {
            url: "new_get_requestor_report_emp_claims_user",
            type: "post",
            data: {
                _token: tempcsrf,
            },
            beforeSend: function () {},
            error: function (xhr, error, thrown) {
                alert(error);
            },
        },
        columns: [
            { data: "DT_RowIndex", name: "DT_RowIndex" },
            {
                data: "req_id",
                name: "req_id",
            },
            {
                data: "created_by",
                name: "created_by",
            },
            {
                data: "supervisor_id",
                name: "supervisor_id",
            },
            {
                data: "dh_id",
                name: "dh_id",
            },
            {
                data: "purchasebm_id",
                name: "purchasebm_id",
            },
            {
                data: "bh_id",
                name: "bh_id",
            },
            {
                data: "created_date",
                name: "created_date",
            },
            {
                data: "request_to_sup_date",
                name: "request_to_sup_date",
            },
            {
                data: "sup_to_dh_date",
                name: "sup_to_dh_date",
            },
            {
                data: "dh_to_pbm_date",
                name: "dh_to_pbm_date",
            },
            {
                data: "pbm_to_bh_date",
                name: "pbm_to_bh_date",
            },
            {
                data: "pbm_to_dh_date",
                name: "pbm_to_dh_date",
            },
            {
                data: "dh_to_bh_date",
                name: "dh_to_bh_date",
            },
            {
                data: "bh_to_pbm_date",
                name: "bh_to_pbm_date",
            },
            {
                data: "dh_to_pbm_return_date",
                name: "dh_to_pbm_return_date",
            },
            {
                data: "pbm_to_poqu_date",
                name: "pbm_to_poqu_date",
            },
            {
                data: "poqc_to_scaner",
                name: "poqc_to_scaner",
            },
            {
                data: "scaner_to_bm_date",
                name: "scaner_to_bm_date",
            },
            {
                data: "bm_to_ba_date",
                name: "bm_to_ba_date",
            },
            {
                data: "ba_to_bm",
                name: "ba_to_bm",
            },
            {
                data: "bm_to_fs_date",
                name: "bm_to_fs_date",
            },
            {
                data: "fs_to_fm_date",
                name: "fs_to_fm_date",
            },
            {
                data: "fm_to_fc_date",
                name: "fm_to_fc_date",
            },
            {
                data: "fc_to_qc_date",
                name: "fc_to_qc_date",
            },
            {
                data: "supervisor_days",
                name: "supervisor_days",
            },
            {
                data: "sup_to_dh_days_diff",
                name: "sup_to_dh_days_diff",
            },
            {
                data: "dh_to_pbm_date_diff",
                name: "dh_to_pbm_date_diff",
            },
            {
                data: "pbm_to_bh_date_diff",
                name: "pbm_to_bh_date_diff",
            },
            {
                data: "pbm_to_dh_date_diff",
                name: "pbm_to_dh_date_diff",
            },
            {
                data: "dh_to_bh_date_diff",
                name: "dh_to_bh_date_diff",
            },
            {
                data: "dh_to_pbm_return_date_diff",
                name: "dh_to_pbm_return_date_diff",
            },
            {
                data: "pbm_to_poqu_date_diff",
                name: "pbm_to_poqu_date_diff",
            },
            {
                data: "bh_to_pbm_date_diff",
                name: "bh_to_pbm_date_diff",
            },
            {
                data: "bh_to_poqc_diff",
                name: "bh_to_poqc_diff",
            },
            {
                data: "scaner_to_bm_date_diff",
                name: "scaner_to_bm_date_diff",
            },
            {
                data: "bm_to_ba_date_diff",
                name: "bm_to_ba_date_diff",
            },
            {
                data: "ba_to_bm_date_diff",
                name: "ba_to_bm_date_diff",
            },
            {
                data: "bm_to_fs_date_diff",
                name: "bm_to_fs_date_diff",
            },
            {
                data: "fs_to_fm_date_diff",
                name: "fs_to_fm_date_diff",
            },
            {
                data: "fm_to_fc_date_diff",
                name: "fm_to_fc_date_diff",
            },
            {
                data: "fc_to_qc_date_diff",
                name: "fc_to_qc_date_diff",
            },
            {
                data:"ageing",
                name:"ageing",
            },
            {
                data: "current_status",
                name: "current_status",
            },
            {
                data: "status",
                name: "status",
            },
            {
                data: "channel",
                name: "channel",
            },
        ],
    });
}
    // $("#req").click(function(){
    //     // var table=$("#request_ticket_process_table").DataTable();
    //     $("#request_ticket_process_table").DataTable().ajax.reload(); 
    // });
$("#report_for").change(function () {
    var tempcsrf = $("#csrf_token").val();
    var value = $(this).val();
    if (value.lenght !== 0) {
        $("#report_card").show();
        // if (value == 1) {
        //     $("#from_date_div").show();
        //     $("#to_date_div").hide();
        //     $("#user_div").hide();
        //     $("#report_submit_div").show();
        // }
        // if (value == 2) {
        //     $("#from_date_div").show();
        //     $("#to_date_div").show();
        //     $("#user_div").hide();
        //     $("#report_submit_div").show();
        // }
        // if (value == 3) {
        //     $("#from_date_div").hide();
        //     $("#to_date_div").hide();
        //     $("#user_div").show();
        //     $("#report_submit_div").show();
        // }
        // if (value == 4) {
        //     $("#from_date_div").show();
        //     $("#to_date_div").hide();
        //     $("#user_div").show();
        //     $("#report_submit_div").show();
        // }
        // if (value == 5) {
        //     $("#from_date_div").show();
        //     $("#to_date_div").show();
        //     $("#user_div").show();
        //     $("#report_submit_div").show();
        // }
        if (value == 6) {
            $("#report_submit_div").show();
            $("#from_date_div").hide();
            $("#to_date_div").hide();
            $("#user_div").hide();
        }
        if (value == 7) {
            $("#report_submit_div").show();
            $("#from_date_div").hide();
            $("#to_date_div").hide();
            $("#user_div").hide();
        }
    }
    // else {
    //     $("#report_card").show();
    // }
});
