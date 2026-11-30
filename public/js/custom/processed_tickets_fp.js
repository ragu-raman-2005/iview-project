$(document).ready(function() {
    process_table_bm();
});

function process_table_bm() {
    $.ajax({
        url: 'get_invoice_bauser',
        type: "get",
        success: function(data) {
            console.log(jQuery.parseJSON(data.invoice[0]['assigndata']).scanner.invoice_amount);
            $.each(data.invoice, function(key, value) {
                $('#ticketblockbmtbody').append(
                    '<tr><td>' + (key + 1) + '</td><td>' + value.ticket_id + '</td><td>' +
                    jQuery.parseJSON(value.assigndata).scanner.invoice_number +
                    '</td><td>' + jQuery.parseJSON(value.assigndata).scanner.invoice_name +
                    '</td><td>' + jQuery.parseJSON(value.assigndata).scanner
                    .invoice_amount + '</td><td>' + jQuery.parseJSON(value.assigndata)
                    .scanner.invoice_date +
                    '</td><td><span class="badge badge-soft-info font-size-12">Processing</span></td></tr>'
                );
            });
            $('#ticket_process_bm_table').DataTable({
            });
        }
    });
}

function view_other_document(id) {
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        data: {
            "_token": tempcsrf,
            'invoice_id': id
        },
        url: 'get_other_documents_table',
        type: "get",
        success: function(data) {
            $(".other_tbody").html(data);
            $("#view_other_documents").modal('show');
        }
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
            $("#tracktimeline").html(data.tracktimeline);
        }
    });
}
