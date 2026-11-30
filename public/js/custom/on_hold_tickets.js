
$(document).ready(function() {
    var tempcsrf = $('#csrf_token').val();
    var table1 = $('#ticket_process_fs_table').DataTable({
        "scrollX": true,
        "order": [1, 'asc'],
        "pageLength": 50,
        "processing": true,
        "serverSide": true,
        "columnDefs": [{
            "targets": 'no-sort',
            "orderable": false,
            "searchable": true,
        }],
        ajax: {
            url: 'on_hold_list',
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
                data: 'reason',
                name: 'reason'
            },
            // {
            //     data: 'assigned_to',
            //     name: 'assigned_to'
            // },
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
    $('.tab_2').on('click', function() {
        table1.ajax.reload();
    });
});

function view_other_document(id) {
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        data: {
            "_token": tempcsrf,
            'invoice_id': id
        },
        url: 'get_bm_other_documents_table',
        type: "get",
        success: function(data) {
            $(".other_tbody").html(data);
            $("#view_other_documents").modal('show');
        }
    });
}

function view_invoice_other(arg, arg1) {
    $("#myModal").modal("show");
    window.resolveFileUrl(arg + arg1).then(function(url) {
        $("iframe").attr("src", url);
    });
}

function view_invoice(arg, arg1) {
    $("#myModal").modal('show');
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}


function edit_checkbox(arg) {
    var tempcsrf = $('#csrf_token').val();
    $('#ChecklistModal_financesorter').modal('show');
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": arg
        },
        url: 'get_pending_financesorter',
        type: "get",
        success: function(data) {
            $('#checklist_ticket_number').text(data.ticket[0]['ticket_id']);
            $('#checkbox_ticket_id').val(data.ticket[0]['id']);
        }

    });
}

$('#financesorter_checklist_form').submit(function(e) {
    e.preventDefault();
    $.ajax({
        method: "post",
        url: 'save_checklist_financesorteruser',
        data: $('#financesorter_checklist_form').serialize(),
        success: function(data) {
            console.log(data);
            $('#ChecklistModal_financesorter').modal('hide');
            var table12 = $('#ticket_process_fs_table').DataTable();
            table12.ajax.reload();

        }

    });
});
