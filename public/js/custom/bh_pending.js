
$(document).ready(function() {
    // Fix: Allow SweetAlert2 input to receive focus when Bootstrap modal is present
    $.fn.modal.Constructor.prototype._enforceFocus = function() {};

    $('#ba_checklist_form').validate();
    var tempcsrf = $('#csrf_token').val();
    var table1 = $('#bussiness_approver_table').DataTable({
        "scrollX": true,
        "order": [1, 'asc'],
        'lengthMenu': [
            [10],
            [10],
        ],
        "processing": true,
        "serverSide": false,
        "columnDefs": [{
            "targets": 'no-sort',
            "orderable": false,
            "searchable": true,
        }],
        ajax: {
            url: 'get-tickets_bauser',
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
                data: 'received_at',
                name: 'received_at'
            },
            {
                data: 'action',
                name: 'action'
            },
            {
                data: 'status',
                name: 'status'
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

function edit_invoice(arg) {
    var tempcsrf = $('#csrf_token').val();
    $('#AssigninvoiceModal_businessapprover').modal('show');
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": arg
        },
        url: 'get_invoice_details_bhuser',
        type: "get",
        success: function(data) {
            $("iframe").attr("src", "about:blank");
            window.resolveFileUrl(data.ticket[0]["document_path"] + "/" + data.ticket[0]["document_name"]).then(function(url) {
                $("iframe").attr("src", url);
            });
            if (data.ticket[0].req_podate != null) {
                $('#quotationdiv').show();

                $('#vendorcodediv').show();
                $('#vendornamediv').show();
                $('#podatediv').show();
                $('#ponodiv').show();

                $('#po_date').val(data.ticket[0].req_podate);
                $('#po_number').val(data.ticket[0].req_ponumber);
                $('#vendor_code').val(data.ticket[0].req_povendorcode);
                $('#vendor_name').val(data.ticket[0].req_povendorname);

                quote1 = "<td>Quote-1</td>";
                quote2 = "<td>Quote-2</td>";
                quote3 = "<td>Quote-3</td>";
                $.map(jQuery.parseJSON(data.ticket[0].req_quote1), function(val, index) {
                    if (index == 'file') {
                        console.log('' + val + '');
                        quote1 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val + '") ></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote1 += "";
                        } else {
                            quote1 += "<td>" + val + "</td>";
                        }
                    }
                });
                $.map(jQuery.parseJSON(data.ticket[0].req_quote2), function(val, index) {
                    if (index == 'file') {
                        quote2 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val + '")></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote2 += "";
                        } else {
                            quote2 += "<td>" + val + "</td>";
                        }                    }
                });

                if(data.ticket[0].req_quote3!=null){
                    $.map(jQuery.parseJSON(data.ticket[0].req_quote3), function(val, index) {
                        if (index == 'file') {
                            quote3 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                                val + '")></a></td>';
                        } else {
                            if (index == "perprice") {
                                quote3 += "";
                            } else {
                                quote3 += "<td>" + val + "</td>";
                            }                        }
                    });

                }


                $('#quote1row').html(quote1);
                $('#quote2row').html(quote2);
                $('#quote3row').html(quote3);


                if (data.ticket[0].req_finalquote == 'quote1') {
                    $('#quote1row').css("background-color", "lightgreen");
                }
                if (data.ticket[0].req_finalquote == 'quote2') {
                    $('#quote2row').css("background-color", "lightgreen");
                }
                if (data.ticket[0].req_finalquote == 'quote3') {
                    $('#quote3row').css("background-color", "lightgreen");
                }

            } else {
                $('#vendorcodediv').hide();
                $('#vendornamediv').hide();
                $('#podatediv').hide();
                $('#ponodiv').hide();
                $('#quotationdiv').hide();
            }
            $('#bhpending_ticketid').text(data.ticket[0]['ticket_id']);
            $('#scanner_id').text(data.scanner);
            $('#business_Maker_id').text(data.bm);
            $('#business_checker_id').text(data.ba);
            $('#category_id').text(data.category_name);
            $('#ticket_id_ba').text(data.ticket[0]['ticket_id']);
            $('#ticket_number_ba').text(data.ticket[0]['ticket_id']);
            $('#invoice_number_ba').text(data.ticket[0]['invoice_no']);
            $('#vendor_name').text(data.ticket[0]['invoice_name']);
            $('#sap_po_ba').text(data.ticket[0]['sap_no']);
            $('#sap_grn').text(data.ticket[0]['sap_grn']);
            $('#vendor_code_ba').text(data.ticket[0]['vendor_code']);
            $('#vendor_name_ba').text(data.ticket[0]['vendor_name']);
            $('#sap_ir_ba').text(data.ticket[0]['sap_ir']);
            $('#invoice_amount_ba').text(data.ticket[0]['invoice_amount']);
            if (data.ticket[0]['bh_remark']) {
                $("#bh_reject_remark").show();
                $("#bh_reject_remark_data").text(data.ticket[0]['bh_remark']);
            }
            if (data.ticket[0]['invoice_amount'] >= 200000) {
                $("#bh_box").show();
            } else {
                $("#bh_box").hide();
            }
            if (data.ticket[0]['ba_to_bh']) {
                $("#ba_to_bh_data").show();
                $("#ba_to_bh").text(data.ticket[0]['ba_to_bh']);
            } else {
                $("#ba_to_bh_data").hide();
            }
            $('#invoice_date_ba').text(data.ticket[0]['invoice_date']);
            $('#ticket_number_ba').val(data.ticket[0]['id']);
            $('#ticket_id_bm').val(data.ticket[0]['id']);

        }

    });
}

$('#ba_approve').click(function(e) {
    var tempcsrf = $('#csrf_token').val();
    e.preventDefault();
    var $btn = $(this);
    var originalText = $btn.html();
    var ticket_id = $('#ticket_id_bm').val();
    Swal.fire({
        icon: 'warning',
        title: "Are You Sure You want to Approve!!!",
        text: "Give Your Remark(Optional)",
        input: 'text',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Approve it!'
    }).then((result) => {
        if (result.isConfirmed) {
            var feedback = result.value;
            $btn.html('<i class="fa fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
            $('#ba_reject').prop('disabled', true);
            $.ajax({
                method: "post",
                url: 'bh_approve',
                data: {
                    "_token": tempcsrf,
                    'auth_id': $('#auth_id').val(),
                    'ticket_id': $('#ticket_id_bm').val(),
                    "fs_user": $('#assign_user_ba').val(),
                    "feedback": feedback,
                },
                success: function(data) {
                    $btn.html(originalText).prop('disabled', false);
                    $('#ba_reject').prop('disabled', false);
                    $('#AssigninvoiceModal_businessapprover').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        text: "Invoice Approved Successfully👍"
                    });
                    $('#bussiness_approver_table').closest('.table-responsive').append('<div class="table-loading-overlay"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');
                    var table12 = $('#bussiness_approver_table').DataTable();
                    table12.ajax.reload(function() {
                        $('#bussiness_approver_table').closest('.table-responsive').find('.table-loading-overlay').remove();
                    });
                    $("iframe").attr("src", '');

                   // count refresh
                //    $.ajax({
                //     url: 'get_ba_pending_count',
                    
                //    });
                    //    mail ajax
                    // $.ajax({
                    //     url: 'send_notification_mail',
                    //     method: 'post',
                    //     data: {
                    //         // success
                    //         // error
                    //     }
                    // });
                    update_count();
                    send_mail_notification(ticket_id, data.mail_info);

                },
                error: function(xhr) {
                    $btn.html(originalText).prop('disabled', false);
                    $('#ba_reject').prop('disabled', false);
                    var errorDetail = xhr.responseJSON ? (xhr.responseJSON.message || JSON.stringify(xhr.responseJSON)) : xhr.responseText || 'Unknown error';
                    Swal.fire({
                        icon: 'warning',
                        html: "Something went wrong! Please try again. <div id='errorDetail' style='margin-top:10px;text-align:left;font-size:12px;background:#f8d7da;padding:10px;border-radius:5px;max-height:200px;overflow:auto;'><pre style='white-space:pre-wrap;word-break:break-word;margin:0;'>" + errorDetail + "</pre></div>"
                    });
                    $(document).on('click', '#viewErrorBtn', function() {
                        $('#errorDetail').toggle();
                    });
                }
            });
        }
    })
});

function send_mail_notification(ticket_id, mail_info) {
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        url: 'send_notification_mail',
        method: 'post',
        data: {
            "_token": tempcsrf,
            'ticket_id': ticket_id,
            'mail_info': mail_info
        }
    });
}
function update_count() {
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        url: 'get_menu_counts',
        method: 'get',
        data: {
            "_token": tempcsrf,
        },
        success: function(data) {
            if (data.value1 > 0) { $('#menu-value1-count').text(data.value1); }
                    if (data.req_invoice_count > 0) { $('#menu-req-invoice-count').text(data.req_invoice_count); }
                    var inboxTotal = data.req_invoice_count + data.sumtotalinbox;
                    if (inboxTotal > 0) { $('#menu-inbox-total').text(inboxTotal); }
                    if (data.inbox_sub && data.inbox_sub.bh_req > 0) { $('#menu-inbox-bh-req').text(data.inbox_sub.bh_req); }
                    if (data.inbox_sub && data.inbox_sub.pbm > 0) { $('#menu-inbox-pbm').text(data.inbox_sub.pbm); }
                    if (data.inbox_sub && data.inbox_sub.dh > 0) { $('#menu-inbox-dh').text(data.inbox_sub.dh); }
                    if (data.inbox_sub && data.inbox_sub.supervisor > 0) { $('#menu-inbox-supervisor').text(data.inbox_sub.supervisor); }
                    var container = $('#menu-inbox-roles-container').empty();
                    if (data.inboxDetails && data.inboxDetails.length > 0) {
                        $.each(data.inboxDetails, function(i, item) {
                            var badge = item.count > 0 ? '<span class="badge badge-danger badge-pill">' + item.count + '</span>' : '';
                            container.append('<a href="{{ url("session_restore") }}/' + item.role_val + '" class="dropdown-item"><span>Approval as ' + item.role_name + badge + '</span></a>');
                        });
                    }
        }
    });
}
 
$('#ba_reject').click(function(e) {
    var tempcsrf = $('#csrf_token').val();
    e.preventDefault();
    var id = $('#ticket_id_bm').val();
    var $btn = $(this);
    var originalText = $btn.html();

    Swal.fire({
        icon: 'warning',
        title: "Are you sure to Revert this Invoice !",
        text: 'Enter Your Feedback',
        input: 'text',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Revert it!'
    }).then((result) => {
        if (result.isConfirmed) {
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire('Please give feedback!')
            } else {
                $btn.html('<i class="fa fa-spinner fa-spin"></i> Processing...').prop('disabled', true);
                $('#ba_approve').prop('disabled', true);
                $.ajax({
                    method: 'post',
                    url: 'bh_revert_invoice',
                    data: {
                        "_token": tempcsrf,
                        'id': id,
                        'feedback': feedback
                    },
                    success: function(data) {
                        $btn.html(originalText).prop('disabled', false);
                        $('#ba_approve').prop('disabled', false);
                        $('#AssigninvoiceModal_businessapprover').modal('hide');
                        Swal.fire({
                            icon: 'success',
                            text: "Invoice Reverted Successfully👍"
                        });
                        $('#bussiness_approver_table').closest('.table-responsive').append('<div class="table-loading-overlay"><i class="fa fa-spinner fa-spin fa-2x"></i> Loading...</div>');
                        var table12 = $('#bussiness_approver_table').DataTable();
                        table12.ajax.reload(function() {
                            $('#bussiness_approver_table').closest('.table-responsive').find('.table-loading-overlay').remove();
                        });
                        $("iframe").attr("src", '');
                    },
                    error: function() {
                        $btn.html(originalText).prop('disabled', false);
                        $('#ba_approve').prop('disabled', false);
                        Swal.fire({
                            icon: 'error',
                            text: "Something went wrong! Please try again."
                        });
                    }
                });
            }
        }
    })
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

