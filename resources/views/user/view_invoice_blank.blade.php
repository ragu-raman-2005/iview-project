@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
@endsection
@section('content')
    <br>
    <div class="row">
        <div class="col-lg-2"></div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-soft-warning">
                    <h5 class="card-title">Assign Ticket - <span class="badge badge-soft-info font-size-12"
                            id="ticket_number_fc" data-toggle="tooltip" data-placement="right"
                            title="">{{ $data->ticket_id }}</span>
                        <div class="float-right">
                            <?php $emp_name = DB::table('users')
                                ->where('id', $data->assigned_to)
                                ->first(); ?>
                            <label for="">Current Position-{{ $emp_name->name }}</label>
                        </div>
                    </h5>
                </div>
                <div class="card-body" style="background-color: #f3f3f3;">
                    <table class="table-sm table-bordered table-striped w-100 text-center">
                        @if ($data->invoice_name != null)
                            <tr>
                                <td class="card-title">Invoice Name</td>
                                <td class="card-title">{{ $data->invoice_name }}</td>
                            </tr>
                        @endif
                        @if ($data->invoice_amount != null)
                            <tr>
                                <td class="card-title">Invoice Amount</td>
                                <td class="card-title">{{ $data->invoice_amount }}</td>
                            </tr>
                        @endif
                        @if ($data->invoice_date != null)
                            <tr>
                                <td class="card-title">Invoice Date</td>
                                <td class="card-title">{{ $data->invoice_date }}</td>
                            </tr>
                        @endif
                        @if ($data->sap_po != null)
                            <tr>
                                <td class="card-title">SAP PO</td>
                                <td class="card-title">{{ $data->sap_po }}</td>
                            </tr>
                        @endif
                        @if ($data->sap_grn != null)
                            <tr>
                                <td class="card-title">SAP GRN</td>
                                <td class="card-title">{{ $data->sap_grn }}</td>
                            </tr>
                        @endif
                        @if ($data->gl_code != null)
                            <tr>
                                <td class="card-title">GL Code</td>
                                <td class="card-title">{{ $data->gl_code }}</td>
                            </tr>
                        @endif
                        @if ($data->cost_center != null)
                            <tr>
                                <td class="card-title">Cost Center</td>
                                <td class="card-title">{{ $data->cost_center }}</td>
                            </tr>
                        @endif
                        @if ($data->vendor_code != null)
                            <tr>
                                <td class="card-title">Vendor Code</td>
                                <td class="card-title">{{ $data->vendor_code }}</td>
                            </tr>
                        @endif
                        @if ($data->sap_ir != null)
                            <tr>
                                <td class="card-title">SAP IR</td>
                                <td class="card-title">{{ $data->sap_ir }}</td>
                            </tr>
                        @endif
                        @if ($data->category_id != null)
                            <tr>
                                <td class="card-title">Category</td>
                                <?php
                                $cat = DB::table('categories')->find($data->category_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                        @endif
                        @if ($data->scanner_id != null)
                            <tr>
                                <td class="card-title">Scanner</td>
                                <?php
                                $cat = DB::table('users')->find($data->scanner_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                            @if ($data->status == 0)
                                <tr>
                                    <td class="card-title">Remarks</td>
                                    <td class="card-title">Deleted</td>
                                </tr>
                            @endif
                        @endif

                        @if ($data->bm_id != null)
                            <tr>
                                <td class="card-title">BM</td>
                                <?php
                                $cat = DB::table('users')->find($data->bm_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                        @endif

                        @if ($data->ba_id != null)
                            <tr>
                                <td class="card-title">BA</td>
                                <?php
                                $cat = DB::table('users')->find($data->ba_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                        @endif
                        @if ($data->bh_id != null)
                            <tr>
                                <td class="card-title">BH</td>
                                <?php
                                $cat = DB::table('users')->find($data->bh_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                        @endif
                        @if ($data->fs_id != null)
                            <tr>
                                <td class="card-title">FS</td>
                                <?php
                                $cat = DB::table('users')->find($data->fs_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                        @endif
                        @if ($data->fm_id != null)
                            <tr>
                                <td class="card-title">FM</td>
                                <?php
                                $cat = DB::table('users')->find($data->fm_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                        @endif
                        @if ($data->fc_id != null)
                            <tr>
                                <td class="card-title">FC</td>
                                <?php
                                $cat = DB::table('users')->find($data->fc_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                        @endif

                        @if ($data->qc_id != null)
                            <tr>
                                <td class="card-title">QC</td>
                                <?php
                                $cat = DB::table('users')->find($data->qc_id);
                                ?>
                                <td class="card-title">{{ $cat->name }}</td>
                            </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-2"></div>
    </div>
    </div>
@endsection
