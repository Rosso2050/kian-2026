<table class="table table-bordered table-hover">
    <thead>
    <tr>
        <th>Id</th>
        <th>Role</th>
        <th>Date</th>
        <th>Action</th>
    </tr>
    </thead>
    <tbody>
    @foreach($roles as $role)
        <tr>
            <td>{{$role->ID}}</td>
            <td>{{$role->roleName}}</td>
            <td>@datetime(\Carbon\Carbon::parse($role->pivot->addDate))</td>
            <td>
                <form action="{{route('super_admin.user.role.delete', ['id'=>$user->id])}}" method="post">
                    <input type="hidden" name="roleID" value="{{$role->ID}}">
                    <button class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>