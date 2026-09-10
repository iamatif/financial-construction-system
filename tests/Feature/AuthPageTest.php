<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthPageTest extends TestCase
{
    public function test_auth_pages_render(): void
    {
        foreach (['/admin/login', '/admin/forgetpassword', '/admin/twofactor'] as $url) {
            $resp = $this->get($url);
            $this->assertTrue(in_array($resp->getStatusCode(), [200, 302]), "GET $url returned " . $resp->getStatusCode());
        }
    }

    public function test_reset_mail_renders(): void
    {
        $mail = new \App\Mail\PasswordResetMail('tokentest', 'Admin');
        $html = $mail->render();
        $this->assertStringContainsString('tokentest', $html);
    }

    public function test_twofactor_mail_renders(): void
    {
        $mail = new \App\Mail\TwoFactorMail('123456', 'Admin');
        $html = $mail->render();
        $this->assertStringContainsString('123456', $html);
    }
}
