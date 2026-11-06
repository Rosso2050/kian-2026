@extends('layouts.system.master')
@section('title',__('lang.Weekly Report') )
@section('styles')


@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.Weekly Report')</h4>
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

                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap" id="example">
                            <thead>
                            <tr>
                                <th>@lang('lang.Week ID')</th>
                                <th>@lang('lang.sales')</th>
                                <th>@lang('lang.binary')</th>
                                <th>@lang('lang.check_avg')</th>
                                <th>@lang('lang.direct_comm')</th>
                                <th>@lang('lang.matching')</th>
                                <th>@lang('lang.bounce')</th>
                                <th>@lang('lang.pc') 35%</th>
                                <th>@lang('lang.profit')</th>
                                <th>@lang('lang.Week End')</th>

                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as  $item)
                                <tr class="odd">

                                    <td>
                                        <strong class="text-success">{{$item['week']}}</strong>
                                    </td>
                                    <td>{{$item['sales']}}</td>
                                    <td>{{$item['binary']}} ( {{$item['sales']>0?(number_format($item['binary']/$item['sales']*100,1)):0}} % ) </td>
                                    <td>{{ number_format($item['binary_avg'] ?? 0, 2) }}</td>
                                    <td>{{$item['direct']}} ( {{$item['sales']>0?(number_format($item['direct']/$item['sales']*100,1)):0 }} % ) </td>
                                    <td>{{$item['matching']}}</td>
                                    <td>{{$item['bounce']}}</td>
                                    <td>{{$item['pc']}}</td>
                                    <td>{{$item['profit']}}</td>
                                    <td>{{$item['end']}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>



@endsection

@section('scripts')

    <script src="{{url('/')}}/assets/node_modules/select2/dist/js/select2.full.min.js"></script>
    @include('layouts.system.modals.partials.dt_script')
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
