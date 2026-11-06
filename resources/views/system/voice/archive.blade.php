@extends('layouts.system.master')
@section('title', 'Archived Users')
@section('styles')
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">Archived Voice Recordings</h4>
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <form action="{{ route('admin.voice.archive') }}" method="GET" class="form-inline">
                        <input type="text" name="search" class="form-control mr-2" placeholder="Search User (Name, IR, Mobile)" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-info">Search</button>
                    </form>
                </div>
            </div>

 

            <h4 class="card-title mt-3">Archived Users</h4>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Mobile</th>
                            <th>Archived At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($archivedUsers as $index => $item)
                            <tr>
                                <td>{{ $archivedUsers->firstItem() + $index }}</td>
                                <td>
                                    <a target="_blank" href="{{ route('users_admin.profile', $item->user_id) }}">
                                        {{ $item->user->fullname }}
                                    </a>
                                </td>
                                <td>{{ $item->user->mobile }}</td>
                                <td>{{ $item->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    <form action="{{ route('admin.voice.remove_from_archive', $item->user_id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to remove this user from archive?')">Remove</button>
                                    </form>

                                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#uploadModal{{$item->user_id}}">
                                        Upload
                                    </button>

                                    <div class="modal fade" id="uploadModal{{$item->user_id}}" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Upload Recording for {{ $item->user->fullname }}</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form action="{{ route('admin.voice.upload', $item->user_id) }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="form-group">
                                                            <label>Select Recording File</label>
                                                            <input type="file" name="recording" class="form-control" accept="audio/*,video/webm" required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-warning text-dark" data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-success">Upload</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No archived users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $archivedUsers->appends(['search' => request('search'), 'page' => request('page')])->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
