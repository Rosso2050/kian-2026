@extends('layouts.system.master')
@section('title','Revenue Report')
@section('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Revenue Report</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form method="get" enctype="multipart/form-data">
                {{csrf_field()}}

                <div class="row form-group">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Date From</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_from" id="visit_from" value="{{$visit_from}}" placeholder="yyyy-mm-dd"
                               class="form-control" autocomplete="off">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>To</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_to" id="visit_to" value="{{$visit_to}}" class="form-control" autocomplete="off" placeholder="yyyy-mm-dd">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Clinic</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <select class="form-control" name="clinic_id" id="clinic_id">
                            <option value="0">-- All --</option>
                            @foreach(\App\Clinic::all() as $clinic)
                                <option {{isset($clinic_id)?$clinic_id==$clinic->id?'selected':'':''}} value="{{$clinic->id}}">{{$clinic->title}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Doctor</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <select class="form-control" name="doctor_id" id="doctor_id">
                            <option value="0">-- All --</option>
                            @foreach(\App\User::where('position_id',2)->get() as $doctor)
                                <option {{isset($doctor_id)?$doctor_id==$doctor->id?'selected':'':''}} value="{{$doctor->id}}">{{$doctor->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                        <button type="submit" class="btn btn-success "><i class="fa fa-search"></i> Search</button>
                        @if(isset($doctor_id) || isset($clinic_id)||!is_null($visit_from)||!is_null($visit_to))
                        @if($doctor_id!=0 || $clinic_id!=0 ||!is_null($visit_from)||!is_null($visit_to))
                            <a class="btn btn-danger text-white" href="{{url('reports/revenue')}}"><i class="fa fa-minus-square"></i> Reset </a>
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
                                            <table class="table" id="example">
                                                <thead>
                                                <tr>
                                                    <th>Clinic</th>
                                                    <th>Doctor</th>
                                                    <th>Service Type</th>
                                                    <th>Revenue</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @php $sum=0; @endphp
                                                @foreach($data as  $item)
                                                    @php($sum+=$item->sum)
                                                    <tr class="odd">
                                                            <td><strong class="text-success">{{\App\Clinic::find($item->clinic_id)->title}}</strong></td>
                                                            <td>{{\App\User::find($item->doctor_id)->name}}</td>
                                                            <td>{{\App\ServiceType::find($item->service_type)->title}}</td>
                                                            <td><strong class="text-warning">{{$item->sum}}</strong></td>
                                                        </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                            <h3>Total {{$sum}}</h3>
                                        </div>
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
