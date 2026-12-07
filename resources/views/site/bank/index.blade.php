@extends('layouts.site.master')
@section('title',__('lang.bank'))
@section('styles')
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css"
          rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">
    <link href="{{asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>
    <style>
        .bank-binary-check-card {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 14px 42px rgba(15, 23, 42, 0.1);
            background: linear-gradient(165deg, #f0f9ff 0%, #ffffff 38%, #fffbeb 100%);
        }
        .bank-binary-check-card .bce-accent {
            height: 6px;
            background: linear-gradient(90deg, #059669, #0d9488, #0284c7, #6366f1);
        }
        .bank-binary-check-card .bce-title {
            font-weight: 800;
            font-size: 1.35rem;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .bank-binary-check-card .bce-title i {
            color: #059669;
            margin-right: 0.35rem;
        }
        .bank-binary-check-card .bce-stat {
            min-width: 13rem;
            border-radius: 0.85rem;
            border: 1px solid rgba(14, 165, 233, 0.22);
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            box-shadow: 0 8px 24px rgba(2, 132, 199, 0.12);
        }
        .bank-binary-check-card .bce-stat-label {
            font-size: 0.82rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 600;
        }
        .bank-binary-check-card .bce-stat-value {
            font-weight: 800;
            color: #0f172a;
            line-height: 1.15;
        }
        .bank-binary-check-card .bce-cv-block {
            border-top: 1px dashed rgba(100, 116, 139, 0.35);
        }
        .bank-binary-check-card .bce-cv-value {
            color: #dc2626;
            font-weight: 800;
            font-size: 1.35rem;
        }
        .bank-binary-check-card .bce-progress-wrap {
            background: rgba(255, 255, 255, 0.75);
            border-radius: 0.75rem;
            border: 1px solid rgba(148, 163, 184, 0.25);
            padding: 0.85rem 1rem;
        }
        .bank-binary-check-card .progress {
            height: 14px;
            border-radius: 999px;
            background: #e2e8f0;
        }
        .bank-binary-check-card .progress-bar {
            border-radius: 999px;
            background: linear-gradient(90deg, #0ea5e9, #6366f1);
        }
        .bank-binary-check-card .bce-tier {
            border-radius: 0.75rem;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: #fff;
            transition: box-shadow 0.15s ease, transform 0.15s ease;
        }
        .bank-binary-check-card .bce-tier:hover {
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
        }
        .bank-binary-check-card .bce-tier-inner {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }
        .bank-binary-check-card .bce-tier-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.5rem;
            padding-bottom: 0.65rem;
            margin-bottom: 0.15rem;
            border-bottom: 1px dashed rgba(100, 116, 139, 0.35);
        }
        .bank-binary-check-card .bce-tier-kicker {
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748b;
            line-height: 1.3;
            max-width: 48%;
            padding-top: 0.25rem;
        }
        .bank-binary-check-card .bce-tier-num {
            font-size: 2.65rem;
            font-weight: 800;
            line-height: 0.95;
            letter-spacing: -0.04em;
            font-variant-numeric: tabular-nums;
            color: #0369a1;
            text-shadow: 0 1px 0 rgba(255, 255, 255, 0.6);
        }
        .bank-binary-check-card .bce-tier-metric {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 0.8rem;
            border-radius: 0.5rem;
            background: #f1f5f9;
        }
        .bank-binary-check-card .bce-tier-metric--cond {
            border-left: 4px solid #0d9488;
        }
        .bank-binary-check-card .bce-tier-metric--pay {
            border-left: 4px solid #4f46e5;
        }
        .bank-binary-check-card .bce-tier-metric-label {
            font-size: 0.9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            line-height: 1.25;
            flex: 1;
            min-width: 0;
        }
        .bank-binary-check-card .bce-tier-metric-value {
            font-size: 1.25rem;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
            color: #0f172a;
            text-align: right;
            white-space: nowrap;
            letter-spacing: -0.02em;
        }
        .bank-binary-check-card .bce-tier-metric-curr {
            font-size: 0.88rem;
            font-weight: 700;
            color: #475569;
            margin-left: 0.2rem;
        }
        .bank-binary-check-card .bce-tier.is-active {
            border-color: #0ea5e9;
            background: linear-gradient(145deg, #0369a1 0%, #0284c7 50%, #0ea5e9 100%);
            color: #fff;
            box-shadow: 0 10px 28px rgba(2, 132, 199, 0.35);
        }
        .bank-binary-check-card .bce-tier.is-active .bce-tier-top {
            border-bottom-color: rgba(255, 255, 255, 0.35);
        }
        .bank-binary-check-card .bce-tier.is-active .bce-tier-kicker {
            color: rgba(255, 255, 255, 0.88);
        }
        .bank-binary-check-card .bce-tier.is-active .bce-tier-num {
            color: #fff;
            text-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
        }
        .bank-binary-check-card .bce-tier.is-active .bce-tier-metric {
            background: rgba(255, 255, 255, 0.14);
        }
        .bank-binary-check-card .bce-tier.is-active .bce-tier-metric--cond {
            border-left-color: rgba(165, 243, 252, 0.95);
        }
        .bank-binary-check-card .bce-tier.is-active .bce-tier-metric--pay {
            border-left-color: rgba(196, 181, 253, 0.95);
        }
        .bank-binary-check-card .bce-tier.is-active .bce-tier-metric-label {
            color: rgba(255, 255, 255, 0.88);
        }
        .bank-binary-check-card .bce-tier.is-active .bce-tier-metric-value,
        .bank-binary-check-card .bce-tier.is-active .bce-tier-metric-curr {
            color: #fff !important;
        }
        .bank-binary-check-card .bce-tier-default {
            border-radius: 0.75rem;
            border: 1px solid rgba(234, 179, 8, 0.45);
            background: linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);
        }
        .bank-binary-check-card .bce-tier-default-inner {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }
        .bank-binary-check-card .bce-tier-default-head {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding-bottom: 0.55rem;
            border-bottom: 1px dashed rgba(180, 83, 9, 0.28);
        }
        .bank-binary-check-card .bce-tier-default-title {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #92400e;
        }
        .bank-binary-check-card .bce-tier-default-note {
            font-size: 1.2rem;
            line-height: 1.35;
            color: #78716c;
            margin: 0;
        }
        .bank-binary-check-card .bce-tier-default .bce-tier-metric--pay {
            border-left-color: #ca8a04;
            background: #fffbeb;
        }
        .bank-binary-check-card .bce-tier-default.is-active {
            border-color: #d97706;
            background: linear-gradient(145deg, #b45309 0%, #d97706 100%);
            color: #fff;
            box-shadow: 0 10px 28px rgba(217, 119, 6, 0.35);
        }
        .bank-binary-check-card .bce-tier-default.is-active .bce-tier-default-head {
            border-bottom-color: rgba(255, 255, 255, 0.35);
        }
        .bank-binary-check-card .bce-tier-default.is-active .bce-tier-default-title {
            color: #fff;
        }
        .bank-binary-check-card .bce-tier-default.is-active .bce-tier-default-note {
            color: rgba(255, 255, 255, 0.9) !important;
        }
        .bank-binary-check-card .bce-tier-default.is-active .bce-tier-metric {
            background: rgba(255, 255, 255, 0.14);
        }
        .bank-binary-check-card .bce-tier-default.is-active .bce-tier-metric--pay {
            border-left-color: rgba(254, 243, 199, 0.95);
        }
        .bank-binary-check-card .bce-tier-default.is-active .bce-tier-metric-label,
        .bank-binary-check-card .bce-tier-default.is-active .bce-tier-metric-value,
        .bank-binary-check-card .bce-tier-default.is-active .bce-tier-metric-curr {
            color: #fff !important;
        }
        .bank-binary-check-card .bce-tier-default.is-active .small,
        .bank-binary-check-card .bce-tier-default.is-active strong,
        .bank-binary-check-card .bce-tier-default.is-active .text-muted {
            color: #fff !important;
        }
        .bank-binary-check-card .bce-tier-default.is-active .text-secondary {
            color: rgba(255, 255, 255, 0.85) !important;
        }
    </style>
@endsection
@section('content')
    @include('layouts.site.modals.pin_verify')

    <div class="modal none-border" id="show_question_file_modal" style="z-index: 2002">
        <div class="modal-dialog" style="max-width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>

                </div>
                <div class="modal-body">
                    @php
                        $transferCheck = $user->checkMoneyTransferEligibility();
                    @endphp

                    @if(!$transferCheck['allowed'])
                        <div class="alert alert-warning mb-3" style="border-radius: 12px; border-inline-start: 4px solid #f59e0b;">
                            <div class="d-flex align-items-center" style="gap: 10px;">
                                <i class="fa fa-exclamation-triangle fa-2x text-warning"></i>
                                <div>
                                    <strong class="d-block" style="font-size: 14px; color: #78350f;">@lang('lang.transfer_disabled'): {{ $transferCheck['reason'] }}</strong>
                                    @if($user->requiresVoiceRecording() && !$user->hasVoiceRecording())
                                        <div class="mt-2">
                                            <a href="{{ route('site.voice.index') }}" class="btn btn-sm btn-primary font-weight-bold" style="border-radius: 8px;">
                                                <i class="fa fa-microphone mr-1"></i> @lang('lang.record_voice_now')
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="post" action="{{route('site.bank.transfer')}}" id="bank_transfer_form"
                          autocomplete="off">
                        @csrf
                        <div class="alert alert-info" style="margin-bottom: 15px;">
                            @lang('lang.transfer_ec_otp_popup_instructions')
                        </div>
                        <div class="row form-group">
                            <div class="col-md-2 col-sm-2 col-xs-12 ">
                                <label>@lang('lang.ir')</label>
                            </div>
                            <div class="col-md-10 col-sm-10 col-xs-12 ">
                                <select style="width: 100%" type="text" name="to_id" id="search_tree"
                                        autocomplete="new-password" required="" class="form-control input-lg"></select>
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-2 col-sm-2 col-xs-12 ">
                                <label>@lang('lang.amount')</label>
                            </div>
                            <div class="col-md-10 col-sm-10 col-xs-12 ">
                                <input required autoComplete="new-password" type="number" min="1" max="100000"
                                       class="form-control" id="amount" name="amount">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-2 col-sm-2 col-xs-12 ">
                                <label>@lang('lang.PinCode')</label>
                            </div>
                            <div class="col-md-10 col-sm-10 col-xs-12 ">
                                <input required autoComplete="new-password" type="password" min="1" max="6"
                                       class="form-control" id="PinCode" name="PinCode">
                            </div>
                        </div>
                        <div id="transfer_otp_section" style="display: none;">
                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label>@lang('lang.transfer_ec_otp_code')</label>
                                </div>
                                <div class="col-md-6 col-sm-6 col-xs-12 ">
                                    <input autoComplete="new-password" type="text" inputmode="numeric"
                                           class="form-control" id="otp_code" name="otp_code"
                                           placeholder="@lang('lang.transfer_ec_otp_code')">
                                </div>
                                <div class="col-md-4 col-sm-4 col-xs-12 ">
                                    <button type="button" class="btn btn-secondary btn-block" id="send_transfer_otp_btn">
                                        @lang('lang.transfer_ec_otp_send')
                                    </button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="kian-submit-btn">@lang('lang.submit')</button>
                    </form>


                </div>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
    <div class="modal none-border" id="buy_pc_modal" style="z-index: 2002">
        <div class="modal-dialog" style="max-width: 100%;">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>

                </div>
                <div class="modal-body">

                    <form method="post" action="{{route('site.bank.pc.buy')}}" id="buy_pc_form" autocomplete="off">
                        @csrf

                        <div class="row form-group">
                            <div class="col-md-2 col-sm-2 col-xs-12 ">
                                <label>@lang('lang.amount')</label>
                            </div>
                            <div class="col-md-10 col-sm-10 col-xs-12 ">
                                <input required autoComplete="new-password" type="number" min="1" max="5000"
                                       class="form-control" id="cashAmount" name="cashAmount">
                            </div>
                        </div>
                        <div class="row form-group">
                            <div class="col-md-2 col-sm-2 col-xs-12 ">
                                <label>@lang('lang.PinCode')</label>
                            </div>
                            <div class="col-md-10 col-sm-10 col-xs-12 ">
                                <input required autoComplete="new-password" type="password" min="1" max="6"
                                       class="form-control" id="PinCode" name="PinCode">
                            </div>
                        </div>

                        <button type="submit" class="kian-submit-btn">@lang('lang.submit')</button>
                    </form>


                </div>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
    <section id="content" class="kian-bank-page pb-5" style="width: 100%; margin-top: 20px;">
        <div class="container">
            {{-- Breadcrumbs --}}
            <ul class="kian-shop-breadcrumbs mb-3">
                <li><a href="{{ route('home') }}"><i class="fa fa-home mr-1"></i> @lang('lang.home')</a></li>
                <li><i class="fa fa-chevron-left mx-2" style="font-size: 10px; color: var(--kian-text-subtle);"></i></li>
                <li class="font-weight-bold" style="color: var(--kian-indigo);">@lang('lang.bank') والخدمات المالية</li>
            </ul>

            @php
                $currentCurr = current_currency_code();
                $binaryCtx = get_user_binary_check_context($user);
                $maxCond = 0;
                foreach (($binaryCtx['tiers'] ?? []) as $t) {
                    $maxCond = max($maxCond, (float) $t['condition']);
                }
                $cv = (float) ($binaryCtx['directs_last_month_sales_cv'] ?? $binaryCtx['total_cv_last_month'] ?? 0);
                $nextCond = null;
                foreach (collect($binaryCtx['tiers'] ?? [])->sortBy('condition') as $t) {
                    $c = (float) $t['condition'];
                    if ($c > $cv) {
                        $nextCond = $c;
                        break;
                    }
                }
                $nextCond = $nextCond ?? $maxCond;
                $pct = $nextCond > 0 ? min(100, ($cv / $nextCond) * 100) : 0;
            @endphp

            @include('layouts.system.alert')

            {{-- 1. Banking Hub Hero Banner --}}
            <div class="dashboard-hero mb-4" style="background: linear-gradient(135deg, #0b1f36 0%, #17385c 50%, #1e4b7a 100%); border-radius: 18px; padding: 26px 30px; color: #fff; box-shadow: 0 10px 28px rgba(11, 31, 54, 0.16); position: relative; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.1);">
                <div class="d-flex align-items-center justify-content-between flex-wrap" style="gap: 16px; position: relative; z-index: 1;">
                    <div>
                        <div class="d-flex align-items-center mb-2" style="gap: 8px;">
                            <span class="badge" style="background: rgba(212, 168, 67, 0.2); color: #f5d379; border: 1px solid rgba(212, 168, 67, 0.4); border-radius: 999px; padding: 4px 14px; font-size: 12px; font-weight: 800;">
                                <i class="fa fa-wallet mr-1"></i> المحفظة والبنك الرقمي
                            </span>
                            <span class="badge" style="background: rgba(255, 255, 255, 0.12); color: #fff; border-radius: 999px; padding: 4px 12px; font-size: 11px;">
                                {{ country_group_flag(current_country_group()) }} السوق: {{ optional(current_country_group())->name_ar ?? 'مصر' }} ({{ $currentCurr }})
                            </span>
                        </div>
                        <h1 class="text-white font-weight-bold mb-1" style="font-size: 26px;">
                            حساب العضو: {{ $user->fullname }}
                        </h1>
                        <p class="mb-0 text-light" style="font-size: 13.5px; opacity: 0.9;">
                            إدارة الأرصدة، تحويل واستلام العمولات، شراء النقاط، ومتابعة شيكات التوازن الأسبوعية.
                        </p>
                    </div>

                    <div class="d-flex align-items-center" style="gap: 10px;">
                        <button type="button" class="btn btn-sm click_to_copy kian-btn-gold" data-clipboard-text="{{ $user->ref_id }}" style="border-radius: var(--kian-radius-md); font-weight: 800; padding: 8px 16px; font-size: 13px;">
                            <i class="fa fa-copy mr-1"></i> كود العضوية IR: {{ $user->ref_id }}
                        </button>
                    </div>
                </div>
            </div>

            {{-- Annual renewal notice if applicable --}}
            <div class="mb-3">
                {!! check_annual_renew_remaining($user, true) !!}
            </div>

            {{-- 2. Modern 5-KPI Balance Cards Grid --}}
            <div class="row mb-4" style="row-gap: 14px;">
                {{-- Available Balance --}}
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="p-3 h-100" style="background: linear-gradient(135deg, rgba(67, 56, 202, 0.08) 0%, rgba(99, 102, 241, 0.04) 100%); border: 1.5px solid rgba(99, 102, 241, 0.35); border-radius: 14px; box-shadow: 0 4px 14px rgba(67, 56, 202, 0.06); display: flex; flex-direction: column; justify-content: space-between;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted font-weight-bold" style="font-size: 12px; text-transform: uppercase;">@lang('lang.balance') (EC المتاح)</span>
                            <span style="width: 32px; height: 32px; border-radius: 8px; background: rgba(99, 102, 241, 0.15); color: var(--kian-indigo); display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                <i class="fa fa-coins"></i>
                            </span>
                        </div>
                        <div class="font-weight-bold" style="font-size: 26px; color: var(--kian-text-main); line-height: 1.2;">
                            @if($user->id == ADMINUID)
                                &infin;
                            @else
                                {{ number_format((float)str_replace(',', '', $balance_em), 2) }}
                            @endif
                            <small style="font-size: 13px; font-weight: 700; color: var(--kian-indigo);">{{ $currentCurr }}</small>
                        </div>
                        <div class="text-muted mt-2" style="font-size: 11px;">متاح للتحويل والشراء والسحب</div>
                    </div>
                </div>

                {{-- Holding Balance --}}
                <div class="col-lg-3 col-md-6 col-12">
                    <a href="{{ route('site.bank.holding_balance') }}" class="text-decoration-none d-block h-100">
                        <div class="p-3 h-100" style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.08) 0%, rgba(251, 191, 36, 0.04) 100%); border: 1.5px solid rgba(245, 158, 11, 0.35); border-radius: 14px; box-shadow: 0 4px 14px rgba(245, 158, 11, 0.06); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s ease;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted font-weight-bold" style="font-size: 12px; text-transform: uppercase;">@lang('lang.holding_balance')</span>
                                <span style="width: 32px; height: 32px; border-radius: 8px; background: rgba(245, 158, 11, 0.15); color: #d97706; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                    <i class="fa fa-lock"></i>
                                </span>
                            </div>
                            <div class="font-weight-bold" style="font-size: 26px; color: #b45309; line-height: 1.2;">
                                {{ number_format((float)($holding_balance ?? 0), 2) }}
                                <small style="font-size: 13px; font-weight: 700;">{{ $currentCurr }}</small>
                            </div>
                            <div class="text-muted mt-2 d-flex align-items-center justify-content-between" style="font-size: 11px;">
                                <span>قيد التسوية والمراجعة</span>
                                <i class="fa fa-arrow-left text-warning"></i>
                            </div>
                        </div>
                    </a>
                </div>

                {{-- BV Volume --}}
                <div class="col-lg-2 col-md-4 col-6">
                    <div class="p-3 h-100" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: 14px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04); display: flex; flex-direction: column; justify-content: space-between;">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="text-muted font-weight-bold" style="font-size: 11px; text-transform: uppercase;">@lang('lang.cv')</span>
                            <i class="fa fa-gem text-success" style="font-size: 14px;"></i>
                        </div>
                        <div class="font-weight-bold" style="font-size: 22px; color: var(--kian-success);">
                            {{ number_format((float)str_replace(',', '', $balance_bv)) }}
                        </div>
                        <div class="text-muted mt-1" style="font-size: 11px;">نقاط تسويق BV</div>
                    </div>
                </div>

                {{-- Active Directs --}}
                <div class="col-lg-2 col-md-4 col-6">
                    <a href="{{ route('site.active_directs') }}" class="text-decoration-none d-block h-100">
                        <div class="p-3 h-100" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: 14px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04); display: flex; flex-direction: column; justify-content: space-between;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted font-weight-bold" style="font-size: 11px; text-transform: uppercase;">@lang('lang.directs')</span>
                                <i class="fa fa-user-check text-primary" style="font-size: 14px;"></i>
                            </div>
                            <div class="font-weight-bold" style="font-size: 22px; color: #2563eb;">
                                {{ $user->active_directs->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size: 11px;">مباشر نشط <i class="fa fa-arrow-left ml-1" style="font-size: 9px;"></i></div>
                        </div>
                    </a>
                </div>

                {{-- Waiting Members --}}
                <div class="col-lg-2 col-md-4 col-12">
                    <a href="{{ route('site.waiting') }}" class="text-decoration-none d-block h-100">
                        <div class="p-3 h-100" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: 14px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04); display: flex; flex-direction: column; justify-content: space-between;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted font-weight-bold" style="font-size: 11px; text-transform: uppercase;">@lang('lang.waiting')</span>
                                <i class="fa fa-user-clock text-warning" style="font-size: 14px;"></i>
                            </div>
                            <div class="font-weight-bold" style="font-size: 22px; color: #d97706;">
                                {{ $user->waiting->count() }}
                            </div>
                            <div class="text-muted mt-1" style="font-size: 11px;">في الانتظار <i class="fa fa-arrow-left ml-1" style="font-size: 9px;"></i></div>
                        </div>
                    </a>
                </div>
            </div>

            {{-- 3. Modern Quick Actions Toolbar --}}
            <div class="card p-3 mb-4" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: 16px;">
                <div class="row align-items-center" style="row-gap: 10px;">
                    <div class="col-lg-3 col-md-6 col-12">
                        <button type="button" class="btn btn-block font-weight-bold py-2" data-toggle="modal" data-target="#show_question_file_modal" style="background: linear-gradient(135deg, #0f2c4c 0%, #15506f 100%); color: #fff; border-radius: 10px; font-size: 13.5px; box-shadow: 0 4px 12px rgba(15, 44, 76, 0.2);">
                            <i class="fa fa-paper-plane mr-1"></i> @lang('lang.transfer_ec')
                        </button>
                    </div>

                    <div class="col-lg-3 col-md-6 col-12">
                        <button type="button" class="btn btn-block font-weight-bold py-2" data-toggle="modal" data-target="#buy_pc_modal" style="background: linear-gradient(135deg, #b91c1c 0%, #ef4444 100%); color: #fff; border-radius: 10px; font-size: 13.5px; box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);">
                            <i class="fa fa-shopping-cart mr-1"></i> @lang('lang.buy_pc')
                        </button>
                    </div>

                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="{{ route('site.checks') }}" class="btn btn-block font-weight-bold py-2" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: #fff; border-radius: 10px; font-size: 13.5px; box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);">
                            <i class="fa fa-money-check mr-1"></i> @lang('lang.checks') (الشيكات)
                        </a>
                    </div>

                    <div class="col-lg-3 col-md-6 col-12">
                        <a href="{{ route('site.withdraws') }}" class="btn btn-block font-weight-bold py-2" style="background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%); color: #fff; border-radius: 10px; font-size: 13.5px; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.2);">
                            <i class="fa fa-hand-holding-usd mr-1"></i> طلب سحب العمولات
                        </a>
                    </div>
                </div>
            </div>

            {{-- 4. Binary Check Station Card (Positioned Prime Before Tabs) --}}
            <div class="card mb-4 bank-binary-check-card" style="border: 1px solid var(--kian-border); border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06); background: var(--kian-surface);">
                <div class="bce-accent" style="height: 5px; background: linear-gradient(90deg, #10b981, #06b6d4, #6366f1, #f59e0b);"></div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between flex-wrap" style="gap: 14px;">
                        <div class="pr-md-3 mb-2 mb-md-0">
                            <h4 class="bce-title mb-2 font-weight-bold" style="font-size: 20px; color: var(--kian-text-main);">
                                <i class="fa fa-money-bill-wave text-success mr-1"></i> @lang('lang.current_binary_check')
                            </h4>
                            <div class="d-flex flex-wrap align-items-center" style="gap: 6px;">
                                <span class="text-secondary font-weight-bold small">@lang('lang.source'):</span>
                                @if(($binaryCtx['reason'] ?? '') === 'custom_binary_promo')
                                    <span class="badge badge-pill badge-success">@lang('lang.custom_promo')</span>
                                @elseif(($binaryCtx['reason'] ?? '') === 'tier_by_last_month_cv')
                                    <span class="badge badge-pill badge-primary">@lang('lang.station') {{ $binaryCtx['matched_station'] }}</span>
                                    <span class="badge badge-pill badge-light text-dark border">@lang('lang.last_month_directs_sales_cv')</span>
                                @elseif(($binaryCtx['reason'] ?? '') === 'new_member_binary_check')
                                    <span class="badge badge-pill badge-info">@lang('lang.new_member_binary_check')</span>
                                    <span class="badge badge-pill badge-light text-dark border">@lang('lang.last_month_directs_sales_cv')</span>
                                @elseif(($binaryCtx['reason'] ?? '') === 'default_check_amount')
                                    <span class="badge badge-pill badge-warning text-dark">@lang('lang.default_check_amount')</span>
                                    <span class="badge badge-pill badge-light text-dark border">@lang('lang.last_month_directs_sales_cv')</span>
                                @else
                                    <span class="badge badge-pill badge-secondary">@lang('lang.inactive_primary_node')</span>
                                @endif
                            </div>
                        </div>

                        <div class="text-center text-md-right ml-md-auto mt-2 mt-md-0">
                            <div class="d-inline-block text-right p-3 bce-stat" style="background: var(--kian-surface-soft); border: 1px solid var(--kian-border); border-radius: 12px;">
                                <div class="bce-stat-label mb-1" style="font-size: 11px; text-transform: uppercase;">@lang('lang.check_amount')</div>
                                <div class="h2 mb-0 bce-stat-value font-weight-bold" style="font-size: 26px; color: var(--kian-text-main);">
                                    {{ format_binary_check_amount($binaryCtx['amount']) }}
                                    <small class="text-muted font-weight-bold" style="font-size: 13px;">{{ $currentCurr }}</small>
                                </div>
                                <div class="mt-2 pt-2 bce-cv-block border-top" style="border-color: var(--kian-border) !important;">
                                    <div class="bce-stat-label mb-1" style="font-size: 11px;">@lang('lang.last_month_directs_sales_cv')</div>
                                    <div class="bce-cv-value font-weight-bold" style="font-size: 18px; color: #ef4444;">{{ format_binary_check_amount($cv) }} BV</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 bce-progress-wrap p-3" style="background: var(--kian-surface-soft); border-radius: 12px; border: 1px solid var(--kian-border);">
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-2">
                            <span class="font-weight-bold small" style="color: var(--kian-text-main);">@lang('lang.progress_directs_vs_stations')</span>
                            <span class="badge badge-pill badge-info font-weight-bold">{{ format_binary_check_amount($cv) }} / {{ format_binary_check_amount($nextCond) }} BV</span>
                        </div>
                        <div class="progress" style="height: 12px; border-radius: 999px; background: #e2e8f0;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%; border-radius: 999px; background: linear-gradient(90deg, #0ea5e9, #6366f1);" aria-valuenow="{{ (int) round($pct) }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                    <div class="row mt-4" style="row-gap: 12px;">
                        @php($tiersAsc = collect(($binaryCtx['tiers'] ?? []))->sortBy('station')->values())
                        @foreach($tiersAsc as $tier)
                            <div class="col-md-6 col-lg-3">
                                <div class="p-3 bce-tier {{ (($binaryCtx['matched_station'] ?? null) == $tier['station']) ? 'is-active' : '' }}" style="border-radius: 12px; border: 1px solid var(--kian-border);">
                                    <div class="bce-tier-inner">
                                        <div class="bce-tier-top">
                                            <span class="bce-tier-kicker font-weight-bold">@lang('lang.station')</span>
                                            <span class="bce-tier-num font-weight-bold" style="font-size: 18px;">{{ $tier['station'] }}</span>
                                        </div>
                                        <div class="bce-tier-metric bce-tier-metric--cond">
                                            <span class="bce-tier-metric-label">@lang('lang.cv_gte')</span>
                                            <span class="bce-tier-metric-value">{{ format_binary_check_amount($tier['condition']) }} BV</span>
                                        </div>
                                        <div class="bce-tier-metric bce-tier-metric--pay">
                                            <span class="bce-tier-metric-label">@lang('lang.check_amount')</span>
                                            <span>
                                                <span class="bce-tier-metric-value">{{ format_binary_check_amount($tier['check_amount']) }}</span>
                                                <span class="bce-tier-metric-curr">{{ $currentCurr }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="col-md-12 col-lg-12">
                            <div class="p-3 bce-tier-default {{ (($binaryCtx['reason'] ?? '') === 'default_check_amount') ? 'is-active' : '' }}" style="border-radius: 12px;">
                                <div class="bce-tier-default-inner">
                                    <div class="bce-tier-default-head">
                                        <span class="bce-tier-default-title font-weight-bold">@lang('lang.default')</span>
                                    </div>
                                    <p class="bce-tier-default-note">@lang('lang.fallback_if_no_station_matches')</p>
                                    <div class="bce-tier-metric bce-tier-metric--pay">
                                        <span class="bce-tier-metric-label">@lang('lang.check_amount')</span>
                                        <span>
                                            <span class="bce-tier-metric-value">{{ format_binary_check_amount(\App\Entities\BinaryPromo::settings()->default_check_amount) }}</span>
                                            <span class="bce-tier-metric-curr">{{ $currentCurr }}</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 5. Transaction History Tabs --}}
            <div class="card p-3" style="background: var(--kian-surface); border: 1px solid var(--kian-border); border-radius: 16px;">
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap" style="gap: 10px;">
                    <h3 class="font-weight-bold m-0" style="font-size: 18px; color: var(--kian-text-main);">
                        <i class="fa fa-history text-primary mr-1"></i> سجل العمليات والحركات المالية
                    </h3>
                    @if($user->voiceRecording && $user->voiceRecording->is_visible==1)
                        <a class="btn btn-sm btn-outline-primary font-weight-bold" href="{{route('site.voice.index')}}">
                            <i class="fa fa-microphone mr-1"></i> Voice Recording
                        </a>
                    @endif
                </div>

                <ul class="nav nav-pills mb-3" role="tablist" style="gap: 6px; overflow-x: auto; flex-wrap: nowrap; padding-bottom: 4px;">
                    <li class="nav-item">
                        <a class="nav-link active font-weight-bold" data-toggle="pill" href="#transfer_in" role="tab" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
                            {{__('lang.transfer_in')}}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#transfer_out" role="tab" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
                            {{__('lang.transfer_out')}}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#binary" role="tab" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
                            {{__('lang.binary')}}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#dc" role="tab" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
                            {{__('lang.dc')}}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#matching" role="tab" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
                            {{__('lang.matching')}}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#bounce" role="tab" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
                            {{__('lang.bounce')}}
                        </a>
                    </li>
                    @if($user->installments->count() > 0)
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold" data-toggle="pill" href="#installment" role="tab" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
                                {{__('lang.installment')}}
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold" data-toggle="pill" href="#pc_bank" role="tab" style="border-radius: 8px; font-size: 13px; padding: 7px 16px;">
                            {{__('lang.pc_bank')}}
                        </a>
                    </li>
                </ul>

                <div class="tab-content pt-2">
                    <div class="tab-pane fade show active" id="transfer_in" role="tabpanel">
                        <?php $name = 'transfer_in';$items = $data->where('fromId', '!=', 0)->whereIn('type', [1, 25])->where('toId', $user->id); ?>
                        @include('site.bank.partials.transfer_in')
                    </div>
                    <div class="tab-pane fade" id="transfer_out" role="tabpanel">
                        <?php $name = 'transfer_out';$items = $data->where('toId', '!=', 0)->where('type', 1)->where('fromId', $user->id); ?>
                        @include('site.bank.partials.transfer_out')
                    </div>
                    <div class="tab-pane fade" id="binary" role="tabpanel">
                        <?php $name = 'binary';$items = $data->where('type', 5)->where('toId', $user->id); ?>
                        @include('site.bank.partials.binary')
                    </div>
                    <div class="tab-pane fade" id="dc" role="tabpanel">
                        <?php $name = 'dc';$items = $data->where('type', 8)->where('toId', $user->id); ?>
                        @include('site.bank.partials.dc')
                    </div>
                    <div class="tab-pane fade" id="matching" role="tabpanel">
                        <?php $name = 'matching';$items = $data->where('type', 22)->where('toId', $user->id); ?>
                        @include('site.bank.partials.matching')
                    </div>
                    <div class="tab-pane fade" id="bounce" role="tabpanel">
                        <?php $name = 'bounce';$items = $data->where('type', 7)->where('toId', $user->id); ?>
                        @include('site.bank.partials.bounce')
                    </div>
                    @if($user->installments->count() > 0)
                        <div class="tab-pane fade" id="installment" role="tabpanel">
                            <?php $name = 'installment';$items = $data->where('type', 21)->where('fromId', $user->id); ?>
                            @include('site.bank.partials.installment')
                        </div>
                    @endif
                    <div class="tab-pane fade" id="pc_bank" role="tabpanel">
                        @include('site.bank.partials.pc_bank')
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $("#search_tree").select2({
            ajax: {
                url: '/api/network/general/lookup',
                type: "get",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        searchTerm: params.term
                    };
                },
                processResults: function (response) {
                    return {
                        results: response
                    };
                },
                cache: true
            }, search: true,
            minimumInputLength: 4,
            placeholder: 'select IR'
        });

        var transferOtpExemptUser = {{ (int) Auth::user()->type === 3 ? 'true' : 'false' }};
        var transferOtpThreshold = 100;

        function transferNeedsOtp() {
            if (transferOtpExemptUser) {
                return false;
            }
            var amount = parseFloat($('#bank_transfer_form #amount').val());
            return !isNaN(amount) && amount > transferOtpThreshold;
        }

        function toggleTransferOtpSection() {
            var needsOtp = transferNeedsOtp();
            $('#transfer_otp_section').toggle(needsOtp);
            $('#otp_code').prop('required', needsOtp);
            if (!needsOtp) {
                $('#otp_code').val('');
            }
        }

        $('#bank_transfer_form #amount').on('input change', toggleTransferOtpSection);
        $('#show_question_file_modal').on('shown.bs.modal', toggleTransferOtpSection);

        $('#send_transfer_otp_btn').on('click', function () {
            var $btn = $(this);
            var amount = $('#bank_transfer_form #amount').val();

            if (!transferNeedsOtp()) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'info',
                        title: '',
                        text: @json(__('lang.transfer_ec_otp_not_required'))
                    });
                } else {
                    alert(@json(__('lang.transfer_ec_otp_not_required')));
                }
                return;
            }

            $btn.prop('disabled', true);
            $.ajax({
                url: @json(route('site.bank.transfer.otp')),
                type: 'POST',
                dataType: 'json',
                data: {
                    _token: @json(csrf_token()),
                    amount: amount
                },
                success: function (response) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: response.status == 1 ? 'success' : 'error',
                            title: '',
                            text: response.result
                        });
                    } else {
                        alert(response.result);
                    }
                },
                error: function (xhr) {
                    var message = @json(__('lang.transfer_ec_otp_invalid'));
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        message = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.result) {
                        message = xhr.responseJSON.result;
                    }
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: '',
                            text: message
                        });
                    } else {
                        alert(message);
                    }
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });

        $('#bank_transfer_form').on('submit', function (e) {
            if (transferNeedsOtp() && !$('#otp_code').val()) {
                e.preventDefault();
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: '',
                        text: @json(__('lang.transfer_ec_otp_required'))
                    });
                } else {
                    alert(@json(__('lang.transfer_ec_otp_required')));
                }
                return false;
            }
        });
        $('#pc_bank_DT').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });

        $('#pc_in_DT').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });

        $('#pc_out_DT').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });

        $('#example_transfer_in').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
        $('#example_transfer_out').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
        $('#example_binary').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
        $('#example_dc').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
        $('#example_matching').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
        $('#example_bounce').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
        $('#example_installment').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });
    </script>
@endsection
