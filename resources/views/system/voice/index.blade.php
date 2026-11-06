@extends('layouts.system.master')
@section('title', 'User Voice Recordings')
@section('styles')
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css" rel="stylesheet">
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">User Voice Recordings</h4>
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <form action="{{ route('admin.voice.index') }}" method="GET" class="form-inline">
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
                            <th>Mobile</th>
                            <th>Recording</th>
                            <th>Duration</th>
                            <th>Date</th>
                            <th>Visibility</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recordings as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <a target="_blank" href="{{ route('users_admin.show', $item->user->ref_id) }}">
                                        {{ $item->user->fullname }}
                                    </a>
                                </td>
                                <td>{{ $item->user->mobile }}</td>
                                <td>
                                    <audio controls src="{{ asset('uploads/voice_recordings/' . $item->file_path) }}" style="width: 250px;"></audio>
                                </td>
                                <td>{{ $item->duration ? $item->duration . ' sec' : '-' }}</td>
                                <td>{{ $item->created_at->format('Y-m-d H:i') }}</td>
                                <td>
                                    @if($item->is_visible)
                                        <span class="badge badge-success">Visible</span>
                                    @else
                                        <span class="badge badge-secondary">Hidden</span>
                                    @endif
                                </td>
                                <td>
                                    @if($item->user->archiveVoice)
                                        <form action="{{ route('admin.voice.remove_from_archive', $item->user_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Unarchive</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.voice.add_to_archive', $item->user_id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm">Archive</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.voice.toggle_visibility', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn {{ $item->is_visible?'btn-info':'btn-danger'}} btn-sm">
                                            {{ $item->is_visible ? 'Hide' : 'Show' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $recordings->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
