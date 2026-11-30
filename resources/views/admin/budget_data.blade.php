@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom_link.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header text-center" style="background-color: #f3f3f3;">
                <h3>Business Head Budget Amount</h3>
            </div>
            <div class="card-body" style="background-color: #f3f3f3;">
                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;" id="bussiness_approver_table">
                        <thead class="p-2 bg-primary text-white text-center">
                            <tr>
                                <th class="text-center" scope="col">S.No</th>
                                <th class="text-center" scope="col">Budget Amount</th>
                                <th class="text-center" scope="col">Edit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($budget_data as $key => $master_data)
                                <?php $id = $key + 1; ?>
                                <input id="ba_checbox_name" name="ba_checbox_name[]" hidden
                                    value="{{ $master_data['id'] }}">
                                <tr>
                                    <td>{{ $id }}</td>
                                    <td>{{ $master_data['checkbox_value1'] }}</td>
                                    <td><a style="cursor: pointer; padding: 5px;  color: orange;"
                                            class="fa fa-edit view pdf" title="View Attachment" id="bh_amount_edit"
                                            custom-data="{{ $master_data['id'] }}"
                                            custom-data2="{{ $master_data['checkbox_value1'] }}"></a></td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Business Head Budget Amount</h5>
                    <button type="button" class="btn btn-secondary btn-sm btn-close" data-bs-dismiss="modal"
                        aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input class="col-md-6 form-control" type="number" min="1000" name="bh_budget_amount"
                        id="bh_budget_amount">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-close" data-bs-dismiss="modal">Close</button>
                    <button type="button" id="btn-save" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('/libs/jquery-vectormap/jquery-vectormap.min.js') }}"></script>
    <script src="{{ asset('/js/pages/dashboard.init.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/custom/budget_data.js') }}"></script>
@endsection
