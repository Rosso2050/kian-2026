<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use App\Entities\User;

class AdminGranularPermissionsSeeder extends Seeder
{
    public function run()
    {
        $names = [
            'الاسترجاع',
            'الكورسات المسجلة',
            'الفعاليات',
            'التصنيفات',
            'تقرير المخزن',
            'تقرير فرق العمولات',
            'التسجيلات الصوتية',
            'ضمان الجودة',
            'ادارة المحافظ والبنوك',
            'منح الفولورز',
            'رفع فولورز اكسيل',
            'تقرير الفولورز الممنوحة',
            'ادارة التحويلات',
            'ادارة الدعم',
            'اعدادات الدعم',
            'اعدادات طرق الدفع',
        ];

        foreach ($names as $name) {
            Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

        $admin = User::find(defined('ADMINUID') ? ADMINUID : 1);
        if ($admin) {
            $admin->givePermissionTo($names);
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
