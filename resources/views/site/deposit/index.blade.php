@extends('layouts.site.master')
@section('title',__('lang.deposits'))
@section('styles')
    <link href="{{url('site')}}/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css" rel="stylesheet">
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
                    <li class="active">@lang('lang.deposits')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <header class="content-title"><h1 class="title">@lang('lang.deposits') <img src="{{url('site/images/banks.png')}}" style="height: 50px;float: right;"></h1></header>
                    @include('layouts.system.alert')

                    <div class="lg-margin"></div>
                    @if(\Illuminate\Support\Facades\Auth::user()->deposits->where('status',2)->count()==0)
                    @include('site.deposit.create')
                    @endif
                    <div class="xs-margin"></div>
                    <div class="row">
                        <h2>@lang('lang.deposits') | @lang('lang.List')</h2>
                        <div class="col-md-12 table-responsive">
                            <table class="table cart-table" id="example">
                                <thead>
                                <tr>
                                    <th class="table-title">@lang('lang.bank')</th>
                                    <th class="table-title">@lang('lang.amount')</th>
                                    <th class="table-title">@lang('lang.trans_person_mobile')</th>
                                    <th class="table-title">@lang('lang.photo')</th>
                                    <th class="table-title">@lang('lang.trans_datetime')</th>
                                    <th class="table-title">@lang('lang.datetime')</th>
                                    <th class="table-title">@lang('lang.status')</th>

                                </tr>
                                </thead>
                                <tbody>
                                @foreach($data as $item)

                                    <tr>

                                        <td class="item-code">{{$item->Bank->name}}</td>
                                        <td class="item-code">{{$item->cashAmount}}</td>
                                        <td class="item-code">{{$item->trans_person}}</td>
                                        <td class="item-code"><img onclick="enlarge_img('{{url('deposits/'.$item->attach)}}')" src="{{url('deposits/'.$item->attach)}}" width="50"></td>
                                        <td class="item-code">{{$item->trans_datetime}}</td>
                                        <td class="item-code">{{$item->created_at}}</td>
                                        <td class="item-code">{{__('lang.'.DepositTypes[$item->status])}}</td>

                                    </tr>
                                @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="md-margin2x"><img src="{{url('site/images/banks.png')}}" style="height: 50px;float: right;"></div>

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
