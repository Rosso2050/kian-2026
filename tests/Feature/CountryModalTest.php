<?php

namespace Tests\Feature;

use App\Entities\Country;
use App\Entities\User;
use Tests\TestCase;

class CountryModalTest extends TestCase
{
    /** @test */
    public function admin_can_view_and_use_country_edit_modal()
    {
        $admin = User::where('type', 3)->first();
        if (!$admin) {
            $this->markTestSkipped('No admin found');
        }

        $country = Country::find(59) ?: Country::first();
        if (!$country) {
            $this->markTestSkipped('No country found');
        }

        $response = $this->actingAs($admin)->get('/admin/country-groups/countries/manage');
        $response->assertStatus(200);

        // Check button and modal exist (false = unescaped HTML check)
        $response->assertSee('data-target="#editCountryModal' . $country->id . '"', false);
        $response->assertSee('id="editCountryModal' . $country->id . '"', false);

        // Test updating country via POST/PUT
        $updateResponse = $this->actingAs($admin)->post('/admin/country-groups/countries/' . $country->id . '/update', [
            'country_group_id' => $country->country_group_id,
            'iso2' => $country->iso2 ?: 'EG',
            'iso3' => $country->iso3 ?: 'EGY',
            'phone_prefix' => $country->phone_prefix ?: '+20',
            'timezone' => $country->timezone ?: 'Africa/Cairo',
            'is_market_active' => '1',
            'registration_open' => '1',
        ]);

        $updateResponse->assertRedirect();
        $this->assertNotEquals(405, $updateResponse->status());
    }
}
