@extends('layouts.site.master')
@section('title', __('lang.holding_balance'))
@section('styles')
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css"
          rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">
    <style>
        .hb-hero {
            border-radius: 16px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.16), rgba(99, 102, 241, 0.10));
            box-shadow: 0 14px 42px rgba(15, 23, 42, 0.10);
            overflow: hidden;
        }
        .hb-hero .hb-accent {
            height: 6px;
            background: linear-gradient(90deg, #f59e0b, #fbbf24, #0ea5e9, #6366f1);
        }
        .hb-hero .hb-title {
            font-weight: 900;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .hb-hero .hb-sub {
            font-weight: 700;
            color: rgba(15, 23, 42, 0.70);
        }
        .hb-stat {
            border-radius: 14px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            background: rgba(255, 255, 255, 0.75);
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
        }
        .hb-stat .label {
            font-weight: 900;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(15, 23, 42, 0.60);
        }
        .hb-stat .value {
            font-weight: 900;
            font-size: 28px;
            line-height: 1.05;
            margin-top: 8px;
            font-variant-numeric: tabular-nums;
            color: #0f172a;
        }
        .hb-table-card {
            border-radius: 16px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 14px 42px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }
        .hb-table-card .card-header {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.92), rgba(30, 41, 59, 0.92));
            color: #fff;
            border-bottom: 0;
            font-weight: 900;
            letter-spacing: -0.01em;
        }
        .hb-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 900;
            font-size: 12px;
            letter-spacing: 0.02em;
        }
        .hb-badge--due {
            background: rgba(245, 158, 11, 0.14);
            color: #92400e;
            border: 1px solid rgba(245, 158, 11, 0.30);
        }
        .hb-badge--amt {
            background: rgba(14, 165, 233, 0.14);
            color: #075985;
            border: 1px solid rgba(14, 165, 233, 0.30);
        }
    </style>
@endsection
@section('content')
    <section id="content" style="width: 100%;margin-top: 70px">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li><a href="{{route('site.bank')}}">@lang('lang.bank')</a></li>
                    <li class="active">@lang('lang.holding_balance')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <header class="content-title">
                        <h1 class="title">@lang('lang.holding_balance')</h1>
                    </header>
                    @include('layouts.system.alert')
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <a class="btn btn-outline-dark" href="{{ route('site.bank') }}">@lang('lang.back')</a>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="hb-hero">
                        <div class="hb-accent"></div>
                        <div class="p-4">
                            <div class="hb-title h3 mb-1">@lang('lang.holding_balance')</div>
                            <div class="hb-sub">@lang('lang.release_date'): {{ $next_release_date ?: '-' }}</div>
                            <div class="row mt-3">
                                <div class="col-lg-4 col-md-4 col-sm-12 mb-2">
                                    <div class="hb-stat p-3">
                                        <div class="label">@lang('lang.holding_balance')</div>
                                        <div class="value">
                                            {{ $total_holding_balance ?? 0 }}
                                            <span style="font-size: 14px; font-weight: 900;">@lang('lang.egp')</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 mb-2">
                                    <div class="hb-stat p-3">
                                        <div class="label">@lang('lang.transactions')</div>
                                        <div class="value">{{ $transactions_count ?? 0 }}</div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4 col-sm-12 mb-2">
                                    <div class="hb-stat p-3">
                                        <div class="label">@lang('lang.release_date')</div>
                                        <div class="value" style="font-size: 22px; margin-top: 10px;">
                                            {{ $next_release_date ?: '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card hb-table-card">
                        <div class="card-header">
                            @lang('lang.holding_balance')
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="holding_balance_dt" class="table table-bordered table-striped">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('lang.amount')</th>
                                        <th>@lang('lang.release_date')</th>
                                        <th>@lang('lang.date')</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach(($transactions ?? collect()) as $item)
                                        <tr>
                                            <td>{{ $item->id }}</td>
                                            <td>
                                                <span class="hb-badge hb-badge--amt">
                                                    {{ (float) ($item->cashAmount ?? 0) }} @lang('lang.egp')
                                                </span>
                                            </td>
                                            <td>
                                                <span class="hb-badge hb-badge--due">
                                                    {{ $item->affecting ?: '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                {{ $item->timestamp ? \Carbon\Carbon::parse($item->timestamp)->format('Y-m-d') : '-' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $('#holding_balance_dt').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
    </script>
@endsection
