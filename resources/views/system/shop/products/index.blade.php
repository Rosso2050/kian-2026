@extends('layouts.system.master')
@section('title','Products')
@section('styles')
    <link href="{{url('system/css/image-picker.css')}}" rel="stylesheet" type="text/css"/>
    <style>
        .price-display {
            cursor: pointer;
            color: #1f6fab;
            font-weight: 700;
            border-bottom: 1px dashed #1f6fab;
            display: inline-block;
            min-width: 48px;
        }
        .price-edit-wrap {
            display: none;
            align-items: center;
            gap: 4px;
            white-space: nowrap;
        }
        .price-edit-wrap.is-open {
            display: inline-flex;
        }
        .price-edit-wrap input {
            width: 90px;
            height: 32px;
            display: inline-block;
        }
        .price-edit-wrap .btn {
            padding: 2px 8px;
            line-height: 1.4;
        }
        .product-new-toggle {
            position: relative;
            display: inline-block;
            width: 46px;
            height: 24px;
            margin: 0;
            vertical-align: middle;
            cursor: pointer;
        }
        .product-new-toggle input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .product-new-toggle .slider {
            position: absolute;
            inset: 0;
            background: #c5ced8;
            border-radius: 999px;
            transition: .2s;
        }
        .product-new-toggle .slider:before {
            content: "";
            position: absolute;
            height: 18px;
            width: 18px;
            left: 3px;
            bottom: 3px;
            background: #fff;
            border-radius: 50%;
            transition: .2s;
            box-shadow: 0 1px 3px rgba(0,0,0,.25);
        }
        .product-new-toggle input:checked + .slider {
            background: #1aa37a;
        }
        .product-new-toggle input:checked + .slider:before {
            transform: translateX(22px);
        }
        .product-new-toggle.is-loading {
            opacity: .55;
            pointer-events: none;
        }
    </style>
@endsection
@section('content')
    @include('system.shop.products.partials.variation_add')
    @csrf
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.products')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{route('admin.products.create')}}" class="btn btn-primary text-white">
                <i class="fa fa-plus-square"></i> @lang('lang.Add_New')
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.products') <b class="text-danger">{{getDataOfLang($category->name)}}</b></h4>
            @include('layouts.system.alert')
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.products.index') }}" class="form-inline flex-wrap mb-3">
                <input type="hidden" name="cat" value="{{ $cat }}">
                <div class="form-group mr-2 mb-2">
                    <label class="mr-1">@lang('lang.has_available_stock')</label>
                    <select name="has_stock" class="form-control">
                        <option value="1" {{ (string)$hasStock === '1' ? 'selected' : '' }}>@lang('lang.yes')</option>
                        <option value="0" {{ (string)$hasStock === '0' ? 'selected' : '' }}>@lang('lang.no')</option>
                    </select>
                </div>
                <div class="form-group mr-2 mb-2">
                    <label class="mr-1">@lang('lang.status')</label>
                    <select name="status" class="form-control">
                        <option value="show" {{ $status === 'show' ? 'selected' : '' }}>@lang('lang.show')</option>
                        <option value="hide" {{ $status === 'hide' ? 'selected' : '' }}>@lang('lang.hide')</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary mb-2">@lang('lang.search')</button>
                <a href="{{ route('admin.products.index', ['cat' => $cat]) }}" class="btn btn-secondary mb-2 ml-2">
                    @lang('lang.reset')
                </a>
            </form>

            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table" id="example">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('lang.product')</th>
                                        <th>@lang('lang.code')</th>
                                        <th>@lang('lang.type')</th>
                                        <th>@lang('lang.cv')</th>
                                        <th>@lang('lang.product_price')</th>
                                        <th>@lang('lang.dc')</th>
                                        <th>@lang('lang.New')</th>
                                        <th>@lang('lang.variations')</th>
                                        <th>@lang('lang.remaining')</th>
                                        <th>@lang('lang.actions')</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($items as $index => $item)
                                        <tr class="odd" data-product-id="{{ $item->id }}">
                                            <td>
                                                @if($item->images->count()>0)
                                                    <img src="{{asset('uploads/thumbs/xs_thumb_'.$item->images->first()->url)}}">
                                                @endif
                                            </td>
                                            <td>{{getDataOfLang($item->product_name)}}</td>
                                            <td>{!! $item->product_code !!}</td>
                                            <td>{!! ProductTypes[$item->product_type] !!}</td>
                                            <td>{!! $item->product_bv !!}</td>
                                            <td>
                                                <span class="price-display"
                                                      data-id="{{ $item->id }}"
                                                      data-price="{{ $item->product_price }}">{{ $item->product_price }}</span>
                                                <span class="price-edit-wrap" data-id="{{ $item->id }}">
                                                    <input type="number"
                                                           step="0.01"
                                                           min="0"
                                                           class="form-control form-control-sm price-input"
                                                           value="{{ $item->product_price }}">
                                                    <button type="button"
                                                            class="btn btn-success btn-sm price-save"
                                                            title="@lang('lang.save')">
                                                        <i class="fa fa-check"></i>
                                                    </button>
                                                    <button type="button"
                                                            class="btn btn-secondary btn-sm price-cancel"
                                                            title="@lang('lang.cancel')">
                                                        <i class="fa fa-times"></i>
                                                    </button>
                                                </span>
                                            </td>
                                            <td>{!! $item->product_cashback !!}</td>
                                            <td class="text-center">
                                                <label class="product-new-toggle" title="@lang('lang.New')">
                                                    <input type="checkbox"
                                                           class="product-new-switch"
                                                           data-id="{{ $item->id }}"
                                                           {{ (int) $item->new === 1 ? 'checked' : '' }}>
                                                    <span class="slider"></span>
                                                </label>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)"
                                                   onclick="draw_variations({!! $item->id !!})">{!! $item->variations->count() !!}</a>
                                            </td>
                                            <td>{!! getRemainingOfProduct($item->variations) !!}</td>
                                            <td>
                                                <a class="btn btn-warning btn-block text-white"
                                                   title="@lang('lang.edit')"
                                                   href="{{route('admin.products.edit',$item->id)}}">
                                                    @lang('lang.edit')
                                                </a>
                                                <a class="btn btn-dark btn-block text-white"
                                                   title="@lang('lang.add_variation')"
                                                   href="javascript:void(0)"
                                                   onclick="variation_add_draw({!! $item->id !!})">
                                                    @lang('lang.add')
                                                </a>
                                                @if($item->product_type>0)
                                                    <a class="btn btn-primary btn-block text-white"
                                                       title="@lang('lang.coupons')"
                                                       href="{{route('admin.coupons.index',$item->id)}}">
                                                        @lang('lang.coupons')
                                                    </a>
                                                @endif
                                                <a class="btn btn-info btn-block text-white"
                                                   title="التسعير والعمولة المباشرة لكل دولة"
                                                   href="{{ route('admin.regional_pricing.index', ['search' => $item->product_code ?: $item->product_name]) }}">
                                                    <i class="fa fa-globe"></i> تسعير وعمولات الدول
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                                <nav aria-label="Page navigation example">
                                    {{ $items->links() }}
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script src="{{asset('system/js/image-picker.min.js')}}" type="text/javascript"></script>

    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    ['10 rows', '25 rows', '50 rows', 'Show all']
                ],
                "pageLength": 250,
                buttons: ['excel', 'pdf', 'pageLength'],
                "bSort": false
            });

            if (typeof CKEDITOR !== 'undefined') {
                if (document.getElementById('description_en')) CKEDITOR.replace('description_en');
                if (document.getElementById('description_ar')) CKEDITOR.replace('description_ar');
            }
            if ($(".image-picker").length) {
                $(".image-picker").imagepicker();
            }

            $(document).on('click', '.price-display', function () {
                var id = $(this).data('id');
                var $row = $(this).closest('td');
                $('.price-edit-wrap.is-open').removeClass('is-open');
                $('.price-display').show();
                $(this).hide();
                $row.find('.price-edit-wrap[data-id="' + id + '"]').addClass('is-open')
                    .find('.price-input').val($(this).data('price')).focus().select();
            });

            $(document).on('click', '.price-cancel', function () {
                var $wrap = $(this).closest('.price-edit-wrap');
                var id = $wrap.data('id');
                $wrap.removeClass('is-open');
                $('.price-display[data-id="' + id + '"]').show();
            });

            $(document).on('click', '.price-save', function () {
                var $btn = $(this);
                var $wrap = $btn.closest('.price-edit-wrap');
                var id = $wrap.data('id');
                var price = $wrap.find('.price-input').val();
                var $display = $('.price-display[data-id="' + id + '"]');

                $btn.prop('disabled', true);
                $.ajax({
                    url: '{{ route('admin.products.update_price') }}',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: $('input[name="_token"]').val(),
                        product_id: id,
                        product_price: price
                    },
                    success: function (res) {
                        if (res && res.ok) {
                            $display.text(res.product_price).data('price', res.product_price).show();
                            $wrap.removeClass('is-open');
                        } else {
                            alert('{{ __('lang.error') }}');
                        }
                    },
                    error: function (xhr) {
                        var msg = '{{ __('lang.error') }}';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            msg = Object.values(xhr.responseJSON.errors).join('\n');
                        }
                        alert(msg);
                    },
                    complete: function () {
                        $btn.prop('disabled', false);
                    }
                });
            });

            $(document).on('keydown', '.price-input', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    $(this).closest('.price-edit-wrap').find('.price-save').click();
                } else if (e.key === 'Escape') {
                    $(this).closest('.price-edit-wrap').find('.price-cancel').click();
                }
            });

            $(document).on('change', '.product-new-switch', function () {
                var $input = $(this);
                var $wrap = $input.closest('.product-new-toggle');
                var id = $input.data('id');
                var value = $input.is(':checked') ? 1 : 0;
                var previous = value === 1 ? 0 : 1;

                $wrap.addClass('is-loading');
                $.ajax({
                    url: '{{ route('admin.products.update_new') }}',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        _token: $('input[name="_token"]').val(),
                        product_id: id,
                        new: value
                    },
                    success: function (res) {
                        if (!(res && res.ok)) {
                            $input.prop('checked', previous === 1);
                            alert('{{ __('lang.error') }}');
                        }
                    },
                    error: function (xhr) {
                        $input.prop('checked', previous === 1);
                        var msg = '{{ __('lang.error') }}';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            msg = Object.values(xhr.responseJSON.errors).join('\n');
                        }
                        alert(msg);
                    },
                    complete: function () {
                        $wrap.removeClass('is-loading');
                    }
                });
            });
        });
    </script>
@endsection
