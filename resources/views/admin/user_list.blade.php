<!-- C:\Users\A1026185761\Downloads\IviewHepl\IviewHepl\public\css\select2.min.css -->
@extends('layouts.master-layouts')

@section('title')
    Dashboard
@endsection

@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />

    <!-- Local Select2 CSS -->
    <link href="{{ asset('/css/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')

    <br>

{{-- Common CSRF Token --}}
<input type="hidden" id="csrf_token" value="{{ csrf_token() }}">

<div style="margin-top: 25px;">
    <div class="row">

        <?php
            $master_datas = App\Models\Master::where('master_for', 1)->get()->toArray();
            $master_departments = DB::table('department')->get()->toArray();
            $master_companys = DB::table('company')->get()->toArray();
            $userdatas = App\Models\User::all();
        ?>

        {{-- ADD NEW USER FORM --}}

{{-- ========================================
     ADD NEW USER MODAL
======================================== --}}

<div class="modal fade" id="add_new_user_modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="close close_new_user" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <form id="employeeForm" name="employeeForm" class="form-horizontal" novalidate>
                    <input type="hidden" name="DT_RowIndex" id="id">

                    <div class="row">

                        <div class="col-md-4 form-group">
                            <label>Employee ID</label>
                            <input type="text" class="form-control" id="employee_id" name="employee_id" placeholder="Employee ID">
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Employee Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="employee_name" name="employee_name" placeholder="Employee Name" required>
                            <small id="employee_name_error" class="text-danger"></small>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Employee Phone <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="employee_phone" name="employee_phone" placeholder="Employee Phone" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <small id="employee_phone_error" class="text-danger"></small>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Employee Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="employee_email" name="employee_email" placeholder="Employee Email" required>
                            <small id="employee_email_error" class="text-danger"></small>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Role <span class="text-danger">*</span></label>
                            <select class="form-control" id="employee_role" name="role[]" multiple="multiple" required data-placeholder="Choose Role">
                                @foreach ($master_datas as $master_data)
                                    <option value="{{ $master_data['id'] }}">{{ $master_data['master_value'] }}</option>
                                @endforeach
                            </select>
                            <small id="employee_role_error" class="text-danger"></small>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Department</label>
                            <select class="form-control" id="employee_department" name="employee_department">
                                <option value="">Choose Department</option>
                                @foreach ($master_departments as $master_department)
                                    <option value="{{ $master_department->id }}">{{ $master_department->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Supervisor</label>
                            <select class="form-control" id="employee_supervisor" name="employee_supervisor">
                                <option value="">Choose Supervisor</option>
                                @foreach ($userdatas as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Division Head</label>
                            <select class="form-control" id="employee_divisonhead" name="employee_divisonhead">
                                <option value="">Choose Division Head</option>
                                @foreach ($userdatas as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Company</label>
                            <select class="form-control" id="employee_company" name="employee_company">
                                <option value="">Choose Company</option>
                                @foreach ($master_companys as $master_company)
                                    <option value="{{ $master_company->id }}">{{ $master_company->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12 form-group">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="1" id="is_supervisor">
                                <label class="form-check-label" for="is_supervisor">Is Supervisor</label>
                            </div>

                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="is_divisionhead">
                                <label class="form-check-label" for="is_divisionhead">Is Division Head</label>
                            </div>
                        </div>

                    </div>

                    <div class="text-center mt-3">
                        <button class="btn btn-success" type="submit" id="add_submit_btn">Submit</button>
                        <button class="btn btn-warning close_new_user" type="button" id="add_cancel_btn">Cancel</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>


{{-- ========================================
     EDIT USER MODAL
======================================== --}}

<div class="modal fade" id="edit_user_modal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Update User Detail</h5>
                <button type="button" class="close close_new_user" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <form id="edit_employeeForm" name="edit_employeeForm" class="form-horizontal" novalidate>
                    <input type="hidden" name="DT_RowIndex" id="edit_id">

                    <div class="row">

                        <div class="col-md-4 form-group">
                            <label>Employee ID</label>
                            <input type="text" class="form-control" id="edit_employee_id" name="edit_employee_id">
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Employee Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_employee_name" name="edit_employee_name" required>
                            <small id="edit_employee_name_error" class="text-danger"></small>
                        </div>

                        <div class="col-md-4 form-group">
                            <label>Employee Phone <span class="text-danger">*</span></label>
                            <input type="text"
       id="edit_employee_phone"
       name="edit_employee_phone"
       oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                            <small id="edit_employee_phone_error" class="text-danger"></small>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Employee Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="edit_employee_email" name="edit_employee_email" required>
                            <small id="edit_employee_email_error" class="text-danger"></small>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Role <span class="text-danger">*</span></label>
                            <select class="form-control" id="edit_employee_role" name="role[]" multiple="multiple" required data-placeholder="Choose Role">
                                @foreach ($master_datas as $master_data)
                                    <option value="{{ $master_data['id'] }}">{{ $master_data['master_value'] }}</option>
                                @endforeach
                            </select>
                            <small id="edit_employee_role_error" class="text-danger"></small>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Department</label>
                            <select class="form-control" id="edit_employee_department" name="edit_employee_department">
                                <option value="">Choose Department</option>
                                @foreach ($master_departments as $master_department)
                                    <option value="{{ $master_department->id }}">{{ $master_department->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Division Head</label>
                            <select class="form-control" id="edit_employee_divisonhead" name="edit_employee_divisonhead">
                                <option value="">Choose Division Head</option>
                                @foreach ($userdatas as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Supervisor</label>
                            <select class="form-control" id="edit_employee_supervisor" name="edit_employee_supervisor">
                                <option value="">Choose Supervisor</option>
                                @foreach ($userdatas as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 form-group">
                            <label>Company</label>
                            <select class="form-control" id="edit_employee_company" name="edit_employee_company">
                                <option value="">Choose Company</option>
                                @foreach ($master_companys as $master_company)
                                    <option value="{{ $master_company->id }}">{{ $master_company->name }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="text-center mt-3">
                        <button class="btn btn-success" type="submit" id="edit_submit_btn">Update</button>
                        <button class="btn btn-warning close_new_user" type="button" id="edit_cancel_btn">Cancel</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</div>


        {{-- ALL USERS TABLE --}}

        <div class="col-lg-12">

            <div class="card">
                <div class="card-body">

                    <h4 class="card-title mb-4">

                        All Users

                        <button type="button" id="add_new_user"
                            class="btn btn-outline-primary waves-effect waves-light mdi mdi-plus-thick"
                            style="float:right;">
                            New User
                        </button>

                        <br><br>

                    </h4>

                    <div class="table-responsive">

                        <table class="table table-bordered nowrap"
                            style="border-collapse:collapse; border-spacing:0; width:100%;"
                            id="employeetable">             

                            <thead class="p-2 bg-primary text-white text-center">
                                <tr class="text-center">
                                    <th scope="col">S.No</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Company</th>
                                    <th scope="col">Phone</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>

                            <tbody class="text-center"></tbody>

                        </table>

                    </div>

                </div>
            </div>

        </div>

    </div>

@endsection


@section('script')

    <!-- Local Select2 JS -->
    <script src="{{ asset('libs/select2/select2.min.js') }}"></script>

    <!-- User List JS -->
    <script src="{{ asset('js/custom/user_list.js') }}"></script>

@endsection
