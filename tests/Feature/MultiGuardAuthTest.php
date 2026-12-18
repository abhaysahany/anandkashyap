<?php

namespace Tests\Feature;

use App\Models\ClientDetail;
use App\Models\UserDetail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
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
}
