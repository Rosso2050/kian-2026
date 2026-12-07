@extends('layouts.site.master')
@section('title', __('lang.user Admin'))
@section('styles')
    <link href="{{asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css" rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
    <style>
        .kian-member-dashboard {
            background-color: var(--kian-bg);
            min-height: 75vh;
            padding: 24px 0 60px;
        }

        .member-dash-hero {
            background: linear-gradient(135deg, #0b1f36 0%, #17385c 50%, #1e4b7a 100%);
            border-radius: var(--kian-radius-lg);
            padding: 28px 32px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 10px 28px rgba(11, 31, 54, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }

        .member-dash-card {
            background: var(--kian-surface);
            border: 1px solid var(--kian-border);
            border-radius: var(--kian-radius-lg);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
        }

        .member-dash-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 18px;
            border-bottom: 1px solid var(--kian-border);
        }

        .member-dash-card-title {
            font-size: 18px;
            font-weight: 800;
            color: var(--kian-text-main);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
@endsection

@section('content')
<section class="kian-member-dashboard">
    <div class="container">
        {{-- Breadcrumbs --}}
        <ul class="kian-shop-breadcrumbs mb-3">
            <li><a href="{{ route('home') }}"><i class="fa fa-home mr-1"></i> @lang('lang.home')</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li class="font-weight-bold" style="color: var(--kian-indigo);">@lang('lang.user Admin')</li>
        </ul>

        @include('layouts.system.alert')

        {{-- Hero Header --}}
        <div class="member-dash-hero">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px; position: relative; z-index: 1;">
                <div>
                    <div class="d-flex align-items-center mb-2" style="gap: 8px;">
                        <span class="badge" style="background: rgba(212, 168, 67, 0.2); color: #f5d379; border: 1px solid rgba(212, 168, 67, 0.4); border-radius: 999px; padding: 4px 14px; font-size: 12px; font-weight: 800;">
                            <i class="fa fa-tachometer-alt mr-1"></i> لوحة شريك الأعمال
                        </span>
                        <span class="badge badge-light" style="border-radius: 999px; padding: 4px 12px; font-size: 11px; font-weight: 700;">
                            IR: {{ $user->ref_id }}
                        </span>
                    </div>
                    <h1 class="text-white font-weight-bold mb-1" style="font-size: 26px;">
                        {{ $user->fullname }}
                    </h1>
                    <p class="text-light mb-0" style="font-size: 13.5px; opacity: 0.9;">
                        متابعة نشاط العقد الثنائي، توازنات اليمين واليسار (CV)، وتقارير الأداء الأسبوعية.
                    </p>
                </div>

                <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                    <a href="{{ route('auth.network.tree') }}" class="btn btn-sm btn-outline-light font-weight-bold" style="border-radius: var(--kian-radius-md); padding: 8px 18px;">
                        <i class="fa fa-sitemap mr-1"></i> شبكة الأعضاء (Tree)
                    </a>
                    <a href="{{ route('site.bank') }}" class="btn btn-sm kian-btn-gold font-weight-bold" style="border-radius: var(--kian-radius-md); padding: 8px 18px;">
                        <i class="fa fa-wallet mr-1"></i> المحفظة والشيكات
                    </a>
                </div>
            </div>
        </div>

        {{-- Card 1: Current CV Report --}}
        <div class="member-dash-card">
            <div class="member-dash-card-header">
                <h2 class="member-dash-card-title">
                    <i class="fa fa-gem text-success"></i>
                    <span>@lang('lang.Current CV') (رصيد النقاط الحالية للعقد)</span>
                </h2>
                <span class="badge badge-secondary" style="font-size: 11px;">عدد العقد: {{ count($user_nodes) }}</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="main_cv_report" style="font-size: 13px;">
                    <thead style="background: var(--kian-surface-soft);">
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
                    @foreach($user_nodes as $user_node)
                        <tr>
                            <td class="font-weight-bold" style="color: var(--kian-indigo);">
                                00{{ $user_node->name }}
                            </td>
                            <td>
                                @if($user_node->active > 0)
                                    <span class="badge badge-success font-weight-bold">Active</span>
                                @else
                                    <span class="badge badge-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="font-weight-bold" style="color: #2563eb;">{{ $user_node->bv->bv_left }}</td>
                            <td class="font-weight-bold" style="color: #2563eb;">{{ $user_node->bv->bv_right }}</td>
                            <td class="text-muted">{{ $user_node->bv->total_bv_left }}</td>
                            <td class="text-muted">{{ $user_node->bv->total_bv_right }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Card 2: Account Summary --}}
        <div class="member-dash-card">
            <div class="member-dash-card-header">
                <h2 class="member-dash-card-title">
                    <i class="fa fa-chart-line text-primary"></i>
                    <span>@lang('lang.Account Summary') (ملخص الحساب الأسبوعي)</span>
                </h2>
                <a class="btn btn-sm btn-outline-primary font-weight-bold" href="{{ route('site.user.dashboard.account_summary') }}" style="border-radius: 8px; font-size: 12px;">
                    <i class="fa fa-external-link-alt mr-1"></i> @lang('lang.all')
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="account_summary" style="font-size: 13px;">
                    <thead style="background: var(--kian-surface-soft);">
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
                                @if(in_array($key, ['start_date', 'end_date']))
                                    <td class="text-muted">{{ date('Y-m-d h:i a', strtotime($item[$key])) }}</td>
                                @else
                                    <td class="font-weight-bold">{{ $item[$key] }}</td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Card 3: Network Summary --}}
        <div class="member-dash-card">
            <div class="member-dash-card-header">
                <h2 class="member-dash-card-title">
                    <i class="fa fa-sitemap text-warning"></i>
                    <span>@lang('lang.Network Summary') (ملخص نشاط الفريق والشبكة)</span>
                </h2>
                <a class="btn btn-sm btn-outline-primary font-weight-bold" href="{{ route('site.user.dashboard.network_summary') }}" style="border-radius: 8px; font-size: 12px;">
                    <i class="fa fa-external-link-alt mr-1"></i> @lang('lang.all')
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="network_summary" style="font-size: 13px;">
                    <thead style="background: var(--kian-surface-soft);">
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
                                @if(in_array($key, ['start_date', 'end_date']))
                                    <td class="text-muted">{{ date('Y-m-d h:i a', strtotime($item[$key])) }}</td>
                                @else
                                    <td class="font-weight-bold">{{ $item[$key] }}</td>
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
        $(document).ready(function() {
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
                if (res != undefined && res != null && res != {{ $user->id }}) {
                    window.location.href = '/network?user_id=' + res;
                }
            });
        });
    </script>
@endsection
