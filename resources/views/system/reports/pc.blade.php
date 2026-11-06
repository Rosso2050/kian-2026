@extends('layouts.system.master')
@section('title',__('lang.reports').'|'.__('lang.pc'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
    @include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{__('lang.reports').'|'.__('lang.pc')}} </h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>


    <div class="card">
        <div class="card-body">

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table" id="example">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>@lang('lang.category')</th>
                                    <th>@lang('lang.released')</th>
                                    <th>@lang('lang.used')</th>
                                    <th>@lang('lang.expired')</th>
                                    <th>@lang('lang.current')</th>
                                    <th>@lang('lang.stock_sell_value')</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($categories as  $index=>$category)
                                    <tr class="odd">
                                        <td>{{$index+1}}</td>
                                        <td>{{getDataOfLang($category->name)}}</td>
                                        <td>{{$category->released}}</td>
                                        <td>{{$category->used}}</td>
                                        <td>{{$category->expired}}</td>
                                        <td>{{$category->current}}</td>
                                        <td>{{ number_format((float) $category->stock_sell_value, 2) }}</td>

                                    </tr>
                                @endforeach
                                <tr class="odd text-info">
                                    <td>#</td>
                                    <td>@lang('lang.total')</td>
                                    <td>{{$categories->sum('released')}}</td>
                                    <td>{{$categories->sum('used')}}</td>
                                    <td>{{$categories->sum('expired')}}</td>
                                    <td>{{$categories->sum('current')}}</td>
                                    <td>{{ number_format((float) $categories->sum('stock_sell_value'), 2) }}</td>
                                </tr>
                                </tbody>
                            </table>

                        </div>
                        <!-- /.table-responsive -->
                    </div>
                </div>
                <!-- /.col-lg-6 (nested) -->

                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                paging: false,
                "bSort": false,
            });
            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
