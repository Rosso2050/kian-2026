@extends('layouts.system.master')
@section('title', __('lang.granted_followers_report'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
@include('layouts.system.alert')
<div class="row page-titles">
    <div class="col-md-8 align-self-center">
        <h3 class="text-themecolor">@lang('lang.granted_followers_report') ({{ $data->total() }})</h3>
    </div>
    <div class="col-md-4 text-right">
        <a href="{{ route('admin.followers.index') }}" class="btn btn-secondary btn-sm">@lang('lang.back')</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.followers.granted') }}" class="mb-3">
            <div class="row">
                <div class="col-md-2">
                    <label>@lang('lang.date_from')</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="col-md-2">
                    <label>@lang('lang.date_to')</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div class="col-md-2">
                    <label>@lang('lang.owner') IR</label>
                    <input type="text" name="owner_ref" class="form-control" value="{{ request('owner_ref') }}">
                </div>
                <div class="col-md-2">
                    <label>@lang('lang.fullname')</label>
                    <input type="text" name="name" class="form-control" value="{{ request('name') }}">
                </div>
                <div class="col-md-2">
                    <label>@lang('lang.mobile')</label>
                    <input type="text" name="mobile" class="form-control" value="{{ request('mobile') }}">
                </div>
                <div class="col-md-2" style="padding-top:28px;">
                    <button type="submit" class="btn btn-secondary">@lang('lang.filter')</button>
                    <a href="{{ route('admin.followers.granted') }}" class="btn btn-light">@lang('lang.reset')</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table" id="grantedTable">
                <thead>
                <tr>
                    <th>#</th>
                    <th>@lang('lang.date')</th>
                    <th>@lang('lang.owner')</th>
                    <th>@lang('lang.granted_by')</th>
                    <th>@lang('lang.fullname')</th>
                    <th>@lang('lang.mobile')</th>
                    <th>@lang('lang.country')</th>
                    <th>@lang('lang.governorate')</th>
                    <th>@lang('lang.city')</th>
                    <th>@lang('lang.value')</th>
                </tr>
                </thead>
                <tbody>
                @foreach($data as $index => $dist)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ optional($dist->created_at)->format('Y-m-d H:i') }}</td>
                        <td>
                            @if($dist->Owner)
                                {{ $dist->Owner->fullname }} [{{ $dist->Owner->ref_id }}]
                            @endif
                        </td>
                        <td>
                            @if($dist->GrantedBy)
                                {{ $dist->GrantedBy->fullname }} [{{ $dist->GrantedBy->ref_id }}]
                            @endif
                        </td>
                        <td>{{ optional($dist->Follower)->fullname }}</td>
                        <td>{{ optional($dist->Follower)->mobile }}</td>
                        <td>{{ optional(optional($dist->Follower)->Country)['name_'.app()->getLocale()] ?? optional(optional($dist->Follower)->Country)->name_ar ?? '-' }}</td>
                        <td>{{ optional(optional($dist->Follower)->Governorate)->name ?? (app()->getLocale() == 'en' ? (optional(optional($dist->Follower)->Governorate)->name_en ?: optional(optional($dist->Follower)->Governorate)->name) : optional(optional($dist->Follower)->Governorate)->name) ?? optional(optional($dist->Follower)->City)->name_ar ?? '-' }}</td>
                        <td>{{ optional(optional($dist->Follower)->City)['name_'.app()->getLocale()] ?? optional(optional($dist->Follower)->City)->name_ar ?? '-' }}</td>
                        <td>0</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <nav>{{ $data->links() }}</nav>
        </div>
    </div>
</div>
@endsection
@section('scripts')
@include('layouts.system.modals.partials.dt_script')
<script>
    $(function () {
        $('#grantedTable').dataTable({ dom: 'Bfrtip', paging: false, bSort: false });
    });
</script>
@endsection
