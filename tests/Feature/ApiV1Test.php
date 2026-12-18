<?php

namespace Tests\Feature;

use App\Models\CaseDetail;
use App\Models\ClientDetail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use DatabaseTransactions;

    public function test_protected_api_routes_require_sanctum_token(): void
    {
        $this->getJson('/api/v1/cases')->assertUnauthorized();
        $this->getJson('/api/v1/client')->assertUnauthorized();
    }

    public function test_api_login_case_access_and_idor_protection(): void
    {
        $client = ClientDetail::create([
            'name' => 'API Client',
            'email' => 'api@example.com',
            'mobile' => '8444444444',
            'relation' => 'S/O',
            'relation_name' => 'Parent',
            'address' => 'Addr',
            'image' => 'user.png',
            'password' => 'ApiPass123',
            'status' => 'Active',
        ]);

        CaseDetail::create([
            'file_no' => 'F-201',
            'title' => 'API Case',
            'client_mobile' => '8444444444',
            'client_name' => 'API Client',
            'case_date' => now()->toDateString(),
            'court_name' => 'High Court',
            'case_no' => 'C-201',
            'case_type' => 'Criminal',
            'stage' => 'Trial',
            'police_station' => '',
            'sections' => '',
            'act' => '',
            'description' => 'API Test',
            'case_status' => 'Open',
        ]);

        CaseDetail::create([
            'file_no' => 'F-202',
            'title' => 'Other Client Case',
            'client_mobile' => '8555555555',
            'client_name' => 'Other',
            'case_date' => now()->toDateString(),
            'court_name' => 'High Court',
            'case_no' => 'C-202',
            'case_type' => 'Criminal',
            'stage' => 'Trial',
            'police_station' => '',
            'sections' => '',
            'act' => '',
            'description' => 'Secret',
            'case_status' => 'Open',
        ]);

        $loginRes = $this->postJson('/api/v1/login', [
            'mobile' => '8444444444',
            'password' => 'ApiPass123',
        ])->assertOk()->assertJsonPath('code', '1');

        $token = $loginRes->json('token');
        $this->assertNotEmpty($token);

        $client->refresh();
        $this->assertTrue(Hash::check('ApiPass123', $client->password));

        $this->withToken($token)->getJson('/api/v1/cases')
            ->assertOk()
            ->assertJsonPath('code', '1');

        $this->withToken($token)->getJson('/api/v1/case-progress/C-201')
            ->assertOk();

        $this->withToken($token)->getJson('/api/v1/case-progress/C-202')
            ->assertForbidden();

        $this->getJson('/api/v1/gallery')->assertOk()->assertJsonPath('code', '1');

        $this->postJson('/api/v1/contact', [
            'name' => 'API User',
            'mobile' => '9988776655',
            'subject' => 'Test',
            'msg' => 'Hello from API',
        ])->assertCreated()->assertJsonPath('code', '1');
    }
}
