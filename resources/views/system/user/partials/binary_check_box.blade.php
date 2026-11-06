@php
    $binaryCtx = get_user_binary_check_context($user);
    $binaryCheckAmount = (float) ($binaryCtx['amount'] ?? 0);
    $maxCond = 0;
    foreach (($binaryCtx['tiers'] ?? []) as $t) {
        $maxCond = max($maxCond, (float) $t['condition']);
    }
    $cv = (float) ($binaryCtx['total_cv_last_month'] ?? 0);
    $pct = $maxCond > 0 ? min(100, ($cv / $maxCond) * 100) : 0;
@endphp
<div id="user-binary-check" class="auth-box col-sm-12 col-md-12 col-lg-6">
    <header class="auth-header">
        <h4>
            <i class="fa fa-money"></i>
            @lang('lang.current_binary_check')
            <hr>
        </h4>
    </header>
    <div class="p-3 text-center border rounded bg-light">
        <div class="text-muted small text-uppercase mb-1">@lang('lang.amount') (@lang('lang.egp'))</div>
        <div class="d-flex align-items-center justify-content-center flex-wrap">
            <span class="display-4 text-themecolor font-weight-bold mb-0" style="font-size: 2.25rem; line-height: 1.2;">
                {{ format_binary_check_amount($binaryCheckAmount) }}
            </span>
        </div>
        <div class="mt-2">
            @if(($binaryCtx['reason'] ?? '') === 'custom_binary_promo')
                <span class="badge badge-pill badge-success">@lang('lang.custom_promo')</span>
                @if(!empty($binaryCtx['custom_expiry_date']))
                    <span class="badge badge-pill badge-secondary">@lang('lang.expiry_date'): {{ $binaryCtx['custom_expiry_date'] }}</span>
                @endif
            @elseif(($binaryCtx['reason'] ?? '') === 'tier_by_last_month_cv')
                <span class="badge badge-pill badge-info">@lang('lang.station') {{ $binaryCtx['matched_station'] }}</span>
                <span class="badge badge-pill badge-secondary">@lang('lang.last_month_score'): {{ format_binary_check_amount($cv) }} (@lang('lang.cv_amount'))</span>
            @elseif(($binaryCtx['reason'] ?? '') === 'new_member_binary_check')
                <span class="badge badge-pill badge-info">@lang('lang.new_member_binary_check')</span>
                <span class="badge badge-pill badge-secondary">@lang('lang.last_month_directs_sales_cv'): {{ format_binary_check_amount($cv) }}</span>
            @elseif(($binaryCtx['reason'] ?? '') === 'default_check_amount')
                <span class="badge badge-pill badge-warning">@lang('lang.default')</span>
                <span class="badge badge-pill badge-secondary">@lang('lang.last_month_score'): {{ format_binary_check_amount($cv) }} (@lang('lang.cv_amount'))</span>
            @else
                <span class="badge badge-pill badge-danger">@lang('lang.inactive_primary_node')</span>
            @endif
        </div>

        <div class="mt-3 text-left">
            <div class="d-flex justify-content-between">
                <small class="text-muted">@lang('lang.progress_to_highest_station')</small>
                <small class="text-muted">{{ format_binary_check_amount($cv) }} / {{ format_binary_check_amount($maxCond) }}</small>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar bg-info" role="progressbar" style="width: {{ $pct }}%"></div>
            </div>
            <div class="mt-3">
                <div class="text-muted small mb-2">@lang('lang.binary_promo_cases')</div>
                <div class="row">
                    @php($tiersAsc = collect(($binaryCtx['tiers'] ?? []))->sortBy('station')->values())
                    @foreach($tiersAsc as $tier)
                        <div class="col-md-6 col-lg-3 mb-2">
                            @php($tierActive = (($binaryCtx['matched_station'] ?? null) == $tier['station']))
                            <div class="p-3 border rounded h-100 {{ $tierActive ? 'bg-info text-white border-info' : 'bg-white' }}"
                                 style="{{ $tierActive ? '' : 'border-color: rgba(148,163,184,0.45);' }}">
                                <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2"
                                     style="border-color: {{ $tierActive ? 'rgba(255,255,255,0.35)' : 'rgba(100,116,139,0.35)' }} !important;">
                                    <span class="font-weight-bold text-uppercase" style="font-size: 0.88rem; letter-spacing: 0.05em; max-width: 48%; padding-top: 2px; color: {{ $tierActive ? 'rgba(255,255,255,0.9)' : '#6c757d' }};">@lang('lang.station')</span>
                                    <span class="font-weight-bold {{ $tierActive ? 'text-white' : 'text-info' }}" style="font-size: 2.35rem; line-height: 0.95; letter-spacing: -0.03em;">{{ $tier['station'] }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center rounded px-2 py-2 mb-2 bg-light"
                                     style="border-left: 4px solid {{ $tierActive ? 'rgba(165,243,252,0.95)' : '#0d9488' }}; {{ $tierActive ? 'background: rgba(255,255,255,0.14) !important;' : '' }}">
                                    <span class="font-weight-bold text-uppercase" style="font-size: 0.9rem; letter-spacing: 0.04em; color: {{ $tierActive ? 'rgba(255,255,255,0.92)' : '#6c757d' }};">@lang('lang.cv_gte')</span>
                                    <span class="font-weight-bold" style="font-size: 1.1rem; color: {{ $tierActive ? '#fff' : '#212529' }};">{{ format_binary_check_amount($tier['condition']) }}</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center rounded px-2 py-2 bg-light"
                                     style="border-left: 4px solid {{ $tierActive ? 'rgba(196,181,253,0.95)' : '#4f46e5' }}; {{ $tierActive ? 'background: rgba(255,255,255,0.14) !important;' : '' }}">
                                    <span class="font-weight-bold text-uppercase" style="font-size: 0.9rem; letter-spacing: 0.04em; color: {{ $tierActive ? 'rgba(255,255,255,0.92)' : '#6c757d' }};">@lang('lang.check_amount')</span>
                                    <span class="text-right">
                                        <span class="font-weight-bold" style="font-size: 1.1rem; color: {{ $tierActive ? '#fff' : '#212529' }};">{{ format_binary_check_amount($tier['check_amount']) }}</span>
                                        <span class="font-weight-bold" style="font-size: 0.75rem; color: {{ $tierActive ? 'rgba(255,255,255,0.8)' : '#6c757d' }};"> @lang('lang.egp')</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <div class="col-md-6 col-lg-3 mb-2">
                        <div class="p-3 border rounded h-100 {{ (($binaryCtx['reason'] ?? '') === 'default_check_amount') ? 'bg-warning border-warning text-dark' : 'bg-white' }}"
                             style="{{ (($binaryCtx['reason'] ?? '') === 'default_check_amount') ? '' : 'border-color: rgba(234,179,8,0.5);' }}">
                            <div class="font-weight-bold border-bottom pb-2 mb-2 {{ (($binaryCtx['reason'] ?? '') === 'default_check_amount') ? 'border-dark' : '' }}"
                                 style="font-size: 1.2rem; letter-spacing: -0.02em; {{ (($binaryCtx['reason'] ?? '') === 'default_check_amount') ? '' : 'border-color: rgba(180,83,9,0.25) !important; color: #92400e;' }}">@lang('lang.default')</div>
                            <div class="small text-muted mb-2">@lang('lang.fallback_if_no_station_matches')</div>
                            <div class="d-flex justify-content-between align-items-center rounded px-2 py-2 bg-light"
                                 style="border-left: 4px solid #ca8a04;">
                                <span class="font-weight-bold text-uppercase text-muted" style="font-size: 0.9rem; letter-spacing: 0.04em;">@lang('lang.check_amount')</span>
                                <span class="text-right">
                                    <span class="font-weight-bold text-dark" style="font-size: 1.1rem;">{{ format_binary_check_amount(\App\Entities\BinaryPromo::settings()->default_check_amount) }}</span>
                                    <span class="font-weight-bold text-secondary" style="font-size: 0.75rem;"> @lang('lang.egp')</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
