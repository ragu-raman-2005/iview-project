
var tempcsrf = $('#csrf_token').val();
var table1 = $('#ticket_delete_table').DataTable({
    "scrollX": true,
    "order": [1, 'asc'],
    "pageLength": 50,
    "processing": true,
    "serverSide": false,
    "columnDefs": [{
        "targets": 'no-sort',
        "orderable": false,
        "searchable": true,
    }],
    ajax: {
        url: 'deleted-ticketslist',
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

function delete_otherdoc(id, invoice_id) {
    var tempcsrf = $('#csrf_token').val();
    Swal.fire({
        text: "Are you sure to delete this Invoice !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                method: "DELETE",
                url: 'otherdocdelete',
                data: {
                    "_token": tempcsrf,
                    "otherdoc_id": id,
                },
                success: function(data) {
                    $.ajax({
                        data: {
                            "_token": tempcsrf,
                            'invoice_id': invoice_id
                        },
                        url: 'get_other_documents_table',
                        type: "get",
                        success: function(data) {
                            if (data !== "") {
                                $("#other_documnet_table" + invoice_id).show();
                                $(".other_tbody" + invoice_id).html(data);
                            } else {
                                $("#other_documnet_table" + invoice_id).hide();
                            }
                            $('#other_upload' + invoice_id).modal('show');
                            $('.ajax-file-upload-statusbar').hide();
                        }

                    });
                }
            });
        }
        Swal.fire(
            'Deleted!',
            'success'
        )
    })
}

function view_invoice(arg, arg1) {
    $("#myModal").modal('show');
    window.resolveFileUrl(arg).then(function(url) {
        $("iframe").attr("src", url);
    });
}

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
