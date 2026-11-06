@extends('layouts.system.um_layout')

@section('title', 'Affected Uplines - ' . $user->ref_id)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-network-wired"></i>
                        Binary Commission Analysis for {{ $user->ref_id }}
                    </h4>
                </div>

                <div class="card-body">
                    <!-- User Summary -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title text-muted">User Information</h6>
                                    <p class="mb-1"><strong>Name:</strong> {{ $user->fullname }}</p>
                                    <p class="mb-1"><strong>Ref ID:</strong> {{ $user->ref_id }}</p>
                                    <p class="mb-1"><strong>Email:</strong> {{ $user->email }}</p>
                                    <p class="mb-0"><strong>Mobile:</strong> {{ $user->mobile }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h6 class="card-title">Commission Summary</h6>
                                    <p class="mb-1"><strong>Total User Commissions:</strong> ${{ number_format($totalCommission, 2) }}</p>
                                    <p class="mb-1"><strong>Total Affected Amount:</strong> ${{ number_format($totalAffectedAmount, 2) }}</p>
                                    <p class="mb-0"><strong>Commission Transactions:</strong> {{ $commissionTransactions->count() }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Binary Commission Structure -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-info">
                                <div class="card-header bg-info text-white">
                                    <h6 class="mb-0">Binary Commission Structure</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Rank</th>
                                                    <th>Level 1</th>
                                                    <th>Level 2</th>
                                                    <th>Level 3</th>
                                                    <th>Level 4</th>
                                                    <th>Level 5</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr><td>Rank 2</td><td>15%</td><td>-</td><td>-</td><td>-</td><td>-</td></tr>
                                                <tr><td>Rank 3</td><td>15%</td><td>10%</td><td>-</td><td>-</td><td>-</td></tr>
                                                <tr><td>Rank 4</td><td>15%</td><td>10%</td><td>5%</td><td>-</td><td>-</td></tr>
                                                <tr><td>Rank 5</td><td>15%</td><td>10%</td><td>5%</td><td>5%</td><td>-</td></tr>
                                                <tr><td>Rank 6</td><td>15%</td><td>10%</td><td>5%</td><td>5%</td><td>5%</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Affected Uplines -->
                    @if($affectedUplines->count() > 0)
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h5 class="mb-0">
                                    <i class="fas fa-users"></i>
                                    Affected Uplines ({{ $affectedUplines->count() }})
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Upline User</th>
                                                <th>Levels</th>
                                                <th>Commission Type</th>
                                                <th>Calculated Amount</th>
                                                <th>Payment Status</th>
                                                <th>Paid Amount</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($affectedUplines as $upline)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                                {{ substr($upline['user']->fullname, 0, 1) }}
                                                            </div>
                                                            <div>
                                                                <strong>{{ $upline['user']->fullname }}</strong><br>
                                                                <small class="text-muted">{{ $upline['user']->ref_id }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @foreach($upline['levels'] as $level)
                                                            <span class="badge badge-secondary me-1">L{{ $level }}</span>
                                                        @endforeach
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-info">{{ $upline['commission_type'] }}</span>
                                                    </td>
                                                    <td>
                                                        <strong class="text-success">${{ number_format($upline['commission_amount'], 2) }}</strong>
                                                    </td>
                                                    <td>
                                                        @if($upline['payment_status'] == 'Fully Paid')
                                                            <span class="badge badge-success">{{ $upline['payment_status'] }}</span>
                                                        @else
                                                            <span class="badge badge-warning">{{ $upline['payment_status'] }}</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="text-primary">${{ number_format($upline['total_paid'], 2) }}</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-outline-primary"
                                                                data-toggle="collapse"
                                                                data-target="#details-{{ $loop->index }}"
                                                                aria-expanded="false">
                                                            <i class="fas fa-eye"></i> Details
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr class="collapse" id="details-{{ $loop->index }}">
                                                    <td colspan="7">
                                                        <div class="bg-light p-3 rounded">
                                                            <h6>Commission Breakdown:</h6>
                                                            <div class="table-responsive">
                                                                <table class="table table-sm">
                                                                    <thead>
                                                                        <tr>
                                                                            <th>Level</th>
                                                                            <th>Percentage</th>
                                                                            <th>Base Amount</th>
                                                                            <th>Commission</th>
                                                                            <th>Date</th>
                                                                            <th>Status</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @foreach($upline['details'] as $detail)
                                                                            <tr>
                                                                                <td>Level {{ $detail['level'] }}</td>
                                                                                <td>{{ $detail['percentage'] }}%</td>
                                                                                <td>${{ number_format($detail['base_amount'], 2) }}</td>
                                                                                <td>${{ number_format($detail['commission_amount'], 2) }}</td>
                                                                                <td>{{ \Carbon\Carbon::parse($detail['date'])->format('M d, Y H:i') }}</td>
                                                                                <td>
                                                                                    @if($detail['was_paid'])
                                                                                        <span class="badge badge-success">Paid (${{ number_format($detail['paid_amount'], 2) }})</span>
                                                                                    @else
                                                                                        <span class="badge badge-danger">Unpaid</span>
                                                                                    @endif
                                                                                </td>
                                                                            </tr>
                                                                        @endforeach
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            No affected uplines found for this user's commission activities.
                        </div>
                    @endif

                    <!-- User Commission Transactions -->
                    @if($commissionTransactions->count() > 0)
                        <div class="card mt-4">
                            <div class="card-header bg-secondary text-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-list"></i>
                                    User Commission Transactions ({{ $commissionTransactions->count() }})
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped mb-0">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th>Date</th>
                                                <th>Amount</th>
                                                <th>Type</th>
                                                <th>Affecting</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($commissionTransactions as $transaction)
                                                <tr>
                                                    <td>{{ \Carbon\Carbon::parse($transaction->timestamp)->format('M d, Y H:i') }}</td>
                                                    <td>
                                                        <span class="badge badge-success">${{ number_format($transaction->cashAmount, 2) }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge badge-primary">Commission (Type 5)</span>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">{{ $transaction->affecting ?? 'N/A' }}</small>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="card-footer">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-warning">
                        <i class="fas fa-arrow-left"></i> Back to Users
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
    font-weight: bold;
}

.badge {
    font-size: 0.75em;
}

.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.table th {
    border-top: none;
    font-weight: 600;
    font-size: 0.875rem;
}

.collapse.show {
    background-color: #f8f9fa;
}
</style>
@endsection
