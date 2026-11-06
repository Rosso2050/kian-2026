@extends('layouts.system.master')
@section('title',__('lang.reports').' | '.__('lang.inventory'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <style>
        .dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter {
        display: block !important;
        }
    </style>
@endsection
@section('content')
    @include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{__('lang.reports').' | '.__('lang.inventory')}} [{{count($final_data)}} ]
            @if($hide === 'all')
                <strong class="text-info">All</strong>
            @elseif($hide == 0)
                <strong class="text-danger"><i class="fa fa-eye"></i> @lang('lang.show')</strong>
            @else
                <strong class="text-danger"><i class="fa fa-eye-slash"></i> @lang('lang.hide')</strong>
            @endif
            </h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h4>Filter Inventory</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('reports.inventory') }}" method="GET">
                <div class="row">
                    {{-- Product --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Product</label>
                            <select name="product_id" class="form-control select2" style="width: 100%;">
                                <option value="">All Products</option>
                                @foreach($products as $p)
                                    <option value="{{ $p->id }}" {{ request('product_id') == $p->id ? 'selected' : '' }}>
                                        {{ getDataOfLang($p->product_name) }} [{{ $p->product_code }}]
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Category --}}
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Category</label>
                            <select name="product_cat" class="form-control select2" style="width: 100%;">
                                <option value="">All Categories</option>
                                @foreach($categories as $c)
                                    <option value="{{ $c->id }}" {{ request('product_cat') == $c->id ? 'selected' : '' }}>
                                        {{ getDataOfLang($c->name) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="hide" class="form-control">
                                <option value="0" {{ request('hide') == '0' ? 'selected' : '' }}>Show</option>
                                <option value="1" {{ request('hide') == '1' ? 'selected' : '' }}>Hide</option>
                                <option value="all" {{ request('hide') == 'all' ? 'selected' : '' }}>All</option>
                            </select>
                        </div>
                    </div>

                    {{-- Date Range --}}
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>From Date</label>
                            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>To Date</label>
                            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-right">
                        <button type="submit" class="btn btn-primary"><i class="fa fa-filter"></i> Filter</button>
                        <a href="{{ route('reports.inventory') }}" class="btn btn-secondary"><i class="fa fa-refresh"></i> Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <div class="card">
        <div class="card-body">

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table" id="example">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>@lang('lang.product')</th>
                                    <th>@lang('lang.quantity')</th>
                                    <th>@lang('lang.cost')</th>
                                    <th>@lang('lang.price')</th>
                                    <th>@lang('lang.total_cost')</th>
                                    <th>@lang('lang.total_price')</th>
                                    <th>@lang('lang.Percentage')</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($final_data as  $index=>$item)
                                    <tr class="odd">
                                        <td>{{$index+1}}</td>
                                        <td>{{$item['product_name']}}</td>
                                        <td>{{$item['available_stock']}}</td>
                                        <td>{{$item['product_cost']}}</td>
                                        <td>{{$item['product_price']}}</td>
                                        <td>{{$item['total_cost'] ?? ($item['product_cost']*$item['available_stock'])}}</td>
                                        <td>{{$item['total_price'] ?? ($item['product_price']*$item['available_stock'])}}</td>

                                        <td>{{ $item['product_price'] > 0 ? number_format( ($item['product_cost']/$item['product_price'])*100,2) : 0 }} %</td>

                                    </tr>
                                @endforeach
                                @if(isset($totals))
                                <tr class="font-weight-bold text-info">
                                    <td colspan="2">@lang('lang.total')</td>
                                    <td>{{ number_format($totals['qty'], 2) }}</td>
                                    <td></td>
                                    <td></td>
                                    <td>{{ number_format($totals['total_cost'], 2) }}</td>
                                    <td>{{ number_format($totals['total_price'], 2) }}</td>
                                    <td></td>
                                </tr>
                                @endif

                                </tbody>
                            </table>

                        </div>
                        <!-- /.table-responsive -->
                    </div>
                </div>
                <!-- /.col-lg-6 (nested) -->

                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                "pageLength": 1000,
                "bSort": true,
            });
            $(".select2").select2({placeholder: 'Select', allowClear: true});
            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
