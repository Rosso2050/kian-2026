<table class="table table-bordered table-hover">
    <thead>
    <tr>
        <th>Id</th>
        <th>Permission</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    @foreach($assigned_perms as $assigned_perm)
        <tr>
            <td>{{$assigned_perm->ID}}</td>
            <td>{{$assigned_perm->permName}}</td>
            <td>{{$assigned_perm->pivot->value?'ON':'OFF'}}</td>
            <td>@datetime(\Carbon\Carbon::parse($assigned_perm->pivot->addDate))</td>
            <td>
                <form method="post" action="{{route('super_admin.user.permission.toggle', ['id'=>$user->id])}}">
                    <input type="hidden" name="permID" value="{{$assigned_perm->ID}}">
                    @if($assigned_perm->pivot->value)
                        <button class="text-danger btn-sm btn-simple">TURN OFF</button>
                    @else
                        <button class="text-success btn-sm btn-simple">TURN ON</button>
                    @endif
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
