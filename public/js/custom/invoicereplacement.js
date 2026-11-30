var tempcsrf = $("#csrf_token").val();

var table1 = $("#ticket_process_overalltickets").DataTable({
    scrollX: true,
    order: [0, "Desc"],
    pageLength: 10,
    processing: true,
    serverSide:true,
    columnDefs: [
        {
            targets: "no-sort",
            orderable: false,
            searchable: true,
        },
    ],   
    language: {
        emptyTable: "Please search for the record using the Ticket ID"
    },
    ajax: {
        url: "invoicereplacement_list",
        type: "GET",
        data: {
            _token: tempcsrf,
            // 'auth_id': auth_id
        },
        beforeSend: function () {},
        error: function (xhr, error, thrown) {
            alert(error);
        },
    },
    fnRowCallback: function (nRow, aData, iDisplayIndex) {
        $("td:first", nRow).html(iDisplayIndex + 1);
        return nRow;
    },
    columns: [
        { data: "id", name: "id" },
        { data: "ticket_id", name: "ticket_id" },
        { data: "path", name: "path" },
        { data: "action", name: "action" },
    ],
});

$(".tab_2").on("click", function () {
    table1.ajax.reload();
});

var table2 = $("#ticket_requestoractivity_overalltickets").DataTable({
    scrollX: true,
    order: [0, "Desc"],
    pageLength: 10,
    processing: true,
    serverSide:true,
    columnDefs: [
        {
            targets: "no-sort",
            orderable: false,
            searchable: true,
        },
    ],   
    language: {
        emptyTable: "Please search for the record using the Ticket ID"
    },
    ajax: {
        url: "requestor_invoicereplacement_list",
        type: "GET",
        data: {
            _token: tempcsrf,
        },
        beforeSend: function () {},
        error: function (xhr, error, thrown) {
            alert(error);
        },
    },
    fnRowCallback: function (nRow, aData, iDisplayIndex) {
        $("td:first", nRow).html(iDisplayIndex + 1);
        return nRow;
    },
    columns: [
        {
            data: "id",
            name: "id",
        },
        {
            data: "ticket_id",
            name: "ticket_id",
        },
        {
            data: "path",
            name: "path",
        },
        {
            data: "action",
            name: "action",
        },
    ],
});

$(".tabactivity2").on("click", function () {
    table2.ajax.reload();
});


function view_invoice(arg, arg1, arg2) {
    $("#myModal").modal("hide");
    $("iframe").attr("src", "");
    $("#myactivityticket_number").text(arg2);
    window.resolveFileUrl(arg).then(function(url) {
        $("#myModal").modal("show");
        $("#invoice_view_iframe").attr("src", url);
    });
}

function view_invoice_activity(arg, arg1) {
    $("#myModal_requestor").modal("show");
    $("#req_activityattachment").text(arg1);
    var path = arg == '' ? 'images/docimg.gif' : arg;
    window.resolveFileUrl(path).then(function(url) {
        $("#requestor_view_iframe").attr("src", url);
    });
}

function reupload_invoice(id) {
    let fileInput = document.createElement("input");
    fileInput.type = "file";
    fileInput.accept = "image/*,application/pdf"; // Accept only images
    fileInput.style.display = "none";
 
    fileInput.onchange = function () {
        let file = fileInput.files[0];
        if (file) {
            let formData = new FormData();
            formData.append("document", file);
            formData.append("id", id);
 
            fetch("reupdate-invoice-image", {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Image successfully updated!',
                        showConfirmButton: false,
                        width: '25%',
                        timer: 2000 // Auto close after 2 seconds
                    }).then(() => {
                        location.reload(); // Refresh DataTable after alert closes
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        text: 'Error updating image!',
                        confirmButtonText: 'OK'
                    });
                }
            })
           
                .catch(error => console.error("Error:", error));
        }
    };
 
    document.body.appendChild(fileInput);
    fileInput.click();
}

function requestor_reupload_invoice(id) {
    let fileInput = document.createElement("input");
    fileInput.type = "file";
    fileInput.accept = "image/*,application/pdf"; // Accept only images
    fileInput.style.display = "none";
 
    fileInput.onchange = function () {
        let file = fileInput.files[0];
        if (file) {
            let formData = new FormData();
            formData.append("document", file);
            formData.append("id", id);
 
            fetch("reupdate-requestor-invoice-image", {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content"),
                },
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Image successfully updated!',
                        showConfirmButton: false,
                        width: '25%',
                        timer: 2000 // Auto close after 2 seconds
                    }).then(() => {
                        location.reload(); // Refresh DataTable after alert closes
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops!',
                        text: 'Error updating image!',
                        confirmButtonText: 'OK'
                    });
                }
            })
           
                .catch(error => console.error("Error:", error));
        }
    };
 
    document.body.appendChild(fileInput);
    fileInput.click();
}
 