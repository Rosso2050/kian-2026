@extends('layouts.site.master')
@section('title',__('lang.orders'))
@section('styles')
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css"
          rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">

@endsection
@section('content')
    <section id="content">
        <div class="container">
            <ul class="nav nav-tabs" role="tablist">
                @foreach(OrderStatuses as $key=>$status)
                    <li class="nav-item">
                        <a class="nav-link {{$key==0?'active':''}}" data-toggle="tab" href="#orders_{{$key}}" role="tab"
                           aria-selected="true">
                            <span class="hidden-xs-down">{{__('lang.'.$status)}}</span>
                        </a>
                    </li>
                @endforeach


            </ul>
            <div class="tab-content tabcontent-border">
                @foreach(OrderStatuses as $key=>$status)
                    <div class="tab-pane  {{$key==0?'active':''}}" id="orders_{{$key}}" role="tabpanel">
                        <?php $items = $data->where('status', $key);?>
                        @include('site.orders.partials.tab')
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
        @foreach(OrderStatuses as $key=>$status)
        $('#example_{{trim($status)}}').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
        @endforeach

    </script>
@endsection