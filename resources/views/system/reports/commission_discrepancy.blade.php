@extends('layouts.system.master')
@section('title', 'Commission Discrepancy Report (Overpayment)')

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Commission Discrepancy Report (Overpayment)</h4>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-12">
                    <form method="GET" action="{{ route('admin.reports.commission.discrepancy') }}" class="form-inline">
                        <div class="form-group mr-2">
                            <label for="user_query" class="mr-2">User (Ref ID, Name, Mobile):</label>
                            <input type="text" name="user_query" id="user_query" class="form-control" value="{{ request('user_query') }}" placeholder="Search User...">
                        </div>
                        <div class="form-group mr-2">
                            <label for="week_id" class="mr-2">Week:</label>
                            <select name="week_id" id="week_id" class="form-control">
                                <option value="">All Weeks</option>
                                @foreach($weeks as $week)
                                    <option value="{{ $week->id }}" {{ request('week_id') == $week->id ? 'selected' : '' }}>
                                        {{ $week->name }} ({{ $week->start_date->format('Y-m-d') }} - {{ $week->end_date->format('Y-m-d') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <button type="submit" name="export" value="csv" class="btn btn-success ml-2">Export CSV</button>
                    </form>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="alert alert-warning">
                        <strong>Total Estimated Overpayment Found: {{ number_format($totalOverpayment, 2) }}</strong>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="table-responsive">
                        <table class="table table-bordered text-nowrap" id="example">
                            <thead>
                            <tr>
                                <th>User</th>
                                <th>Node ID</th>
                                <th>BV per Pair</th>
                                <th>Estimated Overpayment</th>
                                <th>Last Check Date</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($reportData as $item)
                                <tr>
                                    <td>
                                        {{ $item['user']->fullname }} <br>
                                        <small>{{ $item['user']->ref_id }} | {{ $item['user']->mobile }}</small>
                                    </td>
                                    <td>{{ $item['node_id'] }}</td>
                                    <td>{{ $item['bv_balance'] }}</td>
                                    <td class="text-danger font-weight-bold">{{ number_format($item['estimated_overpayment'], 2) }}</td>
                                    <td>{{ $item['last_check_date'] }}</td>
                                    <td>
                                        <a href="{{ route('admin.reports.commission.discrepancy.details.orders', $item['node_id']) }}" class="btn btn-sm btn-info">Details</a>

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
@endsection

@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
@endsection
