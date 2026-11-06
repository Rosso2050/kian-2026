@extends('layouts.system.master')
@section('title',__('lang.categories'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.categories')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.categories') | @lang('lang.Add_New')</h4>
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
                            <form role="form" method="post" action="{{route('admin.categories.store')}}"
                                  enctype="multipart/form-data" id="myform">
                                {{csrf_field()}}
                                {!! BuildFields('name',old(__('lang.name')),'text',null,['required'=>'required']) !!}

                                <div class="form-group row">

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 text-center">
                                        <input value="1" name="status" id="status" type="checkbox">
                                        <label for="status"
                                               style="vertical-align: middle"> {{__('lang.hide')}} </label>&nbsp;
                                    </div>
                                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                                        <label> @lang('lang.type') <i class="fa fa-asterisk"
                                                                      style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <select id="type" name="type" class="form-control">
                                            @foreach(CategoryTypes as $i=>$item)
                                                <option value="{{$i}}">{{$item}}</option>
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
                                                    <th>@lang('lang.type')</th>
                                                    <th>@lang('lang.actions')</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($items as  $index=>$item)
                                                    <tr class="odd">
                                                        <td>{{$index+1}}</td>
                                                        <td>{{getDataOfLang($item->name)}}</td>
                                                        <td>{{__('lang.'.CategoryTypes[$item->type])}}</td>

                                                        <td>
                                                            <a class="btn btn-success"
                                                               href="{{route('admin.categories.edit',$item->id)}}">
                                                                <i class="fa fa-edit blue"></i> </a>

                                                            <a onclick="confirm_action(this, 'Are You sure about this Action..','{{route('admin.categories.status',$item->id)}}')">
                                                                <img src="{{url('system/assets/images/'.$item->status.'.png')}}"
                                                                     width="50px" height="50px">
                                                            </a>
                                                        </td>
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
