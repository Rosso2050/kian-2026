@extends('layouts.system.master')
@section('title','Service Types List')
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Service Type</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>New Service Type</h4>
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
                                    <form role="form" method="post" action="{{url('service_type/store')}}"
                                          enctype="multipart/form-data" id="myform">
                                        {{csrf_field()}}

                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label> Service Type <i class="fa fa-asterisk"
                                                                        style="color: red; font-size: 8px"></i></label>
                                            </div>
                                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 ">
                                                <input type="text" id="title" name="title" class="form-control">
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <button type="submit" class="btn btn-block btn-primary">Create</button>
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
            <h4>Service Type List</h4>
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
                                                    <th>Service Type</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($s_types as  $index=>$s_type)
                                                    <tr class="odd">
                                                        <td>{{$index+1}}</td>
                                                        <td>{{$s_type->title}}</td>

                                                        <td>
                                                            <a class="btn btn-success"
                                                               href="{{url('service_type/edit/'.$s_type->id)}}">
                                                                <i class="fa fa-edit blue"></i> </a>

                                                            <a onclick="confirm_action(this, 'Are You sure about this Action..','{{url('service_type/status/'.$s_type->id)}}')">
                                                                <img src="{{url('assets/images/'.$s_type->status.'.png')}}" width="50px" height="50px">
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                            <nav aria-label="Page navigation example">
                                                {{ $s_types->links() }}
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
