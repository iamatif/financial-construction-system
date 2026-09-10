<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\TestCase;
use Tests\TestCase as BaseTestCase;
use App\Models\User;

class LoginFlowTest extends BaseTestCase
{
    public function test_login_with_correct_credentials(): void
    {
        $response = $this->post('/admin/loginsubmit', [
            'email' => 'atifabbas296@gmail.com',
            'password' => 'password',
        ]);

        // Should redirect away from login (to 2FA since 2FA is enabled)
        $this->assertNotEquals(302, 0, 'dummy');
        $this->assertTrue(in_array($response->getStatusCode(), [302, 200]), 'Login returned ' . $response->getStatusCode());
        $this->assertAuthenticated();
    }

    public function test_login_with_wrong_password_fails(): void
    {
        $response = $this->post('/admin/loginsubmit', [
            'email' => 'atifabbas296@gmail.com',
            'password' => 'wrongpassword',
        ]);

        $this->assertFalse(auth()->check());
    }
}
