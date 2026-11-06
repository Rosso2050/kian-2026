@extends('layouts.site.master')
@section('title',__('lang.user Admin'))
@section('styles')
    <link href="{{asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css"
          rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">

@endsection
@section('content')

    <section class="container" id="content">
        <style>
            .white a {
                color: #FFF;
            }

            div.node {
                padding: 10px 0 !important;
            }

            div.node.doxonly {
                background: #5C6098 !important;
            }

            .orgChart a {
                color: #CCC;
            }

            .full-width {
                width: 100%;
            }

            div.orgChart {
                padding: 15px;
                overflow-x: auto;
                border: none;
            }

            .orgChart a {
                color: #FFF;
            }

            .fixed {
                position: fixed;
                width: 100%;
                top: 0;
            }
        </style>




        @include('layouts.system.alert')

        <div class="card">
            <h2 class="card-title text-center">@lang('lang.Current CV')</h2>
            <div class="card-body">

                <div class="table table-responsive">
                    <table class="table" id="main_cv_report">
                        <thead>
                        <tr>
                            <th>@lang('lang.node')</th>
                            <th>@lang('lang.status')</th>
                            <th>@lang('lang.Earn Left')</th>
                            <th>@lang('lang.Earn Right')</th>
                            <th>@lang('lang.Total Left')</th>
                            <th>@lang('lang.Total Right')</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($user_nodes as $user_node): ?>
                        <tr>
                            <td>
                                00<?= $user_node->name ?>
                            </td>
                            <td>
                                <?= $user_node->active > 0 ? "Active" : "Inactive" ?>
                            </td>
                            <td>
                                <?= $user_node->bv->bv_left ?>
                            </td>
                            <td>
                                <?= $user_node->bv->bv_right ?>
                            </td>
                            <td>
                                <?= $user_node->bv->total_bv_left ?>
                            </td>
                            <td>
                                <?= $user_node->bv->total_bv_right ?>
                            </td>

                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>

            </div>
        </div>
        <div class="card">
            <h2 class="card-title text-center">@lang('lang.Account Summary')
                <a class="btn-sm btn-primary text-white" href="{{route('site.user.dashboard.account_summary')}}"><i class="fa fa-bars"></i> @lang('lang.all') </a>
            </h2>
            <div class="card-body">

                <div class="table table-responsive">
                    <table class="table" id="account_summary">
                        <thead>
                        <tr>
                            @foreach($weekly_activities_headers as $key)
                                <th>@lang('lang.'.$key)</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($weekly_activities as $item)

                            <tr>
                                @foreach($weekly_activities_headers as $key)
                                    @if(in_array($key,['start_date','end_date']))
                                        <td>{{date('Y-m-d h:i a',strtotime($item[$key]))}}</td>
                                    @else
                                        <td>{{$item[$key]}}</td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                </div>

            </div>
        </div>
        <div class="card">
            <h2 class="card-title text-center">@lang('lang.Network Summary')
                <a class="btn-sm btn-primary text-white" href="{{route('site.user.dashboard.network_summary')}}"><i class="fa fa-bars"></i> @lang('lang.all') </a>
            </h2>
            <div class="card-body">

                <div class="table table-responsive">
                    <table class="table" id="network_summary">
                        <thead>
                        <tr>
                            @foreach($network_weekly_activities_headers as $key)
                                <th>@lang('lang.'.$key)</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($network_weekly_activities as $item)
                            <tr>
                                @foreach($network_weekly_activities_headers as $key)
                                    @if(in_array($key,['start_date','end_date']))
                                        <td>{{date('Y-m-d h:i a',strtotime($item[$key]))}}</td>
                                    @else
                                        <td>{{$item[$key]}}</td>
                                    @endif
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>

                    </table>

                </div>

            </div>
        </div>

    </section>
@endsection
@section('scripts')
    <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    @include('layouts.system.modals.partials.dt_script')

    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>

    <script>
        $('#main_cv_report').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 10,
            "bSort": false,
        });
        $('#account_summary').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 10,
            "bSort": false,
        });
        $('#network_summary').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 10,
            "bSort": false,
        });


        $('#search_tree').on('change', function () {
            var res = $('#search_tree').val();
            if (res != undefined && res != null && res !={{$user->id}}) {
                window.location.href = '/network?user_id=' + res;
            }
        });


    </script>
@endsection