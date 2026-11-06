@extends('layouts.system.master')
@section('title','Dx Census Report')
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Dx Census [ {{$visits->count()}} ]</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Dx Census  <small>{{!is_null($dx)?'[ '.$dx->Diagnosis.' ]':''}}</small> </h3>
        </div>
        <div class="card-body">
            <form method="get" enctype="multipart/form-data">
                {{csrf_field()}}

                <div class="row form-group">
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>ICD-10 Fast</label>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12 ">
                        <select required class="form-control" name="dx_id" id="dx_fast_select">
                            @if(!is_null($dx))
                                <option selected value="{{$dx->id}}">{{$dx->Diagnosis}}</option>
                            @else
                                <option value="">Search (3 characters at least)</option>
                            @endif

                        </select>
                    </div>


                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>Date From</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_from" id="visit_from" value="{{old('visit_from')??$visit_from}}"
                               placeholder="yyyy-mm-dd"
                               class="form-control" autocomplete="off">
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <label>To</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="visit_to" id="visit_to" value="{{old('visit_to')??$visit_to}}"
                               class="form-control"
                               autocomplete="off" placeholder="yyyy-mm-dd">
                    </div>
                </div>
                <div class="row form-group">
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
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <button type="submit" class="btn btn-success "><i class="fa fa-search"></i> Search</button>
                        @if( !is_null($visit_from)||!is_null($visit_to))
                            @if( !is_null($visit_from)||!is_null($visit_to))
                                <a class="btn btn-danger text-white" href="{{route(\Request::route()->getName())}}"><i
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
                                            <table class="table" id="example">
                                                <thead>
                                                <tr>
                                                    <th>Seq</th>
                                                    <th>File Number</th>
                                                    <th>Patient ID</th>
                                                    <th>Patient Name</th>
                                                    <th>Clinic Name</th>
                                                    <th>Doctor Name</th>
                                                    <th>Visit Date</th>
                                                    <th>Visit ID</th>
                                                    <th>Code</th>
                                                    <th>Description</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @if($visits->count()>0 && !is_null($dx))
                                                    @foreach($visits as  $index=>$visit)
                                                        <tr class="odd">
                                                            <td>{{$index+1}}</td>
                                                            <td>{{$visit->Patient->file_code}}</td>
                                                            <td>{{$visit->Patient->member_no}}</td>
                                                            <td title="{{$visit->Patient->name_1.' '.$visit->Patient->name_2.' '.$visit->Patient->name_3.' '.$visit->Patient->name_4}}">{{$visit->Patient->name_1.' '.$visit->Patient->name_4}}</td>
                                                            <td>{{$visit->Clinic->title}}</td>
                                                            <td>{{$visit->Doctor->name}}</td>
                                                            <td>{{date('Y-m-d h:i',strtotime($visit->created_at))}}</td>
                                                            <td>{{master_visit($visit)->invoice_code}}</td>
                                                            <?php $s_dx=$visit->Dxes->where('dx_id',$dx->id)->first(); ?>
                                                            <td>{{$s_dx->Dx->code??''}}</td>
                                                            <td>{{$s_dx->Dx->Diagnosis??''}}</td>
                                                        </tr>
                                                    @endforeach
                                                @endif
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
            $("#clinic_id").select2({placeholder: 'Select One '});

            $("#dx_fast_select").select2({
                ajax: {
                    url: '/dx/fast?' + $('#dx_fast').val(),
                    type: "get",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            searchTerm: params.term
                        };
                    },
                    processResults: function (response) {
                        return {
                            results: response
                        };
                    },
                    cache: true
                }, search: true,
                minimumInputLength: 3
                @if(!is_null($dx))
                ,
                initSelection: function (element, callback) {
                    callback({id: '{!! $dx->id !!}', text: '{!! $dx->Diagnosis !!}'});
                }
                @endif
            });

        });
    </script>

@endsection
