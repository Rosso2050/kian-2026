@extends('layouts.system.master')
@section('title',__('lang.warehouse_inventory_report'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
    @include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-8 align-self-center">
            <h3 class="text-themecolor">@lang('lang.warehouse_inventory_report') [{{ $final_data->count() }}]</h3>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5>@lang('lang.total_quantity')</h5>
                    <h3>{{ number_format($totals['qty'], 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning">
                <div class="card-body">
                    <h5>@lang('lang.total_cost')</h5>
                    <h3>{{ number_format($totals['total_cost'], 2) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5>@lang('lang.total_sell_value')</h5>
                    <h3>{{ number_format($totals['total_price'], 2) }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header"><h4>@lang('lang.filter')</h4></div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.warehouse_inventory') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label>@lang('lang.product')</label>
                        <select name="product_id" class="form-control select2">
                            <option value="">@lang('lang.all')</option>
                            @foreach($products as $p)
                                <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                                    {{ getDataOfLang($p->product_name) }} [{{ $p->product_code }}]
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>@lang('lang.category')</label>
                        <select name="product_cat" class="form-control select2">
                            <option value="">@lang('lang.all')</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" {{ request('product_cat') == $c->id ? 'selected' : '' }}>
                                    {{ getDataOfLang($c->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.status')</label>
                        <select name="hide" class="form-control">
                            <option value="0" {{ (string)request('hide', '0') === '0' ? 'selected' : '' }}>@lang('lang.show')</option>
                            <option value="1" {{ (string)request('hide') === '1' ? 'selected' : '' }}>@lang('lang.hide')</option>
                            <option value="all" {{ request('hide') === 'all' ? 'selected' : '' }}>@lang('lang.all')</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.available_only')</label>
                        <select name="only_available" class="form-control">
                            <option value="1" {{ (string)$only_available === '1' ? 'selected' : '' }}>@lang('lang.yes')</option>
                            <option value="0" {{ (string)$only_available === '0' ? 'selected' : '' }}>@lang('lang.no')</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label>@lang('lang.date_from')</label>
                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-2">
                        <label>@lang('lang.date_to')</label>
                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                    </div>
                    <div class="col-md-10 text-right" style="padding-top: 28px;">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> @lang('lang.filter')</button>
                        <a href="{{ route('admin.reports.warehouse_inventory') }}" class="btn btn-secondary">@lang('lang.reset')</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table" id="warehouseInventoryTable">
                <thead>
                <tr>
                    <th>#</th>
                    <th>@lang('lang.product')</th>
                    <th>@lang('lang.code')</th>
                    <th>@lang('lang.stock_in')</th>
                    <th>@lang('lang.sold')</th>
                    <th>@lang('lang.available')</th>
                    <th>@lang('lang.cost')</th>
                    <th>@lang('lang.price')</th>
                    <th>@lang('lang.total_cost')</th>
                    <th>@lang('lang.total_sell_value')</th>
                </tr>
                </thead>
                <tbody>
                @foreach($final_data as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['product_name'] }}</td>
                        <td>{{ $item['product_code'] }}</td>
                        <td>{{ number_format($item['stock_in'], 2) }}</td>
                        <td>{{ number_format($item['sold_qty'], 2) }}</td>
                        <td>{{ number_format($item['available_stock'], 2) }}</td>
                        <td>{{ number_format($item['product_cost'], 2) }}</td>
                        <td>{{ number_format($item['product_price'], 2) }}</td>
                        <td>{{ number_format($item['total_cost'], 2) }}</td>
                        <td>{{ number_format($item['total_price'], 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr class="font-weight-bold">
                    <td colspan="5">@lang('lang.total')</td>
                    <td>{{ number_format($totals['qty'], 2) }}</td>
                    <td></td>
                    <td></td>
                    <td>{{ number_format($totals['total_cost'], 2) }}</td>
                    <td>{{ number_format($totals['total_price'], 2) }}</td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(function () {
            $('#warehouseInventoryTable').dataTable({
                dom: 'Bfrtip',
                pageLength: 100,
                bSort: true
            });
            $(".select2").select2({allowClear: true, placeholder: 'Select'});
        });
    </script>
@endsection
