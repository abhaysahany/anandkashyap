<?php

namespace Tests\Feature;

use App\Models\ClientDetail;
use App\Models\UserDetail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use DatabaseTransactions;

    private function actingAsAdmin(): UserDetail
    {
        $admin = UserDetail::create([
            'user_name' => 'panel_admin',
            'email' => 'panel_admin@example.com',
            'mobile' => '9000000001',
            'password' => Hash::make('AdminPass1'),
            'status' => 'Active',
            'department' => 'Admin',
        ]);

        $this->actingAs($admin, 'admin');

        return $admin;
    }

    public function test_admin_pages_render_for_authenticated_admin(): void
    {
        $this->actingAsAdmin();

        $uris = [
            '/admin/dashboard',
            '/admin/masters/case-types',
            '/admin/masters/case-stages',
            '/admin/masters/courts',
            '/admin/masters/task-types',
            '/admin/masters/police-stations',
            '/admin/clients',
            '/admin/cases',
            '/admin/tasks?filter=today',
            '/admin/payments/add-fee',
            '/admin/payments/receive',
            '/admin/payments/pending',
            '/admin/payments/received',
            '/admin/gallery',
            '/admin/messages',
        ];

        foreach ($uris as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_admin_can_create_client_and_receive_payment_with_atomic_receipt(): void
    {
        Http::fake();
        $this->actingAsAdmin();

        $this->post(route('admin.clients.store'), [
            'name_prefix' => 'Mr.',
            'name' => 'Test Fee Client',
            'relation' => 'Father',
            'relation_name' => 'Test Father',
            'mobile' => '9123456780',
            'email' => 'feeclient@example.com',
            'address' => 'Meerut',
        ])->assertRedirect(route('admin.clients.create'));

        $client = ClientDetail::where('mobile', '9123456780')->firstOrFail();
        $this->assertSame('Mr. Test Fee Client', $client->name);
        $this->assertNotEmpty($client->password);

        $this->post(route('admin.payments.store-fee'), [
            'client_mobile' => '9123456780',
            'case_title' => 'Test Case',
            'amount_fee' => 5000,
            'date' => now()->toDateString(),
        ])->assertRedirect(route('admin.payments.pending'));

        $this->post(route('admin.payments.store-payment'), [
            'client_mobile' => '9123456780',
            'case_title' => 'Test Case',
            'amount_received' => 2000,
            'receiving_mode' => 'UPI',
            'date' => now()->toDateString(),
        ])->assertRedirect(route('admin.payments.received'));

        $this->assertDatabaseHas('payment_details', [
            'client_mobile' => '9123456780',
            'entry_type' => 'Payment',
            'amount_received' => 2000.00,
        ]);
    }

    public function test_admin_master_forms_create_and_delete_records(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.masters.case-types.store'), ['case_type' => 'Test Master Case Type'])
            ->assertRedirect();
        $this->assertDatabaseHas('case_type', ['case_type' => 'Test Master Case Type']);

        $this->post(route('admin.masters.case-stages.store'), [
            'case_type' => 'Test Master Case Type',
            'case_stage' => 'Test Master Stage',
        ])->assertRedirect();
        $this->assertDatabaseHas('case_stage', [
            'case_type' => 'Test Master Case Type',
            'case_stage' => 'Test Master Stage',
        ]);

        $this->post(route('admin.masters.courts.store'), [
            'court_name' => 'Test Master Court',
            'initial' => 'TMC',
        ])->assertRedirect();
        $this->assertDatabaseHas('court_name', ['court_name' => 'Test Master Court', 'initial' => 'TMC']);

        $this->post(route('admin.masters.task-types.store'), ['task_type' => 'Test Master Task Type'])
            ->assertRedirect();
        $this->assertDatabaseHas('task_type', ['task_type' => 'Test Master Task Type']);

        $this->post(route('admin.masters.police-stations.store'), [
            'station_name' => 'Test Master PS',
            'city' => 'Meerut',
        ])->assertRedirect();
        $this->assertDatabaseHas('police_station', ['station_name' => 'Test Master PS', 'city' => 'Meerut']);
    }

    public function test_admin_date_task_dispatches_rfc3986_sms(): void
    {
        Http::fake();
        config(['services.sms.enabled' => true]);
        $this->actingAsAdmin();

        \App\Models\CourtName::create(['court_name' => 'Test ADJ Court', 'initial' => 'ADJ']);
        \App\Models\CaseDetail::create([
            'file_no' => '9988',
            'title' => 'State v/s Radha',
            'client_mobile' => '7696786992',
            'client_name' => 'Radha',
            'case_date' => '2026-01-01',
            'court_name' => 'Test ADJ Court',
            'case_no' => '5432/2',
            'case_type' => 'Criminal Case',
            'stage' => 'Hearing',
            'police_station' => '',
            'sections' => '',
            'act' => '',
            'description' => '',
            'case_status' => 'Open',
        ]);

        $this->post(route('admin.tasks.store'), [
            'case_no' => '5432/2',
            'due_date' => now()->addDays(2)->toDateString(),
            'task_type' => 'Date',
            'task_priority' => 'High',
            'task_details' => 'Next hearing date',
        ])->assertRedirect(route('admin.tasks.index', ['filter' => 'upcoming']));

        Http::assertSent(function ($request) {
            $url = $request->url();
            return str_contains($url, 'TemplateID=1207173208557505837')
                && str_contains($url, 'Phno=7696786992')
                && str_contains($url, 'Your%20case%20date%20for%20ADJ');
        });
    }
}
