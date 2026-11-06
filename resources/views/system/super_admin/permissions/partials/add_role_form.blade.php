<form action="{{route('super_admin.user.role.add', ['id'=>$user->id])}}" method="post">
    <div class="form-group">
        <label for="roles">Roles</label>
        <select name="roleID" id="roles" class="form-control">
                @foreach($roles as $role)
                    <option value="{{$role->ID}}">{{$role->roleName}}</option>
                @endforeach
            </select>
    </div>
    <div class="form-group">
        <button type="submit" class="btn btn-primary">Add</button>
    </div>
</form>