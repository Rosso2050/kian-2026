<div class="box box-solid">
    <div class="box-header">
        <h3 class="box-title">Roles</h3>
    </div>
    <div class="box-body">
        @if(isset($roles))
            <table class="table table-bordered table-hover">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Permissions</th>
                    <th>Users</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($roles as $role)
                    <tr>
                        <td>{{$role->ID}}</td>
                        <td>{{$role->roleName}}</td>
                        <td>{{$role->permissions->implode('permName', ', ')}}</td>
                        <td>{{$role->users()->count()}}</td>
                        <td><a href="{{route('super_admin.role.users', ['id'=>$role->ID])}}">view</a></td>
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
