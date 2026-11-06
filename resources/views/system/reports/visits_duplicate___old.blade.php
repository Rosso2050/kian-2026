@extends('layouts.system.master')
@section('title','Visit Duplicate Report')
@section('styles')
    <link
        href="{{url('')}}/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet">
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
    @include('system.patients.partials.attach')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Visit Duplicate Report</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form method="get" enctype="multipart/form-data" action="" id="form">
                {{csrf_field()}}
                <input name="fix_results" type="hidden" id="fix_results" value="{{$fix_results}}">
                <div class="row form-group">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Date From</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_from" id="visit_from" value="{{$visit_from}}"
                               placeholder="yyyy-mm-dd"
                               class="form-control">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>To</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_to" id="visit_to" value="{{$visit_to}}" class="form-control"
                               placeholder="yyyy-mm-dd">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Clinic</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <select name="clinic_id" id="clinic_id" class="form-control">
                            <option value="">-- All --</option>
                            @foreach(\App\Clinic::all() as $clinic)
                                <option
                                    value="{{$clinic->id}}" {{!is_null($clinic_id)?($clinic_id==$clinic->id)?'selected':'':''}} >{{$clinic->title}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <button type="submit" class="btn btn-success btn-block"><i class="fa fa-search"></i> Search
                        </button>
                    </div>
                </div>

            </form>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table" id="example">
                                                <thead>
                                                <tr>
                                                    {{--                                                    <th>SN</th>--}}
                                                    <th>Visit date</th>
                                                    <th>Patient Name</th>
                                                    <th>File No.</th>
                                                    <th>Invoice No.</th>
                                                    <th>Clinic Name</th>
                                                    <th>Doctor Name</th>
                                                    <th>Status</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($visits as  $index=>$patient)
                                                    <?php
                                                    $first = $patient->first();

                                                    $visit = \App\Visit::where('patient_id', $index)
                                                        ->where('created_at', '<', $first->created_at)
                                                        ->orderBy('created_at', 'desc')
                                                        ->first();

                                                    ?>
                                                    @if(!is_null($visit))
                                                        <tr class="odd"
                                                            style="{{($visit->followup_alert==1)?'background-color:#ffe0e6':'' }}">
                                                            <td>
                                                                <b style="color: #000000">{{date('d-m-Y',strtotime($visit->created_at))}}</b>
                                                                <small
                                                                    style="color: #000000">{{date('h:i a',strtotime($visit->created_at))}}</small>
                                                            </td>
                                                            <td title="{{$visit->Patient->name_1.' '.$visit->Patient->name_2.' '.$visit->Patient->name_3.' '.$visit->Patient->name_4}}">{{$visit->Patient->name_1.' '.$visit->Patient->name_4}}</td>
                                                            <td>{{$visit->Patient->file_code}}</td>
                                                            <td>{{master_visit($visit)->invoice_code}}</td>
                                                            <td>{{$visit->Clinic->title}}</td>
                                                            <td>{{$visit->Doctor->name}}</td>
                                                            <td>First Visit</td>
                                                            <td>
                                                                <a class="btn-sm btn-twitter" title="Visit view"
                                                                   href="{{url('visits/show',$visit->id)}}"
                                                                   target="_blank">
                                                                    <i class="fa fa-eye "></i> </a>
                                                                @can('UCAF Attach')
                                                                    &nbsp;
                                                                    <a class="btn-sm btn-primary" title="Attachments"
                                                                       href="javascript:void(0)"
                                                                       onclick="visit_attach_modal({{$visit->id}})">
                                                                        <i class="fa fa-paperclip "></i> </a>
                                                                @endcan
                                                                &nbsp;
                                                                <a class="btn-sm btn-warning" title="Edit UCAF"
                                                                   href="{{url('visits/edit/'.$visit->id)}}">
                                                                    <i class="fa fa-file-invoice "></i> </a>
                                                                &nbsp;
                                                                <a class="btn-sm btn-dark" title="invoicing"
                                                                   href="{{url('invoices/show',$visit->id)}}"
                                                                   target="_blank">
                                                                    <i class="fa fa-coins "></i> </a>
                                                                &nbsp;
                                                                @can('Edit Patient')
                                                                    <a class="btn-sm btn-dribbble"
                                                                       title="Edit patient registration"
                                                                       href="{{url('patients/edit/'.$visit->Patient->id)}}">
                                                                        <i class="fa fa-pencil-alt "></i> </a>
                                                                @elseif(in_array($user->position_id,POSITIONS_LIMITED_EDIT_IDS))
                                                                    <a class="btn-sm btn-dribbble text-white"
                                                                       title="LIMITED Edit patient registration"
                                                                       href="{{url('patients/edit/limited/'.$visit->Patient->id)}}">
                                                                        <i class="fa fa-pencil-alt "></i>
                                                                    </a>
                                                                @endif
                                                                &nbsp;
                                                                <a class="btn-sm btn-danger" title="Delete"
                                                                   href="javascript:void(0)"
                                                                   onclick="confirm_action(this,'Confirm Delete UCAF and All Data related (Including Modifications Copies if exist)','{{url('visits/destroy/'.$visit->id)}}')">
                                                                    <i class="fa fa-minus-square "></i> </a>
                                                            </td>

                                                        </tr>
                                                    @endif
                                                    @foreach($patient as  $index=>$visit)
                                                        <tr class="odd"
                                                            style="{{($visit->followup_alert==1)?'background-color:#ffe0e6':'' }}">
                                                            {{--                                                        <td>{{$visit->code}}</td>--}}
                                                            <td>
                                                                <b style="color: #000000">{{date('d-m-Y',strtotime($visit->created_at))}}</b>
                                                                <small
                                                                    style="color: #000000">{{date('h:i a',strtotime($visit->created_at))}}</small>
                                                            </td>
                                                            <td title="{{$visit->Patient->name_1.' '.$visit->Patient->name_2.' '.$visit->Patient->name_3.' '.$visit->Patient->name_4}}">{{$visit->Patient->name_1.' '.$visit->Patient->name_4}}</td>
                                                            <td>{{$visit->Patient->file_code}}</td>
                                                            <td>{{$visit->invoice_code}}</td>
                                                            <td>{{$visit->Clinic->title}}</td>
                                                            <td>{{$visit->Doctor->name}}</td>
                                                            <td>Duplicate</td>
                                                            <td>
                                                                <a class="btn-sm btn-twitter" title="Visit view"
                                                                   href="{{url('visits/show',$visit->id)}}"
                                                                   target="_blank">
                                                                    <i class="fa fa-eye "></i> </a>
                                                                @can('UCAF Attach')
                                                                    &nbsp;
                                                                    <a class="btn-sm btn-primary" title="Attachments"
                                                                       href="javascript:void(0)"
                                                                       onclick="visit_attach_modal({{$visit->id}})">
                                                                        <i class="fa fa-paperclip "></i> </a>
                                                                @endcan
                                                                &nbsp;
                                                                <a class="btn-sm btn-warning" title="Edit UCAF"
                                                                   href="{{url('visits/edit/'.$visit->id)}}">
                                                                    <i class="fa fa-file-invoice "></i> </a>
                                                                &nbsp;
                                                                <a class="btn-sm btn-dark" title="invoicing"
                                                                   href="{{url('invoices/show',$visit->id)}}"
                                                                   target="_blank">
                                                                    <i class="fa fa-coins "></i> </a>
                                                                &nbsp;
                                                                @can('Edit Patient')
                                                                    <a class="btn-sm btn-dribbble"
                                                                       title="Edit patient registration"
                                                                       href="{{url('patients/edit/'.$visit->Patient->id)}}">
                                                                        <i class="fa fa-pencil-alt "></i> </a>
                                                                @elseif(in_array($user->position_id,POSITIONS_LIMITED_EDIT_IDS))
                                                                    <a class="btn-sm btn-dribbble text-white"
                                                                       title="LIMITED Edit patient registration"
                                                                       href="{{url('patients/edit/limited/'.$visit->Patient->id)}}">
                                                                        <i class="fa fa-pencil-alt "></i>
                                                                    </a>
                                                                @endif
                                                                &nbsp;
                                                                <a class="btn-sm btn-danger" title="Delete"
                                                                   href="javascript:void(0)"
                                                                   onclick="confirm_action(this,'Confirm Delete UCAF and All Data related (Including Modifications Copies if exist)','{{url('visits/destroy/'.$visit->id)}}')">
                                                                    <i class="fa fa-minus-square "></i> </a>
                                                            </td>

                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                                </tbody>
                                            </table>

                                        </div>
                                        <a onclick="$('#fix_results').val(1);$('#form')[0].submit()" class="btn btn-dark text-white" title="To Ensure Result accuracy">Recalculate Results</a>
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

@section('scripts')
    <style>
        .dataTables_filter {
            display: block !important;
        }

        .dataTables_length {
            display: block !important;
        }
    </style>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.5/js/buttons.print.min.js"></script>
    <script src="{{url('')}}/assets/node_modules/moment/moment.js"></script>
    <script
        src="{{url('')}}/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <script>
        $(document).ready(function () {
            $('#example').DataTable({
                sort: true,
                dom: 'Bfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    ['10 rows', '25 rows', '50 rows', 'Show all']
                ],
                "pageLength": 25,
                buttons:
                    [
                        'excel',
                        'pdf',
                        'pageLength',
                    ],
                "bSort": false,
            });


            setTimeout(function () {
                $('.sidebartoggler')[0].click();
            }, 100);
            $("#visit_from").datepicker({
                format: 'yyyy-mm-dd'
            });
            $("#visit_to").datepicker({
                format: 'yyyy-mm-dd'
            });
        });
    </script>



@endsection
