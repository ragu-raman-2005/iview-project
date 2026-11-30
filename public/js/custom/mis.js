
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

function view_invoice(arg, arg2) {
    $('#bmprocessingticket_number').text(arg2);
    $("#myModal").modal('show');
    $("iframe").attr("src", '');
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}

$(function() {


    // var start = moment().subtract(29, 'days');
    // var end = moment();
    // var start = moment();
    // var end = moment();

    function cb(start, end) {

        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format(
            'MMMM D, YYYY'));

        console.log(start.format('YYYY-MM-DD'));
        $("#ticket_process_table_div").hide();
        $('#ticket_process_table1').show();
        $('#report_submit').hide();
        $('#report_for').val('0');
        $('#report_submit_div').show();
        $('#ticket_process_table_div1').show();

        var tempcsrf = $('#csrf_token').val();

        var daterangetable = $('#ticket_process_table1').DataTable({
            "scrollX": true,
            destroy: true,

            // "processing": true,
            // "serverSide": true,
            // "searching": false

            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
                // 'csvHtml5',
                // 'pdfHtml5'
            ],
            ajax: {
                url:'get_report_datefileterdataxlx_user',
                type: 'GET',
                data: {
                    _token: tempcsrf,
                    start: start.format('YYYY-MM-DD'),
                    end: end.format('YYYY-MM-DD')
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
                    data: 'bm_date',
                    name: 'bm_date'
                },
                {
                    data: 'fs_date',
                    name: 'fs_date'
                },
                {
                    data: 'fm_date',
                    name: 'fm_date'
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
                    data: 'qc_marks',
                    name: 'qc_marks'
                },
                {
                    data: 'ticket_remarks',
                    name: 'ticket_remarks'
                },
                {
                    data: 'utrno',
                    name: 'utrno'
                },
                {
                    data: 'status',
                    name: 'status'
                },

                {
                    data: 'action',
                    name: 'action'
                },
            ]
        });
        $(".buttons-html5").addClass('btn')
        $(".buttons-html5").addClass('btn-primary')
        $(".buttons-html5").addClass('btn-sm')
    }

    $('#reportrange').daterangepicker({
        startDate: moment(),
        endDate: moment(),
        ranges: {
            'Over All': [moment().startOf('year'), moment()],
            'Today': [moment(), moment()],
            'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1,
                'days')],
            'Last 7 Days': [moment().subtract(6, 'days'), moment()],
            'Last 30 Days': [moment().subtract(29, 'days'), moment()],
            'This Month': [moment().startOf('month'), moment().endOf('month')],
            'Last Month': [moment().subtract(1, 'month').startOf('month'), moment()
                .subtract(1,
                    'month').endOf('month')
            ]
        }
    }, cb);

    cb(start, end);
    $('#completeddaterangefilter').show();
});




$("#report_submit").click(function(e) {
    alert(1);
    var tempcsrf = $('#csrf_token').val();
    if ($("#report_for").val() == 6) {
        $('#reportrange span').val(' ');
        $('#completeddaterangefilter').show();
        $('#reportrange').show();

        var table1 = $('#ticket_process_table').DataTable({
            "scrollX": true,
            retrieve: true,
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
            ],
            ajax: {
                url: 'get_report_dataxlx_user',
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
                    data: 'fs_date',
                    name: 'fs_date'
                },
                {
                    data: 'fm_date',
                    name: 'fm_date'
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
                    data: 'utrno',
                    name: 'utrno'
                },
                // {
                //     data: 'status',
                //     name: 'status'
                // },
                {
                    data: 'action',
                    name: 'action'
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
    $('#reportrange span').html(' ');
    var value = $(this).val();
    if (value.length !== 0) {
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
            $("#ticket_process_table_div1").hide();

            $("#report_card_table").hide();
            $('#utrdiv').hide();


        } else {
            $("#from_date_div").val('');
            $("#to_date_div").val('');
            $("#report_submit_div").hide();
            $('report_card_table').hide();
            $('#utrdiv').show();
            $("#ticket_process_table_div").hide();
            $("#ticket_process_table_div1").hide();
            $('#completeddaterangefilter').hide();
            $('#ticket_process_table').hide();

        }

    } else {
        $("#report_card").show();
    }
})

$('#utrsearch').click(function(e) {

    var tempcsrf = $('#csrf_token').val();
    var table1 = $('#ticket_process_table').DataTable({
        "scrollX": true,
        retrieve: true,
        dom: 'Bfrtip',
        buttons: [
            'excelHtml5'
        ],
        ajax: {
            url: 'get_report_dataxlx_user',
            type: 'GET',
            data: {
                _token: tempcsrf,
                utrno: $("#utrnumber").val()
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
                data: 'fs_date',
                name: 'fs_date'
            },
            {
                data: 'fm_date',
                name: 'fm_date'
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
                data: 'utrno',
                name: 'utrno'
            },
            {
                data: 'status',
                name: 'status'
            },
            {
                data: 'action',
                name: 'action'
            },
        ]
    });
    $("#ticket_process_table_div").show();
    $('.ticket_process_table').show();
});

function show_feedback(id){
    $('#feedback_comments').modal('show');
    var tempcsrf = $("#js_csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: id,
        },
        url: "feedbacks",
        type: "get",
        success: function (data) {
             $('#feedbacktbody').html(data);
        },
    });
}
