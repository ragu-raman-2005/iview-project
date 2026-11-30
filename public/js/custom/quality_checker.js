$(document).ready(function() {
    var tempcsrf = $('#csrf_token').val();
    var table1 = $('#quality_checker_table').DataTable({
        "scrollX": true,
        "order": [1, 'Desc'],
        "pageLength": 10,
        "processing": true,
        "serverSide": false,
        "columnDefs": [{
            "targets": 'no-sort',
            "orderable": false,
            "searchable": true,
        }],
        ajax: {
            url: 'processing_invoice_qualitychecker',
            type: 'GET',
            data: {
                _token: tempcsrf,
                "auth_id": $('#auth_id').val(),
            },
        },
        columns: [
            {
                data: 'ticket_id',
                name: 'ticket_id'
            },
            {
                data: 'uploaded_at',
                name: 'uploaded_at'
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
});

function view_invoice1() {
    $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
}

function view_invoice(arg, arg1) {
    $("#myModal").modal('hide');
    $("iframe").attr("src", '');
    var name = arg.split(".");
    if ((name[1] == 'jpg') || (name[1] == 'png') || (name[1] == "jpeg") || (name[1] == "pdf")) {
        window.resolveFileUrl(arg).then(function(url) {
            $("#myModal").modal('show');
            $("iframe").attr("src", url);
        });
    } else {
        window.resolveFileUrl(arg).then(function(url) {
            $("iframe").attr("src", url);
        });
    }
}

function edit_invoice(arg) {
    $('#AssigninvoiceModal_qualitychecker').modal('show');
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": arg
        },
        url: 'get_invoice_details_qualitychecker',
        type: "get",
        success: function(data) {
            $('#scanner_id').text(data.ticket[0]['uploaded_by']);
            $('#assigned from').text(data.ticket[0]['assigned_by']);
            $('#ticket_id_qc').text(data.ticket[0]['ticket_id']);
            $('#invoice_number_qc').text(data.ticket[0]['invoice_no']);
            $('#sap_po_qc').text(data.ticket[0]['sap_po']);
            $('#sap_grn').text(data.ticket[0]['sap_grn']);
            $('#vendor_code_qc').text(data.ticket[0]['vendor_code']);
            $('#vendor_name_qc').text(data.ticket[0]['vendor_name']);
            $('#sap_ir_qc').text(data.ticket[0]['sap_ir']);
            $('#invoice_amount_qc').text(data.ticket[0]['invoice_amount']);
            $('#invoice_date_qc').text(data.ticket[0]['invoice_date']);
            $('#ticket_id_qc').val(data.ticket[0]['id']);
            $('#vendorgst_qc').val(data.ticket[0]['vendor_gst']);
            $('#ticket_number_qc').text(data.ticket[0]['ticket_id']);

        }

    });
}

function edit_checkbox(arg) {
    $('.slide-in-checkbox').addClass('ssslide-in-checkbox');
    $('.slide-in-checkbox').toggleClass('show');
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": arg
        },
        url: 'ticketdetails_scanner',
        type: "get",
        success: function(data) {
            $('#checklist_ticket_number').text(data.ticket['ticket_id']);
            $('#checkbox_ticket_id').val(data.ticket['id']);
        }
    });
}

$('#finanace_manager_approve').click(function(e) {
    e.preventDefault();
    alert($('#assign_user_fs').val());
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        method: "post",
        url: 'fm_approve',
        data: {
            "_token": tempcsrf,
            'auth_id': $('#auth_id').val(),
            'ticket_id': $('#ticket_id_fs').val(),
            "fp_user": $('#assign_user_fs').val(),
        },
        success: function(data) {
            $('#AssigninvoiceModal_financemanager').modal('hide');
            var table12 = $('#finance_sorter_table').DataTable();
            table12.ajax.reload();
        }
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
            alert(data);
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
            $('#show_approval_type').text(showing_approval_type);
            $("#tracktimeline").html(data.tracktimeline);
        }
    });
}
