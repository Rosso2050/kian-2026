@extends('layouts.system.master')
@section('title',__('lang.coupons'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-12 align-self-center">
            <h3 class="text-themecolor"><b class="text-info">{{getDataOfLang($product->product_name)}} [{{$product->product_code}}] </b>   @lang('lang.coupons')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4><b class="text-info">{{getDataOfLang($product->product_name)}} [{{$product->product_code}}] </b>@lang('lang.coupons') | @lang('lang.Add_New')</h4>
        </div>
        <div class="card-body">
            <div class="row">
                &nbsp;
            </div>
            <!-- /.row -->

            <div class="panel panel-default">
                @include('layouts.system.alert')
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                            <form role="form" method="post" action="{{route('admin.coupons.store')}}"
                                  enctype="multipart/form-data" id="myform">
                                @csrf
                                <input type="hidden" name="product_id" value="{{$product->id}}">
                                {!! BuildFields('description',old(__('lang.description')),'textarea',null,['required'=>'required']) !!}

                                <div class="form-group row">

                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 text-center">
                                        <input value="1" checked name="status" id="status" type="checkbox">
                                        <label for="status"
                                               style="vertical-align: middle"> {{__('lang.status')}} </label>&nbsp;
                                    </div>


                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 text-center">
                                        <label for="count"> {{__('lang.count')}} </label>
                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                      <input class="form-control" name="count" id="count" required type="number" min="1" max="30">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="count"> {{__('lang.condition')}} </label>
                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                      <input class="form-control" name="coupon_condition" id="coupon_discount" required type="number" min="1" >
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <label for="count"> {{__('lang.discount')}} </label>
                                    </div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                      <input class="form-control" name="coupon_discount" id="coupon_discount" required type="number" min="1" >
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <button type="submit"
                                                class="btn btn-block btn-primary">@lang('lang.create')</button>
                                    </div>
                                </div>

                            </form>
                        </div>
                        <!-- /.col-lg-6 (nested) -->

                    </div>
                    <!-- /.row (nested) -->
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->

        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.categories')</h4>
        </div>
        <div class="card-body">
            <div class="row">
                &nbsp;
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>@lang('lang.title')</th>
                                                    <th>@lang('lang.count')</th>
                                                    <th>@lang('lang.condition')</th>
                                                    <th>@lang('lang.discount')</th>
                                                    <th>@lang('lang.status')</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($coupons as  $index=>$coupon)
                                                    <tr class="odd">
                                                        <td>{{$index+1}}</td>
                                                        <td>{{getDataOfLang($coupon->description)}}</td>
                                                        <td>{{$coupon->count}}</td>
                                                        <td>{{$coupon->coupon_condition}}</td>
                                                        <td>{{$coupon->coupon_discount}}</td>
                                                        <td>
                                                            <a onclick="confirm_action(this, 'Are You sure about this Action..','{{route('admin.coupons.status.change',[$coupon->id,$coupon->status])}}')">
                                                                <img src="{{url('system/assets/images/'.$coupon->status.'.png')}}"
                                                                     width="50px" height="50px"></a>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>

                                        </div>

                                    </div>
                                </div>
                            </div>
                            <!-- /.row (nested) -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    <script>
        $(document).ready(function () {
            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
