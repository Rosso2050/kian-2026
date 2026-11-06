@extends('layouts.system.master')
@section('title', 'Refund Reports')

@section('content')

    <section class="content">
        @include('layouts.system.alert')

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="mb-0">Filter Refunds</h3>
                <a href="{{ route('admin.refunds.monthly_profit_loss') }}" class="btn btn-outline-primary btn-sm">{{ __('lang.refund_monthly_pl') }}</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.refunds.index') }}" method="GET" class="form-inline">
                    <div class="form-group mr-2">
                        <label for="product_id" class="mr-2">Product:</label>
                        <select name="product_id" id="product_id" class="form-control">
                            <option value="">All Products</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ getDataOfLang($product->product_name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mr-2">
                        <label for="from_date" class="mr-2">From:</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                    <div class="form-group mr-2">
                        <label for="to_date" class="mr-2">To:</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.refunds.index') }}" class="btn btn-secondary ml-2">Reset</a>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Refunds Grouped by Order <span class="dimm">({{$refunds->total()}})</span></h3>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>User (Buyer)</th>
                            <th>Total Refund Amount</th>
                            <th>Last Refund Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($refunds as $refund)
                            <tr>
                                <td>
                                    @if($refund->order)
                                        <a href="{{ route('site.orders.show', $refund->order_id) }}">
                                            #{{ $refund->order->public_id ?? $refund->order_id }}
                                        </a>
                                    @else
                                        {{ $refund->order_id }} (Deleted)
                                    @endif
                                </td>
                                <td>
                                    @if($refund->order && $refund->order->user)
                                        {{ $refund->order->user->fullname }} ({{ $refund->order->user->ref_id }})
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ number_format($refund->total_amount, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($refund->last_refund_date)->format('Y-m-d H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.refunds.details', $refund->order_id) }}" class="btn btn-sm btn-info">
                                        Details
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No refunds found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($refunds->hasPages())
                <div class="card-footer">
                    {{$refunds->appends(request()->except('page'))->links()}}
                </div>
            @endif
        </div>

    </section>
@endsection
@section('scripts')
<script>
    $('#product_id').select2();
</script>
@endsection
