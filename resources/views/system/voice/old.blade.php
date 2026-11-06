@extends('layouts.system.master')
@section('title', 'Users Registered Before 2026-01-06 Without Recordings')
@section('styles')
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Users Registered Before 2026-01-06 Without Recordings</h4>
        </div>
        <div class="col-md-7 text-right">
            <a href="{{ route('admin.voice.index') }}" class="btn btn-warning text-dark">All Recordings</a>
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-8">
                    <form action="{{ route('admin.voice.old') }}" method="GET" class="form-inline">
                        <input type="text" name="search" class="form-control mr-2" placeholder="Search User (Name, IR, Mobile)" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-info">Search</button>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>IR</th>
                        <th>Mobile</th>
                        <th>Upload Recording</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>
                                <a target="_blank" href="{{ route('users_admin.show', $user->ref_id) }}">
                                    {{ $user->fullname }}
                                </a>
                            </td>
                            <td>{{ $user->ref_id }}</td>
                            <td>{{ $user->mobile }}</td>
                            <td style="min-width: 450px;">
                                <div class="d-flex align-items-center">
                                    <form action="{{ route('admin.voice.upload', $user->id) }}" method="POST" enctype="multipart/form-data" class="form-inline mr-3">
                                        @csrf
                                        <input type="file" name="recording" class="form-control mr-2" accept="audio/*,video/webm" required>
                                        <button type="submit" class="btn btn-success">Upload</button>
                                    </form>
                                    <form action="{{ route('admin.voice.add_to_archive', $user->id) }}" method="POST" class="form-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-warning text-dark" onclick="return confirm('Are you sure you want to archive this user without a recording?')">Archive</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">All users have recordings.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $users->appends(['search' => request('search')])->links() }}
            </div>
        </div>
    </div>
@endsection
