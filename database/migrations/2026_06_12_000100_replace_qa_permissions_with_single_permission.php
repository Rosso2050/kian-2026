<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;

class ReplaceQaPermissionsWithSinglePermission extends Migration
{
    protected $oldPermissions = [
        'qa.view',
        'qa.manage',
        'qa.upload_recordings',
        'qa.answer_questions',
        'qa.settings',
        'qa.reports',
    ];

    protected $newPermission = 'ضمان الجودة';

    public function up()
    {
        if (!Schema::hasTable('permissions')) {
            return;
        }

        $newPermission = Permission::firstOrCreate([
            'name' => $this->newPermission,
            'guard_name' => 'web',
        ]);

        $oldPermissionIds = Permission::whereIn('name', $this->oldPermissions)->pluck('id')->toArray();
        if (empty($oldPermissionIds)) {
            return;
        }

        $permissionTable = config('permission.table_names.permissions', 'permissions');
        $modelHasPermissionsTable = config('permission.table_names.model_has_permissions', 'model_has_permissions');
        $roleHasPermissionsTable = config('permission.table_names.role_has_permissions', 'role_has_permissions');
        $permissionPivotKey = config('permission.column_names.permission_pivot_key') ?: 'permission_id';
        $modelMorphKey = config('permission.column_names.model_morph_key') ?: 'model_id';
        $rolePivotKey = config('permission.column_names.role_pivot_key') ?: 'role_id';

        if (Schema::hasTable($modelHasPermissionsTable)) {
            $modelAssignments = DB::table($modelHasPermissionsTable)
                ->whereIn($permissionPivotKey, $oldPermissionIds)
                ->select($modelMorphKey, 'model_type')
                ->distinct()
                ->get();

            foreach ($modelAssignments as $assignment) {
                $exists = DB::table($modelHasPermissionsTable)
                    ->where($permissionPivotKey, $newPermission->id)
                    ->where($modelMorphKey, $assignment->{$modelMorphKey})
                    ->where('model_type', $assignment->model_type)
                    ->exists();

                if (!$exists) {
                    DB::table($modelHasPermissionsTable)->insert([
                        $permissionPivotKey => $newPermission->id,
                        $modelMorphKey => $assignment->{$modelMorphKey},
                        'model_type' => $assignment->model_type,
                    ]);
                }
            }

            DB::table($modelHasPermissionsTable)
                ->whereIn($permissionPivotKey, $oldPermissionIds)
                ->delete();
        }

        if (Schema::hasTable($roleHasPermissionsTable)) {
            $roleAssignments = DB::table($roleHasPermissionsTable)
                ->whereIn($permissionPivotKey, $oldPermissionIds)
                ->select($rolePivotKey)
                ->distinct()
                ->get();

            foreach ($roleAssignments as $assignment) {
                $exists = DB::table($roleHasPermissionsTable)
                    ->where($permissionPivotKey, $newPermission->id)
                    ->where($rolePivotKey, $assignment->{$rolePivotKey})
                    ->exists();

                if (!$exists) {
                    DB::table($roleHasPermissionsTable)->insert([
                        $permissionPivotKey => $newPermission->id,
                        $rolePivotKey => $assignment->{$rolePivotKey},
                    ]);
                }
            }

            DB::table($roleHasPermissionsTable)
                ->whereIn($permissionPivotKey, $oldPermissionIds)
                ->delete();
        }

        DB::table($permissionTable)
            ->whereIn('id', $oldPermissionIds)
            ->delete();
    }

    public function down()
    {
        if (!Schema::hasTable('permissions')) {
            return;
        }

        foreach ($this->oldPermissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        Permission::where('name', $this->newPermission)->delete();
    }
}
