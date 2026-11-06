@extends('layouts.system.master')
<?php $type_record = \App\ServiceType::find($type[0]); ?>
@section('title','PL ('.$type_record->title.')')
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <style>
        .tr_bordered > td {
            border-top: 1px solid black !important;
        }

        .tr_totals > td  {
            background-color: #80dcff !important;
            padding: 0px 3px;

        }
        .bold{
            font-weight: 800;
        }
        table {
            border-collapse: collapse;
        }
    </style>
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">PL ({{$type_record->title}}) [{{$visits->count()}}]</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form method="get" enctype="multipart/form-data">
                {{csrf_field()}}
                <input type="hidden" name="service_type" value="2">
                <div class="row form-group">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Date From</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_from" id="visit_from" value="{{$visit_from}}"
                               placeholder="yyyy-mm-dd"
                               class="form-control" autocomplete="off">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>To</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_to" id="visit_to" value="{{$visit_to}}" class="form-control"
                               autocomplete="off" placeholder="yyyy-mm-dd">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Clinic</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <select class="form-control" name="clinic_id" id="clinic_id">
                            <option value="0">-- All --</option>
                            @foreach(\App\Clinic::all() as $clinic)
                                <option
                                    {{isset($clinic_id)?$clinic_id==$clinic->id?'selected':'':''}} value="{{$clinic->id}}">{{$clinic->title}}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="row form-group">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                        <button type="submit" class="btn btn-success "><i class="fa fa-search"></i> Search</button>
                        @if( isset($clinic_id)||!is_null($visit_from)||!is_null($visit_to))
                            @if( $clinic_id!=0 ||!is_null($visit_from)||!is_null($visit_to))
                                <a class="btn btn-danger text-white"
                                   href="{{\Illuminate\Support\Facades\Request::url()}}"><i
                                        class="fa fa-minus-square"></i> Reset </a>
                            @endif
                        @endif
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
                                            <table class=" table " id="example">
                                                <thead>
                                                <tr>
                                                    <th>Visit Date</th>
                                                    <th>File No.</th>
                                                    <th>Patient ID</th>
                                                    <th>Patient Name</th>
                                                    <th>Clinic</th>
                                                    <th width="10%">Doctor Name</th>
                                                    <th>Invoice</th>

                                                    <th>Service Description</th>
                                                    <th>Revenue</th>
                                                    <th>Cost</th>
                                                    <th>Net</th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php $total_cost = 0;$total_revenue = 0;$total_net = 0; ?>
                                                @foreach($visits as  $key=>$item)
                                                    <?php $ser_cost = 0;$ser_revenue = 0;$ser_net = 0; ?>
                                                    <?php $services = $item->VisitRequests->whereIn('service_type', $type); ?>
                                                    @foreach($services as $mini=>$ser)
                                                        <?php
                                                        $cost = intval($ser->quantity) * intval($ser->cost);
                                                        $ser_revenue += $ser->amount_net;
                                                        $ser_cost += $cost;
                                                        $ser_net += ($ser->amount_net - $cost);

                                                        ?>
                                                        <tr class="odd">
                                                        <td>{{date('Y-m-d',strtotime($item->created_at))}}</td>
                                                        <td>{{$item->Patient->file_code}}</td>
                                                        <td>{{$item->Patient->member_no}}</td>
                                                        <td
                                                            title="{{$item->Patient->name_1.' '.$item->Patient->name_2.' '.$item->Patient->name_3.' '.$item->Patient->name_4}}">{{$item->Patient->name_1.' '.$item->Patient->name_4}}</td>
                                                        <td>{{$item->Clinic->title}}</td>
                                                        <td style="width: 10% !important;">{{$item->Doctor->name}}</td>
                                                        <td>{{$item->code}}</td>

                                                        <td>{{$ser->Service->title}}</td>
                                                        <td>{{$ser->amount_net}}</td>
                                                        <td>{{$cost}}</td>
                                                        <td>{{$ser->amount_net-$cost}}</td>
                                                    </tr>

                                                    @endforeach
                                                    <tr class="odd" style="background-color:#ffe0e6">
                                                        <td class="text-info bold">{{date('Y-m-d',strtotime($item->created_at))}}</td>
                                                        <td class="text-info bold">{{$item->Patient->file_code}}</td>
                                                        <td class="text-info bold">{{$item->Patient->member_no}}</td>
                                                        <td class="text-info bold"
                                                            title="{{$item->Patient->name_1.' '.$item->Patient->name_2.' '.$item->Patient->name_3.' '.$item->Patient->name_4}}">{{$item->Patient->name_1.' '.$item->Patient->name_4}}</td>
                                                        <td class="text-info bold">{{$item->Clinic->title}}</td>
                                                        <td class="text-info bold">{{$item->Doctor->name}}</td>
                                                        <td class="text-info bold">{{$item->code}}</td>

                                                        <td class="text-info bold">TOTAL PATIENT INVOICE AMOUNT</td>
                                                        <td class="text-info bold">{{$ser_revenue}}</td>
                                                        <td class="text-info bold">{{$ser_cost}}</td>
                                                        <td class="text-info bold">{{$ser_net}}</td>
                                                    </tr>
                                                    <?php
                                                    $total_revenue += $ser_revenue;
                                                    $total_cost += $ser_cost;
                                                    $total_net += $ser_net;
                                                    ?>
                                                @endforeach

                                                </tbody>
                                            </table>

                                        </div>
                                        <table class="table" style="width: 25%">
                                            <tr>
                                                <td>Total Patients</td>
                                                <td><strong>{{count(array_unique($visits->pluck('patient_id')->toArray()))}}</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Total Visits</td>
                                                <td><strong>{{$visits->count()}}</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Total Revenue</td>
                                                <td><strong>{{$total_revenue}} </strong>SAR</td>
                                            </tr>
                                            <tr>
                                                <td>Total Cost</td>
                                                <td><strong>{{$total_cost}} </strong>SAR</td>
                                            </tr>
                                            <tr>
                                                <td>Total Net</td>
                                                <td><strong>{{$total_net}} </strong>SAR</td>
                                            </tr>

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


@endsection

@section('scripts')
    <script src="{{url('/')}}/assets/node_modules/select2/dist/js/select2.full.min.js"></script>
    @include('layouts.dt_script')
    <script>

        $(document).ready(function () {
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
