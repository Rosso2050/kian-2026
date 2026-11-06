@extends('layouts.system.master')
@section('title','Sample types List')
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{__('lang.Sample types')}}</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>{{__('lang.Sample type list')}}</h4>
        </div>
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
                                    <form role="form" method="post" action="{{url('labs/sampletypes/store')}}"
                                          enctype="multipart/form-data" id="myform">
                                        {{csrf_field()}}

                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>{{__('lang.Sample type')}}<i class="fa fa-asterisk" style="color: red; font-size: 8px"></i></label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="text" id="name" name="name" class="form-control">
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <button type="submit" class="btn btn-block btn-primary">{{__('lang.create')}}</button>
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
                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>{{__('lang.Sample type')}} <b id="test_time"></b></h4>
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
                                                    <th>{{__('lang.Sample type')}}</th>
                                                    <th>{{__('lang.actions')}}</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($sampletypes as  $index=>$sampletype)
                                                    <tr class="odd">
                                                        <td>{{$index+1}}</td>
                                                        <td>{{$sampletype->name}}</td>

                                                        <td>
                                                            @can('Edit Sampletypes')
                                                                <a class="btn btn-success"
                                                                   href="{{url('labs/sampletypes/edit/'.$sampletype->id)}}">
                                                                    <i class="fa fa-edit blue"></i> </a>
                                                            @endcan
                                                            @can('Sampletypes Status')
                                                                <a onclick="confirm_action(this, 'Are You sure about this Action..','{{url('labs/sampletypes/status/'.$sampletype->id)}}')">
                                                                    <img src="{{url('assets/images/'.$sampletype->status.'.png')}}" width="50px" height="50px">
                                                                </a>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                            <nav aria-label="Page navigation example">
                                                {{ $sampletypes->links() }}
                                            </nav>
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