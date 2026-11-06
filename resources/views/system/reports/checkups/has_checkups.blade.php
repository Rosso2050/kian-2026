@extends('layouts.system.master')
@section('title','Has Checkups Reports')
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <style>
        .tr_bordered > td {
            border-top: 1px solid black !important;
        }

        .tr_totals > td {
            background-color: #80dcff !important;
            padding: 0px 3px;

        }

        .bold {
            font-weight: 800;
        }

        table {
            border-collapse: collapse;
        }
    </style>
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Has Checkups Reports [{{$visits->count()}}]</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form method="get" enctype="multipart/form-data">
                {{csrf_field()}}
                <input type="hidden" name="service_type" value="2">
                <div class="row form-group">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Date From</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_from" id="visit_from" value="{{$visit_from}}"
                               placeholder="yyyy-mm-dd"
                               class="form-control" autocomplete="off">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>To</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_to" id="visit_to" value="{{$visit_to}}" class="form-control"
                               autocomplete="off" placeholder="yyyy-mm-dd">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Clinic</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <select class="form-control" name="clinic_id" id="clinic_id">
                            <option value="0">-- All --</option>
                            @foreach(\App\Clinic::all() as $clinic)
                                <option
                                    {{isset($clinic_id)?$clinic_id==$clinic->id?'selected':'':''}} value="{{$clinic->id}}">{{$clinic->title}}</option>
                            @endforeach
                        </select>
                    </div>

                </div>
                <div class="row form-group">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                        <button type="submit" class="btn btn-success "><i class="fa fa-search"></i> Search</button>
                        @if( isset($clinic_id)||!is_null($visit_from)||!is_null($visit_to))
                            @if( $clinic_id!=0 ||!is_null($visit_from)||!is_null($visit_to))
                                <a class="btn btn-danger text-white"
                                   href="{{\Illuminate\Support\Facades\Request::url()}}"><i
                                        class="fa fa-minus-square"></i> Reset </a>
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
                                            <table class=" table " id="example">
                                                <thead>
                                                <tr>
                                                    <th>Visit Date</th>
                                                    <th>File Code</th>
                                                    <th>Patient ID</th>
                                                    <th>Patient Name</th>
                                                    <th>Clinic</th>
                                                    <th>Doctor</th>
                                                    <th>Invoice No.</th>
                                                    <th>Services Description</th>
                                                </tr>
                                                </thead>
                                                <tbody>

                                                @foreach($visits as  $key=>$item)
                                                    <tr class="odd">
                                                        <td>{{!is_null($item->MasterVisit)?date('Y-m-d',strtotime($item->MasterVisit->created_at)):date('Y-m-d',strtotime($item->created_at))}}</td>
                                                        <td>{{$item->Patient->file_code}}</td>
                                                        <td>{{$item->Patient->member_no}}</td>
                                                        <td>{{$item->Patient->name_1.' '.$item->Patient->name_2.' '.$item->Patient->name_3.' '.$item->Patient->name_4}}</td>
                                                        <td>{{$item->Clinic->title}}</td>
                                                        <td>{{$item->Doctor->name}}</td>
                                                        <td>{{!is_null($item->MasterVisit)?$item->MasterVisit->invoice_code:$item->invoice_code}}</td>
                                                        <td>{{implode('||',$item->Services->pluck('title')->toArray())}}</td>

                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>

                                        </div>
                                        <table class="table" style="width: 25%">
                                            <tr>
                                                <td>Total Patients</td>
                                                <td><strong>{{count($patient_ids)}}</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Total Done</td>
                                                <td><strong>{{count($done)}}</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Total Remaining</td>
                                                <td><strong>{{count($remaining)}}</strong></td>
                                            </tr>

                                        </table>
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
