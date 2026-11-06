@extends('layouts.system.master')
@section('title', __('lang.product_promotions'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-6 align-self-center">
            <h4 class="text-themecolor">{{ __('lang.product_promotions') }}</h4>
        </div>
        <div class="col-md-6 align-self-center text-right">
            @if($promotionActive)
                <span class="badge badge-success">{{ __('lang.product_promotion_active') }}</span>
            @else
                <span class="badge badge-secondary">{{ __('lang.product_promotion_inactive') }}</span>
            @endif
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <style>
                .promo-global-card {
                    border: 1px solid rgba(14, 165, 233, 0.25);
                    border-radius: 14px;
                    background: linear-gradient(135deg, rgba(14, 165, 233, 0.08), rgba(99, 102, 241, 0.08));
                    padding: 20px;
                    margin-bottom: 24px;
                }
                .promo-table th {
                    white-space: nowrap;
                }
                .promo-readonly {
                    background: #f8fafc;
                    font-weight: 600;
                }
            </style>

            <form method="POST" action="{{ route('admin.product_promotions.update') }}">
                @csrf

                <div class="promo-global-card">
                    <div class="row align-items-end">
                        <div class="col-md-6">
                            <label class="font-weight-bold">{{ __('lang.promotion_expires_at') }}</label>
                            <input type="datetime-local"
                                   name="promo_expired_at"
                                   class="form-control"
                                   value="{{ old('promo_expired_at', optional($settings->promo_expired_at)->format('Y-m-d\TH:i')) }}">
                            <small class="text-muted">{{ __('lang.promotion_expires_at_help') }}</small>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0 text-muted">{{ __('lang.promotion_global_note') }}</p>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped promo-table">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('lang.product_name') }}</th>
                            <th>{{ __('lang.basic_price') }}</th>
                            <th>{{ __('lang.basic_cashback') }}</th>
                            <th>{{ __('lang.product_price') }}</th>
                            <th>{{ __('lang.dc') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ getDataOfLang($product->product_name) }}</td>
                                <td class="promo-readonly">
                                    {{ number_format((float)($product->basic_price ?? $product->product_price), 2) }}
                                </td>
                                <td class="promo-readonly">
                                    {{ number_format((float)($product->basic_cashback ?? $product->product_cashback), 2) }}
                                </td>
                                <td>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="products[{{ $product->id }}][product_price]"
                                           class="form-control"
                                           value="{{ old('products.' . $product->id . '.product_price', $product->product_price) }}">
                                </td>
                                <td>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           name="products[{{ $product->id }}][product_cashback]"
                                           class="form-control"
                                           value="{{ old('products.' . $product->id . '.product_cashback', $product->product_cashback) }}">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">{{ __('lang.no_data') }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                @if($products->count())
                    <button type="submit" class="btn btn-success">{{ __('lang.save') }}</button>
                @endif
            </form>
        </div>
    </div>
@endsection
