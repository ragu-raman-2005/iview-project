
$(document).ready(function() {
    var tempcsrf = $('#csrf_token').val();
    $('#report_table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'excelHtml5',
            'csvHtml5',
            'pdfHtml5'
        ]
    });
    $(".buttons-html5").addClass('btn')
    $(".buttons-html5").addClass('btn-primary')
    $(".buttons-html5").addClass('btn-sm')
});

$("#report_submit").click(function(e) {
    var tempcsrf = $('#csrf_token').val();
    $('#ticket_process_table').DataTable().destroy();
    if ($("#report_for").val() == 6) {
        var table1 = $('#ticket_process_table').DataTable({
            "scrollX": true,
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
            ],
            ajax: {
                url: 'get_report_dataxlx',
                type: 'GET',
                data: {
                    _token: tempcsrf,
                },
                beforeSend: function() {},
                error: function(xhr, error, thrown) {
                    alert(error);
                }
            },
            "fnRowCallback": function(nRow, aData, iDisplayIndex) {
                $("td:first", nRow).html(iDisplayIndex + 1);
                return nRow;
            },
            columns: [{
                    data: 'ticket_id',
                    name: 'ticket_id'
                },
                {
                    data: 'ticket_id',
                    name: 'ticket_id'
                },
                {
                    data: 'attachement_name',
                    name: 'attachement_name'
                },
                {
                    data: 'po_type',
                    name: 'po_type'
                },
                {
                    data: 'vendor_name',
                    name: 'vendor_name'
                },
                {
                    data: 'scan_date',
                    name: 'scan_date'
                }, {
                    data: 'bm_date',
                    name: 'bm_date'
                },
                {
                    data: 'bm_date_1',
                    name: 'bm_date_1'
                },

                {
                    data: 'ba_date',
                    name: 'ba_date'
                },
                {
                    data: 'fm_date',
                    name: 'fm_date'
                },
                {
                    data: 'fs_date',
                    name: 'fs_date'
                },
                {
                    data: 'fc_date',
                    name: 'fc_date'
                },
                {
                    data: 'invoice_id',
                    name: 'invoice_id'
                },
                {
                    data: 'invoice_name',
                    name: 'invoice_name'
                },
                {
                    data: 'invoice_amount',
                    name: 'invoice_amount'
                },
                {
                    data: 'invoice_date',
                    name: 'invoice_date'
                },
                {
                    data: 'assigned_to',
                    name: 'assigned_to'
                },
                {
                    data: 'status',
                    name: 'status'
                },
            ]
        });
        $('.ticket_process_table').show();
        $(".buttons-html5").addClass('btn')
        $(".buttons-html5").addClass('btn-primary')
        $(".buttons-html5").addClass('btn-sm')

    }else {
        $.ajax({
            url: 'get_report_data',
            data: $("#report_form").serialize(),
            type: 'get',
            success: function(res) {
                console.log(res);
                if (res.length != 0) {
                    $("#report_card_table").show();
                    $("#report_table_body").html(res)
                } else {
                    $("#report_table_body").html(
                        "<tr><td colspan='6'>No data available in table</td></tr>")
                }
            }
        })
    }
})

$("#report_for").change(function() {
    var tempcsrf = $('#csrf_token').val();
    $("#ticket_process_table_div").hide();
    var value = $(this).val();
    if (value.lenght !== 0) {
        $("#report_card").show();
        if (value == 1) {
            $("#from_date_div").show();
            $("#to_date_div").hide();
            $("#user_div").hide();
            $("#report_submit_div").show();
            $("#ticket_process_table_div").hide();

        }
        if (value == 2) {
            $("#from_date_div").show();
            $("#to_date_div").show();
            $("#user_div").hide();
            $("#report_submit_div").show();
            $("#ticket_process_table_div").hide();

        }
        if (value == 3) {
            $("#from_date_div").hide();
            $("#to_date_div").hide();
            $("#user_div").show();
            $("#report_submit_div").show();
            $("#ticket_process_table_div").hide();

        }
        if (value == 4) {
            $("#from_date_div").show();
            $("#to_date_div").hide();
            $("#user_div").show();
            $("#report_submit_div").show();
            $("#ticket_process_table_div").hide();

        }
        if (value == 5) {
            $("#from_date_div").show();
            $("#to_date_div").show();
            $("#user_div").show();
            $("#report_submit_div").show();
            $("#ticket_process_table_div").hide();

        }
        if (value == 6) {
            $("#report_submit_div").show();
            $("#from_date_div").hide();
            $("#to_date_div").hide();
            $("#user_div").hide();
            $("#ticket_process_table_div").show();
            $("#report_card_table").hide();
        }
    } else {
        $("#report_card").show();

    }
})
