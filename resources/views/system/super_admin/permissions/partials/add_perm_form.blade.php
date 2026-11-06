<form action="{{route('super_admin.user.permission.add', ['id'=>$user->id])}}" method="post">
    <div class="form-group">
        <label for="permissions">Permissions</label>
        <select name="permID" id="permissions" class="form-control">
            @foreach($perms as $perm)
                <option value="{{$perm->ID}}">{{$perm->permName}}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <button type="submit" class="btn btn-primary">Add</button>
    </div>
</form>