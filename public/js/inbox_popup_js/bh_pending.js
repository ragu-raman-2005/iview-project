
$(document).ready(function() {
    $('#ba_checklist_form').validate();
    var tempcsrf = $('#csrf_token').val();
     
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

function edit_invoice_bh(arg) {
    var tempcsrf = $('#csrf_token').val();
    $('#AssigninvoiceModal_businesshead').modal('show');
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": arg
        },
        url: 'get_invoice_details_bhuser',
        type: "get",
        success: function(data) {
            $("iframe").attr("src", "about:blank");
            window.resolveFileUrl(data.ticket[0]['document_path'] + data.ticket[0]['document_name']).then(function(url) {
                $("iframe").attr("src", url);
            });
            if (data.ticket[0].req_podate != null) {
                $('#quotationdiv').show();

                $('#vendorcodediv_bh').show();
                $('#vendornamediv_bh').show();
                $('#podatediv_bh').show();
                $('#ponodiv_bh').show();

                $('#po_date_bh').val(data.ticket[0].req_podate);
                $('#po_number_bh').val(data.ticket[0].req_ponumber);
                $('#vendor_code_bh').val(data.ticket[0].req_povendorcode);
                $('#vendor_name_bh').val(data.ticket[0].req_povendorname);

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
                $('#vendorcodediv_bh').hide();
                $('#vendornamediv_bh').hide();
                $('#podatediv_bh').hide();
                $('#ponodiv_bh').hide();
                $('#quotationdiv_bh').hide();
            }

 
            $('#tickets_id').text(data.ticket[0]['ticket_id']);
            $('#scanner_id_bh').text(data.scanner);
            $('#business_Maker_id_bh').text(data.bm);
            $('#business_checker_id_bh').text(data.ba);
            $('#category_id_bh').text(data.category_name);
            $('#ticket_id_bh').text(data.ticket[0]['ticket_id']);
            $('#ticket_number_bh').text(data.ticket[0]['ticket_id']);
            $('#invoice_number_bh').text(data.ticket[0]['invoice_no']);
            $('#vendor_name_bh').text(data.ticket[0]['invoice_name']);
            $('#vendor_name_bh2').text(data.ticket[0]['invoice_name']);
            $('#sap_po_ba').text(data.ticket[0]['sap_no']);
            $('#sap_grn').text(data.ticket[0]['sap_grn']);
            $('#vendor_code_ba').text(data.ticket[0]['vendor_code']);
            $('#vendor_name_ba').text(data.ticket[0]['vendor_name']);
            $('#sap_ir_ba').text(data.ticket[0]['sap_ir']);
            $('#invoice_amount_bh').text(data.ticket[0]['invoice_amount']);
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
            $('#invoice_date_bh').text(data.ticket[0]['invoice_date']);
            $('#ticket_number_bh').val(data.ticket[0]['id']);
            $('#ticket_id_bm').val(data.ticket[0]['id']);

        }

    });
}

$('#bh_approve').click(function(e) {
    var tempcsrf = $('#csrf_token').val();
    e.preventDefault();
    $('#AssigninvoiceModal_businesshead').modal('hide');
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
                    Swal.fire({
                        icon: 'success',
                        text: "Invoice Approved Successfully👍"
                    })
                    console.log(data);

                    var table12 = $('#bussiness_approver_table').DataTable();
                    table12.ajax.reload();
                    $("iframe").attr("src", '');
                    window.location.reload();
                }
            });
        }
    })
});

$('#bh_reject').click(function(e) {
    var tempcsrf = $('#csrf_token').val();
    e.preventDefault();
    var id = $('#ticket_id_bm').val();
    $('#AssigninvoiceModal_businesshead').modal('hide');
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
            console.log(result.value);
            var feedback = result.value;
            if (feedback.length == 0) {
                Swal.fire('Please give feedback!')
            } else {
                $.ajax({
                    method: 'post',
                    url: 'bh_revert_invoice',
                    data: {
                        "_token": tempcsrf,
                        'id': id,
                        'feedback': feedback
                    },
                    success: function(data) {
                        Swal.fire({
                            icon: 'success',
                            text: "Invoice Reverted Successfully👍"
                        })
                        var table12 = $('#bussiness_approver_table').DataTable();
                        table12.ajax.reload();
                        $("iframe").attr("src", '');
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
            $("#tracktimeline").html(data.tracktimeline);
        }
    });
}

