@if(isset($user))
    <div id="user-permissions" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
        <header class="auth-header">
            <h4>
                <i class="fa fa-server"></i>
                Permissions
                <hr>
            </h4>
        </header>
        <div>
            <table class="table table-bordered table-striped">
                <tbody>
                <tr>
                    <td>Roles</td>
                    <td class="text-capitalize">{{$user->roles->implode('roleName', ', ')}}</td>
                </tr>
                <tr>
                    <td>Special Permissions</td>
                    <td class="text-capitalize">{{$user->specialPermissions->implode('permName', ', ')}}</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endif