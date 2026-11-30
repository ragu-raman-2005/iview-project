
$(document).ready(function() {
    var tempcsrf = $('#csrf_token').val();
    $("#master_for").val(0);
    $('#master_table_div').show();
    $(".chkbx").hide();
    $("#add_master_value_label").text('');
    $("#add_master_value_label").text('Busniness Name');
    $("#master_value").val('');
    $("#table_header").text(' ');
    $('#master_department_datatable').hide();

    var tempcsrf = $('#csrf_token').val();
    var t1 = $('#master_department_datatable').DataTable();
    t1.destroy();
    var business_datatable = $('#master_businessmaker_datatable').DataTable();
    business_datatable.destroy();
    $('#master_businessmaker_datatable').hide();
    var table1 = $('#master_department_datatable').DataTable({
        searching: false,
        paging: false,
        info: false,
        processing: false,
        serverSide: false,
        ajax: {
            url: 'get_masterfor_details',
            type: 'GET',
            data: {
                master_for: 1,
                _token: tempcsrf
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
                data: 'master_for',
                name: 'master_for'
            },
            {
                data: 'master_value',
                name: 'master_value'
            },
            {
                data: 'action',
                name: 'action',
            },
        ]
    });
});

$("#master_for").change(function() {
    var master_for = $(this).val();
    var tempcsrf = $('#csrf_token').val();

    if ((master_for != '')) {
        if ((master_for == '1')) {
            $('#master_table_div').show();
            $(".chkbx").hide();
            $("#add_master_value_label").text('');
            $("#add_master_value_label").text('Busniness Name');
            $("#master_value").val('');
            $("#table_header").text('Busniness List');
            $('#master_department_datatable').show();
            var tempcsrf = $('#csrf_token').val();
            var t1 = $('#master_department_datatable').DataTable();
            t1.destroy();
            var business_datatable = $('#master_businessmaker_datatable').DataTable();
            business_datatable.destroy();
            $('#master_businessmaker_datatable').hide();
            var table1 = $('#master_department_datatable').DataTable({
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
                    url: 'get_masterfor_details',
                    type: 'GET',
                    data: {
                        master_for: master_for,
                        _token: tempcsrf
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
                        data: 'master_for',
                        name: 'master_for'
                    },
                    {
                        data: 'master_value',
                        name: 'master_value'
                    },
                    {
                        data: 'action',
                        name: 'action',
                    },
                ]
            });
            $('.tab_2').on('click', function() {
                table1.ajax.reload();
            });
        }
        if ((master_for == '3') || (master_for == '4') || (master_for == '5') || (master_for == '6') || (
                master_for == '7')||(master_for == '8')||(master_for == '11')) {
            $(".chkbx").show();
            $("#master_value").val('');
            $("#add_master_value_label").text('');
            $("#add_master_value_label").text('Checkbox Title');
            var master_for_text = $("#master_for option:selected").text();
            var master_for_text1 = master_for_text + ' ';
            $("#table_header").text(master_for_text1);
            $("input").prop('required', true);
            $('#master_department_datatable').hide();
            $('#master_businessmaker_datatable').show();
            var department_datatable = $('#master_department_datatable').DataTable();
            department_datatable.destroy();
            var business_datatable = $('#master_businessmaker_datatable').DataTable();
            business_datatable.destroy();
            var tempcsrf = $('#csrf_token').val();
            var table1 = $('#master_businessmaker_datatable').DataTable({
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
                    url: 'get_masterfor_details',
                    type: 'GET',
                    data: {
                        master_for: master_for,
                        _token: tempcsrf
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
                        data: 'master_for',
                        name: 'master_for'
                    },
                    {
                        data: 'master_value',
                        name: 'master_value'
                    },
                    {
                        data: 'checkbox_value1',
                        name: 'checkbox_value1'
                    },
                    {
                        data: 'checkbox_value2',
                        name: 'checkbox_value2'
                    },
                    {
                        data: 'action',
                        name: 'action',
                    },
                ]
            });
            $('.tab_2').on('click', function() {
                table1.ajax.reload();
            });
        }
    } else {
        $('#master_table_div').hide();
    }
});

$('#master_form').submit(function(e) {
    e.preventDefault();
    var tempcsrf = $('#csrf_token').val();

    $.ajax({
        url: 'master-create',
        type: 'post',
        data: {
            "_token": tempcsrf,
            "master_for": $('#master_for').find(":selected").val(),
            "master_value": $('#master_value').val(),
            "checkbox_value1": $('#chk_value1').val(),
            "checkbox_value2": $('#chk_value2').val(),
        },
        success: function(data) {
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: data.success,
                showConfirmButton: false,
                timer: 1500
            })
            if ($('#master_for').find(":selected").val() == 1) {
                var table12 = $('#master_department_datatable').DataTable();
                table12.ajax.reload();
            } else {
                var table12 = $('#master_businessmaker_datatable').DataTable();
                table12.ajax.reload();
            }
            $('#master_form').trigger("reset");
        }
    });
});

$(document).on('click', '#edit_master_data', function(e) {
    e.preventDefault();
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

    $('#master_form').hide();
    $('#master_form_edit').show();
    var master_id = $(this).attr("data-id");
    var tempcsrf = $('#csrf_token').val();

    $.ajax({
        method: "get",
        url: 'master-get',
        data: {
            "_token": tempcsrf,
            "master_id": master_id
        },
        success: function(data) {
            $.each(data, function(key, value) {
                $('#edit_master_id').val(value["id"]);
                $('#master_for_edit').val(value["master_for"]);
                $('#master_value_edit').val(value["master_value"]);
                $('#chk_value1_edit').val(value["checkbox_value1"]);
                $('#chk_value2_edit').val(value["checkbox_value2"]);
            });
            var master_for_edit = $('#master_for_edit').val();
            if ((master_for_edit == '1') || (master_for_edit == '2')) {
                $(".chkbx_edit").hide();
                $("#add_master_value_label_edit").text('');
                $("#add_master_value_label_edit").text('Busniness Name');
                $("#table_header").text('Busniness List');
                var table12 = $('#master_department_datatable').DataTable();
                table12.ajax.reload();
            } else if ((master_for_edit == '3') || (master_for_edit == '4') || (
                    master_for_edit == '5') || (master_for_edit == '6') || (master_for_edit ==
                    '7')|| (master_for_edit ==
                    '8')||(master_for_edit ==
                    '11')) {
                $(".chkbx_edit").show();
                $("#add_master_value_label_edit").text('');
                $("#add_master_value_label_edit").text('Checkbox Title');
                var master_for_text = $("#master_for_edit option:selected").text();
                var master_for_text1 = master_for_text + ' ';
                $("#table_header").text(master_for_text1);
                $("input").prop('required', true);
                var table12 = $('#master_businessmaker_datatable').DataTable();
                table12.ajax.reload();
            } else {}
        }
    });
});

$(document).on('submit', '#master_form_edit', function(e) {
    e.preventDefault();
    var tempcsrf = $('#csrf_token').val();
    $('#master_form_edit').hide();
    $('#master_form').show();
    $.ajax({
        method: "POST",
        url: 'master-update',
        data: {
            "_token": tempcsrf,
            "id": $('#edit_master_id').val(),
            "master_for_edit": $('#master_for_edit').find(":selected").val(),
            "master_value_edit": $('#master_value_edit').val(),
            "checkbox_value1_edit": $('#chk_value1_edit').val(),
            "checkbox_value2_edit": $('#chk_value2_edit').val(),
        },
        success: function(data) {
            Swal.fire({
                position: 'top-end',
                icon: 'success',
                title: data.status,
                showConfirmButton: false,
                timer: 1500
            });
            if ($('#master_for_edit').find(":selected").val() == 1) {
                var table12 = $('#master_department_datatable').DataTable();
                table12.ajax.reload();
            } else {
                var table12 = $('#master_businessmaker_datatable').DataTable();
                table12.ajax.reload();
            }
            $('#master_form_edit').trigger("reset");
        }
    });
});

$(document).on('click', '#delete_master_data', function(e) {
    e.preventDefault();
    var tempcsrf = $('#csrf_token').val();

    var master_id = $(this).attr("data-id");
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                method: "DELETE",
                url: 'master-delete',
                data: {
                    "_token": tempcsrf,
                    "master_id": master_id
                },
                success: function(data) {
                    if ($(this).attr("data-id") == 1) {
                        var table12 = $('#master_department_datatable').DataTable();
                        table12.ajax.reload();
                    } else {
                        var table12 = $('#master_businessmaker_datatable').DataTable();
                        table12.ajax.reload();
                    }
                }
            });
            Swal.fire(
                'Deleted!',
                data.message,
                'success'
            )
        }
    })
});
