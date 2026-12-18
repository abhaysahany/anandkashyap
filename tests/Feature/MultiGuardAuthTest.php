<?php

namespace Tests\Feature;

use App\Models\ClientDetail;
use App\Models\UserDetail;
use App\Services\PasswordResetService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiGuardAuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guests_are_redirected_to_respective_login_pages(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
        $this->get('/client/dashboard')->assertRedirect(route('client.login'));
    }

    public function test_admin_can_login_with_legacy_plaintext_and_password_is_rehashed(): void
    {
        $admin = UserDetail::create([
            'user_name' => 'test_admin_legacy',
            'email' => 'admin_test@example.com',
            'mobile' => '9999999999',
            'password' => 'Secret123',
            'status' => 'Active',
            'department' => 'Admin',
        ]);

        $response = $this->withSession(['admin_captcha' => 'AK92Z'])
            ->post(route('admin.login.submit'), [
                'username' => 'test_admin_legacy',
                'password' => 'Secret123',
                'captcha' => 'ak92z',
            ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'admin');

        $admin->refresh();
        $this->assertNotSame('Secret123', $admin->password);
        $this->assertTrue(Hash::check('Secret123', $admin->password));
    }

    public function test_deactivated_admin_cannot_login(): void
    {
        UserDetail::create([
            'user_name' => 'inactive_admin',
            'email' => 'inactive@example.com',
            'mobile' => '9999999998',
            'password' => Hash::make('Secret123'),
            'status' => 'Deactive',
            'department' => 'Admin',
        ]);

        $response = $this->withSession(['admin_captcha' => 'AK92Z'])
            ->post(route('admin.login.submit'), [
                'username' => 'inactive_admin',
                'password' => 'Secret123',
                'captcha' => 'AK92Z',
            ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest('admin');
    }

    public function test_admin_cannot_login_with_invalid_captcha(): void
    {
        UserDetail::create([
            'user_name' => 'captcha_admin',
            'email' => 'captcha@example.com',
            'mobile' => '9999999997',
            'password' => Hash::make('Secret123'),
            'status' => 'Active',
            'department' => 'Admin',
        ]);

        $response = $this->withSession(['admin_captcha' => 'VALID'])
            ->post(route('admin.login.submit'), [
                'username' => 'captcha_admin',
                'password' => 'Secret123',
                'captcha' => 'WRONG',
            ]);

        $response->assertSessionHasErrors('captcha');
        $this->assertGuest('admin');
    }

    public function test_client_can_login_with_legacy_plaintext_and_password_is_rehashed(): void
    {
        $client = ClientDetail::create([
            'name' => 'Test Client',
            'email' => 'client_test@example.com',
            'mobile' => '8888888888',
            'relation' => 'S/O',
            'relation_name' => 'Parent',
            'address' => 'Test Address',
            'image' => 'user.png',
            'password' => 'ClientPass1',
            'status' => 'Active',
        ]);

        $response = $this->post(route('client.login.submit'), [
            'mobile' => '8888888888',
            'password' => 'ClientPass1',
        ]);

        $response->assertRedirect(route('client.dashboard'));
        $this->assertAuthenticatedAs($client, 'client');

        $client->refresh();
        $this->assertNotSame('ClientPass1', $client->password);
        $this->assertTrue(Hash::check('ClientPass1', $client->password));
    }

    public function test_blocked_client_cannot_login(): void
    {
        ClientDetail::create([
            'name' => 'Blocked Client',
            'email' => 'blocked@example.com',
            'mobile' => '7777777777',
            'relation' => 'S/O',
            'relation_name' => 'Parent',
            'address' => 'Test Address',
            'image' => 'user.png',
            'password' => Hash::make('ClientPass1'),
            'status' => 'Blocked',
        ]);

        $response = $this->post(route('client.login.submit'), [
            'mobile' => '7777777777',
            'password' => 'ClientPass1',
        ]);

        $response->assertSessionHasErrors('mobile');
        $this->assertGuest('client');
    }

    public function test_admin_can_reset_password_via_email_and_login(): void
    {
        $admin = UserDetail::create([
            'user_name' => 'reset_admin',
            'email' => 'reset_admin@example.com',
            'mobile' => '9999999996',
            'password' => Hash::make('OldAdmin1'),
            'status' => 'Active',
            'department' => 'Admin',
        ]);

        UserDetail::create([
            'user_name' => 'deactivated_reset_admin',
            'email' => 'deactivated_admin@example.com',
            'mobile' => '9999999995',
            'password' => Hash::make('OldAdmin1'),
            'status' => 'Deactive',
            'department' => 'Admin',
        ]);

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee(route('admin.password.request'), false);

        $this->get(route('admin.password.request'))
            ->assertOk()
            ->assertSee(route('admin.password.reset'), false)
            ->assertSee('Reset Password')
            ->assertDontSee('name="otp"', false);

        $this->post(route('admin.password.reset'), ['email' => 'missing@example.com'])
            ->assertSessionHasErrors('email');

        $this->post(route('admin.password.reset'), ['email' => 'deactivated_admin@example.com'])
            ->assertSessionHasErrors('email');

        $capturedMail = ['password' => null, 'html' => ''];
        Event::listen(MessageSending::class, function (MessageSending $event) use (&$capturedMail): void {
            $capturedMail['html'] = (string) ($event->message->getHtmlBody() ?? '');
            if (preg_match('/New Password:\s*(\S+)/', $event->message->getTextBody() ?? '', $m)) {
                $capturedMail['password'] = $m[1];
            }
        });

        $this->followingRedirects()
            ->post(route('admin.password.reset'), ['email' => 'reset_admin@example.com'])
            ->assertOk()
            ->assertSee('A new password has been sent to your registered email address.');

        $sentPassword = (string) $capturedMail['password'];
        $this->assertStrongSixCharPassword($sentPassword);
        $this->assertBrandedResetEmailHtml(
            $capturedMail['html'],
            $sentPassword,
            'Admin Account Password Reset',
            'Sign In to Admin Panel',
            route('admin.login'),
            'reset_admin',
        );

        $admin->refresh();
        $this->assertFalse(Hash::check('OldAdmin1', $admin->password));
        $this->assertTrue(Hash::check((string) $sentPassword, $admin->password));

        $this->withSession(['admin_captcha' => 'AK92Z'])
            ->post(route('admin.login.submit'), [
                'username' => 'reset_admin@example.com',
                'password' => (string) $sentPassword,
                'captcha' => 'AK92Z',
            ])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin, 'admin');
    }

    public function test_client_can_reset_password_via_email_with_unique_email(): void
    {
        $client = ClientDetail::create([
            'name' => 'Reset Client',
            'email' => 'reset_client@example.com',
            'mobile' => '8777777771',
            'relation' => 'Father',
            'relation_name' => 'Parent',
            'address' => 'Meerut',
            'image' => '',
            'password' => Hash::make('OldClient1'),
            'status' => 'Active',
        ]);

        ClientDetail::create([
            'name' => 'Dup Client 1',
            'email' => 'shared_dup@example.com',
            'mobile' => '8777777772',
            'relation' => 'Father',
            'relation_name' => 'Parent',
            'address' => 'Meerut',
            'image' => '',
            'password' => Hash::make('Pass1234'),
            'status' => 'Active',
        ]);
        ClientDetail::create([
            'name' => 'Dup Client 2',
            'email' => 'shared_dup@example.com',
            'mobile' => '8777777773',
            'relation' => 'Father',
            'relation_name' => 'Parent',
            'address' => 'Meerut',
            'image' => '',
            'password' => Hash::make('Pass1234'),
            'status' => 'Active',
        ]);
        ClientDetail::create([
            'name' => 'Blocked Reset Client',
            'email' => 'blocked_reset@example.com',
            'mobile' => '8777777774',
            'relation' => 'Father',
            'relation_name' => 'Parent',
            'address' => 'Meerut',
            'image' => '',
            'password' => Hash::make('Pass1234'),
            'status' => 'Blocked',
        ]);

        $this->get(route('client.login'))
            ->assertOk()
            ->assertSee(route('client.password.request'), false);

        $this->get(route('client.password.request'))
            ->assertOk()
            ->assertSee(route('client.password.reset'), false)
            ->assertSee('Reset Password')
            ->assertDontSee('name="otp"', false);

        $this->post(route('client.password.reset'), ['email' => 'missing_client@example.com'])
            ->assertSessionHasErrors('email');

        $this->post(route('client.password.reset'), ['email' => 'shared_dup@example.com'])
            ->assertSessionHasErrors('email');

        $this->post(route('client.password.reset'), ['email' => 'blocked_reset@example.com'])
            ->assertSessionHasErrors('email');

        $capturedMail = ['password' => null, 'html' => ''];
        Event::listen(MessageSending::class, function (MessageSending $event) use (&$capturedMail): void {
            $capturedMail['html'] = (string) ($event->message->getHtmlBody() ?? '');
            if (preg_match('/New Password:\s*(\S+)/', $event->message->getTextBody() ?? '', $m)) {
                $capturedMail['password'] = $m[1];
            }
        });

        $this->followingRedirects()
            ->post(route('client.password.reset'), ['email' => 'reset_client@example.com'])
            ->assertOk()
            ->assertSee('A new password has been sent to your registered email address.');

        $sentPassword = (string) $capturedMail['password'];
        $this->assertStrongSixCharPassword($sentPassword);
        $this->assertBrandedResetEmailHtml(
            $capturedMail['html'],
            $sentPassword,
            'Member Portal Password Reset',
            'Sign In to Member Portal',
            route('client.login'),
            '8777777771',
        );

        $client->refresh();
        $this->assertFalse(Hash::check('OldClient1', $client->password));
        $this->assertTrue(Hash::check((string) $sentPassword, $client->password));

        $this->post(route('client.login.submit'), [
            'mobile' => '8777777771',
            'password' => (string) $sentPassword,
        ])->assertRedirect(route('client.dashboard'));

        $this->assertAuthenticatedAs($client, 'client');
    }

    public function test_generated_reset_passwords_always_meet_complexity_rules(): void
    {
        $service = app(PasswordResetService::class);
        $generated = [];

        for ($i = 0; $i < 50; $i++) {
            $pwd = $service->generateStrongPassword();
            $this->assertStrongSixCharPassword($pwd);
            $generated[] = $pwd;
        }

        $this->assertGreaterThan(1, count(array_unique($generated)));
    }

    private function assertBrandedResetEmailHtml(
        string $html,
        string $password,
        string $expectedHeading,
        string $expectedCtaLabel,
        string $expectedLoginUrl,
        string $expectedIdentifier,
    ): void {
        $this->assertStringContainsString('#101827', $html);
        $this->assertStringContainsString('#C5A16C', $html);
        $this->assertStringContainsString('src="cid:', $html);
        $this->assertStringContainsString('Anand Kashyap &amp; Associates', $html);
        $this->assertStringContainsString($expectedHeading, $html);
        $this->assertStringContainsString($expectedCtaLabel, $html);
        $this->assertStringContainsString($expectedLoginUrl, $html);
        $this->assertStringContainsString($expectedIdentifier, $html);
        $this->assertStringContainsString(e($password), $html);
        $this->assertStringContainsString('Official Website', $html);
        $this->assertStringContainsString('https://anandkashyapassociates.com/', $html);
        $this->assertStringNotContainsString('>http://localhost', $html);
    }

    private function assertStrongSixCharPassword(string $password): void
    {
        $this->assertSame(6, strlen($password));
        $this->assertMatchesRegularExpression('/[A-Z]/', $password);
        $this->assertMatchesRegularExpression('/[a-z]/', $password);
        $this->assertMatchesRegularExpression('/[0-9]/', $password);
        $this->assertMatchesRegularExpression('/[@#$%&*!?]/', $password);
    }
}
