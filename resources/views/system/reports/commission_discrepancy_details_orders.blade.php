@extends('layouts.system.master')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>Weekly Overpayment (Orders-Based)</h4>
                        <a href="{{ route('admin.reports.commission.discrepancy') }}" class="btn btn-sm btn-secondary">Back</a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <table class="table table-sm table-bordered">
                                    <tr>
                                        <th>Ref ID</th>
                                        <td>{{ $node->user->ref_id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Name</th>
                                        <td>{{ $node->user->fullname }}</td>
                                    </tr>
                                    <tr>
                                        <th>Node ID</th>
                                        <td>{{ $node->id }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-sm table-bordered">
                                    <tr>
                                        <th>BV per Pair</th>
                                        <td>{{ $bvBalance }}</td>
                                    </tr>
                                    <tr>
                                        <th>Check Value</th>
                                        <td>{{ $checkValue }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                <tr>
                                    <th>Week #</th>
                                    <th>Date Range</th>
                                    <th>Left BV (Orders)</th>
                                    <th>Right BV (Orders)</th>
                                    <th>Actual Checks Amount</th>
                                    <th>Supposed Checks Amount</th>
                                    <th>Overpay Amount</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($rows as $r)
                                    <tr>
                                        <td>{{ $r['week']->id }}</td>
                                        <td>{{ $r['week']->start_date->format('Y-m-d') }} to {{ $r['week']->end_date->format('Y-m-d') }}</td>
                                        <td>{{ number_format($r['left_bv'], 2) }}</td>
                                        <td>{{ number_format($r['right_bv'], 2) }}</td>
                                        <td>{{ number_format($r['actual_amount'], 2) }}</td>
                                        <td>{{ number_format($r['supposed_amount'], 2) }}</td>
                                        <td class="fw-bold {{ $r['overpay_amount'] > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($r['overpay_amount'], 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No data found.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                                <tfoot>
                                <tr class="table-warning">
                                    <td colspan="6" class="text-end"><strong>Total Overpay</strong></td>
                                    <td class="fw-bold">{{ number_format($totalOverpay, 2) }}</td>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
