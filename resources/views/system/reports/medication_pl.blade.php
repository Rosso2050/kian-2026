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

        .tr_totals > td {
            background-color: #80dcff !important;
            padding: 0px 3px;

        }

        .bold {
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
            <h4 class="text-themecolor">PL ({{$type_record->title}}) [{{$v_reqs->count()}}]</h4>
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
                                                    <th>Service Description</th>
                                                    <th>QTY</th>
                                                    <th>Unit Price</th>
                                                    <th>Unit Discount</th>
                                                    <th>Total Revenue</th>
                                                    <th>Unit Cost</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <?php $total_quantity = 0; $total_price = 0; $total_discount_amount = 0;$total_revenue = 0;$total_cost = 0; ?>
                                                @foreach($v_reqs as  $key=>$item)
                                                    <?php $revenue = $item->price * $item->quantity;
                                                    $total_quantity += $item->quantity;
                                                    $total_price += $item->price;
                                                    $total_discount_amount += $item->discount_amount;
                                                    $total_cost += $item->cost;
                                                    $total_revenue += $revenue;
                                                    ?>
                                                    <tr class="odd">
                                                        <td>{{$item->title}}</td>
                                                        <td>{{$item->quantity}}</td>
                                                        <td>{{$item->price}}</td>
                                                        <td>{{$item->discount_amount}}</td>
                                                        <td>{{$revenue}}</td>
                                                        <td>{{!is_null($item->cost)?$item->cost:0}}</td>

                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>

                                        </div>
                                        <table class="table" style="width: 25%">
                                            <tr>
                                                <td>Total QTY</td>
                                                <td><strong>{{$total_quantity}}</strong> SAR</td>
                                            </tr>
                                            <tr>
                                                <td>Total price</td>
                                                <td><strong>{{$total_price}}</strong> SAR</td>
                                            </tr>
                                            <tr>
                                                <td>Total Discount</td>
                                                <td><strong>{{$total_discount_amount}}</strong> SAR</td>
                                            </tr>
                                            <tr>
                                                <td>Total Revenue</td>
                                                <td><strong>{{$total_revenue}} </strong> SAR</td>
                                            </tr>
                                            <tr>
                                                <td>Total Cost</td>
                                                <td><strong>{{$total_cost}} </strong> SAR</td>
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
            $("#visit_from").datepicker({
                format: 'yyyy-mm-dd'
            });
            $("#visit_to").datepicker({
                format: 'yyyy-mm-dd'
            });

        });
    </script>

@endsection
