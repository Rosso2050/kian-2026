<?php

namespace Tests\Feature;

use App\Entities\User;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CategoryMenuTest extends TestCase
{
    public function test_guest_does_not_see_packages_category_in_menu()
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);

        // In desktop navbar capsule menu, packages category should NOT be in categories dropdown
        $content = $response->getContent();
        
        // Extract the categories dropdown in desktop navbar
        preg_match('/<ul class="dropdown-menu kian-dropdown-menu">(.*?)<\/ul>/s', $content, $matches);
        $this->assertNotEmpty($matches, 'Categories dropdown menu found');
        $categoriesDropdownHtml = $matches[1];

        $category8Url = route('category.show', 8);
        $this->assertStringNotContainsString($category8Url, $categoriesDropdownHtml);
    }

    public function test_logged_in_user_sees_packages_category_in_menu()
    {
        $testRefId = 'menu_ir_' . uniqid();
        $user = User::create([
            'fullname' => 'Menu Test User',
            'ref_id' => $testRefId,
            'email' => $testRefId . '@example.com',
            'password' => Hash::make('password123'),
            'block' => 0,
        ]);

        try {
            $response = $this->actingAs($user)->get(route('home'));
            $response->assertStatus(200);

            $content = $response->getContent();
            
            // Extract the categories dropdown in desktop navbar
            preg_match('/<ul class="dropdown-menu kian-dropdown-menu">(.*?)<\/ul>/s', $content, $matches);
            $this->assertNotEmpty($matches, 'Categories dropdown menu found');
            $categoriesDropdownHtml = $matches[1];

            $category8Url = route('category.show', 8);
            $this->assertStringContainsString($category8Url, $categoriesDropdownHtml);
        } finally {
            $user->delete();
        }
    }
}

