@extends('layouts.system.master')
@section('title', 'Edit Sample type')
@section('styles')
    <link
        href="{{url('')}}/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        rel="stylesheet">
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{__('lang.Edit sample type')}}</h4>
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
                                    <form role="form" method="post" action="{{url('labs/sampletypes/update/'.$Sampletype->id)}}"
                                          enctype="multipart/form-data">
                                        {{csrf_field()}}
                                        <input type="hidden" name="status" value="{{$Sampletype->status}}">
                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label> {{__('lang.Sample type')}}  <i class="fa fa-asterisk"
                                                                  style="color: red; font-size: 8px"></i></label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="text" id="name" name="name" class="form-control" value="{{$Sampletype->name}}">
                                            </div>
                                           
                                            <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 ">
                                                <button type="submit" class="btn btn-primary">{{__('lang.save')}}</button>
                                                <button onclick="window.history.go(-1);" type="reset"
                                                        class="btn btn-warning">{{__('lang.cancel')}}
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

