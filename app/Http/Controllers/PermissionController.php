<?php
/**
 * Created by PhpStorm.
 * User: Mostafa Mahmoud
 * Date: 9/10/17
 * Time: 4:07 AM
 */

namespace App\Http\Controllers;


use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Entities\UserNode;
use App\Entities\Week;
use App\Repositories\PermissionRepository;
use App\Repositories\RoleRepository;
use App\Repositories\UserRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;

class PermissionController extends Controller
{
    protected $user;
    protected $perm;
    protected $role;

    public function __construct(
        UserRepository $userRepository

    )
    {
        $this->user = $userRepository;

    }

    public function index()
    {
        $roles = Role::all();
        $permissions = Permission::all();

        return view('system.permissions.index')
            ->with('roles', $roles)
            ->with('permissions', $permissions)
            ->with('title', 'Roles & Permissions');
    }

    public function user_perms($id)
    {
        $user = $this->user->find($id);

        $roles = $user
            ->roles()
            ->with('permissions')
            ->get();


        $inherited_perms = $roles->flatMap(function ($item) {
            return $item->permissions;
        });

        $assigned_perms = $user->permissions;

        return view('system.permissions.user_perms')
            ->with('title', $user->ref_id . ': Permissions')
            ->with('user', $user)
            ->with('roles', $roles)
            ->with('all_roles', Role::all())
            ->with('all_perms', Permission::all())
            ->with('inherited_perms', $inherited_perms)
            ->with('assigned_perms', $assigned_perms);


    }

    public function addRole(Request $request, $id)
    {
        $user = $this->user->find($id);
        $role = $this->role->find($request->roleID);

        if ($user->roles()->where('roleID', $role->ID)->first())
            return redirect()->back()->withAlertDanger('User Already has Role!');

        $user->roles()->attach($role);

        if ($user->roles()->where('roleID', $role->ID)->first())
            return redirect()->back()->withAlertSuccess('Role Added!');
        else
            return redirect()->back()->withAlertDanger('Error!');

    }

    public function deleteRole(Request $request, $id)
    {
        $user = $this->user->find($id);

        $role = $user->roles()
            ->where('roleID', $request->roleID)
            ->first();


        if (!$role)
            return redirect()->back()->withAlertDanger('Something went wrong!');

        if ($role->pivot->delete())
            return redirect()->back()->withAlertSuccess('Role Removed!');
        else
            return redirect()->back()->withAlertDanger('Error?!');

    }

    public function addPermission(Request $request, $id)
    {
        $user = $this->user->find($id);
        $perm = $this->perm->find($request->permID);

        if ($user->specialPermissions()
            ->where('permID', $request->permID)
            ->first())
            return redirect()->back()->withAlertDanger('Already has Permission.');

        $user->specialPermissions()->attach($perm, ['value' => 1]);

        if ($user->specialPermissions()
            ->where('permID', $request->permID)
            ->first())
            return redirect()->back()->withAlertSuccess('Permission Added!');
        else
            return redirect()->back()->withAlertDanger('Error!');


    }

    public function togglePermission(Request $request, $id)
    {
        $user = $this->user->find($id);
        $perm = $user->specialPermissions()
            ->where('permID', $request->permID)
            ->first();

        if (!$perm)
            return redirect()->back()->withAlertDanger('Something went wrong!');

        if ($perm->pivot->value == 1)
            $perm->pivot->value = 0;
        else
            $perm->pivot->value = 1;

        if ($perm->pivot->save())
            return redirect()->back()->withAlertSuccess('Status changed!');
        else
            return redirect()->back()->withAlertDanger('Error?!');

    }

    public function role_users($id)
    {
        $role = Role::find($id);
        $users = $role->users()->paginate();

        return view('system.permissions.users_table')
            ->with('role', $role)
            ->with('users', $users)
            ->with('type', 'roles')
            ->with('title', $role->roleName . ' Role');

    }

    public function perm_users($id)
    {
        $permission = Permission::find($id);
        $users = $permission->users()
            ->with('specialPermissions')
            ->paginate();

        return view('system.permissions.users_table')
            ->with('permission', $permission)
            ->with('users', $users)
            ->with('type', 'perms')
            ->with('title', $permission->permName . ' Permission');

    }
}