
/* ========================================
   CSRF TOKEN
======================================== */

var tempcsrf = $('#csrf_token').val();

console.log("CSRF Token:", tempcsrf);

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': tempcsrf
    }
});


/* ========================================
   SELECT2 ROLE DROPDOWN
======================================== */

function initializeRoleDropdown(selector) {

    var roleDropdown = $(selector);

    if (!roleDropdown.length) {
        return;
    }

    if (typeof $.fn.select2 === "undefined") {
        console.error("Select2 JavaScript is not loaded!");
        return;
    }

    if (!roleDropdown.hasClass("select2-hidden-accessible")) {

        roleDropdown.select2({
            placeholder: "Choose Role",
            width: "100%",
            closeOnSelect: false,
            allowClear: true
        });
    }
}


/* ========================================
   CLEAR VALIDATION ERRORS
======================================== */

function clearAddUserErrors() {

    $("#employee_name_error").text("");
    $("#employee_email_error").text("");

    $("#employee_name").removeClass("is-invalid");
    $("#employee_email").removeClass("is-invalid");
}

function clearEditUserErrors() {

    $("#edit_employee_name_error").text("");
    $("#edit_employee_email_error").text("");

    $("#edit_employee_name").removeClass("is-invalid");
    $("#edit_employee_email").removeClass("is-invalid");
}


/* ========================================
   DOCUMENT READY
======================================== */

$(document).ready(function () {

    /* ========================================
       EMPLOYEE DATATABLE
    ======================================== */

    if (!$.fn.DataTable.isDataTable('#employeetable')) {

        window.table = $("#employeetable").DataTable({

            searching: true,
            paging: true,
            info: true,
            processing: true,
            serverSide: true,

            responsive: false,
            autoWidth: false,

            scrollY: "400px",
            scrollCollapse: true,

            ajax: {
                url: "user-list",
                type: "GET"
            },

            columns: [

                {
                    data: "DT_RowIndex",
                    name: "DT_RowIndex"
                },

                {
                    data: "name",
                    name: "name",
                    render: function (data) {
                        return data == null || String(data).trim() === "" ? "NA" : data;
                    }
                },

                {
                    data: "company_id",
                    name: "company_id",
                    render: function (data) {
                        return data == null || String(data).trim() === "" ? "NA" : data;
                    }
                },

                {
                    data: "phone",
                    name: "phone",
                    render: function (data) {
                        return data == null || String(data).trim() === "" ? "NA" : data;
                    }
                },

                {
                    data: "email",
                    name: "email",
                    render: function (data) {
                        return data == null || String(data).trim() === "" ? "NA" : data;
                    }
                },

                {
                    data: "roles",
                    name: "roles",
                    render: function (data) {
                        return data == null || String(data).trim() === "" ? "NA" : data;
                    }
                },

                {
                    data: "action",
                    name: "action",
                    orderable: false,
                    searchable: false
                }

            ]

        });

    } else {

        window.table = $('#employeetable').DataTable();

    }


    /* ========================================
       CLEAR ERRORS WHILE TYPING
    ======================================== */

    $(document).on("input", "#employee_name, #employee_email", function () {

        $(this).removeClass("is-invalid");

        $("#" + this.id + "_error").text("");

    });

    $(document).on("input", "#edit_employee_name, #edit_employee_email", function () {

        $(this).removeClass("is-invalid");

        $("#" + this.id + "_error").text("");

    });

});


/* ========================================
   ADD NEW USER BUTTON
======================================== */

$(document).on("click", "#add_new_user", function (e) {

    e.preventDefault();

    $("#add_new_user_div").show();

    $("#add_new_user_edit_div").hide();

    clearAddUserErrors();

    initializeRoleDropdown("#employee_role");

});


/* ========================================
   CLOSE USER FORM
======================================== */

$(document).on("click", ".close_new_user", function (e) {

    e.preventDefault();

    $("#add_new_user_div").hide();

    $("#add_new_user_edit_div").hide();

});


/* ========================================
   ADD NEW USER
======================================== */

$(document).on("submit", "#employeeForm", function (e) {

    e.preventDefault();

    console.log("Add User AJAX triggered!");

    clearAddUserErrors();

    var tempcsrf = $('#csrf_token').val();

    var is_supervisor = $("#is_supervisor").prop("checked") ? 1 : 0;

    var is_divisionhead = $("#is_divisionhead").prop("checked") ? 1 : 0;

    // Multiple selected roles
    var selectedroles = $('#employee_role').val() || [];

    $.ajax({

        url: "user-create",

        type: "POST",

        data: {

            _token: tempcsrf,

            employee_id: $("#employee_id").val(),

            employee_name: $("#employee_name").val(),

            employee_phone: $("#employee_phone").val(),

            employee_email: $("#employee_email").val(),

            role: selectedroles,

            department: $("#employee_department").val(),

            company: $("#employee_company").val(),

            supervisor: $("#employee_supervisor").val(),

            divisionhead: $("#employee_divisonhead").val(),

            is_supervisor: is_supervisor,

            is_divisionhead: is_divisionhead

        },

        success: function (data) {

            console.log("Add User Response:", data);

            if (data.success) {

                Swal.fire({
                    title: 'Success!',
                    text: data.success,
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then(function () {

                    $("#employeeForm")[0].reset();

                    $("#employee_role").val(null).trigger("change");

                    clearAddUserErrors();

                    $("#add_new_user_div").hide();

                    window.table.ajax.reload(null, false);

                });

            } else {

                Swal.fire({
                    title: 'Error!',
                    text: data.message || 'Unable to add user.',
                    icon: 'error'
                });

            }

        },

        error: function (xhr) {

            console.log("Add User Status:", xhr.status);

            console.log("Add User Response:", xhr.responseText);

            if (xhr.status === 422) {

                var errors = xhr.responseJSON.errors;

                // Employee Name error
                if (errors.employee_name) {

                    $("#employee_name_error").text(errors.employee_name[0]);

                    $("#employee_name").addClass("is-invalid");

                }

                // Employee Email error
                if (errors.employee_email) {

                    $("#employee_email_error").text(errors.employee_email[0]);

                    $("#employee_email").addClass("is-invalid");

                }

                // Other validation errors
                $.each(errors, function (key, value) {

                    if (key !== "employee_name" && key !== "employee_email") {

                        console.log(key + ": " + value[0]);

                    }

                });

            } else if (xhr.status === 409) {

                Swal.fire({
                    title: 'Failed!',
                    text: xhr.responseJSON.message,
                    icon: 'warning'
                });

            } else {

                Swal.fire({
                    title: 'Error!',
                    text: 'Something went wrong. Please try again.',
                    icon: 'error'
                });

            }

        }

    });

    return false;

});


/* ========================================
   GET USER DETAILS FOR EDIT
======================================== */

$(document).on("click", "#edit_user_data", function (e) {

    e.preventDefault();

    var employee_id = $(this).attr("data-id");

    $("#add_new_user_div").hide();

    $("#add_new_user_edit_div").show();

    clearEditUserErrors();

    initializeRoleDropdown("#edit_employee_role");

    $.ajax({

        method: "GET",

        url: "user-show",

        data: {
            employee_id: employee_id
        },

        success: function (data) {

            console.log("User Details:", data);

            $.each(data, function (key, value) {

                $("#edit_id").val(value["id"]);

                $("#edit_employee_id").val(value["employee_code"]);

                $("#edit_employee_name").val(value["name"]);

                $("#edit_employee_phone").val(value["phone"]);

                $("#edit_employee_email").val(value["email"]);

                // Previously selected multiple roles
                let selectedRoles = value["role_set"]
                    ? value["role_set"].toString().split(',').map(function(role) {
                        return role.trim();
                    })
                    : (value["role"] ? [String(value["role"])] : []);

                $("#edit_employee_role")
                    .val(selectedRoles)
                    .trigger("change");

                $("#edit_employee_department").val(value["department"]);

                $("#edit_employee_company").val(value["company_id"]);

                $("#edit_employee_divisonhead").val(value["dh_id"]);

                $("#edit_employee_supervisor").val(value["supervisor"]);

            });

            $(window).scrollTop(0);

        },

        error: function (xhr) {

            console.log("Get User Status:", xhr.status);

            console.log("Get User Response:", xhr.responseText);

            Swal.fire({
                title: 'Error!',
                text: 'Unable to load user details.',
                icon: 'error'
            });

        }

    });

});


/* ========================================
   UPDATE USER
======================================== */

$(document).on("submit", "#edit_employeeForm", function (e) {

    e.preventDefault();

    console.log("Edit User AJAX triggered!");

    clearEditUserErrors();

    var tempcsrf = $('#csrf_token').val();

    $.ajax({

        url: "user-update",

        type: "POST",

        data: {

            _token: tempcsrf,

            id: $("#edit_id").val(),

            employee_id: $("#edit_employee_id").val(),

            employee_name: $("#edit_employee_name").val(),

            employee_phone: $("#edit_employee_phone").val(),

            employee_email: $("#edit_employee_email").val(),

            // Multiple selected roles
            role: $("#edit_employee_role").val() || [],

            department: $("#edit_employee_department").val(),

            company: $("#edit_employee_company").val(),

            divisonhead: $("#edit_employee_divisonhead").val(),

            supervisor: $("#edit_employee_supervisor").val()

        },

        success: function (response) {

            console.log("Update Success:", response);

            Swal.fire({

                title: 'Success!',

                text: response.success || 'User updated successfully!',

                icon: 'success',

                confirmButtonText: 'OK'

            }).then(function () {

                $("#add_new_user_edit_div").hide();

                window.table.ajax.reload(null, false);

            });

        },

        error: function (xhr) {

            console.log("Update Status:", xhr.status);

            console.log("Update Response:", xhr.responseText);

            console.log("Update Error Details:", xhr.responseJSON);

            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {

                var errors = xhr.responseJSON.errors;

                if (errors.employee_name) {

                    $("#edit_employee_name_error").text(errors.employee_name[0]);

                    $("#edit_employee_name").addClass("is-invalid");

                }

                if (errors.employee_email) {

                    $("#edit_employee_email_error").text(errors.employee_email[0]);

                    $("#edit_employee_email").addClass("is-invalid");

                }

                $.each(errors, function (key, value) {

                    if (key !== "employee_name" && key !== "employee_email") {

                        console.log(key + ": " + value[0]);

                    }

                });

            } else {

                Swal.fire({

                    title: 'Error!',

                    text: xhr.responseJSON?.message || 'An error occurred while updating user.',

                    icon: 'error',

                    confirmButtonText: 'OK'

                });

            }

        }

    });

    return false;

});


/* ========================================
   DELETE USER FROM TABLE
======================================== */

$(document).on("click", "#delete_user_data", function (e) {

    e.preventDefault();

    var tempcsrf = $('#csrf_token').val();

    var employee_id = $(this).attr("data-id");

    Swal.fire({

        title: "Are you sure?",

        text: "You won't be able to revert this!",

        icon: "warning",

        showCancelButton: true,

        confirmButtonColor: "#3085d6",

        cancelButtonColor: "#d33",

        confirmButtonText: "Yes, delete it!"

    }).then(function (result) {

        if (result.isConfirmed) {

            $.ajax({

                method: "DELETE",

                url: "user-delete",

                data: {

                    _token: tempcsrf,

                    employee_id: employee_id

                },

                success: function (data) {

                    Swal.fire("Deleted!", data.status, "success");

                    window.table.ajax.reload(null, false);

                },

                error: function (xhr) {

                    console.log("Delete Status:", xhr.status);

                    console.log("Delete Response:", xhr.responseText);

                    Swal.fire({
                        title: "Error!",
                        text: "Unable to delete user.",
                        icon: "error"
                    });

                }

            });

        }

    });

});


/* ========================================
   DELETE USER FUNCTION
======================================== */

function deleteUser(id) {

    Swal.fire({

        title: 'Are you sure?',

        text: "Do you really want to delete this user?",

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',

        cancelButtonColor: '#3085d6',

        confirmButtonText: 'Yes, delete it!',

        reverseButtons: true

    }).then(function (result) {

        if (result.isConfirmed) {

            $.ajax({

                url: "user-delete",

                type: "DELETE",

                data: {

                    employee_id: id,

                    _token: $('#csrf_token').val()

                },

                success: function (response) {

                    Swal.fire({

                        icon: 'success',

                        title: 'Deleted!',

                        text: response.status,

                        timer: 2000,

                        showConfirmButton: false

                    });

                    window.table.ajax.reload(null, false);

                },

                error: function (xhr) {

                    console.log("Delete Status:", xhr.status);

                    console.log("Delete Response:", xhr.responseText);

                    Swal.fire({

                        icon: 'error',

                        title: 'Error!',

                        text: 'Something went wrong while deleting.',

                        timer: 2000,

                        showConfirmButton: false

                    });

                }

            });

        }

    });

}
