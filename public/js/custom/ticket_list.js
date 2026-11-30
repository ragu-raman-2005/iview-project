
var tempcsrf = $('#csrf_token').val();
    var table1 = $('#ticket_process_table').DataTable({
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
            url: "get-tickets",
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
                data: 'assigned_to',
                name: 'assigned_to'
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
    $('.tab_2').on('click', function() {
        table1.ajax.reload();
    });
    function view_invoice(arg, arg1) {
        $("#processingModal_scanner").modal('show');
        window.resolveFileUrl(arg).then(function(url) {
            $("iframe").attr("src", url);
        });
    }
    function view_other_document(id){
        var tempcsrf = $('#csrf_token').val();
        $.ajax({
            data: {
                "_token": tempcsrf,
                'invoice_id':id
            },
            url: "get_other_documents_table",
            type: "get",
            success: function(data) {
                $(".other_tbody").html(data);
                $("#view_other_documents").modal('show');
            }

        });
    }
