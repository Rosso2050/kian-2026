@extends('layouts.system.master')
@section('title', 'Sales Report')
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Sales Report</h4>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.sales') }}" class="mb-4">
                <div class="row">
                    <div class="col-md-4">
                        <label>Week</label>
                        <select name="week_id" class="form-control" onchange="this.form.submit()">
                            @foreach($weeks as $week)
                                <option value="{{ $week->id }}" {{ $selected_week_id == $week->id ? 'selected' : '' }}>
                                    {{ $week->name }} ({{ $week->start_date->format('Y-m-d') }} - {{ $week->end_date->format('Y-m-d') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Product Category</label>
                        <select name="category_id" class="form-control" onchange="this.form.submit()">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $selected_category_id == $category->id ? 'selected' : '' }}>
                                    {{ getDataOfLang($category->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 align-self-end">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered text-nowrap">
                    <thead>
                        <tr>
                            <th>User Full Name</th>
                            <th>Ref Id</th>
                            <th>Mobile</th>
                            <th>Products (Qty)</th>
                            <th>Total Amount</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td>{{ $order->user ? $order->user->fullname : 'N/A' }}</td>
                                <td><a role="menuitem"
                                       tabindex="-1"
                                       target="_blank"
                                       href="{{route('users_admin.show',$order->user->ref_id)}}">
                                    {{ $order->user ? $order->user->ref_id : 'N/A' }}</a></td>
                                <td>{{ $order->mobile }}</td>
                                <td>
                                    <ul style="padding-left: 15px; margin-bottom: 0;">
                                        @foreach($order->items as $item)
                                            <li>{{ $item->product ? getDataOfLang($item->product->product_name) : 'N/A' }} ({{ $item->quantity }})</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td>{{ number_format($order->total()['price'], 2) }}</td>
                                <td>{{ $order->timestamp->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No orders found for the selected criteria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
