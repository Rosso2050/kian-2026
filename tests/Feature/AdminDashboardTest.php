<?php

namespace Tests\Feature;

use App\Entities\User;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    public function test_admin_dashboard_loads_successfully()
    {
        $admin = User::where('type', 3)->first();
        if (!$admin) {
            $admin = User::first();
            $admin->type = 3;
            $admin->save();
        }

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
        $response->assertViewHas('ordersCount');
    }
}
