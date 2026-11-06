@extends('layouts.site.master')
@section('title',__('lang.medical_cards'))
@section('styles')
    <link href="{{url('site')}}/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
          rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">


@endsection
@section('content')
    @include('layouts.site.modals.general')

    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li class="active">@lang('lang.medical_cards')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <header class="content-title"><h1 class="title">@lang('lang.medical_cards')</h1></header>
                    @include('layouts.system.alert')


                    <div class="row">

                        <div class="col-md-12 table-responsive">
                            <table class="table cart-table" id="example">
                                <thead>
                                <tr>
                                    <th class="table-title">@lang('lang.order')</th>
                                    <th class="table-title">@lang('lang.package')</th>

                                    <th class="table-title">@lang('lang.fullname')</th>
                                    <th class="table-title">@lang('lang.photo')</th>
                                    <th class="table-title">@lang('lang.status')</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($data as $item)

                                    <tr>
                                        <?php $product = $item->order->products->first();?>
                                        <td class="item-code">{{$item->order->timestamp}}</td>
                                        <td class="item-code">{{getDataOfLang($product->product_name)}}</td>

                                        <td class="item-code">{{$item->fullname}}</td>
                                        <td class="item-code">
                                            @if(!is_null($item->photo))
                                                <img onclick="enlarge_img('{{url('medical_cards/'.$item->photo)}}')"
                                                     src="{{url('medical_cards/'.$item->photo)}}" width="50">
                                            @endif
                                        </td>
                                        <td class="item-code">@lang('lang.'.MedCardsStatus[$item->status])</td>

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
            time: false,
            date: true
        });
        $('#example').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });

    </script>
@endsection
