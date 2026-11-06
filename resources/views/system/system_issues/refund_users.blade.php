@extends('layouts.system.master')
@section('title', __('lang.refund_users_system_issues'))
@section('styles')
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">
                <i class="fa fa-undo"></i> {{ __('lang.refund_users_system_issues') }}
            </h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('be.system-issues.index') }}" class="btn btn-secondary mr-1">
                <i class="fa fa-list"></i> {{ __('lang.all_issues') }}
            </a>
            @can('الاسترجاع')
                <a href="{{ route('admin.refund_users.index') }}" class="btn btn-outline-info mr-1">
                    <i class="fa fa-users"></i> {{ __('lang.refund_users') }}
                </a>
            @endcan
            <a href="{{ route('be.system-issues.create') }}" class="btn btn-success">
                <i class="fa fa-plus"></i> {{ __('lang.create') }} {{ __('lang.new') }} {{ __('lang.system_issue') }}
            </a>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <div class="alert alert-info d-flex align-items-center mb-3">
                <i class="fa fa-info-circle fa-2x mr-3 text-info"></i>
                <div>
                    <strong>{{ __('lang.refund_users_issues') }}:</strong>
                    <span>{{ __('lang.refund_users_issues_intro') }}</span>
                    <span class="badge badge-primary ml-2">{{ $systemIssues->total() }}</span>
                </div>
            </div>

            <!-- Advanced Filter Form -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card border">
                        <div class="card-header bg-light">
                            <h5 class="card-title mb-0">
                                <i class="fa fa-filter"></i> {{ __('lang.advanced_search_filters') }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('be.system-issues.refund-users') }}" method="GET">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="status">{{ __('lang.status') }}</label>
                                            <select name="status" id="status" class="form-control">
                                                <option value="">All Statuses</option>
                                                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>{{ __('lang.new') }}</option>
                                                <option value="solved" {{ request('status') == 'solved' ? 'selected' : '' }}>{{ __('lang.solved') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="user_ref_id">User Ref ID</label>
                                            <input type="text" name="user_ref_id" id="user_ref_id" class="form-control"
                                                   value="{{ request('user_ref_id') }}" placeholder="{{ __('lang.search_by_user_ref_id') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="leader_search">{{ __('lang.leader_search') }}</label>
                                            <input type="text" name="leader_search" id="leader_search" class="form-control"
                                                   value="{{ request('leader_search') }}" placeholder="{{ __('lang.search_by_leader_name_or_ref_id') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="team_id">{{ __('lang.team') }}</label>
                                            <select name="team_id" id="team_id" class="form-control">
                                                <option value="">{{ __('lang.all_teams') }}</option>
                                                @foreach($teams as $team)
                                                    <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>
                                                        {{ $team->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="date_from">Date From</label>
                                            <input type="date" name="date_from" id="date_from" class="form-control"
                                                   value="{{ request('date_from') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="date_to">Date To</label>
                                            <input type="date" name="date_to" id="date_to" class="form-control"
                                                   value="{{ request('date_to') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="issue_reason">{{ __('lang.issue_reason') }}</label>
                                            <select name="issue_reason" id="issue_reason" class="form-control">
                                                <option value="">{{ __('lang.all_reasons') }}</option>
                                                <option value="عقود" {{ request('issue_reason') == 'عقود' ? 'selected' : '' }}>{{ __('lang.issue_reason_contracts') }}</option>
                                                <option value="كورس" {{ request('issue_reason') == 'كورس' ? 'selected' : '' }}>{{ __('lang.issue_reason_course') }}</option>
                                                <option value="منتجات" {{ request('issue_reason') == 'منتجات' ? 'selected' : '' }}>{{ __('lang.issue_reason_products') }}</option>
                                                <option value="شحن" {{ request('issue_reason') == 'شحن' ? 'selected' : '' }}>{{ __('lang.issue_reason_shipping') }}</option>
                                                <option value="الكوتش" {{ request('issue_reason') == 'الكوتش' ? 'selected' : '' }}>{{ __('lang.issue_reason_coach') }}</option>
                                                <option value="العمولات" {{ request('issue_reason') == 'العمولات' ? 'selected' : '' }}>{{ __('lang.issue_reason_commissions') }}</option>
                                                <option value="مش عاوز يكمل شغل" {{ request('issue_reason') == 'مش عاوز يكمل شغل' ? 'selected' : '' }}>{{ __('lang.issue_reason_not_continue_work') }}</option>
                                                <option value="أخرى" {{ request('issue_reason') == 'أخرى' ? 'selected' : '' }}>{{ __('lang.issue_reason_other') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="problem_details">Problem Details</label>
                                            <input type="text" name="problem_details" id="problem_details" class="form-control"
                                                   value="{{ request('problem_details') }}" placeholder="{{ __('lang.search_in_description_or_solution') }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 text-center">
                                        <button type="submit" class="btn btn-primary px-4">
                                            <i class="fa fa-search"></i> {{ __('lang.search') }}
                                        </button>
                                        <a href="{{ route('be.system-issues.refund-users') }}" class="btn btn-warning px-4 ml-2">
                                            <i class="fa fa-refresh"></i> Reset All Filters
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Issues Table -->
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>{{ __('lang.id') }}</th>
                            <th>{{ __('lang.user') }}</th>
                            <th>{{ __('lang.leader') }}</th>
                            <th>{{ __('lang.team') }}</th>
                            <th>{{ __('lang.issue_description') }}</th>
                            <th>{{ __('lang.status') }}</th>
                            <th>Created At</th>
                            <th>{{ __('lang.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($systemIssues as $issue)
                            <tr>
                                <td>{{ $issue->id }}</td>
                                <td>
                                    @if($issue->user)
                                        <strong>{{ $issue->user->fullname }}</strong><br>
                                        <small class="text-muted">Ref ID: {{ $issue->user->ref_id }}</small><br>
                                        @can('الاسترجاع')
                                            <a href="{{ route('admin.refund_users.show', $issue->user->id) }}" target="_blank"
                                               class="badge badge-warning text-dark mt-1" title="{{ __('lang.refund_users') }}">
                                                <i class="fa fa-undo"></i> {{ __('lang.refund_users') }}
                                            </a>
                                        @else
                                            <span class="badge badge-warning text-dark mt-1">
                                                <i class="fa fa-undo"></i> {{ __('lang.refund_users') }}
                                            </span>
                                        @endcan
                                    @else
                                        <span class="text-danger">User not found</span>
                                    @endif
                                </td>
                                <td>
                                    @if($issue->leader)
                                        <strong>{{ $issue->leader->fullname }}</strong><br>
                                        <small class="text-muted">Ref ID: {{ $issue->leader->ref_id }}</small>
                                    @else
                                        <span class="text-muted">{{ __('lang.no_leader') }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($issue->team)
                                        <span class="badge badge-info">{{ $issue->team->title }}</span>
                                    @else
                                        <span class="text-muted">{{ __('lang.no_team') }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="description-preview">
                                        {{ Str::limit($issue->description, 100) }}
                                    </div>
                                </td>
                                <td>
                                    @if($issue->status == 'new')
                                        <span class="badge badge-warning">{{ __('lang.new') }}</span>
                                    @else
                                        <span class="badge badge-success">{{ __('lang.solved') }}</span>
                                    @endif
                                </td>
                                <td>{{ $issue->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('be.system-issues.show', $issue->id) }}"
                                           class="btn btn-info btn-sm" title="{{ __('lang.view') }} {{ __('lang.issue_details') }}">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="{{ route('be.system-issues.edit', $issue->id) }}"
                                           class="btn btn-primary btn-sm" title="{{ __('lang.edit') }} {{ __('lang.system_issue') }}">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        @if($issue->status == 'new')
                                            <button type="button" class="btn btn-success btn-sm"
                                                    onclick="markAsSolved({{ $issue->id }})" title="Mark as Solved">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        @endif
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteIssue({{ $issue->id }})" title="{{ __('lang.delete') }} {{ __('lang.system_issue') }}">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fa fa-info-circle fa-2x text-muted mb-2 d-block"></i>
                                    {{ __('lang.no_system_issues_found') }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $systemIssues->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
function markAsSolved(issueId) {
    if (confirm('{{ __('lang.confirm_mark_solved') }}')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("be.system-issues.mark-solved", ":id") }}'.replace(':id', issueId);

        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        document.body.appendChild(form);
        form.submit();
    }
}

function deleteIssue(issueId) {
    if (confirm('{{ __('lang.confirm_delete_issue') }}')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("be.system-issues.destroy", ":id") }}'.replace(':id', issueId);

        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        var methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        form.appendChild(methodField);

        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
