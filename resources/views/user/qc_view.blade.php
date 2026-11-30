@extends('layouts.master-layouts')
@section('title')
    Dashboard
@endsection
@section('css')
    <link href="{{ asset('/css/custom/qc_view.css') }}" rel="stylesheet" type="text/css" />
@endsection
@section('content')
    <br>
    <input type="hidden" name="_token" id="csrf_token" value="{!! csrf_token() !!}">
    <input type="hidden" name="auth_id" id="auth_id" value={{ Auth::id() }}>
    <input type="hidden" name="invoicetick_id" id="invoicetick_id" value={{ request()->invoice_id }}>

    <!-- Iframe Document-Modal -->
    <div id="myModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">View Attachment</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <iframe src='' width='100%' style="height: 550px;" frameborder='0'> </iframe>
                </div>
            </div>
        </div>
    </div>


    <?php
    $invticket = DB::table('invoices')
        ->where('id', request()->invoice_id)
        ->first();
    $partialinvoiceid = DB::table('invoices')
        ->where('ticket_id', $invticket->ticket_id)
        ->get()
        ->toArray();
    ?>
    <!-- Invoice Type Tabs-->
    <ul class="nav nav-pills nav-justified" role="tablist" style="">
        @foreach ($partialinvoiceid as $key => $partialinvoicevalue)
            @if ($partialinvoicevalue->qc_id != null && $partialinvoicevalue->qc_verified != 2)      

                @if ($key == 0)
                    @php $keystatus="inactive"@endphp
                @else
                    @php $keystatus="inactive"@endphp
                @endif
                <li class="nav-item waves-effect waves-light" id="litab{{ $key }}">
                    <a class="nav-link tab_{{ $key }} {{ $keystatus }}" data-toggle="tab"
                        href="#scanner_invoiceticketstab" role="tab" style="padding:15px; border: 1px solid #ddd;"
                        onclick="tabclick( '{{ $partialinvoicevalue->id }}','{{ $key }}','{{ $partialinvoicevalue->invoice_id }}')">
                        <span class="d-block d-sm-none"></span>
                        <span class="d-none d-sm-block">
                            {{ $partialinvoicevalue->invoice_id != null ? $partialinvoicevalue->invoice_id : 'INV1' }}-<span
                                class="badge badge-warning font-size-12">{{ $partialinvoicevalue->payment_type == 1 ? 'Partial-Payment' : 'Full-Payment' }}</span>
                        </span>
                    </a>
                </li>
            @endif
        @endforeach
    </ul>


    @if ($data->qc_id != null)
        <!--Invoice Table-->
        <div class="card" style="background-color: #f3f3f3;">
            <div class="card-body">
                <span id="invoicename"></span>
                <div class="table-responsive">
                    <div class="d-flex justify-content-center">
                        <div id="loader">
                            <canvas id="scannergaugeview" width="200" height="200"></canvas>
                            <div style="margin-left:10px;color:black">Scanner-<?php
                            $scan = DB::table('users')->find($data->scanner_id);
                            echo ucfirst($scan->name);
                            ?>
                                <p>Total-Marks:<span id="scannertot"></span>
                                <p>
                            </div>
                        </div>
                        <div id="loader1">
                            <canvas id="bmgaugeview" width="200" height="200"></canvas>
                            <div style="margin-left:10px;color:black">Business Maker- <?php
                            $scan = DB::table('users')->find($data->bm_id);
                            echo ucfirst($scan ? $scan->name : 'NA');
                            ?>
                                <p>Total-Marks:<span id="businessmakertot"></span>
                                <p>
                            </div>
                        </div>

                        <div id="loader2">
                            <canvas id="fmgaugeview" width="200" height="200"></canvas>
                            <div style="margin-left:10px;color:black">Finance Maker-
                                <?php
                                $scan = DB::table('users')->find($data->fm_id);
                                echo ucfirst($scan ? $scan->name : 'NA');
                                ?><br>Finance checker-<?php
                                $scan = DB::table('users')->find($data->fc_id);
                                echo ucfirst($scan ? $scan->name : 'NA');
                                ?>
                                <p>Total-Marks:<span id="financemangertot"></span>
                                <p>
                            </div>

                        </div>
                        <div id="loader3" style="display:none">
                            <canvas id="fcgaugeview" width="200" height="200"></canvas>
                            <div style="margin-left:10px;color:black">Finance checker-<?php
                            $scan = DB::table('users')->find($data->fc_id);
                            echo ucfirst($scan ? $scan->name : 'NA');
                            ?>
                                <p>Total-Marks:<span id="financecheckertot"></span>
                                <p>
                            </div>
                        </div>
                        <div id="loader4">
                            <div id="demoGauge1" width="250" height="250" style="padding:0px;margin-left:10%">
                            </div>
                            <div style="margin-left:100px;color:black">OverAll-Score</div>
                        </div>
                    </div>
                </div>
                <h3 class="card-title mb-4"><b>Overall Data:</b></h3>
                <div class="table-responsive">
                    <table class="table table-bordered dt-responsive nowrap"
                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                        <thead class="bg-primary text-white ">
                            <tr>
                                <th class="text-center" scope="col">Ticket Id</td>
                                <th class="text-center" scope="col">Ticket Name</th>
                                <th class="text-center" scope="col">Invoice No.</th>
                                <th class="text-center" scope="col">Invoice Amount</th>
                                <th class="text-center" scope="col">Invoice Date</th>
                                <th class="text-center" scope="col">Vendor GST</th>
                                <th class="text-center" scope="col">SAP IR</th>
                                <th class="text-center" scope="col">SAP REF</th>
                                <th class="text-center" scope="col">view

                                </th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center" scope="col">{{ $data->ticket_id }}</td>
                                <td class="text-center" scope="col">
                                    {{ $data->payment_type == 1 ? 'Partial Payment' : 'Full Payment' }}
                                </td>
                                <td class="text-center" scope="col">{{ $data->invoice_no }}</td>
                                <td class="text-center" scope="col">{{ $data->invoice_amount }}</td>
                                <td class="text-center" scope="col">{{ $data->invoice_date }}</td>
                                <td class="text-center" scope="col">
                                    {{ $data->scanner_gst_applicable == 1 ? 'YES' : 'NO' }}</td>
                                <td class="text-center" scope="col">{{ $data->sap_ir }}</td>
                                <td class="text-center" scope="col">{{ $data->sap_ref }}</td>

                                <?php
                                //   $path = $data->document_path . $data->document_name;
                                //   $urlpath = str_replace('/index.php', '', url($path));
                                $path = $data->document_path . $data->document_name;
                                ?>
                                <td>
                                    <a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf"
                                        title="View Attachment"
                                        onClick="view_invoice('{{ $path }} ', '{{ $data->document_name }}');"></a>

                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <h3 class="card-title mb-4"><b>Checklist Details:</b></h3>

                <div class="d-flex flex-row">
                    <div class="p-2">
                        <!-- role Tabs for Qc-Marks-->
                        <ul class="nav nav-tabs" id="ueberTab" role="tablist">
                            <li class="nav-item"><a class="nav-link active" id="first-tab" data-target="#panel_b_first"
                                    data-secondary="#panel_a_first" data-toggle="tab" href="#first" role="tab"
                                    aria-controls="first" aria-selected="true">Scanner Checklists</a></li>
                            <li class="nav-item"><a class="nav-link " id="second-tab" data-target="#panel_b_second"
                                    data-secondary="#panel_a_second" data-toggle="tab" href="#second" role="tab"
                                    aria-controls="second" aria-selected="false">BM Checklist</a></li>
                            <li class="nav-item"><a class="nav-link" id="third-tab" data-target="#panel_b_thrid"
                                    data-secondary="#panel_a_third" data-toggle="tab" href="#third" role="tab"
                                    aria-controls="third" aria-selected="false">FM / FC CheckList</a></li>
                            {{-- @if (isset($other_data['0']))
                                <li class="nav-item"><a class="nav-link" id="third-tab1" data-target="#panel_b_thrid1"
                                        data-secondary="#panel_a_third1" data-toggle="tab" href="#third1" role="tab"
                                        aria-controls="third1" aria-selected="false">Othersssss Documents</a></li>
                            @endif --}}
                            <li class="nav-item" id="tabclick3"><a class="nav-link" id="third-tab2"
                                    data-target="#panel_b_thrid2" data-secondary="#panel_a_third2" data-toggle="tab"
                                    href="#third2" role="tab" aria-controls="third2" aria-selected="false">QC
                                    CheckList</a>
                            </li>

                        </ul>
                        <br>
                        <div class="tab-content" id="ueberTabB" style="height: 400px; overflow-y: scroll;">
                            <div class="tab-pane fade show active" id="panel_b_first" role="tabpanel"
                                aria-labelledby="first-tab">
                                <table class="table-sm table-bordered table-striped w-100"
                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Question</th>
                                            <th>Answer</th>
                                            <th>Weightage</th>
                                            <th hidden>Obtained Mark</th>
                                            <th>QC Mark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $smarks = []; ?>
                                        <?php $sobt = [];
                                        $scannertotmarks = [];
                                        ?>

                                        <form id="scanner_qc_mark">
                                            <input type="" name="invoice_id" style="display:none"
                                                value="{{ $scanner_checklists['0']->invoice_id }}">


                                            @foreach ($scanner_checklists as $key => $value)
                                                <?php $mark = $value->weightage;
                                                array_push($scannertotmarks, $mark);

                                                ?>

                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $value->checkbox_label }}</td>
                                                    <td>{{ $value->checkbox_value }}</td>

                                                    <td>{{ $value->weightage }}</td>
                                                    @if ($value->checkbox_value == 'Yes')
                                                        <?php $mark = $value->weightage;
                                                        array_push($sobt, $mark); ?>

                                                        <td hidden>{{ $value->weightage }}</td>
                                                    @else
                                                        <?php $mark = 0; ?>
                                                        <td style="color: red" hidden>0</td>
                                                    @endif
                                                    <?php $qc_scan = DB::table('qc_marks')
                                                        ->where('checklist_id', $value->id)
                                                        ->get();
                                                    ?>

                                                    @if (isset($qc_scan['0']))
                                                        <td><input type="number" step="any"
                                                                name="{{ $value->id }}" class="form-control qc_mark"
                                                                min="0" max="{{ $value->weightage }}"
                                                                value="{{ $qc_scan['0']->mark }}" required>
                                                        </td>
                                                    @else
                                                        <td><input type="number" step="any"
                                                                name="{{ $value->id }}" class="form-control qc_mark"
                                                                min="0" max="{{ $value->weightage }}" required>
                                                        </td>
                                                    @endif


                                                </tr>
                                                <?php array_push($smarks, $mark);
                                                $sqmark = []; ?>
                                                @foreach ($qc_mark as $sqm)
                                                    @if ($value->id == $sqm->checklist_id)
                                                        <?php
                                                        array_push($sqmark, $sqm->mark);
                                                        ?>
                                                    @endif
                                                @endforeach
                                            @endforeach
                                            <span id="scannertotmarks" style="display:none">
                                                <?php echo array_sum($scannertotmarks); ?><span>
                                                    <span id="scannerobtmarks"> <?php echo array_sum($sobt); ?><span>



                                    </tbody>
                                    <tfoot style="border-top: 2px solid black">
                                        <tr>
                                            <td colspan="3" style="text-align: right">Total weightage:
                                            </td>
                                            <td id="scannerobtainedmarks" style="display:none">
                                                <?php echo array_sum($smarks); ?>
                                            </td>
                                            <td><?php echo array_sum($scannertotmarks); ?></td>

                                            <td id="scanner_submit"><button id="scanner_qc_mark_submit" type="submit"
                                                    class="btn btn-sm btn-primary" style="color: #fff">Submit</button>
                                            </td>
                                            </form>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="tab-pane fade " id="panel_b_second" role="tabpanel"
                                aria-labelledby="second-tab">

                                <table class="table-sm table-bordered table-striped w-100"
                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Question</th>
                                            <th>Answer</th>
                                            <th>Weightage</th>
                                            <th hidden>Obtained Mark</th>
                                            <th>QC Mark</th>
                                        </tr>
                                    </thead>
                                    <?php ?>
                                    <tbody>
                                        <?php $bmmarks = []; ?>
                                        <?php $bmobt = []; ?>
                                        <?php $bmtotmarks = []; ?>

                                        <form id="bm_qc_mark">
                                            <?php
                                            $bm_checklists = $bm_checklists->unique('checkbox_label');
                                            ?>

                                            <input type="hidden" name="invoice_id"
                                                value="{{ $bm_checklists['0']->invoice_id }}">
                                            @foreach ($bm_checklists as $key => $value)
                                                <?php $mark = $value->weightage;
                                                array_push($bmtotmarks, $mark); ?>
                                                <tr>
                                                    <th>{{ $key + 1 }}</th>
                                                    <th>{{ $value->checkbox_label }}</th>
                                                    <th>{{ $value->checkbox_value }}</th>

                                                    <th>{{ $value->weightage }}</th>
                                                    @if ($value->checkbox_value == 'Yes')
                                                        <?php $mark = $value->weightage;
                                                        array_push($bmobt, $mark); ?>
                                                        <th hidden>{{ $value->weightage }}</th>
                                                    @else
                                                        <?php $mark = 0; ?>
                                                        <th style="color: red" hidden>0</th>
                                                    @endif
                                                    <?php $qc_scan = DB::table('qc_marks')
                                                        ->where('checklist_id', $value->id)
                                                        ->get();
                                                    ?>
                                                    @if (isset($qc_scan['0']))
                                                        <td><input type="number" step="any"
                                                                name="{{ $value->id }}" class="form-control qc_mark"
                                                                min="0" max="{{ $value->weightage }}"
                                                                value="{{ $qc_scan['0']->mark }}" required>
                                                        </td>
                                                    @else
                                                        <td><input type="number" step="any"
                                                                name="{{ $value->id }}" class="form-control qc_mark"
                                                                min="0" max="{{ $value->weightage }}" required>
                                                        </td>
                                                    @endif

                                                </tr>
                                                <?php array_push($bmmarks, $mark); ?>
                                            @endforeach
                                            <span id="bmtotmarks" style="display:none">
                                                <?php echo array_sum($bmtotmarks); ?><span>
                                                    <span id="bmobtmarks"> <?php echo array_sum($bmobt); ?><span>



                                    </tbody>
                                    <tfoot style="border-top: 2px solid black">
                                        <tr>
                                            <td colspan="3" style="text-align: right">Total weightage:
                                            </td>
                                            <td id="bmobtainedmarks" style="display:none">
                                                <?php echo array_sum($bmmarks); ?>
                                            </td>
                                            <td id=""><?php echo array_sum($bmtotmarks); ?></td>
                                            <td id="bm_submit"><button id="bm_qc_mark_submit" type="submit"
                                                    class="btn btn-sm btn-primary" style="color: #fff">Submit</button>
                                            </td>
                                            </form>
                                        </tr>
                                    </tfoot>
                                </table>

                            </div>

                            <div class="tab-pane fade row" id="panel_b_thrid" role="tabpanel"
                                aria-labelledby="third-tab">

                                <table class="table-sm table-bordered table-striped w-100"
                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>S.No</th>
                                            <th>Question</th>
                                            <th>FM Answer</th>

                                            <th>FC Answer</th>

                                            <th>Weightage</th>
                                            <th hidden>FM Mark</th>
                                            <th hidden>FC Mark</th>
                                            <th>QC Mark</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $fmmarks = []; ?>
                                        <?php $fcmarks2 = []; ?>
                                        <?php $fmobt = []; ?>
                                        <?php $fcobt = [];
                                        $fmfctotmarks = [];
                                        ?>

                                        <form id="fmfc_qc_mark">
                                            @if (!empty($fm_checklists))
                                                <input type="hidden" name="invoice_id"
                                                    value="{{ $fm_checklists['0']->invoice_id }}">
                                            @endif

                                            @foreach ($fm_checklists as $key => $value)
                                                <?php $mark = $value->weightage;
                                                array_push($fmfctotmarks, $mark);

                                                ?>

                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $value->checkbox_label }}</td>
                                                    <th>{{ $value->checkbox_value }}</th>
                                                    <th>{{ isset($fc_checklists[$key]->checkbox_value)?$fc_checklists[$key]->checkbox_value:'' }}</th>
                                                    <td>{{ $value->weightage }}</td>
                                                    @if ($value->checkbox_value == 'Yes')
                                                        <?php $mark = $value->weightage;
                                                        array_push($fmobt, $mark); ?>
                                                        <td hidden>{{ $value->weightage }}</td>
                                                    @else
                                                        <?php $mark = 0; ?>
                                                        <td style="color: red" hidden>0</td>
                                                    @endif
                                                    <?php array_push($fmmarks, $mark); ?>

                                                    @foreach ($fc_checklists as $key2 => $value2)
                                                        @if ($key == $key2)
                                                            @if ($value2->checkbox_value == 'Yes')
                                                                <?php $mark2 = $value2->weightage;
                                                                array_push($fcobt, $mark); ?>
                                                                <th hidden>{{ $value2->weightage }}</th>
                                                            @else
                                                                <?php $mark2 = 0; ?>
                                                                <th style="color: red" hidden>0</th>
                                                            @endif
                                                            <?php array_push($fcmarks2, $mark2); ?>
                                                        @endif
                                                    @endforeach
                                                    <?php $qc_scan = DB::table('qc_marks')
                                                        ->where('checklist_id', $value->id)
                                                        ->get(); ?>
                                                    @if (isset($qc_scan['0']))
                                                        <td><input type="number" step="any"
                                                                name="{{ $value->id }}" class="form-control qc_mark"
                                                                min="0" max="{{ $value->weightage }}"
                                                                value="{{ $qc_scan['0']->mark }}" required>
                                                        </td>
                                                    @else
                                                        <td><input type="number" step="any"
                                                                name="{{ $value->id }}" class="form-control qc_mark"
                                                                min="0" max="{{ $value->weightage }}" required>
                                                        </td>
                                                    @endif
                                            @endforeach
                                            </tr>


                                            <span id="fmfctotmarks"style="display:none">
                                                <?php echo array_sum($fmfctotmarks); ?></span>
                                            <span id="fmobtmarks" style="display:none">
                                                <?php echo array_sum($fmobt); ?></span>
                                            <span id="fcobtmarks"style="display:none">
                                                <?php echo array_sum($fcobt); ?></span>




                                    </tbody>
                                    <tfoot style="border-top: 2px solid black">
                                        <tr>
                                            <td colspan="4" style="text-align: right">Total weightage:
                                            </td>
                                            <td id="fmobtainedmarks"><?php echo array_sum($fmmarks); ?></td>
                                            <td id="fcobtainedmarks" hidden><?php echo array_sum($fcmarks2); ?></td>

                                            <td id="fmfc_submit"><button id="fmfc_qc_mark_submit" type="submit"
                                                    class="btn btn-sm btn-primary" style="color: #fff">Submit</button>
                                            </td>
                                            </form>
                                        </tr>
                                    </tfoot>
                                </table>

                            </div>

                            <div class="tab-pane fade row" id="panel_b_thrid2" role="tabpane2"
                                aria-labelledby="third-tab2">

                                <table class="table table-bordered dt-responsive nowrap"
                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;"
                                    id="overallqcweightage">
                                    <thead class="bg-primary text-white ">
                                        <tr>
                                            <th>S.No</th>
                                            <th>User</th>
                                            <th>Weightage</th>
                                            <th style="text-align:center">QC Mark</th>
                                        </tr>
                                    </thead>
                                    <tbody class="other_tbody">
                                        <?php
                                        $sqmarks = [];
                                        $bmqmarks = [];
                                        $fmfcqmarks = [];
                                        foreach ($qc_mark as $key => $value) {
                                            if ($value->checklist_for == 1) {
                                                array_push($sqmarks, $value->mark);
                                            }
                                            if ($value->checklist_for == 2) {
                                                array_push($bmqmarks, $value->mark);
                                            }
                                            if ($value->checklist_for == 3) {
                                                array_push($fmfcqmarks, $value->mark);
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td>1</td>
                                            <td>Scanner (
                                                <?php
                                                $scan = DB::table('users')->find($data->scanner_id);
                                                echo ucfirst($scan->name);
                                                ?> )</td>

                                            <td>{{ array_sum($scannertotmarks) }}</td>
                                            <td style="text-align: center" colspan="2" id="obtainedmarksscanner">
                                                {{ array_sum($sqmarks) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>2</td>
                                            <td>Business Maker (
                                                <?php
                                                $scan = DB::table('users')->find($data->bm_id);
                                                echo ucfirst($scan ? $scan->name : 'NA');
                                                ?> )</td>
                                            <td>{{ array_sum($bmtotmarks) }}</td>
                                            <td style="text-align: center" colspan="2" id="obtainedmarksbm">
                                                {{ array_sum($bmqmarks) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>3</td>
                                            <td>Finance Maker (
                                                <?php
                                                $scan = DB::table('users')->find($data->fm_id);
                                                echo ucfirst($scan ? $scan->name : 'NA');
                                                ?> )/Finance Checker (
                                                <?php
                                                $scan = DB::table('users')->find($data->fc_id);
                                                echo ucfirst($scan ? $scan->name : 'NA');
                                                ?> )</td>
                                            </td>
                                            <td>{{ array_sum($fmfctotmarks) }}</td>
                                            <td style="text-align: center" colspan="2" id="obtainedmarksfmfc">
                                                {{ array_sum($fmfcqmarks) }}</td>
                                        </tr>

                                    </tbody>

                                    <tfoot style="border-top: 2px solid black">
                                        <tr>
                                            <td colspan="2" style="text-align: right">Total Marks:</td>
                                            <td id="overallqcmarks">
                                                {{ array_sum($scannertotmarks) + array_sum($bmtotmarks) + array_sum($fmfctotmarks) }}
                                            </td>
                                            <td id="overallqcobtainedmarks" style="text-align:center">
                                                :
                                                {{ array_sum($sqmarks) + array_sum($bmqmarks) + array_sum($fmfcqmarks) }}
                                            </td>

                                            </form>
                                        </tr>
                                    </tfoot>

                                </table>



                            </div>
                        </div>
                    </div>
                    <div class="p-2">
                         {{-- <a style="cursor: pointer; padding: 5px;  color: blue;" class="fa fa-eye view pdf"
                                        title="View Attachment"
                                        onClick="view_invoice('{{ $path }} ', '{{ $data->document_name }}');"></a> --}}
                        <iframe src="{{ asset('images/docimg.gif') }}" width='650px'
                            style="height:100%"frameborder='0'> </iframe>
                    </div>

                </div>
            </div>
        </div>

        @if ($invticket->qc_verified == 0 || $invticket->qc_verified == 3)
        <?php
        $totpoamount = $invticket->req_poamount;
        $receivedpoamount = 0;
        if ($invticket->payment_history != null) {
            $tot_inwards = Arr::collapse(json_decode($invticket->payment_history, true));
            foreach ($tot_inwards as $key => $receivedamount) {
                $receivedpoamount += $receivedamount;
            }
            $availabalepoamaount = $receivedpoamount;
            $balancepoamount = $totpoamount - $availabalepoamaount;
        }
        ?>
        <div class="row"
            style="background:#ebebeb; margin-bottom:0!important; padding-bottom:15px;">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <label for="example-text-input" class="col-md-5 col-form-label">Remarks
                </label>
                <textarea class="form-control" type="text" id="ticket_qcremarks"></textarea>
            </div>
            <div class="col-md-4"></div>
        </div>
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <center><input type="button" class="btn btn-success" value="Verified Ticket"
                        onclick="submitcloseticket('1',{{ request()->invoice_id }})" />
                    <input type="button" class="btn btn-warning" value="Observation Ticket"
                        onclick="submitcloseticket('2',{{ request()->invoice_id }})" />
                    <input type="button" class="btn btn-danger" value="Revert Ticket"
                        onclick="revertticket({{ request()->invoice_id }})" />
                </center>
            </div>
            <div class="col-md-4"></div>
        </div>
    @endif
    @if ($invticket->qc_verified == 1 || $invticket->qc_verified == 2)
        <center>
            <div class="col-md-4">
                <img src="{{ asset('images/qcpass.PNG') }}"
                    class="avatar-md img-fluid rounded-circle" alt="qc_passed">
            </div>
        </center>
        @if ($invticket->payment_type == 2)
            <center>
                <input type="button" class="btn btn-success" value="Close Ticket"
                    onclick="overallcloseticket({{ request()->invoice_id }})" />
        @endif
        </center>
    @endif
    @endif




@endsection

@section('script')
    <script src="{{ URL::asset('/libs/mkscripts/js/mk_charts.js') }}"></script>
    <script src="{{ URL::asset('/libs/gauge/simplegauge.js') }}"></script>
    <script src="{{ URL::asset('/external_assets/zingchart.min.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('js/custom/qc_view.js') }}"></script>
@endsection
