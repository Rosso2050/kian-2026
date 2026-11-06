@extends('layouts.system.master')
@section('title', 'Edit Service')
@section('styles')
    <link
        href="{{url('')}}/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet">
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Edit Service</h4>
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
                                    <form role="form" method="post" action="{{url('services/update')}}"
                                          enctype="multipart/form-data" id="myform">
                                        {{csrf_field()}}
                                        <input type="hidden" name="service_id" id="service_id" value="{{$service->id}}">
                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label> Service Type <i class="fa fa-asterisk"
                                                                        style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <select name="type_id" id="type_id" class="form-control" required>
                                                    <option value="">Choose</option>
                                                    @foreach(service_types() as $service_type)
                                                        <option
                                                            {{$service->ServiceType->id==$service_type->id?'selected':''}}  value="{{$service_type->id}}">{{$service_type->title}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Code <i class="fa fa-asterisk"
                                                                    style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="text" value="{{$service->code}}"
                                                       name="code" id="code" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Name <i class="fa fa-asterisk"
                                                                    style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input required type="text" value="{{$service->title}}"
                                                       placeholder="Service Name "
                                                       name="title" id="title" class="form-control">
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Price <i class="fa fa-asterisk"
                                                                     style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="number" min="0" step="0.01" placeholder="Service Price"
                                                       required
                                                       value="{{$service->price}}" name="price"
                                                       id="price" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service VAT <i class="fa fa-asterisk"
                                                                   style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>

                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="number" min="0" placeholder="Service VAT " required
                                                       value="{{$service->vat}}" name="vat" id="vat"
                                                       class="form-control">
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Discount <i class="fa fa-asterisk"
                                                                        style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>

                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="number" min="0" placeholder="Service Discount" required
                                                       value="{{$service->discount}}" name="discount" id="discount"
                                                       class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">

                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    @lang('lang.Global_Code')<i class="fa fa-asterisk"
                                                                                style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input required type="text" value="{{$service->global_code}}"
                                                       placeholder="@lang('lang.Global_Code') "
                                                       name="global_code" id="global_code" class="form-control">
                                            </div>


                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                            <label
                                                    for="pre_approval">Preapproval</label></div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input {{$service->pre_approval==1?'checked':''}} value="1"
                                                       type="checkbox" name="pre_approval" id="pre_approval"
                                                       class="form-control"
                                                       style="width: 20px !important;    margin-top: -5px;">
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Cost <i class="fa fa-asterisk"
                                                                    style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input required  type="number" min="0" value="{{$service->cost}}"
                                                       placeholder="Service Cost "
                                                       name="cost" id="cost" class="form-control">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-block btn-primary">Update</button>
                                    </form>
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
