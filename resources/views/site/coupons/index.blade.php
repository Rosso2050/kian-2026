@extends('layouts.site.master')
@section('title',__('lang.coupons'))
@section('styles')
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css"
          rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">

@endsection
@section('content')
    @include('layouts.site.modals.pin_verify')


    <section id="content">
        <div class="container">
            @include('layouts.system.alert')
            <div style="text-align: right;direction: rtl;" class="text-info">@lang('lang.coupons rules')</div>
            <ul class="nav nav-tabs" role="tablist">
                @foreach(CouponsStatuses as $i=>$coupon_status)
                <li class="nav-item">
                    <a class="nav-link {{$i==0?'active':''}}" data-toggle="tab" href="#{{$coupon_status}}" role="tab" aria-selected="true">
                        <span class="hidden-xs-down">{{__('lang.'.$coupon_status)}}</span>
                    </a>
                </li>
                @endforeach


            </ul>
            <div class="tab-content tabcontent-border">
                @foreach(CouponsStatuses as $i=>$coupon_status)
                <div class="tab-pane  {{$i==0?'active':''}}" id="{{$coupon_status}}" role="tabpanel">
                    <?php $name = $coupon_status;$items = $data->where('pivot.status', $i);?>
                    @include('site.coupons.partials.tabs')
                </div>
                @endforeach

            </div>

        </div>
    </section>
@endsection
@section('scripts')

    <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    @include('layouts.system.modals.partials.dt_script')
    <script>
        @foreach(CouponsStatuses as $i=>$coupon_status)
        $('#example_{{$coupon_status}}').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
@endforeach

    </script>
@endsection