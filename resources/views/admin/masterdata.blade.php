@extends('layouts.master-layouts')
@section('title')
    Masters
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="page-title mb-0 font-size-18">Master-Data</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Masters</a></li>
                    <li class="breadcrumb-item active">Master-Data</li>
                </ol>
            </div>
        </div>
        <div class="card border-top border-0 border-4 border-primary">
            <div class="card-body p-5 border border-primary" id="add_master_data_div">
                <div class="card-title d-flex align-items-center">
                    <div><i class="lni lni-cogs me-1 font-22 text-primary"></i>
                    </div>
                    <h5 class="mb-0 text-primary">Master data</h5>
                </div>
                {{dd(Session::all())}}
                <form class="row g-3" id="master_form">
                    <input type="hidden" id="csrf_token" value="{!! csrf_token() !!}">
                    <div class="col-md-6">
                        <label for="inputState" class="form-label">Insert New Master Data For </label>
                        <select id="master_for" name="master_for" class="form-control" required>
                            <option value="0" hidden="">Master for...</option>
                            {{-- <option value="1">Department</option> --}}
                            <option value="3">Scanning Team Quality Check List</option>
                            <option value="4">Business Maker Quality Check List</option>
                            {{-- <option value="5">Business Approver Quality Check List</option> --}}
                            {{-- <option value="6">Finance Sorter Quality Check List</option>
                            <option value="7">Finance processor Quality Check List</option> --}}
                            <option value="8">Finance Maker/Checker Quality Check List</option>
                            <option value="11">PO-BM Quality Check List</option>

                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="inputState" class="form-label" id="add_master_value_label">Master Value</label>
                        <input type="text" id="master_value" name="master_value" class="form-control" required>
                    </div>
                    <div class="col-md-6 mt-3 chkbx" style="display: none;">
                        <label for="inputState" class="form-label">Checkbox value 1</label>
                        <input type="text" id="chk_value1" name="chk_value1" class="form-control">
                    </div>
                    <div class="col-md-6 mt-3 chkbx" style="display: none;">
                        <label for="inputState" class="form-label">Checkbox value 2</label>
                        <input type="text" id="chk_value2" name="chk_value2" class="form-control">
                    </div>
                    <div class="col-12 mt-3">
                        <center><button type="submit" class="btn btn-primary px-5" id="register_submit">Add</button>
                        </center>
                    </div>
                </form>
                <form class="row g-3" id="master_form_edit" style="display: none;">
                    <input type="hidden" name="DT_RowIndex" id="edit_master_id" value="">
                    <div class="col-md-6">
                        <input type="hidden" id="csrf_token" value="{!! csrf_token() !!}">
                        <label for="inputState" class="form-label">Insert New Master Data For </label>
                        <select id="master_for_edit" name="master_for" class="form-control" required>
                            <option value="0" disabled>Master for...</option>
                            {{-- <option value="1">Department</option> --}}
                            <option value="3">Scanning Team Quality Check List</option>
                            <option value="4">Business Maker Quality Check List</option>
                            {{-- <option value="5">Business Approver Quality Check List</option>
                            <option value="6">Finance Sorter Quality Check List</option>
                            <option value="7">Finance processor Quality Check List</option> --}}
                            <option value="8">Finance Maker/Checker Quality Check List</option>
                            <option value="11">PO-BM Quality Check List</option>

                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="inputState" class="form-label" id="add_master_value_label_edit">Master Value</label>
                        <input type="text" id="master_value_edit" name="master_value" class="form-control" required>
                    </div>
                    <div class="col-md-6 mt-3 chkbx_edit" style="display: none;">
                        <label for="inputState" class="form-label">Checkbox value 1</label>
                        <input type="text" id="chk_value1_edit" name="chk_value1_edit" class="form-control">
                    </div>
                    <div class="col-md-6 mt-3 chkbx_edit" style="display: none;">
                        <label for="inputState" class="form-label">Checkbox value 2</label>
                        <input type="text" id="chk_value2_edit" name="chk_value2_edit" class="form-control">
                    </div>
                    <div class="col-12 mt-3">
                        <center><button type="submit" class="btn btn-primary px-5" id="register_submit">Update</button>
                        </center>
                    </div>
                </form>
            </div>
            <div class="border rounded card-body p-4" id="master_table_div"
                style="display: none;margin-left: 20px;margin-right: 30px;">
                <h6 class="mb-0 font-size-18  text-primary" id="table_header">Master-Data List</h6>
                <hr>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                            class="table table-striped  table-bordered border border-primary w-100 text-white text-center"
                            id="master_department_datatable">
                            <thead class="p-2 bg-primary text-white text-center">
                                <tr class="text-center">
                                    <th> S.NO </th>
                                    <th> Business Name </th>
                                    <th> Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                            </tbody>
                        </table>
                        <table class="table table-bordered dt-responsive nowrap"
                            style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                            class="table table-striped  table-bordered border border-primary w-100 text-white text-center"
                            id="master_businessmaker_datatable">
                            <thead class="p-2 bg-primary text-white text-center">
                                <tr class="text-center">
                                    <th> S.NO </th>
                                    <th> Business Name </th>
                                    <th> Checkbox value-1 </th>
                                    <th> Checkbox value-2 </th>
                                    <th> Actions </th>
                                </tr>
                            <tbody class="text-center">
                            </tbody>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
{{-- <script src="{{ asset('/libs/apexcharts/apexcharts.min.js') }}"></script>
<script src="{{ asset('/libs/jquery-vectormap/jquery-vectormap.min.js') }}"></script>
<script src="{{ asset('/js/pages/dashboard.init.js') }}"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/10.5.1/sweetalert2.min.css">
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script> --}}
    <script type="text/javascript" src="{{ URL::asset('js/custom/masterdata.js') }}"></script>
@endsection
