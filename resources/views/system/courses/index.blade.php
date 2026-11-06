@extends('layouts.system.master')
@section('title',__('lang.courses'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.courses')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.courses') | @lang('lang.Add_New')</h4>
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
                            <form role="form" method="post" action="{{route('admin.courses.store')}}"
                                  enctype="multipart/form-data" id="myform">
                                {{csrf_field()}}
                                {!! BuildFields('title',old(__('lang.title')),'text',null,['required'=>'required']) !!}
                                {!! BuildFields('description',old(__('lang.description')),'textarea',null,['required'=>'required']) !!}

                                <div class="form-group row">


                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                                        <label> @lang('lang.image') <i class="fa fa-asterisk"
                                                                      style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input name="image" type="file" class="form-control">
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
                    <!-- /.row (nested) -->
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->

        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.courses')</h4>
        </div>
        <div class="card-body">
            <div class="row">
                &nbsp;
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>@lang('lang.title')</th>
                                    <th>@lang('lang.description')</th>
                                    <th>@lang('lang.image')</th>
                                    <th>@lang('lang.status')</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($courses as  $index=>$item)
                                    <tr class="odd">
                                        <td>{{$index+1}}</td>
                                        <td>{{getDataOfLang($item->title)}}</td>
                                        <td>{{getDataOfLang($item->description)}}</td>
                                        <td><img src="{{url('courses/'.$item->image)}}" style="width: 50px;height: 50px">{{$item->image}}</td>
                                        <td>{{$item->status==1?'On':'Off'}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                        </div>
                        <!-- /.table-responsive -->
                    </div>
                </div>
                <!-- /.col-lg-6 (nested) -->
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
