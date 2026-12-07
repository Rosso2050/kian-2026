<?php

namespace Tests\Feature;

use App\Entities\User;
use Tests\TestCase;

class RegionalPricingAdminTest extends TestCase
{
    /** @test */
    public function admin_can_view_regional_pricing_with_packages_and_category_options()
    {
        $admin = User::where('type', 3)->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found');
        }

        $response = $this->actingAs($admin)->get('/admin/regional-pricing?group_id=1&cat_id=8');

        $response->assertStatus(200);
        
        // Assert category option contains الباقات with black text
        $response->assertSee('الباقات');
        $response->assertSee('color: #000000 !important;');
        
        // Assert raw JSON is NOT visible for product names
        $response->assertDontSee('{"en":"KIAN TOGO"');
        $response->assertDontSee('{"ar":"\u0628\u0627\u0642\u0629');
        
        // Assert localized package name is rendered
        $response->assertSee('باقة ابدأ كيان');
    }
}
