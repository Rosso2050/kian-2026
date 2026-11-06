@extends('layouts.system.master')
@section('title', 'Refund Requests')

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Refund Requests</h4>
        </div>
    </div>

    <div class="card">
        @include('layouts.system.alert')
        <div class="card-body">
            <form action="{{ route('admin.events.refunds.index') }}" method="GET" class="form-inline mb-3">
                <div class="form-group mr-2">
                    <label for="status" class="mr-2">Status:</label>
                    <select name="status" id="status" class="form-control">
                        <option value="pending" {{ request('status', 'pending') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $request)
                            <tr>
                                <td>{{ $request->id }}</td>
                                <td>{{ $request->user->name }} ({{ $request->user->ref_id }})</td>
                                <td>{{ $request->registration->event->name_en }}</td>
                                <td>{{ $request->amount }}</td>
                                <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    @if($request->status == 'pending')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($request->status == 'completed')
                                        <span class="badge badge-success">Completed</span>
                                    @elseif($request->status == 'rejected')
                                        <span class="badge badge-danger">Rejected</span>
                                    @else
                                        <span class="badge badge-secondary">{{ ucfirst($request->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.events.refunds.show', $request->id) }}" class="btn btn-info btn-sm">View & Process</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                {{ $requests->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
@endsection
