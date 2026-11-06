@extends('layouts.system.master')
@section('title', 'Edit Service Type')
@section('styles')
    <link
            href="{{url('')}}/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
            rel="stylesheet">
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Service Type</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">

            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                &nbsp;
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        @include('layouts.system.alert')
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <form role="form" method="post" action="{{route('admin.categories.update')}}"
                                          enctype="multipart/form-data" id="myform">
                                        {{csrf_field()}}
                                        {!! BuildFields('name',null,'text',$item->name,['required'=>'required']) !!}
                                        <input type="hidden" name="id" value="{{$item->id}}">
                                        <div class="form-group row">

                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                                <input {{$item->status==1?'checked':''}} value="1" name="status"
                                                       id="status" type="checkbox">
                                                <label for="status"
                                                       style="vertical-align: middle"> {{__('lang.hide')}} </label>&nbsp;
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                                                <label> @lang('lang.type') <i class="fa fa-asterisk"
                                                                              style="color: red; font-size: 8px"></i></label>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <select id="type" name="type" disabled class="form-control">
                                                    @foreach(ProductTypes as $i=>$ProductType)
                                                        <option {{$item->type==$i?'selected':''}} value="{{$i}}">{{$ProductType}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <button type="submit"
                                                        class="btn btn-block btn-primary">@lang('lang.create')</button>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                                <!-- /.col-lg-6 (nested) -->

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{url('')}}/assets/node_modules/moment/moment.js"></script>
    <script
            src="{{url('')}}/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

    <script>
        $(document).ready(function () {
            $('#times_from').bootstrapMaterialDatePicker({format: 'HH:mm', time: true, date: false});
            $('#times_to').bootstrapMaterialDatePicker({format: 'HH:mm', time: true, date: false});
            $("#govern_id").select2();
        });
    </script>

@endsection
