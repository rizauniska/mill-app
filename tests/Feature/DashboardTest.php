<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    public function test_dashboard_redirects_to_login_if_unauthenticated(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_dashboard_loads_successfully_for_admin(): void
    {
        $user = User::where('username', 'admin')->first();
        
        $this->assertNotNull($user, 'Admin user should exist in the seeded database');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Dashboard');
        $response->assertSee('Pasien Hari Ini');
    }
}
