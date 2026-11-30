var tempcsrf = $('#csrf_token').val();
// var auth_id = $('#auth_id').val();
var table1 = $('#ticket_process_fs_table').DataTable({
    "scrollX": true,
    "order": [0, 'Desc'],
    "pageLength": 50,
    "processing": true,
    "serverSide": false,
    "columnDefs": [{
        "targets": 'no-sort',
        "orderable": false,
        "searchable": true,
    }],
    ajax: {
        url: 'processing_fsuser',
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
            data: 'id',
            name: 'id'
        },
        {
            data: 'ticket_id',
            name: 'ticket_id'
        },
        {
            data: 'invoice_id',
            name: 'invoice_id'
        },
        // {
        //     data: 'invoice_name',
        //     name: 'invoice_name'
        // },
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
    $("#myModal").modal('hide');
    $("iframe").attr("src", '');
    $('#bmprocessingticket_number').text(arg1);
    window.resolveFileUrl(arg).then(function(url) {
        $("#myModal").modal('show');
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
            $("#tracktimeline").html(data.tracktimeline);
        }
    });
}
