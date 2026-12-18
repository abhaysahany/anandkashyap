<?php

namespace Tests\Feature;

use App\Models\CaseDetail;
use App\Models\ClientDetail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ClientPortalTest extends TestCase
{
    use DatabaseTransactions;

    public function test_client_portal_pages_render_and_idor_is_blocked(): void
    {
        $clientA = ClientDetail::create([
            'name' => 'Client A',
            'email' => 'clienta@example.com',
            'mobile' => '8111111111',
            'relation' => 'S/O',
            'relation_name' => 'Parent A',
            'address' => 'Address A',
            'image' => 'user.png',
            'password' => Hash::make('Pass1234'),
            'status' => 'Active',
        ]);

        $clientB = ClientDetail::create([
            'name' => 'Client B',
            'email' => 'clientb@example.com',
            'mobile' => '8222222222',
            'relation' => 'S/O',
            'relation_name' => 'Parent B',
            'address' => 'Address B',
            'image' => 'user.png',
            'password' => Hash::make('Pass1234'),
            'status' => 'Active',
        ]);

        $caseA = CaseDetail::create([
            'file_no' => 'F-101',
            'title' => 'Case A Title',
            'client_mobile' => '8111111111',
            'client_name' => 'Client A',
            'case_date' => now()->toDateString(),
            'court_name' => 'District Court',
            'case_no' => 'C-101',
            'case_type' => 'Civil',
            'stage' => 'Hearing',
            'police_station' => '',
            'sections' => '',
            'act' => '',
            'description' => 'Test',
            'case_status' => 'Open',
        ]);

        $caseB = CaseDetail::create([
            'file_no' => 'F-102',
            'title' => 'Case B Title',
            'client_mobile' => '8222222222',
            'client_name' => 'Client B',
            'case_date' => now()->toDateString(),
            'court_name' => 'District Court',
            'case_no' => 'C-102',
            'case_type' => 'Civil',
            'stage' => 'Hearing',
            'police_station' => '',
            'sections' => '',
            'act' => '',
            'description' => 'Secret',
            'case_status' => 'Open',
        ]);

        $this->actingAs($clientA, 'client');

        $this->get('/client/dashboard')->assertOk();
        $this->get('/client/case-summary')->assertOk()->assertSee('Case A Title')->assertDontSee('Case B Title');
        $this->get(route('client.cases.show', $caseA))->assertOk();
        $this->get(route('client.cases.show', $caseB))->assertForbidden();
        $this->get('/client/payment-summary')->assertOk();
        $this->get('/client/make-payment')->assertOk();
        $this->get('/client/change-password')->assertOk();
    }

    public function test_client_can_change_password_and_make_payment(): void
    {
        $client = ClientDetail::create([
            'name' => 'Pay Client',
            'email' => 'payclient@example.com',
            'mobile' => '8333333333',
            'relation' => 'S/O',
            'relation_name' => 'Parent',
            'address' => 'Addr',
            'image' => 'user.png',
            'password' => 'OldPass123',
            'status' => 'Active',
        ]);

        $this->actingAs($client, 'client');

        $this->post(route('client.payments.submit'), [
            'amount_received' => 1500,
            'receiving_mode' => 'UPI',
            'comment' => 'Part fee',
        ])->assertRedirect(route('client.payments.summary'));

        $this->assertDatabaseHas('payment_details', [
            'client_mobile' => '8333333333',
            'amount_received' => 1500.00,
            'entry_type' => 'Payment',
        ]);

        $this->post(route('client.password.update'), [
            'current_password' => 'OldPass123',
            'new_password' => 'NewPass456',
            'new_password_confirmation' => 'NewPass456',
        ])->assertSessionHas('success');

        $client->refresh();
        $this->assertTrue(Hash::check('NewPass456', $client->password));
    }
}
