@extends('layouts.system.master')
<?php $type_record = \App\ServiceType::find($type); ?>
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
                                            <table class=" table datatable table-fixed table-bordered  " id="example">
                                                <thead>
                                                <tr>
                                                    <th>Visit Date</th>
                                                    <th>File No.</th>
                                                    <th>Patient ID</th>
                                                    <th>Patient Name</th>
                                                    <th>Clinic</th>
                                                    <th>Doctor Name</th>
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
                                                    <?php $services = $item->VisitRequests->where('service_type', $type) ?>
                                                    <tr class="tr_bordered">
                                                        <td rowspan="{{$services->count()}}">{{date('Y-m-d',strtotime($item->created_at))}}</td>
                                                        <td rowspan="{{$services->count()}}">{{$item->Patient->file_code}}</td>
                                                        <td rowspan="{{$services->count()}}">{{$item->Patient->member_no}}</td>
                                                        <td rowspan="{{$services->count()}}"
                                                            title="{{$item->Patient->name_1.' '.$item->Patient->name_2.' '.$item->Patient->name_3.' '.$item->Patient->name_4}}">{{$item->Patient->name_1.' '.$item->Patient->name_4}}</td>
                                                        <td rowspan="{{$services->count()}}">{{$item->Clinic->title}}</td>
                                                        <td rowspan="{{$services->count()}}">{{$item->Doctor->name}}</td>
                                                        <td rowspan="{{$services->count()}}">{{$item->code}}</td>
                                                        <?php $ser = $services->first();
                                                        $cost = $ser->qunatity * $ser->cost; ?>
                                                        <td>{{$ser->Service->title}}</td>
                                                        <td>{{$ser->amount}}</td>
                                                        <td>{{$cost}}</td>
                                                        <td>{{$ser->amount-$cost}}</td>
                                                    </tr>

                                                    <?php
                                                    $ser_revenue += $ser->amount;
                                                    $ser_cost += $cost;
                                                    $ser_net += ($ser->amount - $cost);
                                                    $services = $services->slice(1);?>
                                                    @foreach($services as $mini=>$ser)
                                                        <?php $cost = $ser->qunatity * $ser->cost; ?>
                                                        <tr>
                                                            <td>{{$ser->Service->title}}</td>
                                                            <td>{{$ser->amount}}</td>
                                                            <td>{{$cost}}</td>
                                                            <td>{{$ser->amount-$cost}}</td>
                                                        </tr>
                                                        <?php
                                                        $ser_revenue += $ser->amount;
                                                        $ser_cost += $cost;
                                                        $ser_net += ($ser->amount - $cost);
                                                        ?>
                                                    @endforeach
                                                    <?php
                                                    $total_revenue += $ser_revenue;
                                                    $total_cost += $ser_cost;
                                                    $total_net += $ser_net;
                                                    ?>
                                                    <tr class="tr_totals">
                                                        <td colspan="8" style="text-align: left">{{$item->Patient->name_1.' '.$item->Patient->name_2.' '.$item->Patient->name_3.' '.$item->Patient->name_4}}</td>
                                                        <td>{{$ser_revenue}}</td>
                                                        <td>{{$ser_cost}}</td>
                                                        <td>{{$ser_net}}</td>
                                                    </tr>
                                                @endforeach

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


@endsection

@section('scripts')
    <script src="{{url('/')}}/assets/node_modules/select2/dist/js/select2.full.min.js"></script>
    @include('layouts.dt_script')
    <script>

        $(document).ready(function () {
            $("#visit_from").datepicker({
                format: 'yyyy-mm-dd'
            });
            $("#visit_to").datepicker({
                format: 'yyyy-mm-dd'
            });

        });
    </script>

@endsection
