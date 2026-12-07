@extends('layouts.site.master')
@section('title', __('lang.withdraw') . ' - سحب العمولات')
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <style>
        .kian-withdraw-page {
            background-color: var(--kian-bg);
            min-height: 75vh;
            padding: 24px 0 60px;
        }
        .withdraw-hero-header {
            background: linear-gradient(135deg, #0b1f36 0%, #17385c 50%, #1e4b7a 100%);
            border-radius: var(--kian-radius-lg);
            padding: 26px 30px;
            color: #ffffff;
            margin-bottom: 24px;
            box-shadow: 0 10px 28px rgba(11, 31, 54, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
        }
        .withdraw-card {
            background: var(--kian-surface);
            border: 1px solid var(--kian-border);
            border-radius: var(--kian-radius-lg);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        }
        .withdraw-card-title {
            font-size: 17px;
            font-weight: 800;
            color: var(--kian-text-main);
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--kian-border);
        }
    </style>
@endsection

@section('content')
<section class="kian-withdraw-page">
    <div class="container">
        {{-- Breadcrumbs --}}
        <ul class="kian-shop-breadcrumbs mb-3">
            <li><a href="{{ route('home') }}"><i class="fa fa-home mr-1"></i> @lang('lang.home')</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li><a href="{{ route('site.bank') }}">@lang('lang.bank')</a></li>
            <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
            <li class="font-weight-bold" style="color: var(--kian-indigo);">سحب العمولات</li>
        </ul>

        @include('layouts.system.alert')

        {{-- Hero Header --}}
        <div class="withdraw-hero-header">
            <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px;">
                <div>
                    <span class="badge mb-2" style="background: rgba(245, 158, 11, 0.2); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.4); border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 700;">
                        <i class="fa fa-hand-holding-usd mr-1"></i> المعاملات والتحويلات المالية
                    </span>
                    <h1 class="text-white font-weight-bold mb-1" style="font-size: 24px;">سحب العمولات والأرباح</h1>
                    <p class="text-light mb-0" style="font-size: 13.5px; opacity: 0.9;">
                        الرصيد المتاح حالياً للسحب: <strong style="color: #fcd34d; font-size: 17px;">{{ number_format((float)str_replace(',', '', $balance_em), 2) }} {{ current_currency_code() }}</strong>
                    </p>
                </div>
                <div>
                    <a href="{{ route('site.bank') }}" class="btn btn-sm btn-outline-light font-weight-bold" style="border-radius: var(--kian-radius-md); padding: 8px 18px;">
                        <i class="fa fa-arrow-right ml-1"></i> العودة للمحفظة
                    </a>
                </div>
            </div>
        </div>

        {{-- Create Request Card --}}
        <div class="withdraw-card">
            <div class="withdraw-card-title">
                <i class="fa fa-plus-circle text-primary"></i>
                <span>تقديم طلب سحب جديد</span>
            </div>
            @if($balance_em >= 100)
                @include('site.withdraw.create')
            @else
                <div class="alert alert-warning mb-0" style="border-radius: 10px; font-size: 13.5px; font-weight: 600;">
                    <i class="fa fa-exclamation-triangle mr-2"></i>
                    الحد الأدنى لطلب السحب هو 100 {{ current_currency_code() }}. رصيدك المتاح حالياً لا يسمح بتقديم طلب سحب جديد.
                </div>
            @endif
        </div>

        {{-- Requests History Table --}}
        <div class="withdraw-card">
            <div class="withdraw-card-title">
                <i class="fa fa-list-alt text-primary"></i>
                <span>سجل أحدث طلبات السحب</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                    <thead style="background: var(--kian-surface-soft);">
                    <tr>
                        <th>#</th>
                        <th>@lang('lang.amount')</th>
                        <th>@lang('lang.paymentway')</th>
                        <th>@lang('lang.payment_no')</th>
                        <th>@lang('lang.status')</th>
                        <th>صورة التحويل</th>
                        <th>@lang('lang.datetime')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($data as $row)
                        <tr>
                            <td class="font-weight-bold">#{{$row->id}}</td>
                            <td class="font-weight-bold" style="color: var(--kian-indigo);">
                                {{ number_format((float)$row->cashAmount, 2) }} {{ current_currency_code() }}
                            </td>
                            <td><span class="badge badge-light border">{{$row->paymentway}}</span></td>
                            <td class="font-weight-bold">{{$row->payment_number}}</td>
                            <td>
                                @if($row->status == 0)
                                    <span class="badge badge-warning text-dark font-weight-bold">قيد المراجعة</span>
                                @elseif($row->status == 1)
                                    <span class="badge badge-success font-weight-bold">تمت الموافقة</span>
                                @else
                                    <span class="badge badge-danger font-weight-bold">مرفوض</span>
                                @endif
                            </td>
                            <td>
                                @if($row->attach)
                                    <a href="{{asset('withdraws/'.$row->attach)}}" target="_blank" class="btn btn-sm btn-outline-primary" style="padding: 2px 10px; font-size: 11.5px; border-radius: 6px;">
                                        <i class="fa fa-image mr-1"></i> عرض
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-muted">{{$row->created_at}}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fa fa-folder-open d-block mb-2" style="font-size: 28px; opacity: 0.5;"></i>
                                لا توجد طلبات سحب مسجلة بعد.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>
    <script>
        $(document).ready(function() {
            if ($('#paymentway').length) {
                $('#paymentway').select2({ width: '100%' });
            }
        });
    </script>
@endsection
