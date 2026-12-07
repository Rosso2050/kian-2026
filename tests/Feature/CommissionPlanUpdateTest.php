<?php

namespace Tests\Feature;

use App\Entities\CommissionPlan;
use App\Entities\User;
use Tests\TestCase;

class CommissionPlanUpdateTest extends TestCase
{
    /** @test */
    public function admin_can_update_commission_plan_via_put_and_post()
    {
        $admin = User::where('type', 3)->first();
        if (!$admin) {
            $this->markTestSkipped('No admin found');
        }

        $plan = CommissionPlan::first();
        if (!$plan) {
            $this->markTestSkipped('No commission plan found');
        }

        $payload = [
            'name' => $plan->name,
            'version_tag' => $plan->version_tag,
            'description' => $plan->description,
            'direct_commission_type' => $plan->direct_commission_type ?: 'fixed_amount',
            'direct_commission_fixed_amount' => $plan->direct_commission_fixed_amount ?: 100,
            'bv_per_check' => $plan->bv_per_check ?: 100,
            'binary_default_check_amount' => $plan->binary_default_check_amount ?: 250,
            'binary_new_member_check_amount' => $plan->binary_new_member_check_amount ?: 300,
            'binary_new_member_months' => $plan->binary_new_member_months ?: 3,
            'annual_renewal_fee_per_node' => $plan->annual_renewal_fee_per_node ?: 50,
        ];

        // Test with PUT method
        $putResponse = $this->actingAs($admin)->put(route('admin.commission_plans.update', $plan->id), $payload);
        $putResponse->assertRedirect();
        $this->assertNotEquals(405, $putResponse->status());

        // Test with POST method
        $postResponse = $this->actingAs($admin)->post(route('admin.commission_plans.update', $plan->id), $payload);
        $postResponse->assertRedirect();
        $this->assertNotEquals(405, $postResponse->status());
    }
}
