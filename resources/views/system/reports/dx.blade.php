@extends('layouts.system.master')
@section('title','Dx Report')
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Dx Report</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">

            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered text-nowrap" id="example">
                                                <thead>
                                                <tr>
                                                    <th>@lang('lang.Week ID')</th>
                                                    <th>@lang('lang.sales')</th>
                                                    <th>@lang('lang.binary')</th>
                                                    <th>@lang('lang.direct_comm')</th>
                                                    <th>@lang('lang.matching')</th>
                                                    <th>@lang('lang.bounce')</th>
                                                    <th>@lang('lang.pc') 35%</th>
                                                    <th>@lang('lang.profit')</th>

                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($data as  $item)
                                                    <tr class="odd">
                                                        @php $dx=null;
                                                            if($item->dx_list==0){
                                                                $dx=\App\DxFast::find($item->dx_id);
                                                            }else{
                                                                $dx=\App\DxFull::find($item->dx_id);
                                                            }
                                                        @endphp
                                                        <td><strong
                                                                class="text-success">{{\App\Clinic::find($item->clinic_id)->title}}</strong>
                                                        </td>
                                                        <td>{{\App\User::find($item->doctor_id)->name}}</td>
                                                        <td>{{$dx->code}}</td>
                                                        <td>{{$dx->Diagnosis}}</td>
                                                        <td><strong class="text-danger">{{$item->count}}</strong></td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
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
