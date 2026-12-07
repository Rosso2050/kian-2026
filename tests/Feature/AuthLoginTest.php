<?php

namespace Tests\Feature;

use App\Entities\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    public function test_login_page_renders_with_ref_id_field()
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
        $response->assertSee('name="ref_id"', false);
    }

    public function test_login_validation_requires_ref_id_and_password()
    {
        $response = $this->post(route('login'), []);

        $response->assertSessionHasErrors(['ref_id', 'password']);
    }

    public function test_login_with_invalid_credentials_fails_on_ref_id()
    {
        $response = $this->post(route('login'), [
            'ref_id' => 'non_existent_ir_code',
            'password' => 'some_password',
        ]);

        $response->assertSessionHasErrors('ref_id');
        $this->assertGuest();
    }

    public function test_login_successful_with_ref_id()
    {
        $testRefId = 'test_ir_' . uniqid();
        $password = 'secret12345';

        $user = User::create([
            'fullname' => 'Test User',
            'ref_id' => $testRefId,
            'email' => $testRefId . '@example.com',
            'password' => Hash::make($password),
            'block' => 0,
        ]);

        try {
            $response = $this->post(route('login'), [
                'ref_id' => $testRefId,
                'password' => $password,
            ]);

            $response->assertRedirect('/home');
            $this->assertAuthenticatedAs($user);
        } finally {
            $user->delete();
        }
    }

    public function test_login_rejected_when_user_is_blocked()
    {
        $testRefId = 'test_blocked_' . uniqid();
        $password = 'secret12345';

        $user = User::create([
            'fullname' => 'Blocked User',
            'ref_id' => $testRefId,
            'email' => $testRefId . '@example.com',
            'password' => Hash::make($password),
            'block' => 1,
        ]);

        try {
            $response = $this->post(route('login'), [
                'ref_id' => $testRefId,
                'password' => $password,
            ]);

            $response->assertSessionHasErrors('ref_id');
            $this->assertGuest();
        } finally {
            $user->delete();
        }
    }
}
