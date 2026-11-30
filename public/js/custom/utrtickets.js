
$(document).ready(function () {
    const actualBtn = document.getElementById('formFile');

    const fileChosen = document.getElementById('file-chosen');

    actualBtn.addEventListener('change', function () {
        fileChosen.textContent = this.files[0].name
    })
    var tempcsrf = $('#csrf_token').val();
    var table1 = $('#finance_checker_table').DataTable({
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
            url: "processing_utr_tickets",
            type: 'GET',
            data: {
                _token: tempcsrf,
                "auth_id": $('#auth_id').val(),
            },

        },
        "fnRowCallback": function (nRow, aData, iDisplayIndex) {
        },
        columns: [{
            data: 'checkbox',
            name: 'checkbox'
        },
        {
            data: 'ticket_id',
            name: 'ticket_id'
        },
        {
            data: 'invoice',
            name: 'invoice'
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
    $('.tab_2').on('click', function () {
        table1.ajax.reload();
    });
});

$(".view").click(function (e) {
    e.preventDefault();

    if ($(this).hasClass('pdf')) {

        $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
    } else if ($(this).hasClass('excel')) {
        $("iframe").attr("src",
            "https://view.officeapps.live.com/op/embed.aspx?src=http://www.learningaboutelectronics.com/Articles/Example.xlsx"
        );
    } else {
        $("iframe").attr("src", "assets/images/logo-sm-dark.png");
    }


});

function view_invoice1() {
    $("iframe").attr("src", "assets/images/Demo-invoice.pdf");
}

function view_invoice(arg, arg1) {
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
        url: "get_invoice_details_financechecker",
        type: "get",
        success: function (data) {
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
                $.map(jQuery.parseJSON(data.ticket[0].req_quote1), function (val, index) {
                    if (index == 'file') {
                        console.log('' + val + '');
                        quote1 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val + '") ></a></td>';
                    } else {
                        quote1 += '<td>' + val + '</td>';

                    }
                });
                $.map(jQuery.parseJSON(data.ticket[0].req_quote2), function (val, index) {
                    if (index == 'file') {
                        quote2 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val + '")></a></td>';
                    } else {
                        quote2 += '<td>' + val + '</td>';
                    }
                });
                $.map(jQuery.parseJSON(data.ticket[0].req_quote3), function (val, index) {
                    if (index == 'file') {
                        quote3 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val + '")></a></td>';
                    } else {
                        quote3 += '<td>' + val + '</td>';
                    }
                });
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
            // $('#ba_id').text(data.ba_name);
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
            // $('#invoice_number_fc').text(data.ticket[0]['invoice_no']);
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

function view_other_document(id) {
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        data: {
            "_token": tempcsrf,
            'invoice_id': id
        },
        url: "get_bm_other_documents_table",
        type: "get",
        success: function (data) {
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

function edit_checkbox(arg) {
    var tempcsrf = $('#csrf_token').val();
    $('#ChecklistModal_financechecker').modal('show');

    $.ajax({
        data: {
            "_token": tempcsrf,
            "ticket_id": arg

        },
        url: "get_invoices_detailsfc",
        type: "get",
        success: function (data) {
            console.log(data.checklist)
            $("#checklist_exist").html(data.checklist);

            $('#checklist_ticket_number').text(data.ticket['ticket_id']);
            $('#checkbox_ticket_id').val(data.ticket['id']);


        }

    });

}
$('#financechecker_checklist_form').submit(function (e) {
    var tempcsrf = $('#csrf_token').val();
    e.preventDefault();

    $.ajax({
        method: "post",
        url: "save_checklist_financecheckeruser",
        data: $('#financechecker_checklist_form').serialize(),
        success: function (data) {
            console.log(data);
            var table12 = $('#finance_checker_table').DataTable();
            window.location.reload();
            table12.ajax.reload();
            $('#ChecklistModal_financechecker').modal('hide');

        }

    });


});


$('#finanace_checker_approve').click(function (e) {
    var tempcsrf = $('#csrf_token').val();
    e.preventDefault();
    $('#AssigninvoiceModal_financechecker').modal('hide');

    $('#AssigninvoiceModal_financechecker').modal('hide');
    Swal.fire({
        icon: 'warning',
        title: "Are you sure to Assign this Invoice !",
        text: 'Enter Your Feedback',
        input: 'text',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Assign it!'
    }).then((result) => {
        var feedback = result.value;
        $.ajax({
            method: "post",
            url: "fc_approve",
            data: {
                "_token": tempcsrf,
                'auth_id': $('#auth_id').val(),
                'ticket_id': $('#ticket_id_fc').val(),
                "fp_user": $('#assign_user_qc').val(),
                "feedback": feedback,
            },
            success: function (data) {
                Swal.fire({
                    icon: 'success',
                    text: "Invoice Assigned Successfully👍"
                })

                var table12 = $('#finance_checker_table').DataTable();
                table12.ajax.reload();

            }
        });
    })

});

$("#revertbtn").on('click', function () {
    var tempcsrf = $('#csrf_token').val();
    var id = $('#ticket_id_fc').val();
    $('#AssigninvoiceModal_financechecker').modal('hide');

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
                    url: "revert_invoice",
                    data: {
                        "_token": tempcsrf,
                        'id': id,
                        'feedback': feedback
                    }
                });
                var table12 = $('#finance_checker_table').DataTable();
                table12.ajax.reload();
            }
        }
    })
})
$(document).on('change', 'input[name="ticketcheckboxhead"]', function () {
    if (this.checked) {
        $('input[name="ticket_checkbox"]').each(function () {
            this.checked = true;
        });
    } else {
        $('input[name="ticket_checkbox"]').each(function () {
            this.checked = false;
        });
    }

    if ($('input[name="ticket_checkbox"]:checked').length >= 1) {

        $('#assignticketbtn').text('UTR (' + $('input[name="ticket_checkbox"]:checked').length + ')')
            .removeClass('d-none');
        $('#raiseticket_modal').removeClass('d-none');
        $('#reopenticket_modal').removeClass('d-none');


    }
    toggleticketassign();

});
$(document).on('change', 'input[name="ticket_checkbox"]', function () {
    if ($('input[name="ticket_checkbox"]').length == $('input[name="ticket_checkbox"]:checked').length) {
        $('input[name="ticketcheckboxhead"]').prop('checked', true);
    } else {
        $('input[name="ticketcheckboxhead"]').prop('checked', false);

    }


    if ($('input[name="ticket_checkbox"]:checked').length >= 1) {

        $('#assignticketbtn').text('UTR (' + $('input[name="ticket_checkbox"]:checked').length + ')')
            .removeClass('d-none');
        $('#raiseticket_modal').removeClass('d-none');
        $('#reopenticket_modal').removeClass('d-none');


    }
    toggleticketassign();
});

function toggleticketassign() {

    if ($('input[name="ticket_checkbox"]:checked').length > 0) {

        $('#assignticketbtn').text('UTR (' + $('input[name="ticket_checkbox"]:checked').length + ')')
            .removeClass('d-none');
    }
};
$(document).on('click', '#reopenticket_modal', function () {
    var tempcsrf = $('#csrf_token').val();
    var checkedticket = [];
    $('input[name="ticket_checkbox"]:checked').each(function () {
        checkedticket.push($(this).data('id'));

    });
    $.ajax({
        type: 'get',
        url: "reopenticket",
        data: {
            checkedticket_id: checkedticket,
            _token: tempcsrf,
        },
        success: function (data) {
            $("#utr_payments").modal('show');
            $('#utrpaymentbody').html(data);
        }

    });


});

function utrsave(id) {
    var tempcsrf = $('#csrf_token').val();
    $.ajax({
        type: 'post',
        url: "utrpayments_save",
        data: {
            _token: tempcsrf,
            id: id,
            utrno: $('#utrno' + id).val()

        },
        success: function (data) {

            console.log(data);;

            if (data == '1') {
                $.confirm({
                    title: 'Success',
                    content: 'UTR Updated Successfully',
                    autoClose: 'logoutUser|300',
                    buttons: {
                        logoutUser: {
                            text: 'OK',
                            action: function () {
                                $("#utrsavebtn" + id).addClass("d-none");
                                $('#utrno' + id).attr("disabled", true);
                            }
                        },
                    }
                });
                window.location.reload();
            }
        }

    });
}

$('#utr_payments').on('hidden.bs.modal', function () {
    $('#finance_checker_table').DataTable().ajax.reload();
    location.reload();

});

$("#utrfromsave").submit(function (e) {
    var tempcsrf = $('#csrf_token').val();
    e.preventDefault();
    var fd = new FormData(this);
    fd.append("_token", tempcsrf);
    Swal.fire({
        icon: 'warning',
        title: "Are You Sure You want to save UTR!!!",
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, Save it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                method: "post",
                url: "utrpayments_save",
                data: fd,
                dataType: 'JSON',
                processData: false,
                cache: false,
                contentType: false,
                success: function (data) {

                    console.log(data);
                    if (data == '1') {
                        $.confirm({
                            title: 'Success',
                            content: 'UTR Updated Successfully',
                            autoClose: 'logoutUser|300',
                            buttons: {
                                logoutUser: {
                                    text: 'OK',
                                    action: function () {
                                        window.location.reload();
                                    }
                                },
                            }
                        });
                    }

                }
            });
        }

    })

});
function show_feedback(id){
    // alert(id);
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
    // alert(id);
}
