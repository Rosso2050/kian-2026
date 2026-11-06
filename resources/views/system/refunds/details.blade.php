@extends('layouts.system.master')
@section('title', 'Refund Details')

@section('content')

    <section class="content">
        <div class="card mb-4">
            <div class="card-header">
                <h3>Refund Details for Order #{{ $order_id }}</h3>
                <a href="{{ route('admin.refunds.index') }}" class="btn btn-secondary float-right">Back to List</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Refunds List <span class="dimm">({{ $refunds->count() }})</span></h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>EC Balance</th>
                            <th>Product</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Refund Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($refunds as $refund)
                            <tr>
                                <td>{{ $refund->id }}</td>
                                <td>
                                    @if($refund->user)
                                        {{ $refund->user->fullname }} ({{ $refund->user->ref_id }})
                                    @else
                                        User #{{ $refund->user_id }}
                                    @endif
                                </td>
                                <td>
                                    @if($refund->user)
                                        {{ number_format($refund->user->balance('ec'), 2) }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ getDataOfLang($refund->product->product_name) ?? '-' }}</td>
                                <td>{{ number_format($refund->amount, 2) }}</td>
                                <td>
                                    @if($refund->refund_type == 5)
                                        <span class="badge badge-warning">Income (BV/CV)</span>
                                    @elseif($refund->refund_type == 8)
                                        <span class="badge badge-info">Direct Commission</span>
                                    @elseif($refund->refund_type == 10)
                                        <span class="badge badge-danger">Refund Fee</span>
                                    @else
                                        {{ $refund->refund_type }}
                                    @endif
                                </td>
                                <td>{{ $refund->refund_date->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No refunds found for this order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </section>
@endsection
