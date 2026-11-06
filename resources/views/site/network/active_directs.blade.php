@extends('layouts.site.master')
@section('title',__('lang.directs'))
@section('styles')
    <link href="{{url('site')}}/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">


@endsection
@section('content')


    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li class="active">@lang('lang.directs')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">

                    <div class="xs-margin"></div>
                    <div class="row">

                        <div class="col-md-12 table-responsive">
                            <table class="table cart-table" id="example">
                                <thead>
                                <tr>
                                    <th class="table-title">@lang('lang.ir')</th>
                                    <th class="table-title">@lang('lang.fullname')</th>
                                    <th class="table-title">@lang('lang.mobile')</th>
                                    <th class="table-title">@lang('lang.join_date')</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($active_directs as $item)

                                    <tr>

                                        <td class="item-code">{{$item->ref_id}}</td>
                                        <td class="item-code">{{$item->fullname}}</td>
                                        <td class="item-code">{{$item->mobile}}</td>
                                        <td class="item-code">{{date('Y-m-d h:i a',strtotime($item->created_at))}}</td>


                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="md-margin2x"></div>

                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script src="{{url('site')}}/node_modules/moment/moment.js"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    {{--<script src="{{url('site')}}/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>--}}
    <script src="{{url('site')}}/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

    @include('layouts.system.modals.partials.dt_script')
    <script>
        $("#trans_datetime").bootstrapMaterialDatePicker({
            format: 'YYYY-MM-DD',
            time:false,
            date:true
        });
        $('#example').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });

    </script>
@endsection
