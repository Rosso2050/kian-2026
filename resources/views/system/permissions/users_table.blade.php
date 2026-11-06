@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Users</h3>
            </div>
            <div class="box-body">
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ref ID</th>
                        <th>Name</th>
                        <th>Roles</th>
                        @if($type == 'perms')
                            <th>Status</th>
                            <th>Action</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{$user->id}}</td>
                            <td>
                                <a href="{{route("super_admin.user.permissions", ['id'=>$user->id])}}">{{$user->ref_id}}</a>
                            </td>
                            <td>{{$user->fullname}}</td>
                            <td>{{$user->roles->implode('roleName', ', ')}}</td>

                            @if($type == 'perms')
                                <td>{{$user
                                ->specialPermissions
                                ->where('ID','=', $permission->ID)
                                ->first()
                                ->pivot
                                ->value==1?'ON':'OFF'}}</td>
                                <td>
                                    <form method="post"
                                          action="{{route('super_admin.user.permission.toggle', ['id'=>$user->id])}}">
                                        <input type="hidden" name="permID" value="{{$permission->ID}}">
                                        @if($user
                                ->specialPermissions
                                ->where('ID', $permission->ID)
                                ->first()
                                ->pivot
                                ->value==1)
                                            <button class="text-danger btn-sm btn-simple">TURN OFF</button>
                                        @else
                                            <button class="text-success btn-sm btn-simple">TURN ON</button>
                                        @endif
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                {{$users->links()}}
            </div>
        </div>
    </section>
@endsection