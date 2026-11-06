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
                                    <form role="form" method="post" action="{{url('service_type/update')}}"
                                          enctype="multipart/form-data">
                                        {{csrf_field()}}
                                        <input type="hidden" name="service_type_id" id="service_type_id"
                                               value="{{$service_type->id}}">
                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>Service Type <i class="fa fa-asterisk"
                                                                       style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input value="{{$service_type->title}}" class="form-control"
                                                       name="title"
                                                       id="title">
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                                                <button type="submit" class="btn btn-primary">Save</button>
                                                <button onclick="window.history.go(-1);" type="reset"
                                                        class="btn btn-warning">Cancel
                                                </button>
                                            </div>

                                        </div>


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
