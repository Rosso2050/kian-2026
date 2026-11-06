@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Roles</h3>
            </div>
            <div class="box-body">
                @include("system.permissions.partials.user_roles_table")
            </div>
        </div>
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Add Roles</h3>
            </div>
            <div class="box-body">
                @include("system.permissions.partials.add_role_form", ['roles'=>$all_roles])
            </div>
        </div>
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Inherited Permissions</h3>
            </div>
            <div class="box-body">
                <table class="table table-bordered table-hover">
                    <thead>
                    <tr>
                        <th>Id</th>
                        <th>Permission</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($inherited_perms as $inherited_perm)
                        <tr>
                            <td>{{$inherited_perm->ID}}</td>
                            <td>{{$inherited_perm->name}}</td>
                            <td>{{$inherited_perm->pivot->value==1?"ON":"OFF"}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Assigned Permissions</h3>
            </div>
            <div class="box-body">
                @include("system.permissions.partials.user_perms_table")
            </div>
        </div>
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Add Permissions</h3>
            </div>
            <div class="box-body">
                @include("system.permissions.partials.add_perm_form", ['perms'=>$all_perms])
            </div>
        </div>

    </section>
@endsection