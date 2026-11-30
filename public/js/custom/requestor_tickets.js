$(document).ready(function () {
    var tempcsrf = $("#csrf_token").val();
    const actualBtn = document.getElementById("attachment");
    const fileChosen = document.getElementById("file-chosen");
    actualBtn.addEventListener("change", function () {
        fileChosen.textContent = this.files[0].name;
    });

    $("#requestorform").validate();

    var table1 = $("#requestor_process_table").DataTable({
        scrollX: true,
        order: [0, "DESC"],
        pageLength: 10,
        processing: true,
        serverSide: false,
        columnDefs: [
            {
                targets: "no-sort", 
                orderable: true,
                searchable: true,
            },
        ],
        dom: "Bfrtip",
        buttons: [
            'copy',
            'print',
            'csv',
            'excel',
            'pdf'
        ],
        ajax: {
            url: "requestor_process_table",
            type: "get",
            data: {
                _token: tempcsrf,
            },
            beforeSend: function () {},
            error: function (xhr, error, thrown) {
                alert(error);
            },
        },fnRowCallback: function (nRow, aData, iDisplayIndex) {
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
                data: "request",
                name: "request",
            },
            {
                data: "billqty",
                name: "billqty",
            },
            {
                data: "vendorquote",
                name: "vendorquote",
            },
            {
                data: "requirement",
                name: "requirement",
            },
            {
                data: "budgetvalue",
                name: "budgetvalue",
            },
            {
                data: "qty",
                name: "qty",
            },
            {
                data: "position",
                name: "position",
            },
            {
                data: "status",
                name: "status",
            },
            {
                data: "action",
                name: "action",
            },
        ],
    });

});


function loadingOut(loading) {
    setTimeout(() => loading.out(), 3000);
}

function normal() {
    var loading = new Loading();
    loadingOut(loading);
}

$("#request").change(function (e) {
    if ($("#request").val() == 1) {
        $("#budgetdiv").hide();
        $("#qtydiv").hide();
        $(".req_emp_detail").hide();
        $("#travel_datediv").hide();
        $("#requirement_div").hide();
        $("#emp_travel_div").hide();
        $("#emp_travel_remark_div").hide();
        $("#cab_app").hide();
        $("#flight_app").hide();
        $("#train_app").hide();
        $("#hotel_app").hide();
        $("#bill_div").show();
        $("#vendor_div").show();
        $("#req_text_div").show();
        $("#department").val(0);
        $("#department option[value='237']").remove();
        $("#department").attr("disabled", false);
    } else if ($("#request").val() == 2){
        $("#budgetdiv").show();
        $("#qtydiv").show();
        $(".req_emp_detail").hide();
        $("#bill_div").show();
        $("#vendor_div").show();
        $("#req_text_div").show();
        $("#travel_datediv").hide();
        $("#requirement_div").hide();
        $("#emp_travel_div").hide();
        $("#emp_travel_remark_div").hide();
        $("#cab_app").hide();
        $("#flight_app").hide();
        $("#train_app").hide();
        $("#hotel_app").hide();
        $("#department").val(0);
        $("#department option[value='237']").remove();
        $("#department").attr("disabled", false);
    }
    else if ($("#request").val() == 3){
        $("#travel_datediv").show();
        $("#requirement_div").show();
        $("#emp_travel_div").show();
        $("#emp_travel_remark_div").show();
        $("#bill_div").hide();
        $("#vendor_div").hide();
        $("#req_text_div").hide();
        $("#budgetdiv").hide();
        $("#qtydiv").hide();
        $(".req_emp_detail").show();
        $("#budgetdiv").hide();
        $("#qtydiv").hide();
        $("#cab_app").show();
        $("#flight_app").show();
        $("#train_app").show();
        $("#hotel_app").show();
        $("#department").append('<option value="237">Subasree AN--ADMIN</option>');
        $("#department").val(237);
        $("#department").attr("disabled", true);
    }
});




// $("#request").change(function (e) {
//     if ($("#request").val() == 1) {
//         $("#budgetdiv").hide();
//         $("#qtydiv").hide();
//         $("#emp_travel_div").hide();
//         $("#travel_datediv").hide();
//         $("#requirement_div").hide();
//     } else if ($("#request").val() == 2) {
//         $("#budgetdiv").show();
//         $("#qtydiv").show();
//         $("#travel_datediv").hide();
//         $("#emp_travel_div").hide();
//         $("#requirement_div").hide();
//     }else{
//         $("#travel_datediv").show();
//         $("#requirement_div").show();
//         $("#emp_travel_div").show();
//         $("#bill_div").hide();
//         $("#vendor_div").hide();
//         $("#req_text_div").hide();
//         $("#budgetdiv").hide();
//         $("#qtydiv").hide();
//         $("#budgetdiv").hide();
//         $("#qtydiv").hide();
//     }
// });


// $("#requirement_select").change(function(e){
//     if ($("#requirement_select").val() == 1) {
//         $("#Req_cab_div").show();
//         $("#Req_flight_div").hide();
//         $("#Req_train_div").hide();
//         $("#Req_hotel_div").hide();
//     } else if ($("#requirement_select").val() == 2) {
//         $("#Req_cab_div").hide();
//         $("#Req_flight_div").show();
//         $("#Req_train_div").hide();
//         $("#Req_hotel_div").hide();
//     }
//     else if ($("#requirement_select").val() == 3) {
//         $("#Req_cab_div").hide();
//         $("#Req_train_div").show();
//         $("#Req_flight_div").hide();
//         $("#Req_hotel_div").hide();
//     }
//     else if ($("#requirement_select").val() == 4) {
//         $("#Req_cab_div").hide();
//         $("#Req_hotel_div").show();
//         $("#Req_train_div").hide();
//         $("#Req_flight_div").hide();
//     }
// })


function delete_row(row_id)
{
    var row_id=row_id;
    $('.row'+ row_id).remove();
}

var row = 1;
$("#requirement_add").click(function(e){
    // alert($("#requirement_select").val());
    if ($("#requirement_select").val() == 1) {
            var new_row =`<div class="row`+ row +`">
                    <div class="row">
                    <div class=" col-12 ">
                                <button type="button" class="float-right text-danger border-0 bg-transparent pt-3" onclick='delete_row(` + row + `)'><i class="fa fa-trash"></i></button>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-4">
                                        <label for="" class="text-left">CAB</label>
                                        <input type="text" name="cab_travel_req[]" id ="cab_travel_req"  class="travel_ip form-control">
                                    </div>
                                    <div class="col-4">
                                        <label for="">Pickup point</label>
                                        <input type="text" name="cab_pickup_point[]" id="cab_pickup_point" class="travel_ip form-control">
                                    </div>
                                    <div class="col-4">
                                        <label for="">Drop Point</label>
                                        <input type="text" name="cab_drop_point[]" id="cab_drop_point"  class="travel_ip form-control">
                                    </div>
                                    <div class="col-4">
                                        <label for="">select</label>
                                        <select class="travel_ip form-control" aria-label="Default select example" id="cab_travel_type"
                                        name="cab_travel_type[]" required>
                                            <option disabled selected value="0">---Choose---</option>
                                            <option value="1">Round Trip</option>
                                            <option value="2">One Way</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label for="">Start date</label>
                                        <input type="date" class="travel_ip form-control" id="cab_req_startdate" name="cab_req_startdate[]" required>
                                    </div>
                                    <div class="col-4">
                                        <label for="">End Date</label>
                                        <input type="date" class="travel_ip form-control" id="cab_req_end_date" name="cab_req_end_date[]" required>
                                    </div>
                                </div>
                            </div>`;
            $("#cab_app").append(new_row);
            row++;

    } else if ($("#requirement_select").val() == 2) {
        var new_row =`<div class="row`+ row +`">
                        <div class="row">
                        <div class=" col-12 ">
                        <button type="button" class="float-right text-danger border-0 bg-transparent pt-3" onclick='delete_row(` + row + `)'><i class="fa fa-trash"></i></button>
                        </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <label for="" class="text-left">Flight</label>
                                <input type="text" name="flight_travel[]" id="flight_travel" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Departure</label>
                                <input type="text" name="flight_departrue[]" id="flight_departrue" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Arrival</label>
                                <input type="text" name="flight_arrival[]" id="flight_arrival" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">select</label>
                                <select class="travel_ip form-control" aria-label="Default select example" id="flight_travel_type"
                                    name="flight_travel_type[]" required>
                                    <option disabled selected value="0">---Choose---</option>
                                    <option value="1">Round Trip</option>
                                    <option value="2">One Way</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label for="">Start date</label>
                                <input type="date" class="travel_ip form-control" id="flight_req_startdate" name="flight_req_startdate[]" required>
                            </div>
                            <div class="col-4">
                                <label for="">End Date</label>
                                <input type="date" class="travel_ip form-control" id="flight_req_end_date" name="flight_req_end_date[]" required>
                            </div>
                        </div>
                    </div>`;
                $("#flight_app").append(new_row);
                row++;
    }
    else if ($("#requirement_select").val() == 3) {
        var new_row =`<div class="row`+ row +`">
                        <div class="row">
                        <div class=" col-12 ">
                        <button type="button" class="float-right text-danger border-0 bg-transparent pt-3" onclick='delete_row(` + row + `)'><i class="fa fa-trash"></i></button>
                        </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <label for="train" class="text-left">Train</label>
                                <input type="text" name="train_travel[]" id="train_travel" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Departure </label>
                                <input type="text" name="train_departure[]" id="train_departure" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Arrival</label>
                                <input type="text" name="train_arrival[]" id="train_arrival" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">select</label>
                                <select class="form-control" aria-label="Default select example" id="travel_ip train_travel_type"
                                    name="train_travel_type[]" required>
                                    <option disabled selected value="0">---Choose---</option>
                                    <option value="1">Round Trip</option>
                                    <option value="2">One Way</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label for="">Start date</label>
                                <input type="date" class="travel_ip form-control" id="train_req_startdate" name="train_req_startdate[]" required>
                            </div>
                            <div class="col-4">
                                <label for="">End Date</label>
                                <input type="date" class="travel_ip form-control" id="train_req_end_date" name="train_req_end_date[]" required>
                            </div>
                        </div>
                    </div>`;
                $("#train_app").append(new_row);
                row++;
    }
    else if ($("#requirement_select").val() == 4) {
        var new_row =`<div class="row`+ row +`">
                        <div class="row">
                        <div class=" col-12 ">
                        <button type="button" class="float-right text-danger border-0 bg-transparent pt-3" onclick='delete_row(` + row + `)'><i class="fa fa-trash"></i></button>
                        </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <label for="" class="text-left">Hotel</label>
                                <input type="text" name="hotel_stay[]" id="hotel_stay" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Location</label>
                                <input type="text" name="hotel_location[]" id="hotel_location" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">No of Rooms</label>
                                <input type="number" name="no_of_hotel_rooms[]" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Type of Rooms</label>
                                <select class="travel_ip form-control" aria-label="Default select example" id="hotel_room_type" name="hotel_room_type[]" required>
                                    name="" required>
                                    <option disabled selected value="0">---Choose---</option>
                                    <option value="1">Deluxe</option>
                                    <option value="2">Super Deluxe</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label for="">Start date</label>
                                <input type="date" class="travel_ip form-control" id="hotel_req_startdate" name="hotel_req_startdate[]" required>
                            </div>
                            <div class="col-4">
                                <label for="">End Date</label>
                                <input type="date" class="travel_ip form-control" id="hotel_req_end_date" name="hotel_req_end_date[]" required>
                            </div>

                        </div>
                    </div>`;
                $("#hotel_app").append(new_row);
                row++;
    }
})

$("#requirement_select").change(function(e){
    // alert($("#requirement_select").val());
    if ($("#requirement_select").val() == 1) {
            var new_row =`<div class="row`+ row +`">
                    <div class="row">
                    <div class=" col-12 ">
                                <button type="button" class="float-right text-danger border-0 bg-transparent pt-3" onclick='delete_row(` + row + `)'><i class="fa fa-trash"></i></button>
                                </div>
                                </div>
                                <div class="row">
                                    <div class="col-4">
                                        <label for="" class="text-left">CAB</label>
                                        <input type="text" name="cab_travel_req[]" id ="cab_travel_req"  class="travel_ip form-control">
                                    </div>
                                    <div class="col-4">
                                        <label for="">Pickup point</label>
                                        <input type="text" name="cab_pickup_point[]" id="cab_pickup_point" class="travel_ip form-control">
                                    </div>
                                    <div class="col-4">
                                        <label for="">Drop Point</label>
                                        <input type="text" name="cab_drop_point[]" id="cab_drop_point"  class="travel_ip form-control">
                                    </div>
                                    <div class="col-4">
                                        <label for="">select</label>
                                        <select class="travel_ip form-control" aria-label="Default select example" id="cab_travel_type"
                                        name="cab_travel_type[]" required>
                                            <option disabled selected value="0">---Choose---</option>
                                            <option value="1">Round Trip</option>
                                            <option value="2">One Way</option>
                                        </select>
                                    </div>
                                    <div class="col-4">
                                        <label for="">Start date</label>
                                        <input type="date" class="travel_ip form-control" id="cab_req_startdate" name="cab_req_startdate[]" required>
                                    </div>
                                    <div class="col-4">
                                        <label for="">End Date</label>
                                        <input type="date" class="travel_ip form-control" id="cab_req_end_date" name="cab_req_end_date[]" required>
                                    </div>
                                </div>
                            </div>`;
            $("#cab_app").append(new_row);
            row++;

    } else if ($("#requirement_select").val() == 2) {
        var new_row =`<div class="row`+ row +`">
                        <div class="row">
                        <div class=" col-12 ">
                        <button type="button" class="float-right text-danger border-0 bg-transparent pt-3" onclick='delete_row(` + row + `)'><i class="fa fa-trash"></i></button>
                        </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <label for="" class="text-left">Flight</label>
                                <input type="text" name="flight_travel[]" id="flight_travel" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Departure</label>
                                <input type="text" name="flight_departrue[]" id="flight_departrue" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Arrival</label>
                                <input type="text" name="flight_arrival[]" id="flight_arrival" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">select</label>
                                <select class="travel_ip form-control" aria-label="Default select example" id="flight_travel_type"
                                    name="flight_travel_type[]" required>
                                    <option disabled selected value="0">---Choose---</option>
                                    <option value="1">Round Trip</option>
                                    <option value="2">One Way</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label for="">Start date</label>
                                <input type="date" class="travel_ip form-control" id="flight_req_startdate" name="flight_req_startdate[]" required>
                            </div>
                            <div class="col-4">
                                <label for="">End Date</label>
                                <input type="date" class="travel_ip form-control" id="flight_req_end_date" name="flight_req_end_date[]" required>
                            </div>
                        </div>
                    </div>`;
                $("#flight_app").append(new_row);
                row++;
    }
    else if ($("#requirement_select").val() == 3) {
        var new_row =`<div class="row`+ row +`">
                        <div class="row">
                        <div class=" col-12 ">
                        <button type="button" class="float-right text-danger border-0 bg-transparent pt-3" onclick='delete_row(` + row + `)'><i class="fa fa-trash"></i></button>
                        </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <label for="train" class="text-left">Train</label>
                                <input type="text" name="train_travel[]" id="train_travel" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Departure </label>
                                <input type="text" name="train_departure[]" id="train_departure" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Arrival</label>
                                <input type="text" name="train_arrival[]" id="train_arrival" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">select</label>
                                <select class="travel_ip form-control" aria-label="Default select example" id="train_travel_type"
                                    name="train_travel_type[]" required>
                                    <option disabled selected value="0">---Choose---</option>
                                    <option value="1">Round Trip</option>
                                    <option value="2">One Way</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label for="">Start date</label>
                                <input type="date" class="travel_ip form-control" id="train_req_startdate" name="train_req_startdate[]" required>
                            </div>
                            <div class="col-4">
                                <label for="">End Date</label>
                                <input type="date" class="travel_ip form-control" id="train_req_end_date" name="train_req_end_date[]" required>
                            </div>
                        </div>
                    </div>`;
                $("#train_app").append(new_row);
                row++;
    }
    else if ($("#requirement_select").val() == 4) {
        var new_row =`<div class="row`+ row +`">
                        <div class="row">
                        <div class=" col-12 ">
                        <button type="button" class="float-right text-danger border-0 bg-transparent pt-3" onclick='delete_row(` + row + `)'><i class="fa fa-trash"></i></button>
                        </div>
                        </div>
                        <div class="row">
                            <div class="col-4">
                                <label for="" class="text-left">Hotel</label>
                                <input type="text" name="hotel_stay[]" id="hotel_stay" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Location</label>
                                <input type="text" name="hotel_location[]" id="hotel_location" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">No of Rooms</label>
                                <input type="number" name="no_of_hotel_rooms[]" class="travel_ip form-control">
                            </div>
                            <div class="col-4">
                                <label for="">Type of Rooms</label>
                                <select class="travel_ip form-control" aria-label="Default select example" id="hotel_room_type" name="hotel_room_type[]" required>
                                    name="" required>
                                    <option disabled selected value="0">---Choose---</option>
                                    <option value="1">Deluxe</option>
                                    <option value="2">Super Deluxe</option>
                                </select>
                            </div>
                            <div class="col-4">
                                <label for="">Start date</label>
                                <input type="date" class="travel_ip form-control" id="hotel_req_startdate" name="hotel_req_startdate[]" required>
                            </div>
                            <div class="col-4">
                                <label for="">End Date</label>
                                <input type="date" class="travel_ip form-control" id="hotel_req_end_date" name="hotel_req_end_date[]" required>
                            </div>

                        </div>
                    </div>`;
                $("#hotel_app").append(new_row);
                row++;
    }
})

var row = 1
$(document).ready(function() {
    $('#emp_travel').on('click', function() {
    $("#emp_error_msg").remove();
        var emp_name_value = $('#emp_get_td').val();
        var emp_id_value   = $('#emp_get_id_td').val();
        var emp_dep_id     = $('#emp_get_dep_td').val();
        var emp_com_id     = $('#emp_get_com_td').val();
        var emp_bill_id    = $('#emp_get_bill_td').val();

        // ✅ Validation: all fields must be filled
        if(emp_name_value !== "" && emp_id_value !== "" && emp_dep_id !== "0" && emp_com_id !== "0" && emp_bill_id !== "0") {
            
            var emp_dep_text  = $('#emp_get_dep_td option:selected').text().trim();
            var emp_com_text  = $('#emp_get_com_td option:selected').text().trim();
            var emp_bill_text = $('#emp_get_bill_td option:selected').text().trim();

            var outputElement =`
            <div class="row${row}">
                <div class="row">
                    <div class="col-2"><input type="text" name="req_emp_name[]" class="form-control mt-1" value="${emp_name_value}" readonly></div>
                    <div class="col-2"><input type="text" name="req_emp_id[]" class="form-control mt-1" value="${emp_id_value}" readonly></div>
                    <div class="col-2"><input type="text" class="form-control mt-1" value="${emp_dep_text}" readonly><input type="hidden" name="req_emp_department[]" value="${emp_dep_id}"></div>
                    <div class="col-2"><input type="text" class="form-control mt-1" value="${emp_com_text}" readonly><input type="hidden" name="req_emp_company[]" value="${emp_com_id}"></div>
                    <div class="col-2"><input type="text" class="form-control mt-1" value="${emp_bill_text}" readonly><input type="hidden" name="req_emp_billing[]" value="${emp_bill_id}"></div>
                    <div class="col-2"><button type="button" class="text-danger border-0 bg-transparent p-3" onclick='emp_delete_row(${row})'><i class="fa fa-trash"></i></button></div>
                </div>
            </div>`;

            $('#output_div').append(outputElement);
            row++;

            // reset fields
            $('#emp_get_td').val('');
            $('#emp_get_id_td').val('');
            $('#emp_get_dep_td').val('0');
            $('#emp_get_com_td').val('0');
            $('#emp_get_bill_td').val('0');
        }
    });
});
function emp_delete_row(row_id)
{
    var row_id=row_id;
    $('.row'+ row_id).remove();
}

// Close button confirmation for requestModal
$("#requestModalClose").click(function () {
    Swal.fire({
        icon: "warning",
        title: "Are you sure?",
        text: "The form will be reset. Do you want to close?",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, close it!",
        cancelButtonText: "No",
    }).then((result) => {
        if (result.isConfirmed) {
            $("#requestorform").trigger("reset");
            $("#file-chosen").text("");
            $("#cab_app").html("");
            $("#flight_app").html("");
            $("#train_app").html("");
            $("#hotel_app").html("");
            $("#output_div").html("");
            $("#budgetdiv").hide();
            $("#qtydiv").hide();
            $("#travel_datediv").hide();
            $("#requirement_div").hide();
            $("#emp_travel_div").hide();
            $("#emp_travel_remark_div").hide();
            $(".req_emp_detail").hide();
            $("#bill_div").show();
            $("#vendor_div").show();
            $("#req_text_div").show();
            $("#requestModal").modal("hide");
        }
    });
});

$("#requestorform").submit(function (e) {
    var req_type = $("#request").val();
    var travel_ip = $(".travel_ip").val();
    // alert(travel_ip);
    // console.log(travel_ip);
    e.preventDefault();
    var tempcsrf = $("#csrf_token").val();
    var isvalid1 = $("#requestorform").valid();    
    var emp_name_value = $('#emp_get_td').val().trim();
    var emp_id_value   = $('#emp_get_id_td').val().trim();
    $("#emp_error_msg").remove();

    if(req_type == 3){
    if (
        emp_name_value !== "" &&
        emp_id_value   !== "" 
    ) {
        $("#output_div").before(
            '<div id="emp_error_msg" class="text-danger mt-1">Please click the "+" button to add accompanied employee details, or clear the fields.</div>'
        );
        return false;
    }  }
    if (isvalid1) {
        if((req_type == 3)&&(typeof travel_ip === "undefined")){
            Swal.fire({
                icon: "info",
                text: "Please fill the required travel request fields !!!",
            });
        }else{
            var fd = new FormData(this);
            fd.append("_token", tempcsrf);
            Swal.fire({
                icon: "warning",
                title: "Are you sure Send this Request-Form to Supervsior !",
                text: "Enter Your Feedback",
                input: "text",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, Send to Supervisor 😊!",
            }).then((result) => {
                if (result.isConfirmed) {
                    var reqremarks = result.value;
                    var department = $('#department').val();
                    var travel_remark = $("#travel_remark").val();
                    fd.append("reqremarks", reqremarks);
                    fd.append("department", department);
                    fd.append("travel_remark", travel_remark);
                    $.ajax({
                        url: "create_requestor_tickets",
                        type: "post",
                        data: fd,
                        dataType: "JSON",
                        processData: false,
                        cache: false,
                        contentType: false,
                        beforeSend: function () {
                            $("#requestModal").modal("hide");
                            normal();
                        },
                        success: function (data) {
                            console.log(data);
                            if (data == 1) {
                                Swal.fire({
                                    icon: "success",
                                    text: "Request Form Submit Successfully👍",
                                });
                            }
                            $("#requestorform").trigger("reset");
                            var table1 = $(
                                "#requestor_process_table"
                            ).DataTable();
                            table1.ajax.reload();
                            $("#requestModal").modal("hide");
                            location.reload();
                        },
                    });
                }
            });
        }
    }
});

function view_invoice(arg, reqid) {
    $("#myModal").modal("hide");
    $("iframe").attr("src", "");
    var name = arg.split(".");
    if (name[1] == "txt") {
        Swal.fire({ icon: "info", text: "txt format not valid !!!" });
        return;
    }
    $("#requestticket_number").text(reqid);
    window.resolveFileUrl(arg).then(function(url) {
        $("#myModal").modal("show");
        $("iframe").attr("src", url);
    });
}

function show_feedback(id) {
    $("#feedback_comments").modal("show");
    var tempcsrf = $("#js_csrf_token").val();
    $.ajax({
        data: {
            _token: tempcsrf,
            invoice_id: id,
        },
        url: "feedbacks",
        type: "get",
        success: function (data) {
            $("#feedbacktbody").html(data);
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
            // "ticket_id": id,
            'req_invoice_id':id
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

function poqc_activity(arg, arg1) {
    var tempcsrf = $("#csrf_token").val();
    $("#ticket_number_poqc").text(arg1);

    $("#poqc_approvedform").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "edit_reqform",
        dataType: "json",
        type: "get",
        success: function (data) {
            $("iframe").attr("src", "about:blank");
            window.resolveFileUrl(data.attachment).then(function(url) {
                $("iframe").attr("src", url);
            });





            quote1 = "<td>Quote-1</td>";
            quote2 = "<td>Quote-2</td>";
            quote3 = "<td>Quote-3</td>";
            nonquote = "<td>nonquote</td>";

            if (data.nonquote != null) {
                $.map(data.nonquote, function (val, index) {
                    if (index == "file") {
                        nonquote +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=view_invoice("' +
                            val +
                            '","Non-Quote")></a></td>';
                    } else {
                        if (index == "perprice") {
                            nonquote += "<td ></td>";
                        } else {
                            nonquote += "<td >" + val + "</td>";
                        }
                    }
                });

                $("#perquantity").remove("th");
                $("#nonquoteperprice").remove("td");

                $("#nonquote").show();
                $("#nonquote").html(nonquote);

                $("#quote1row").hide();
                $("#quote2row").hide();
                $("#quote3row").hide();
            } else {
                $("#quote1row").show();
                $("#quote2row").show();
                $("#quote3row").show();
                $("#nonquote").hide();
                $("#perquantity").remove("th");

                $("#quotationtablelist")
                    .find("thead tr")
                    .append('<th id="perquantity">PP/Q</th>');

                $.map(data.quote1, function (val, index) {
                    console.log(index);
                    if (index == "file") {
                        console.log("" + val + "");
                        quote1 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                            val +
                            '","Quote-1") ></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote1 += "<td>" + val.toFixed(2) + "</td>";
                        } else {
                            quote1 += "<td>" + val + "</td>";
                        }
                    }
                });
                $.map(data.quote2, function (val, index) {
                    if (index == "file") {
                        quote2 +=
                            '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                            val +
                            '","Quote-2")></a></td>';
                    } else {
                        if (index == "perprice") {
                            quote2 += "<td>" + val.toFixed(2) + "</td>";
                        } else {
                            quote2 += "<td>" + val + "</td>";
                        }
                    }
                });
                if (data.quote3 != null) {
                    $.map(data.quote3, function (val, index) {
                        if (index == "file") {
                            quote3 +=
                                '<td><a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf" title="View Attachment" onClick=iframe_invoice("' +
                                val +
                                '","Quote-3")></a></td>';
                        } else {
                            if (index == "perprice") {
                                quote3 += "<td>" + val.toFixed(2) + "</td>";
                            } else {
                                quote3 += "<td>" + val + "</td>";
                            }
                        }
                    });
                    $("#quote3row").html(quote3);
                }

                $("#quote1row").html(quote1);
                $("#quote2row").html(quote2);
            }

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
                $(".req_emp_detail").hide();
            }
            if (data.po_date != "null") {
                $("#vendorcodediv").show();
                $("#vendornamediv").show();
                $("#podatediv").show();
                $("#ponodiv").show();
                $("#poamountdiv").show();

                $("#po_date").val(data.po_date);
                $("#po_number").val(data.po_number);
                $("#vendor_code").val(data.vendor_code);
                $("#vendor_name").val(data.vendor_name);
                $("#vendor_poamount").val(data.vendor_amount);
            } else {
                $("#quote1tr").show();
                $("#quote2tr").show();
                $("#quote3tr").show();
            }
            $("#requestor_name").val(data.assigned_to);
            $("#ticket_id").val(data.id);
            $("#request_name").val(data.request);
            $("#bill_qty").val(data.bill_qty);
            $("#vendor_quote").val(data.vendorquote);
            $("#requirement").val(data.requirement);
            // $("#budget_value").val(data.budget_value);
            // $("#qty").val(data.qty);
            $("#department").val(data.department);
            $("#vendor_gst").val(data.vendor_gst);
            $("#poqcattachemntview").attr("href", data.poattachement);
            $("#request_from").val(data.request_from);
            $("#budget_value").val(
                data.budget_value != null ? data.budget_value : "NA"
            );
            $("#qty").val(data.qty != null ? data.qty : "NA");

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
                $(".req_emp_detail").hide();
            }

            if (data.final_quote == "quote1") {
                $("#quote1row").css("background-color", "lightgreen");
                $("#quote2row").css("background-color", "white");
                $("#quote3row").css("background-color", "white");
            }
            if (data.final_quote == "quote2") {
                $("#quote2row").css("background-color", "lightgreen");
                $("#quote3row").css("background-color", "white");
                $("#quote1row").css("background-color", "white");
            }
            if (data.final_quote == "quote3") {
                $("#quote3row").css("background-color", "lightgreen");
                $("#quote2row").css("background-color", "white");
                $("#quote1row").css("background-color", "white");
            }
        },
    });
}

function edit_invoice(arg) {
    $("#cab_division").empty();
    $("#flight_division").empty();
    $("#train_division").empty();
    $("#hotel_division").empty();
    $("#emp_division").empty();

    var tempcsrf = $("#csrf_token").val();
    $("#ticket_number").text("");
    $("#requestor_name").val("");
    $("#ticket_id").val("");
    $("#request_name").val("");
    $("#bill_qty").val("");
    $("#vendor_quote").val("");
    $("#requirement").val("");
    $("#budget_value").val("");
    $("#qty").val("");
    $("#department").val("");
    $("#AssigninvoiceModal_scanner").modal("show");
    $.ajax({
        data: {
            _token: tempcsrf,
            ticket_id: arg,
        },
        url: "edit_reqform",
        dataType: "json",
        type: "get",
        success: function (data) {
            console.log(data.bill_qty);
            console.log(data);
            $('#travel_tbl').hide();

            if (data.request == "Project") {
                $("#budgetdiv").show();
                $("#qtydiv").show();
                $(".req_emp_detail").hide();

            }
            if (data.request == "Recurring") {
                $(".req_emp_detail").hide();
            }
            $('.travel_hide').show();
            $("#bill_qty_req").val(data.bill_qty);
            $("#requirement_req").val(data.requirement);
            $("#department_req").val(data.department);
            // Travel Request start
            if(data.request == "Travel"){
                $('.travel_hide').hide();
                $('#travel_remark_req').text(data.travel_remark);
                $('#travel_tbl').show();
                $(".req_emp_detail").show();
                if (data.cab_req) {
                    var cab_details = data.cab_req;
                    $.each(cab_details, function (index, value) {
                        if(index == "cab_travel_type"){
                            $("#cab_travel_type").val(value);
                            if(value == "1"){
                                value="Round Trip";
                            }else{
                                value="One Way";
                            }
                        }

                        var cab_formatted_index = index.replace(/cab_/g, '')
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                        $("#cab_division").append(
                           ("<span><label for=''><b>"+(cab_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#cab_division").append(
                        ("<span>NA</span>")
                    );
                }
                if (data.flight_req) {
                    var flight_details = data.flight_req;
                    $.each(flight_details, function (index, value) {
                        if(index == "flight_travel_type"){
                            $("#flight_travel_type").val(value);
                            if(value == "1"){
                                value="Round Trip";
                            }else{
                                value="One Way";
                            }
                        }
                        var flight_formatted_index = index.replace(/flight_/g, '')
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                        $("#flight_division").append(
                           ("<span><label for=''><b>"+(flight_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#flight_division").append(
                        ("<span>NA</span>")
                        );
                }

                if (data.train_req) {
                    var train_details = data.train_req;
                    $.each(train_details, function (index, value) {
                        if(index == "train_travel_type"){
                            $("#train_travel_type").val(value);
                            if(value == "1"){
                                value="Round Trip";
                            }else{
                                value="One Way";
                            }
                        }
                        var train_formatted_index = index.replace(/train_/g, '')
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                        $("#train_division").append(
                           ("<span><label for=''><b>"+(train_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#train_division").append(
                        ("<span>NA</span>")
                     );
                }
                if (data.hotel_req) {
                    var hotel_details = data.hotel_req;
                    $.each(hotel_details, function (index, value) {
                        if(index == "hotel_room_type"){
                            $("#hotel_room_type").val(value);
                            if(value == "1"){
                                value="Deluxe";
                            }else{
                                value="Super Deluxe";
                            }
                        }
                        var hotel_formatted_index = index.replace(/hotel_/g, '')
                        .replace(/_/g, ' ')
                        .replace(/\b\w/g, c => c.toUpperCase());

                        $("#hotel_division").append(
                           ("<span><label for=''><b>"+(hotel_formatted_index)+"</b></label> : <span>" + (value) + "</span></span><br>")
                        );
                    });
                }else{
                    $("#hotel_division").append(
                        ("<span>NA</span>")
                     );
                }
                // if(data.req_emp_id){
                //     var emp_details = data.req_emp_id;
                //     $.each(emp_details, function (index, value) {

                //         $("#emp_division").append(
                //             ("<input type='text' class='form-control' id='req_emp_list' value='"+value+ "' name='req_emp_list' placeholder='Enter Employee' value='' readonly  ></input>")
                //         );
                //     });
                // }else{
                //     $("#emp_division").append(
                //         ("<span>NA</span>")
                //      );
                // }
                if (data.require_emp_detail) {
                    var emp_details = data.require_emp_detail;

                    var empTable = `
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>Employee Name</th>
                                    <th>Employee ID</th>
                                    <th>Department</th>
                                    <th>Company</th>
                                    <th>Billing</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    $.each(emp_details, function (index, emp) {
                        empTable += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${emp.req_emp_name}</td>
                                <td>${emp.req_emp_id}</td>
                                <td>${emp.req_emp_department}</td>
                                <td>${emp.req_emp_company}</td>
                                <td>${emp.req_emp_billing}</td>
                            </tr>
                        `;
                    });

                    empTable += `</tbody></table>`;

                    $("#emp_division").append(empTable);
                } else {
                    $("#emp_division").append("<span>NA</span>");
                }
            }
            // Travel Request ends


            $("#travel_remark").text(data.travel_remark);
            $("#ticket_number").text(data.req_id);
            $("#requestor_name").val(data.assigned_to);
            $("#tic_rise_name").val(data.tic_rise_name);
            $("#ticket_id").val(data.id);
            $("#request_name").val(data.request);
            $("#bill_qty").val(data.bill_qty);
            $("#vendor_quote").val(data.vendorquote);
            $("#requirement").val(data.requirement);
            $("#budget_value").val(data.budget_value!=null?data.budget_value:'NA');
            $("#qty").val(data.qty!=null?data.qty:'NA');
            $("#department").val(data.department);
            $("#bill_emp").val(data.emp_bill);
            $("#com_emp").val(data.emp_com);
            $("#dep_emp").val(data.emp_dep);
            $("#id_emp").val(data.emp_id);
        },
    });
}

