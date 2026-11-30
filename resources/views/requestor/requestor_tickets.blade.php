@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
    <style>
        #Req_cab_div , #Req_flight_div , #Req_train_div ,#Req_hotel_div{
            display: none;
        }
        table .card-title{
            width: 50%;
        }
    </style>
@endsection
@section('content')
    <br>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <a href="javascript:;" class="btn1" onclick="normal();" hidden>Default</a>
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <h3 class="page-title mb-0 font-size-18">Requestor-Dashboard</h3>
            </div>
        </div>
    </div>
    @include('layouts.dashboard_requestorform')
    <div class="row">
        <!-- Requestor Modal -->
        <div class="modal fade" id="requestModal" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h5 class="modal-title" id="exampleModalLabel">Create Purchase Business Request</h5>
                        <button type="button" class="close" id="requestModalClose" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post" id="requestorform" enctype="multipart/form-data">
                        <table class="table-sm table-bordered table-striped w-100">
                            <?php $companys = DB::table('company')
                                        ->get()
                                        ->toArray(); ?>
                                <tr id="dep_div" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Company <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <select class="form-control" id="employee_company"
                                        name="employee_company" required>
                                        <option disabled selected value="0">---Choose---</option>
                                        @foreach ($companys as $company)
                                        <option value="{{ $company->id}}">
                                            {{ $company->name }}
                                        </option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                            <?php $master_departments = DB::table('department')
                                    ->get()
                                    ->toArray(); ?>
                                <tr id="dep_div" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Department <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <select class="form-control" id="employee_department"
                                            name="employee_department" required>
                                            <option disabled selected value="0">---Choose---</option>
                                            @foreach ($master_departments as $master_department)
                                            <option value="{{ $master_department->id}}">
                                                {{ $master_department->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>
                                <tr id="emp_div" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Employee ID <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="emp_id" name="emp_id"
                                            required>
                                    </td>
                                </tr>
                                <tr class="req_emp_detail" style="display:none">
                                    <td class="card-title">Billing Status <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <select class="form-control" aria-label="Default select example" id="billing"
                                            name="billing" required>
                                            <option disabled selected value="0">---Choose---</option>
                                            <option value="1">Non-Billable</option>
                                            <option value="2">Billable</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title">Request <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <select class="form-control" aria-label="Default select example" id="request"
                                            name="request" required>
                                            <option disabled selected value="0">---Choose---</option>
                                            <option value="1">Recurring</option>
                                            <option value="2">Project</option>
                                            <option value="3">Travel Request</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr id="bill_div">
                                    <td class="card-title">Bill of Quantity <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <input type="number" class="form-control" id="bill_qty" name="bill_qty" min=1
                                            required>
                                    </td>
                                </tr>
                                <tr id="vendor_div">
                                    <td class="card-title">Vendor value <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendorquote" name="vendorquote"
                                            required>
                                    </td>
                                </tr>
                                <tr id="req_text_div">
                                    <td class="card-title">Requirement <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <textarea class="form-control" id="requirement" name="requirement" rows="3" required></textarea>
                                    </td>
                                </tr>
                                <tr id="budgetdiv" style="display:none">
                                    <td class="card-title">Budget Value <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="budget_value" name="budget_value"
                                            required>
                                    </td>
                                </tr>
                                <tr id="qtydiv" style="display:none">
                                    <td class="card-title">Quantity <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <input type="number" class="form-control" id="qty" name="qty" required>

                                    </td>
                                </tr>
                                <tr id="travel_datediv" style="display:none" >
                                    <td class="card-title">Travel Date</td>
                                    <td class="card-title text-center">
                                        <div class="row text-justify">
                                            <div class="col-6">
                                                <label for="">Start Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="travel_start_date" name="travel_start_date" required>
                                            </div>
                                            <div class="col-6">
                                                <label for="">End Date <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" id="travel_end_date" name="travel_end_date" required>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                <tr id="requirement_div" style="display:none" >
                                    <td class="card-title">Requirement <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <div class="row">
                                            <div class="col-8">
                                            <select class="form-control" aria-label="Default select example" id="requirement_select"
                                                name="requirement_select" required>
                                                <option disabled selected value="0">---Choose---</option>
                                                <option value="1">Cab</option>
                                                <option value="2">Flight</option>
                                                <option value="3">Train</option>
                                                <option value="4">Hotel</option>
                                            </select>
                                            </div>
                                            <div class="col-4 text-left"><button type="button" class="bg-primary border-0 rounded-circle text-white pt-1 pb-1 pl-2 pr-2" id="requirement_add" style="font-size: 12px;"><i class="fa fa-plus" ></i></button></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <!-- cab -->
                                        <div id="Req_cab_div"></div>
                                        <div id="cab_app"></div>
                                         <!-- flight -->
                                         <div  id="Req_flight_div"></div>
                                        <div id="flight_app"></div>
                                        <!-- Train -->
                                        <div  id="Req_train_div"></div>
                                        <div id="train_app"></div>
                                        <!-- HOTEL -->
                                        <div  id="Req_hotel_div"></div>
                                        <div id="hotel_app"></div>
                                    </td>
                                </tr>
                                <tr id="emp_travel_div" style="display:none" >
                                    <td><label for="">Accompanied  Employees</label></td>
                                    <td>
                                        <div class="row align-items-center">
                                        <div class="col">
                                            <input type="text" class="form-control" id="emp_get_td" placeholder="Name" >
                                        </div>
                                        <div class="col">
                                            <input type="text" class="form-control" id="emp_get_id_td" placeholder="ID" >
                                        </div>
                                        <div class="col">
                                            <select class="form-control" id="emp_get_dep_td"
                                                name="emp_get_dep_td" >
                                                <option disabled selected value="0">---Department---</option>
                                                @foreach ($master_departments as $master_department)
                                                <option value="{{ $master_department->id}}">
                                                    {{ $master_department->name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col">
                                            <select class="form-control" id="emp_get_com_td"
                                                name="emp_get_com_td" >
                                                <option disabled selected value="0">---Company---</option>
                                                @foreach ($companys as $company)
                                                <option value="{{ $company->id}}">
                                                    {{ $company->name }}
                                                </option>
                                                    @endforeach
                                            </select>
                                        </div>
                                        <div class="col">
                                            <select class="form-control" aria-label="Default select example" id="emp_get_bill_td"
                                                name="emp_get_bill_td" >
                                                <option disabled selected value="0">---Billing---</option>
                                                <option value="1">Non-billable</option>
                                                <option value="2">Billable</option>
                                            </select>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" id="emp_travel"
                                                class="bg-primary border-0 rounded-circle text-white pt-1 pb-1 pl-2 pr-2"
                                                style="font-size: 12px;">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                        <div class="mt-1" id="output_div"></div>
                                    </td>
                                </tr>

                                <tr id="emp_travel_remark_div" style="display:none" >
                                    <td><label for=""> Travel Remark <span class="text-danger">*</span></label></td>
                                    <td>
                                        <div class="row">
                                            <div class="col-10">
                                             <input type="text" class="form-control" id="travel_remark" required="">

                                              </div>
                                        </div>
                                     </td>
                                </tr>

                                <tr>
                                    <td class="card-title">Select Department <span class="text-danger">*</span></td>
                                    <td class="card-title text-center">
                                        <select class="form-control" aria-label="Default select example" id="department"
                                            name="department" required>
                                            <option disabled selected value="0">---Choose---</option>
                                            <?php $pbmdepartments = DB::table('users')
                                                ->where('pbm_role', 155)
                                                ->get()
                                                ->toArray(); 
                                                ?>

                                            @foreach ($pbmdepartments as $pbmdepartment)

                                                <?php $deptname = DB::table('department')
                                                    ->where('id', $pbmdepartment->department)
                                                    ->first();
                                                ?>
                                                <option value={{ $pbmdepartment->id }}>
                                                    {{ $pbmdepartment->name }}--{{ $deptname->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="card-title">Upload <br><span id="" style="color:red">* text
                                            format
                                            not allowed
                                        </span></td>
                                    <td class="card-title text-center">
                                        <input type="file" name="attachment" id="attachment" required accept="image/*,.pdf" hidden />
                                        <label for="attachment" class="uploadlabel"> <i class="fa fa-upload"
                                                aria-hidden="true"></i> Upload
                                        </label>
                                        <span id="file-chosen"></span>
                                    </td>
                                </tr>
                            </table>
                    </div>
                    <div class="modal-footer">
                        <div class="form-group">
                            <input type="submit" class="form-control btn btn-success" id="requestorform1"
                                placeholder="" value="Create" name="">
                        </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <!-- view Activity -->
        <div id="myActivityModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Activity-<span
                                class="badge badge-soft-info font-size-12"
                                id="myactivityticket_numbers"></h5>
                        <button type="button" class="close"
                            data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <div class="col-12">
                            <div class="container">
                                <div id="timeline-1" class="">
                                    <div class="row">
                                        <div class="col-xs-12 col-sm-10 col-sm-offset-1">
                                            <div class="timeline-container">
                                                <div class="timeline-label">
                                                    <span
                                                        class="label label-primary arrowed-in-right label-lg">
                                                        <b>Ticket Flow</b>
                                                    </span>
                                                </div>

                                                <div class="timeline-items">


                                                    <div id="tracktimeline"></div>



                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Feedbacks-Modal -->
        <div class="modal fade" id="feedback_comments" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Feedbacks</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                                    <table class="table table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="">
                                        <thead class="bg-primary text-white ">
                                            <tr>
                                                <th class="text-center" scope="col">Feedback</th>
                                                <th class="text-center" scope="col">created_by</th>
                                                <th class="text-center" scope="col">created_at</th>
                                            </tr>
                                        </thead>
                                        <tbody class="other_tbody" id="feedbacktbody">
                                        </tbody>
                                    </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Iframe Document-Modal -->
        <div id="myModal" class="modal fade" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">View Attachment <span class="badge badge-soft-info font-size-12"
                                id="requestticket_number"></span> </h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <iframe src='' width='100%' style="height: 550px;" frameborder='0'> </iframe>
                    </div>

                </div>
            </div>
        </div>

        <!-- Datatable-->
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body" style="background-color: #f3f3f3;">
                    <h4 class="card-title mb-4 text-center">Requestor Tickets</h4>
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#requestModal"
                        style="border-radius:8px;background-color:blueviolet">
                        <i class="fa fa-plus" aria-hidden="true"></i>
                        Create
                    </button>
                    <br><br>
                    <table id="requestor_process_table" class="table table-striped table-bordered nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">REQ_ID</th>
                                <th scope="col">Request_for</th>
                                <th scope="col">Bill Qty</th>
                                <th scope="col">Vendor Quote</th>
                                <th scope="col">Requirement</th>
                                <th scope="col">Budget Value</th>
                                <th scope="col">Qty</th>
                                <th scope="col">Ticket Position</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="ticketblocktbody" class="text-center text-dark">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Requestor Modal -->
        <div class="modal fade" id="AssigninvoiceModal_scanner" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true" data-backdrop="static" data-keyboard="false">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h5 class="modal-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                                id="ticket_number">Processing</span> </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <h4 class="card-title float-right"></h4>
                        <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
                        <form class="needs-validation form_ticket_assign" novalidate="" id="form_ticket_assign">
                            <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
                            <input type="hidden" name="ticket_id" id="ticket_id">
                            <table class="table-sm table-bordered table-striped w-100">
                                <tr>
                                    <td class="card-title">Requestor Name</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="tic_rise_name"
                                            placeholder="Requestor Name" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="empiddiv" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Requestor Employee ID</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="id_emp" name="id_emp"
                                            placeholder="id_emp" value="" readonly>
                                    </td>
                                </tr>
                                <tr id="empcomdiv" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Requestor Employee Company</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="com_emp" name="com_emp"
                                            placeholder="com_emp" value="" readonly>
                                    </td>
                                </tr>
                                <tr id="empdepdiv" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Requestor Employee Department</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="dep_emp" name="dep_emp"
                                            placeholder="dep_emp" value="" readonly>
                                    </td>
                                </tr>
                                <tr id="empbilldiv" class="req_emp_detail" style="display:none">
                                    <td class="card-title">Requestor Employee Billing</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="bill_emp" name="bill_emp"
                                            placeholder="bill_emp" value="" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title">Request Type</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="request_name" name="invoice_number"
                                            placeholder="Request Name" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="bill_qty_tr" class="travel_hide" style="display:none">
                                    <td class="card-title">Bill of Quantity</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="bill_qty_req" name="bill_qty_req"
                                            placeholder="Bill Qty" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="vendor_quote_tr" class="travel_hide" style="display:none">
                                    <td class="card-title">Vendor Quote</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="vendor_quote" name="vendor_quote"
                                            placeholder="Vendor Quote" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="requirement_tr" class="travel_hide" style="display:none"> 
                                    <td class="card-title">Requirement</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="requirement_req" name="requirement"
                                            placeholder="Requirement" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="budgetdiv" style="display:none">
                                    <td class="card-title">Budget value</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="budget_value" name="budget_value"
                                            placeholder="Budget value" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr id="qtydiv" style="display:none">
                                    <td class="card-title">Quantity</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="qty" name="qty"
                                            placeholder="qty" value="" required="" readonly>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="card-title">Department</td>
                                    <td class="card-title text-center">
                                        <input type="text" class="form-control" id="department_req" name="department"
                                            placeholder="department" value="" required="" readonly>
                                    </td>
                                </tr>
                                <!-- <tr id="emp_tr">
                                    <td class="card-title">Employees</td>
                                    <td class="card-title text-center">
                                        <div id="emp_division"></div>
                                    </td>
                                </tr> -->
                                <tr>
                                    <table id="travel_tbl"  class="table-sm table-bordered table-striped w-100">
                                        <tr>
                                            <th class="">
                                                <label for=""><b>Cab </b></label>
                                            </th>
                                            <th  class="">
                                                <label for=""><b>Flight </b></label>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td class="">
                                                <div id="cab_division"></div>
                                            </td>
                                            <td  class="">
                                                <div id="flight_division"></div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="">
                                                <label for=""><b>Train </b></label>
                                            </th>
                                            <th  class="">
                                                <label for=""><b>Hotel </b></label>
                                            </th>
                                        </tr>
                                        <tr>
                                            <td class="">
                                                <div id="train_division"></div>
                                            </td>
                                            <td  class="">
                                                <div id="hotel_division"></div>
                                            </td>
                                        </tr>
                                        <tr id="emp_tr">
                                            <td class="card-title">Accompanied  Employees</td>
                                            <td class="card-title text-center">
                                                <div id="emp_division"></div>
                                            </td>
                                        </tr> <tr id="emp_tr">
                                            <td class="card-title">Travel Remark</td>
                                            <td class="card-title text-center">
                                                <div id="travel_remark_req"></div>
                                            </td>
                                        </tr>
                                    </table>
                                </tr>
                            </table>
                    </div>
                    <!-- <div class="modal-footer">
                        <center id="actionbutton">
                            <a class="btn btn-danger form_ticket_assign_submitt " id="supervisor_reject"
                                style="color:#fff;"></i>Reject</a>
                            <a class="btn btn-success form_ticket_assign_submitt " id="supervisor_approve"
                                style="color:#fff;"></i>Approve</a>
                        </center>
                        </form>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="{{ URL::asset('js/custom/requestor_tickets.js') }}"></script>
    <script src="{{ URL::asset('/js/spinnerjs/modal-loading.js') }}"></script>
@endsection
