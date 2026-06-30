<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class RoutesTest extends TestCase
{
    private function getAdminUser(): User
    {
        $user = User::where('username', 'admin')->first();
        $this->assertNotNull($user, 'Admin user should exist in the seeded database');
        return $user;
    }

    public function test_all_major_pages_load_successfully(): void
    {
        $user = $this->getAdminUser();

        $routes = [
            'dashboard',
            'patients.index',
            'patients.create',
            'medicines.index',
            'medicines.create',
            'stock.in',
            'stock.batches',
            'lab-tests.index',
            'physiotherapy-services.index',
            'reservations.index',
            'reservations.create',
            'queues.index',
            'visits.index',
            'lab.index',
            'medication-requests.index',
            'prescriptions.index',
            'otc-sales.index',
            'payments.registration',
            'payments.pharmacy',
            'reports.index',
            'settings.users',
            'settings.clinic',
        ];

        foreach ($routes as $route) {
            $response = $this->actingAs($user)->get(route($route));
            $response->assertStatus(200, "Route '{$route}' failed to load.");
        }
    }
}
