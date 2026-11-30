
/* ========================================
   CSRF TOKEN
======================================== */

function getCsrfToken() {
    return $('meta[name="csrf-token"]').attr('content')
        || $('input[name="_token"]').val();
}

$.ajaxSetup({
    beforeSend: function (xhr) {
        xhr.setRequestHeader('X-CSRF-TOKEN', getCsrfToken());
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    }
});


/* ========================================
   SELECT2 ROLE DROPDOWN
======================================== */

function initializeRoleDropdown(selector) {

    var roleDropdown = $(selector);

    if (!roleDropdown.length || typeof $.fn.select2 === "undefined") {
        return;
    }

    if (!roleDropdown.hasClass("select2-hidden-accessible")) {

        var modal = selector === "#employee_role"
            ? $("#add_new_user_modal")
            : $("#edit_user_modal");

        roleDropdown.select2({
            placeholder: "Choose Role",
            width: "100%",
            closeOnSelect: false,
            allowClear: true,
            dropdownParent: modal
        });
    }
}


/* ========================================
   CLEAR VALIDATION ERRORS
======================================== */

function clearAddUserErrors() {

    $("#employee_name_error, #employee_phone_error, #employee_email_error, #employee_role_error").text("");

    $("#employee_name, #employee_phone, #employee_email")
        .removeClass("is-invalid");

    $("#employee_role").next(".select2-container")
        .find(".select2-selection")
        .removeClass("is-invalid");
}


function clearEditUserErrors() {

    $("#edit_employee_name_error, #edit_employee_phone_error, #edit_employee_email_error, #edit_employee_role_error").text("");

    $("#edit_employee_name, #edit_employee_phone, #edit_employee_email")
        .removeClass("is-invalid");

    $("#edit_employee_role").next(".select2-container")
        .find(".select2-selection")
        .removeClass("is-invalid");
}


/* ========================================
   FRONTEND VALIDATION
======================================== */

function validateUserForm(type) {

    var isEdit = type === "edit";

    var nameInput = isEdit ? "#edit_employee_name" : "#employee_name";
    var phoneInput = isEdit ? "#edit_employee_phone" : "#employee_phone";
    var emailInput = isEdit ? "#edit_employee_email" : "#employee_email";
    var roleInput = isEdit ? "#edit_employee_role" : "#employee_role";

    var nameError = isEdit ? "#edit_employee_name_error" : "#employee_name_error";
    var phoneError = isEdit ? "#edit_employee_phone_error" : "#employee_phone_error";
    var emailError = isEdit ? "#edit_employee_email_error" : "#employee_email_error";
    var roleError = isEdit ? "#edit_employee_role_error" : "#employee_role_error";

    var name = ($(nameInput).val() || "").trim();
    var phone = ($(phoneInput).val() || "").trim();
    var email = ($(emailInput).val() || "").trim();
    var role = $(roleInput).val();

    var valid = true;

    if (name.length < 3 || name.length > 25) {
        $(nameError).text("Employee name must contain 3 to 25 characters.");
        $(nameInput).addClass("is-invalid");
        valid = false;
    }

    if (!/^[6-9][0-9]{9}$/.test(phone)) {
    $(phoneError).text("Mobile number must be 10 digits and start with 6, 7, 8, or 9.");
    $(phoneInput).addClass("is-invalid");
    valid = false;
}

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (email === "" || !emailPattern.test(email)) {
        $(emailError).text("Please enter a valid email address.");
        $(emailInput).addClass("is-invalid");
        valid = false;
    }

    if (!role || role.length === 0) {
        $(roleError).text("Please select at least one role.");

        $(roleInput).next(".select2-container")
            .find(".select2-selection")
            .addClass("is-invalid");

        valid = false;
    }

    return valid;
}


/* ========================================
   SHOW BACKEND VALIDATION ERRORS
======================================== */

function showBackendErrors(errors, type) {

    var isEdit = type === "edit";

    var fields = {
        employee_name: {
            input: isEdit ? "#edit_employee_name" : "#employee_name",
            error: isEdit ? "#edit_employee_name_error" : "#employee_name_error"
        },

        employee_email: {
            input: isEdit ? "#edit_employee_email" : "#employee_email",
            error: isEdit ? "#edit_employee_email_error" : "#employee_email_error"
        },

        employee_phone: {
            input: isEdit ? "#edit_employee_phone" : "#employee_phone",
            error: isEdit ? "#edit_employee_phone_error" : "#employee_phone_error"
        },

        phone: {
            input: isEdit ? "#edit_employee_phone" : "#employee_phone",
            error: isEdit ? "#edit_employee_phone_error" : "#employee_phone_error"
        },

        role: {
            input: isEdit ? "#edit_employee_role" : "#employee_role",
            error: isEdit ? "#edit_employee_role_error" : "#employee_role_error"
        }
    };

    $.each(errors, function (key, messages) {

        var fieldKey = key.indexOf("role.") === 0 ? "role" : key;

        if (fields[fieldKey]) {

            var message = Array.isArray(messages) ? messages[0] : messages;

            $(fields[fieldKey].error).text(message);

            if (fieldKey === "role") {
                $(fields[fieldKey].input).next(".select2-container")
                    .find(".select2-selection")
                    .addClass("is-invalid");
            } else {
                $(fields[fieldKey].input).addClass("is-invalid");
            }

        } else {
            console.log("Validation error:", key, messages);
        }
    });
}


/* ========================================
   SUBMIT BUTTON LOADING
======================================== */

function setButtonLoading(buttonSelector, cancelSelector, loading, loadingText) {

    var button = $(buttonSelector);
    var cancel = $(cancelSelector);

    if (loading) {

        button.data("original-html", button.html());
        button.prop("disabled", true);

        button.html(
            '<span class="spinner-border spinner-border-sm mr-2"></span>' +
            loadingText
        );

        cancel.hide();

    } else {

        button.prop("disabled", false);

        if (button.data("original-html")) {
            button.html(button.data("original-html"));
        }

        cancel.show();
    }
}


/* ========================================
   DOCUMENT READY
======================================== */

$(document).ready(function () {

    /* DATATABLE */

    if ($.fn.DataTable && !$.fn.DataTable.isDataTable("#employeetable")) {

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

    } else if ($.fn.DataTable && $.fn.DataTable.isDataTable("#employeetable")) {

        window.table = $("#employeetable").DataTable();
    }


    /* INITIALIZE SELECT2 WHEN MODAL OPENS */

    $("#add_new_user_modal").on("shown.bs.modal", function () {
        initializeRoleDropdown("#employee_role");
    });

    $("#edit_user_modal").on("shown.bs.modal", function () {
        initializeRoleDropdown("#edit_employee_role");
    });


    /* CLEAR ERRORS WHILE TYPING */

    $(document).on(
        "input",
        "#employee_name, #employee_phone, #employee_email",
        function () {
            $(this).removeClass("is-invalid");
            $("#" + this.id + "_error").text("");
        }
    );

    $(document).on(
        "input",
        "#edit_employee_name, #edit_employee_phone, #edit_employee_email",
        function () {
            $(this).removeClass("is-invalid");
            $("#" + this.id + "_error").text("");
        }
    );


    /* CLEAR ROLE ERROR */

    $(document).on("change", "#employee_role", function () {
        $("#employee_role_error").text("");
        $(this).next(".select2-container")
            .find(".select2-selection")
            .removeClass("is-invalid");
    });

    $(document).on("change", "#edit_employee_role", function () {
        $("#edit_employee_role_error").text("");
        $(this).next(".select2-container")
            .find(".select2-selection")
            .removeClass("is-invalid");
    });

});


/* ========================================
   ADD NEW USER BUTTON
======================================== */

$(document).on("click", "#add_new_user", function (e) {

    e.preventDefault();

    $("#employeeForm")[0].reset();

    $("#employee_role").val(null).trigger("change");

    clearAddUserErrors();

    $("#add_new_user_modal").modal("show");
});


/* ========================================
   CLOSE USER POPUP
======================================== */

$(document).on("click", ".close_new_user", function (e) {

    e.preventDefault();

    $(this).closest(".modal").modal("hide");
});


/* ========================================
   ADD NEW USER
======================================== */

$(document).on("submit", "#employeeForm", function (e) {

    e.preventDefault();

    clearAddUserErrors();

    if (!validateUserForm("add")) {
        return false;
    }

    setButtonLoading("#add_submit_btn", "#add_cancel_btn", true, "Submitting...");

    var selectedRoles = $("#employee_role").val() || [];

    $.ajax({

        url: "user-create",
        type: "POST",

        data: {
            _token: getCsrfToken(),

            employee_id: $("#employee_id").val(),
            employee_name: $("#employee_name").val().trim(),
            employee_phone: $("#employee_phone").val().trim(),
            employee_email: $("#employee_email").val().trim(),

            role: selectedRoles,

            department: $("#employee_department").val(),
            company: $("#employee_company").val(),
            supervisor: $("#employee_supervisor").val(),
            divisionhead: $("#employee_divisonhead").val(),

            is_supervisor: $("#is_supervisor").prop("checked") ? 1 : 0,
            is_divisionhead: $("#is_divisionhead").prop("checked") ? 1 : 0
        },

        success: function (data) {

            if (data.success) {

                $("#add_new_user_modal").modal("hide");

                $("#employeeForm")[0].reset();
                $("#employee_role").val(null).trigger("change");

                clearAddUserErrors();

                Swal.fire({
                    title: "Success!",
                    text: data.message || "Employee saved successfully.",
                    icon: "success"
                });

                if (window.table) {
                    window.table.ajax.reload(null, false);
                }

            } else {

                Swal.fire({
                    title: "Error!",
                    text: data.message || "Unable to add user.",
                    icon: "error"
                });
            }
        },

        error: function (xhr) {

            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {

                showBackendErrors(xhr.responseJSON.errors, "add");

            } else {

                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : "Something went wrong. Please try again.";

                Swal.fire({
                    title: "Error!",
                    text: message,
                    icon: "error"
                });
            }
        },

        complete: function () {
            setButtonLoading("#add_submit_btn", "#add_cancel_btn", false);
        }
    });

    return false;
});


/* ========================================
   GET USER DETAILS FOR EDIT
======================================== */

$(document).on("click", "#edit_user_data", function (e) {

    e.preventDefault();

    var employeeId = $(this).attr("data-id");

    clearEditUserErrors();

    $("#edit_employeeForm")[0].reset();
    $("#edit_employee_role").val(null).trigger("change");

    $.ajax({

        method: "GET",
        url: "user-show",

        data: {
            employee_id: employeeId
        },

        success: function (data) {

            if (!data || (Array.isArray(data) && !data.length)) {
                Swal.fire("Error!", "User details not found.", "error");
                return;
            }

            // Supports either an array response or a single object response.
            var user = Array.isArray(data) ? data[0] : data;

            if (!user || !user.id) {
                Swal.fire("Error!", "User details not found.", "error");
                return;
            }

            $("#edit_id").val(user.id);
            $("#edit_employee_id").val(user.employee_code);
            $("#edit_employee_name").val(user.name);
            $("#edit_employee_phone").val(user.phone);
            $("#edit_employee_email").val(user.email);

            var selectedRoles = [];

            if (Array.isArray(user.role_set)) {
                selectedRoles = user.role_set.map(String);
            } else if (user.role_set) {
                selectedRoles = user.role_set.toString().split(",").map(function (role) {
                    return role.trim();
                });
            } else if (user.role) {
                selectedRoles = Array.isArray(user.role)
                    ? user.role.map(String)
                    : [String(user.role)];
            }

            $("#edit_employee_role").val(selectedRoles).trigger("change");

            $("#edit_employee_department").val(user.department);
            $("#edit_employee_company").val(user.company_id);
            $("#edit_employee_divisonhead").val(user.dh_id);
            $("#edit_employee_supervisor").val(user.supervisor);

            clearEditUserErrors();

            // Open the popup only after the user details load successfully.
            $("#edit_user_modal").modal("show");
        },

        error: function (xhr) {

            console.log("Get User Error:", xhr.responseText);

            Swal.fire({
                title: "Error!",
                text: "Unable to load user details.",
                icon: "error"
            });
        }
    });
});


/* ========================================
   UPDATE USER
======================================== */

$(document).on("submit", "#edit_employeeForm", function (e) {

    e.preventDefault();

    clearEditUserErrors();

    if (!validateUserForm("edit")) {
        return false;
    }

    setButtonLoading("#edit_submit_btn", "#edit_cancel_btn", true, "Updating...");

    $.ajax({

        url: "user-update",
        type: "POST",

        data: {
            _token: getCsrfToken(),

            id: $("#edit_id").val(),
            employee_id: $("#edit_employee_id").val(),
            employee_name: $("#edit_employee_name").val().trim(),
            employee_phone: $("#edit_employee_phone").val().trim(),
            employee_email: $("#edit_employee_email").val().trim(),

            role: $("#edit_employee_role").val() || [],

            department: $("#edit_employee_department").val(),
            company: $("#edit_employee_company").val(),
            divisonhead: $("#edit_employee_divisonhead").val(),
            supervisor: $("#edit_employee_supervisor").val()
        },

        success: function (response) {

            $("#edit_user_modal").modal("hide");

            Swal.fire({
                title: "Success!",
                text: response.message || response.status || "User updated successfully!",
                icon: "success"
            });

            if (window.table) {
                window.table.ajax.reload(null, false);
            }
        },

        error: function (xhr) {

            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {

                showBackendErrors(xhr.responseJSON.errors, "edit");

            } else {

                var message = xhr.responseJSON && xhr.responseJSON.message
                    ? xhr.responseJSON.message
                    : "An error occurred while updating user.";

                Swal.fire({
                    title: "Error!",
                    text: message,
                    icon: "error"
                });
            }
        },

        complete: function () {
            setButtonLoading("#edit_submit_btn", "#edit_cancel_btn", false);
        }
    });

    return false;
});


/* ========================================
   DELETE USER FROM TABLE
======================================== */

$(document).on("click", "#delete_user_data", function (e) {

    e.preventDefault();

    var employeeId = $(this).attr("data-id");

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
                    _token: getCsrfToken(),
                    employee_id: employeeId
                },

                success: function (data) {

                    Swal.fire(
                        "Deleted!",
                        data.status || "User deleted successfully.",
                        "success"
                    );

                    if (window.table) {
                        window.table.ajax.reload(null, false);
                    }
                },

                error: function (xhr) {

                    var message = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : "Unable to delete user.";

                    Swal.fire({
                        title: "Error!",
                        text: message,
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

        title: "Are you sure?",
        text: "Do you really want to delete this user?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it!",
        reverseButtons: true

    }).then(function (result) {

        if (result.isConfirmed) {

            $.ajax({

                url: "user-delete",
                type: "DELETE",

                data: {
                    employee_id: id,
                    _token: getCsrfToken()
                },

                success: function (response) {

                    Swal.fire({
                        icon: "success",
                        title: "Deleted!",
                        text: response.status || "User deleted successfully.",
                        timer: 2000,
                        showConfirmButton: false
                    });

                    if (window.table) {
                        window.table.ajax.reload(null, false);
                    }
                },

                error: function () {

                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: "Something went wrong while deleting.",
                        timer: 2000,
                        showConfirmButton: false
                    });
                }
            });
        }
    });
}
