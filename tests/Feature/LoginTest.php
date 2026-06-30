<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LoginTest extends TestCase
{
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_login_redirects_correctly_by_role(): void
    {
        $users = [
            [
                'username' => 'admin',
                'password' => 'admin123',
                'redirect' => '/dashboard',
            ],
            [
                'username' => 'kasir1',
                'password' => 'kasir123',
                'redirect' => '/queues',
            ],
            [
                'username' => 'lab',
                'password' => 'lab123',
                'redirect' => '/laboratorium',
            ],
            [
                'username' => 'apotek',
                'password' => 'apotek123',
                'redirect' => '/prescriptions',
            ],
        ];

        foreach ($users as $u) {
            // Logout first if authenticated
            $this->post('/logout');

            $response = $this->post('/login', [
                'login' => $u['username'],
                'password' => $u['password'],
            ]);

            $response->assertRedirect($u['redirect']);
        }
    }
}
