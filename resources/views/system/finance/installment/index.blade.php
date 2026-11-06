@extends('layouts.system.master')
@section('title', __('lang.installments'))



@section('content')
    @include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.installments')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{route('Finance.installment.add')}}" class="btn btn-primary text-white">
                <i class="fa fa-plus-square"></i> @lang('lang.Add_New')</a>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.installments') <b id="test_time"></b></h4>
            @include('layouts.system.alert')
        </div>
        <div class="card-body">
            <div class="row">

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
                                            <table class="table" id="example">
                                                <thead>
                                                <tr>
                                                <tr>
                                                    <th>#</th>
                                                    <th>@lang('lang.ir')</th>
                                                    <th>@lang('lang.name')</th>
                                                    <th class="text-center">@lang('lang.Percentage') %</th>
                                                    <th class="text-center">@lang('lang.total')</th>
                                                    <th class="text-center">@lang('lang.Paid')</th>
                                                    <th class="text-center">@lang('lang.Remaining')</th>
                                                    <th>@lang('lang.datetime')</th>
                                                    <th class="text-center">@lang('lang.actions')</th>
                                                </tr>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($installments as $installment)
                                                    <tr>
                                                        <td>{{$loop->index + 1}}</td>

                                                        <td>{{$installment->user->ref_id}}</td>
                                                        <td>{{$installment->user->fullname}}</td>

                                                        <td class="text-center">{{$installment->getPercentage()}}%</td>
                                                        <td class="text-center">{{$installment->getTotal()}}</td>
                                                        <td class="text-center">{{$installment->getPaid()}}</td>
                                                        <td class="text-center">{{$installment->getRemaining()}}</td>

                                                        <td>{{date('Y-m-d',strtotime($installment->created_at))}}</td>
                                                        <td class="text-center">
                                                            <a class="btn btn-success" href="{{route('Finance.installment.view', ['id'=>$installment->id])}}">@lang('lang.view')</a>

                                                            <a class="btn btn-warning" href="{{route('Finance.installment.edit', ['id'=>$installment->id])}}">@lang('lang.edit')</a>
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
    @include('layouts.system.modals.partials.dt_script')
    <script src="{{asset('system/js/image-picker.min.js')}}" type="text/javascript"></script>

    <script>
        $(document).ready(function () {
            $('#example').dataTable({ sort: true,
                dom: 'Bfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    ['10 rows', '25 rows', '50 rows', 'Show all']
                ],
                "pageLength": 100,
                buttons:
                    [
                        'excel',
                        'pdf',
                        'pageLength',
                    ],
                "bSort": false,});


        });
    </script>

@endsection
