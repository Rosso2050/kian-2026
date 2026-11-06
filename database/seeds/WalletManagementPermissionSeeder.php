<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Entities\User;

class WalletManagementPermissionSeeder extends Seeder
{
    public function run()
    {
        $name = 'ادارة المحافظ والبنوك';

        Permission::firstOrCreate([
            'name' => $name,
            'guard_name' => 'web',
        ]);

        $admin = User::find(ADMINUID);
        if ($admin) {
            $admin->givePermissionTo($name);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
