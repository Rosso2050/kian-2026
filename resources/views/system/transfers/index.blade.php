@extends('layouts.system.master')
@section('title', __('lang.transfers_management'))

@section('content')
    <section class="content">
        @include('layouts.system.alert')

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                <h3 class="mb-0">{{ __('lang.transfers_management') }}</h3>
                <a href="{{ route('admin.transfers.create') }}" class="btn btn-success btn-sm">
                    <i class="fa fa-plus"></i> {{ __('lang.transfer_add') }}
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.transfers.index') }}" method="GET" class="row">
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.transfer_from') }} (IR / Mobile)</label>
                        <input type="text" name="from_user" class="form-control" value="{{ request('from_user') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.transfer_to') }} (IR / Mobile)</label>
                        <input type="text" name="to_user" class="form-control" value="{{ request('to_user') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>From ID</label>
                        <input type="number" name="from_id" class="form-control" value="{{ request('from_id') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>To ID</label>
                        <input type="number" name="to_id" class="form-control" value="{{ request('to_id') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.affecting') }}</label>
                        <input type="text" name="affecting" class="form-control" value="{{ request('affecting') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>ID / TransId</label>
                        <input type="text" name="trans_id" class="form-control" value="{{ request('trans_id') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.amount') }} Min</label>
                        <input type="number" step="0.01" name="amount_min" class="form-control" value="{{ request('amount_min') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>{{ __('lang.amount') }} Max</label>
                        <input type="number" step="0.01" name="amount_max" class="form-control" value="{{ request('amount_max') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>From Date</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>To Date</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="form-group col-md-2">
                        <label>Hide</label>
                        <select name="hide" class="form-control">
                            <option value="">{{ __('lang.all') }}</option>
                            <option value="0" {{ request('hide') === '0' ? 'selected' : '' }}>0</option>
                            <option value="1" {{ request('hide') === '1' ? 'selected' : '' }}>1</option>
                            <option value="2" {{ request('hide') === '2' ? 'selected' : '' }}>2</option>
                        </select>
                    </div>
                    <div class="form-group col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">{{ __('lang.filter') }}</button>
                        <a href="{{ route('admin.transfers.index') }}" class="btn btn-secondary">{{ __('lang.reset') }}</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div class="card"><div class="card-body">
                    <strong>{{ __('lang.total') }}:</strong> {{ number_format($totals['count']) }}
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card"><div class="card-body">
                    <strong>{{ __('lang.amount') }}:</strong> {{ number_format($totals['amount'], 2) }}
                </div></div>
            </div>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>TransId</th>
                        <th>{{ __('lang.transfer_from') }}</th>
                        <th>{{ __('lang.transfer_to') }}</th>
                        <th>{{ __('lang.amount') }}</th>
                        <th>BV</th>
                        <th>{{ __('lang.affecting') }}</th>
                        <th>{{ __('lang.date') }}</th>
                        <th>{{ __('lang.actions') }}</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($transfers as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td><small>{{ $item->transId }}</small></td>
                            <td>
                                @if($item->fromUser)
                                    <strong>{{ $item->fromUser->ref_id }}</strong><br>
                                    <small>{{ $item->fromUser->mobile }} — {{ $item->fromUser->fullname }}</small>
                                @elseif((int)$item->fromId === 0)
                                    <span class="badge badge-secondary">System (0)</span>
                                @else
                                    #{{ $item->fromId }}
                                @endif
                            </td>
                            <td>
                                @if($item->to)
                                    <strong>{{ $item->to->ref_id }}</strong><br>
                                    <small>{{ $item->to->mobile }} — {{ $item->to->fullname }}</small>
                                @elseif((int)$item->toId === 0)
                                    <span class="badge badge-secondary">System (0)</span>
                                @else
                                    #{{ $item->toId }}
                                @endif
                            </td>
                            <td>{{ number_format((float)$item->cashAmount, 2) }}</td>
                            <td>{{ number_format((float)$item->BvAmount, 2) }}</td>
                            <td><small>{{ $item->affecting ?: '—' }}</small></td>
                            <td>{{ $item->timestamp }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.transfers.edit', $item->id) }}" class="btn btn-sm btn-info">{{ __('lang.edit') }}</a>
                                <form action="{{ route('admin.transfers.destroy', $item->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('{{ __('lang.transfer_delete_confirm') }}');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger">{{ __('lang.delete') }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">{{ __('lang.no_data') }}</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
                {{ $transfers->links() }}
            </div>
        </div>
    </section>
@endsection
