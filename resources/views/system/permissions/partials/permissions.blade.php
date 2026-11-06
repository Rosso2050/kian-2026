<div class="box box-solid">
    <div class="box-header">
        <h3 class="box-title">Assigned Permissions</h3>
    </div>
    <div class="box-body">
        @if(isset($permissions))
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Key</th>
                    <th>Roles</th>
                    <th>Users</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($permissions as $permission)
                    <tr>
                        <td>{{$permission->ID}}</td>
                        <td>{{$permission->permName}}</td>
                        <td>{{$permission->permKey}}</td>
                        <td>{{$permission->roles->implode('roleName', ', ')}}</td>
                        <td>{{$permission->users()->count()}}</td>
                        <td><a href="{{route('super_admin.permission.users', ['id'=>$permission->ID])}}">view</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @else
            <div class="callout callout-info">
                Nothing to show.
            </div>
        @endif
    </div>
</div>
