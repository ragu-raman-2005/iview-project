@extends('layouts.master-layouts')
@section('title')
    Holiday Management
@endsection
@section('css')
    <link href="{{ asset('/css/custom_style.css') }}" rel="stylesheet" type="text/css" />
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    .switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 20px;
    }
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 2px;
        bottom: 2px;
        background-color: white;
        transition: .4s;
    }
    input:checked + .slider {
        background-color: #2196F3;
    }
    input:checked + .slider:before {
        transform: translateX(20px);
    }
    .slider.round {
        border-radius: 20px;
    }
    .slider.round:before {
        border-radius: 50%;
    }
    </style>
@endsection
@section('content')
    <br>
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <!-- Nav tabs -->
                    <ul class="nav nav-pills nav-justified" role="tablist">
                        <li class="nav-item waves-effect waves-light">
                            <a class="nav-link active" data-toggle="tab" href="#add-holiday" role="tab"
                                style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-none d-sm-block">Add Holiday</span>
                            </a>
                        </li>
                        <li class="nav-item waves-effect waves-light">
                            <a class="nav-link" data-toggle="tab" href="#view-holidays" role="tab"
                                style="padding:15px; border: 1px solid #ddd;">
                                <span class="d-none d-sm-block">View Holidays</span>
                            </a>
                        </li>
                    </ul>
                    
                    <!-- Tab panes -->
                    <div class="tab-content p-3 text-muted">
                        <div class="tab-pane active" id="add-holiday" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-8">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">Add New Holiday</h4>
                                            <form id="holidayForm" method="POST">
                                                @csrf
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label">Holiday Date</label>
                                                        <input type="date" name="holiday_date" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label">Holiday Name</label>
                                                        <input type="text" name="holiday_name" class="form-control" placeholder="Enter Holiday Name" required>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                        <button type="submit" class="btn btn-primary">Add Holiday</button>
                                                        <button type="reset" class="btn btn-secondary">Reset</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane" id="view-holidays" role="tabpanel">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body" style="background-color: #f3f3f3;">
                                            <h4 class="card-title mb-4">Holiday List</h4>
                                            <div>
                                                <table class="table table-bordered nowrap"
                                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                                    id="holidaysTable">
                                                    <thead class="p-2 bg-primary text-white text-center">
                                                        <tr>
                                                            <th scope="col">S.No</th>
                                                            <th scope="col">Holiday Date</th>
                                                            <th scope="col">Holiday Name</th>
                                                            <th scope="col">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="text-center text-dark">
                                                    </tbody>
                                                </table>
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
@endsection
@section('script')
    <script>
    $(document).ready(function() {
        loadHolidays();
        
        $('#holidayForm').submit(function(e) {
            e.preventDefault();
            
            $.ajax({
                url: "{{ url('add-holiday') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if(response.success) {
                        $('#holidayForm')[0].reset();
                        loadHolidays();
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: 'Holiday added successfully',
                            timer: 2000
                        });
                        $('a[href="#view-holidays"]').tab('show');
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Duplicate Holiday!',
                            text: response.message || 'Holiday for this date already exists'
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Error adding holiday'
                    });
                }
            });
        });
    });

    function loadHolidays() {
        $.ajax({
            url: "{{ url('get-holidays') }}",
            type: 'GET',
            success: function(data) {
                let tbody = '';
                data.forEach(function(holiday, index) {
                    let toggleSwitch = holiday.active === 'active' ? 
                        `<label class="switch">
                            <input type="checkbox" checked onchange="toggleHoliday(this, ${holiday.id}, 'inactive')">
                            <span class="slider round"></span>
                        </label>` :
                        `<label class="switch">
                            <input type="checkbox" onchange="toggleHoliday(this, ${holiday.id}, 'active')">
                            <span class="slider round"></span>
                        </label>`;
                    
                    tbody += `<tr>
                        <td>${index + 1}</td>
                        <td>${holiday.holiday_date}</td>
                        <td>${holiday.holiday_name}</td>
                        <td>${toggleSwitch}</td>
                    </tr>`;
                });
                $('#holidaysTable tbody').html(tbody);
            }
        });
    }

    function toggleHoliday(checkbox, id, status) {
        let action = status === 'active' ? 'activate' : 'deactivate';
        
        Swal.fire({
            title: 'Are you sure?',
            text: `Do you want to ${action} this holiday?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: `Yes, ${action} it!`
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('toggle-holiday') }}",
                    type: 'POST',
                    data: {
                        id: id, 
                        status: status, 
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if(response.success) {
                            loadHolidays();
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: `Holiday ${action}d successfully`,
                                timer: 2000
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: `Error ${action}ing holiday`
                        });
                    }
                });
            } else {
                checkbox.checked = !checkbox.checked;
            }
        });
    }
    </script>
@endsection