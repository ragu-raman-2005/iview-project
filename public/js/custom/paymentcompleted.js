
var tempcsrf = $('#csrf_token').val();
var table1 = $('#utr_completed_table').DataTable({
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
        url: 'completed_utr_tickets',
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
            data: 'utr',
            name: 'utr'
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

function edit_invoice(arg) {
    var tempcsrf = $('#csrf_token').val();
    $('#finanace_manger_form').trigger("reset");
    $('#AssigninvoiceModal_financechecker').modal('show');
    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": arg
        },
        url: 'get_invoice_details_financechecker',
        type: "get",
        success: function(data) {
            console.log(data);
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
                        quote1 += '<td>' + val + '</td>';

                    }
                });
                $.map(jQuery.parseJSON(data.ticket[0].req_quote2), function(val, index) {
                    if (index == 'file') {
                        quote2 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val + '")></a></td>';
                    } else {
                        quote2 += '<td>' + val + '</td>';
                    }
                });
                $.map(jQuery.parseJSON(data.ticket[0].req_quote3), function(val, index) {
                    if (index == 'file') {
                        quote3 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val + '")></a></td>';
                    } else {
                        quote3 += '<td>' + val + '</td>';
                    }
                });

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
            $('#fcpending_ticketid').text(data.ticket[0]['ticket_id']);

            $("#invoice_date_fc").text(data.ticket[0]['invoice_date']);
            $("#ird").text(data.ird);
            $("#lfd").text(data.lfd);
            $('#scanner_id').text(data.scanner);
            $('#business_Maker_id').text(data.bm);
            if (data.ticket[0]['ba_id'] != null) {
                $("#ba_div").show();
                $('#ba_id').text(data.ba_name);
            } else {
                $("#ba_div").hide();
            }
            $('#fs_id').text(data.fs_name);
            $('#fm_id').text(data.fm_name);
            $('#category_id').text(data.category_name);
            $('#ticket_id_ba').text(data.ticket[0]['ticket_id']);
            $('#invoice_number_fc').text(data.ticket[0]['ticket_id']);
            if (data.checklist == true) {
                $(".form_ticket_assign_submit").prop('disabled', false);
                $("#checklist_not_filled_error").hide();
            } else {
                $(".form_ticket_assign_submit").prop('disabled', true);
                $("#checklist_not_filled_error").show();
            }
            if (data.bh_name !== "") {
                $("#bh_data").show();
                $('#bh_id').text(data.bh_name);
            } else {
                $("#bh_data").hide();
            }
            if (data.ticket[0]['po_type'] == 2) {
                $(".po_type").hide();
                $(".non_po_type").show();
            } else {
                $(".po_type").show();
                $(".non_po_type").hide();
            }
            if (data.ticket[0]['fm_remark'] != null) {
                $("#fm_remark_data").show();
                $("#fm_remark").text(data.ticket[0]['fm_remark']);
            } else {
                $("#fm_remark_data").hide();
            }
            if (data.ticket[0]['fs_to_fc'] != null) {
                $("#fs_to_fc_data").show();
                $("#fs_to_fc").text(data.ticket[0]['fs_to_fc']);
            } else {
                $("#fs_to_fc_data").hide();
            }
            if (data.ticket[0]['fm_to_fc'] != null) {
                $("#fm_to_fc_data").show();
                $("#fm_to_fc").text(data.ticket[0]['fm_to_fc']);
            } else {
                $("#fm_to_fc_data").hide();
            }
            $('#gl_code').text(data.ticket[0]['gl_code']);
            $('#cost_center').text(data.ticket[0]['cost_center']);
            $('#ticket_id_fc').text(data.ticket[0]['ticket_id']);
            $('#sap_po_fc').text(data.ticket[0]['sap_po']);
            $('#sap_grn').text(data.ticket[0]['sap_grn']);
            $('#vendor_code_fc').text(data.ticket[0]['vendor_code']);
            $('#vendor_name').text(data.ticket[0]['invoice_name']);
            $('#sap_ir_fc').text(data.ticket[0]['sap_ir']);
            $('#invoice_amount_fc').text(data.ticket[0]['invoice_amount']);
            $('#invoice_date_fc').text(data.ticket[0]['invoice_date']);
            $('#ticket_id_fc').val(data.ticket[0]['id'])
            $('#ticket_number_fc').text(data.ticket[0]['ticket_id']);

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
