@extends('layouts.system.master')
@section('title', __('lang.refund_monthly_pl'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="mb-0">{{ __('lang.refund_monthly_pl') }}</h3>
                <div>
                    <a href="{{ route('admin.refunds.index') }}" class="btn btn-secondary btn-sm">{{ __('lang.refund') }}</a>
                </div>
            </div>
            <div class="card-body">
                <p class="text-muted mb-2">{{ __('lang.refund_pl_intro') }}</p>
                <p class="small text-info mb-0">{{ __('lang.refund_pl_note_cash') }}</p>
                <p class="small text-warning mb-0 mt-2">{{ __('lang.refund_pl_order_neg_note') }}</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h4 class="mb-0">{{ __('lang.refund_pl_select_month') }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.refunds.monthly_profit_loss') }}" method="GET" class="form-inline">
                    <div class="form-group mr-2">
                        <label for="month" class="mr-2">{{ __('lang.refund_pl_month') }}</label>
                        <select name="month" id="month" class="form-control">
                            @foreach($monthOptions as $ym)
                                <option value="{{ $ym }}" {{ $monthInput === $ym ? 'selected' : '' }}>{{ $ym }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">{{ __('lang.filter') }}</button>
                </form>
                <p class="mt-2 mb-0 small text-muted">
                    {{ __('lang.refund_pl_period_range') }}:
                    <strong>{{ $start->format('Y-m-d H:i') }}</strong>
                    —
                    <strong>{{ $end->format('Y-m-d H:i') }}</strong>
                </p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-success h-100">
                    <div class="card-body">
                        <h6 class="text-success">{{ __('lang.refund_pl_col_profit') }}</h6>
                        <h4 class="mb-0">{{ number_format($grandFee, 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-warning h-100">
                    <div class="card-body">
                        <h6 class="text-warning">{{ __('lang.refund_pl_col_marketing_clawback') }}</h6>
                        <h4 class="mb-0">{{ number_format($grandCommission, 2) }}</h4>
                        <small class="text-muted">{{ __('lang.refund_pl_direct') }}: {{ number_format($grandDirect, 2) }}
                            | {{ __('lang.refund_pl_network') }}: {{ number_format($grandNetwork, 2) }}</small>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-danger h-100">
                    <div class="card-body">
                        <h6 class="text-danger">{{ __('lang.refund_pl_loss_negative_ec_deduped') }}</h6>
                        <h4 class="mb-0">{{ number_format($grandNegativeEcLoss, 2) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card border-dark h-100">
                    <div class="card-body">
                        <h6 class="text-dark">{{ __('lang.refund_pl_net_approx') }}</h6>
                        <h4 class="mb-0 {{ $grandNetApprox < 0 ? 'text-danger' : 'text-success' }}">{{ number_format($grandNetApprox, 2) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h3 class="mb-0">{{ __('lang.refund_pl_detail_table') }} <span class="dimm">({{ $monthInput }})</span>
                    <span class="text-muted font-weight-normal">— {{ $rows->count() }} {{ __('lang.refund_pl_operations_count') }}</span>
                </h3>
            </div>
            <div class="card-body">
                <p class="small text-muted mb-2">{{ __('lang.refund_pl_final_result_hint') }}</p>
                <div class="table-responsive">
                <table class="table table-bordered table-striped table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('lang.refund_pl_order') }}</th>
                            <th>{{ __('lang.refund_pl_buyer') }}</th>
                            <th>{{ __('lang.refund_pl_entries') }}</th>
                            <th class="text-right">{{ __('lang.refund_pl_col_profit') }}</th>
                            <th class="text-right">{{ __('lang.refund_pl_direct') }}</th>
                            <th class="text-right">{{ __('lang.refund_pl_network') }}</th>
                            <th class="text-right">{{ __('lang.refund_pl_col_marketing_clawback') }}</th>
                            <th class="text-right">{{ __('lang.refund_pl_loss_negative_ec_short') }}</th>
                            <th>{{ __('lang.refund_pl_first_at') }}</th>
                            <th>{{ __('lang.refund_pl_last_at') }}</th>
                            <th class="text-right" title="{{ __('lang.refund_pl_final_result_hint') }}">{{ __('lang.refund_pl_final_net') }}</th>
                            <th title="{{ __('lang.refund_pl_final_result_hint') }}">{{ __('lang.refund_pl_final_result') }}</th>
                            <th>{{ __('lang.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $i => $row)
                            @php
                                $fee = (float) $row->fee_profit;
                                $dir = (float) $row->direct_commission;
                                $networkComm = (float) $row->network_commission;
                                $claw = $dir + $networkComm;
                                $order = $orders->get($row->order_id);
                                $orderNegDup = (float) ($orderNegativeEcLossDisplay[$row->order_id] ?? 0);
                                $finalNet = (float) $row->final_net;
                            @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    @if($order)
                                        <a href="{{ route('site.orders.show', $row->order_id) }}">#{{ $order->public_id ?? $row->order_id }}</a>
                                    @else
                                        {{ $row->order_id }}
                                    @endif
                                </td>
                                <td>
                                    @if($order && $order->user)
                                        {{ $order->user->fullname }} ({{ $order->user->ref_id }})
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ (int) $row->entries_count }}</td>
                                <td class="text-right text-success font-weight-bold">{{ number_format($fee, 2) }}</td>
                                <td class="text-right">{{ number_format($dir, 2) }}</td>
                                <td class="text-right">{{ number_format($networkComm, 2) }}</td>
                                <td class="text-right text-warning font-weight-bold">{{ number_format($claw, 2) }}</td>
                                <td class="text-right text-danger font-weight-bold">
                                    @if($orderNegDup > 0)
                                        {{ number_format($orderNegDup, 2) }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($row->first_refund_at)->format('Y-m-d H:i') }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->last_refund_at)->format('Y-m-d H:i') }}</td>
                                <td class="text-right font-weight-bold {{ $finalNet > 0.000001 ? 'text-success' : ($finalNet < -0.000001 ? 'text-danger' : 'text-secondary') }}">
                                    {{ number_format($finalNet, 2) }}
                                </td>
                                <td>
                                    @if($row->final_result === 'profit')
                                        <span class="badge badge-success">{{ __('lang.refund_pl_result_profit') }}</span>
                                    @elseif($row->final_result === 'loss')
                                        <span class="badge badge-danger">{{ __('lang.refund_pl_result_loss') }}</span>
                                    @else
                                        <span class="badge badge-secondary">{{ __('lang.refund_pl_result_neutral') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.refunds.details', $row->order_id) }}" class="btn btn-sm btn-info">{{ __('lang.refund_pl_view_details') }}</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="14" class="text-center">{{ __('lang.refund_pl_empty_month') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if($rows->isNotEmpty())
                        <tfoot class="font-weight-bold bg-light">
                            <tr>
                                <td colspan="4" class="text-right">{{ __('lang.refund_pl_grand_totals') }}</td>
                                <td class="text-right text-success">{{ number_format($grandFee, 2) }}</td>
                                <td class="text-right">{{ number_format($grandDirect, 2) }}</td>
                                <td class="text-right">{{ number_format($grandNetwork, 2) }}</td>
                                <td class="text-right text-warning">{{ number_format($grandCommission, 2) }}</td>
                                <td class="text-right text-danger" title="{{ __('lang.refund_pl_tfoot_neg_cell') }}">
                                    {{ number_format($grandNegativeEcLoss, 2) }}
                                </td>
                                <td></td>
                                <td></td>
                                <td class="text-right text-muted">—</td>
                                <td class="text-muted">—</td>
                                <td></td>
                            </tr>
                            <tr class="bg-light">
                                <td colspan="14" class="text-center small py-2">
                                    {{ __('lang.refund_pl_final_summary') }}:
                                    <span class="text-success font-weight-bold">{{ __('lang.refund_pl_result_profit') }}: {{ $finalProfitCount }}</span>
                                    <span class="text-muted mx-1">|</span>
                                    <span class="text-danger font-weight-bold">{{ __('lang.refund_pl_result_loss') }}: {{ $finalLossCount }}</span>
                                    <span class="text-muted mx-1">|</span>
                                    <span class="text-secondary font-weight-bold">{{ __('lang.refund_pl_result_neutral') }}: {{ $finalNeutralCount }}</span>
                                </td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
                </div>
            </div>
        </div>

        @if(count($negativeEcUsers) > 0)
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0">{{ __('lang.refund_pl_negative_users_title') }}</h3>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('lang.ir') }}</th>
                                <th>{{ __('lang.fullname') }}</th>
                                <th class="text-right">{{ __('lang.refund_pl_ec_balance') }}</th>
                                <th class="text-right">{{ __('lang.refund_pl_loss_amount') }}</th>
                                <th>{{ __('lang.refund_pl_affected_orders') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($negativeEcUsers as $j => $nu)
                                @php $u = $nu['user']; @endphp
                                <tr>
                                    <td>{{ $j + 1 }}</td>
                                    <td>
                                        @if($u)
                                            <a target="_blank" href="{{ route('users_admin.show', $u->ref_id) }}">{{ $u->ref_id }}</a>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $u ? $u->fullname : '—' }}</td>
                                    <td class="text-right text-danger font-weight-bold">{{ number_format($nu['ec_balance'], 2) }}</td>
                                    <td class="text-right font-weight-bold">{{ number_format($nu['loss_abs'], 2) }}</td>
                                    <td>
                                        @foreach($nu['order_ids'] as $oid)
                                            <a class="mr-1" href="{{ route('admin.refunds.details', $oid) }}">#{{ $oid }}</a>
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
@endsection
