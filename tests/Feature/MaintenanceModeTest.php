<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_is_accessible_when_maintenance_mode_is_off()
    {
        Setting::create(['key' => 'maintenance_mode', 'value' => '0']);

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_homepage_is_unavailable_when_maintenance_mode_is_on()
    {
        Setting::create(['key' => 'maintenance_mode', 'value' => '1']);

        $response = $this->get('/');

        $response->assertStatus(503);
        $response->assertViewIs('maintenance');
    }

    public function test_admin_can_access_homepage_when_maintenance_mode_is_on()
    {
        Setting::create(['key' => 'maintenance_mode', 'value' => '1']);
        
        $user = User::factory()->create([
            'user_type' => User::TYPE_EMPLOYEE,
            'role' => User::ROLE_ADMIN
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
    }

    public function test_login_page_is_accessible_when_maintenance_mode_is_on()
    {
        Setting::create(['key' => 'maintenance_mode', 'value' => '1']);

        $response = $this->get('/login');
        $response->assertStatus(200);
        
        $response = $this->get('/admin/login');
        $response->assertStatus(200);
    }

    public function test_facebook_link_is_displayed_when_set()
    {
        Setting::create(['key' => 'maintenance_mode', 'value' => '1']);
        Setting::create(['key' => 'maintenance_facebook_link', 'value' => 'https://facebook.com/test']);

        $response = $this->get('/');

        $response->assertSee('https://facebook.com/test');
    }
}