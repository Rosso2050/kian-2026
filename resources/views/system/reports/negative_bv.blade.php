@extends('layouts.system.master')
@section('title', 'Negative BV Accounts')
@section('content')
<div class="card">
    <div class="card-header">
        <h3>Accounts with Negative BV Nodes</h3>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Ref ID</th>
                    <th>Negative Nodes</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $user->fullname }}</td>
                        <td>{{ $user->ref_id }}</td>
                        <td>
                            <ul>
                            @foreach($user->nodes as $node)
                                @if($node->bv && ($node->bv->bv_left < 0 || $node->bv->bv_right < 0 || $node->bv->total_bv_left < 0 || $node->bv->total_bv_right < 0))
                                    <li>
                                        Node {{ $node->id }} (00{{ $node->name }}):
                                        L: {{ $node->bv->bv_left }} (Total: {{ $node->bv->total_bv_left }}) /
                                        R: {{ $node->bv->bv_right }} (Total: {{ $node->bv->total_bv_right }})
                                    </li>
                                @endif
                            @endforeach
                            </ul>
                        </td>
                        <td>
                            <a href="{{ route('users_admin.show', $user->ref_id) }}" class="btn btn-primary btn-sm" target="_blank">View User</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
