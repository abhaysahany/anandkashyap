<?php

namespace Tests\Feature;

use App\Models\CaseDetail;
use App\Models\ClientDetail;
use App\Models\PaymentDetail;
use App\Models\TaskDetail;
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

        $this->get(route('client.password.edit'))
            ->assertOk()
            ->assertSee('data-target="current_password"', false)
            ->assertSee('data-target="new_password"', false)
            ->assertSee('data-target="new_password_confirmation"', false);

        $this->from(route('client.password.edit'))
            ->post(route('client.password.update'), [
                'current_password' => 'WrongPass',
                'new_password' => 'NewPass456',
                'new_password_confirmation' => 'NewPass456',
            ])
            ->assertRedirect(route('client.password.edit'))
            ->assertSessionHasErrors('current_password');

        $this->followingRedirects()
            ->post(route('client.password.update'), [
                'current_password' => 'OldPass123',
                'new_password' => 'NewPass456',
                'new_password_confirmation' => 'NewPass456',
            ])
            ->assertOk()
            ->assertSee('Password changed successfully.');

        $client->refresh();
        $this->assertTrue(Hash::check('NewPass456', $client->password));

        $this->post(route('client.logout'))->assertRedirect(route('client.login'));
        $this->post(route('client.login.submit'), [
            'mobile' => '8333333333',
            'password' => 'NewPass456',
        ])->assertRedirect(route('client.dashboard'));
        $this->assertAuthenticatedAs($client, 'client');
    }

    public function test_client_portal_shares_admin_theme_and_paginates_all_tables(): void
    {
        $client = ClientDetail::create([
            'name' => 'Paginated Client',
            'email' => 'paginated_client@example.com',
            'mobile' => '8666666666',
            'relation' => 'Father',
            'relation_name' => 'Parent',
            'address' => 'Meerut',
            'image' => '',
            'password' => Hash::make('Pass1234'),
            'status' => 'Active',
        ]);

        $firstCase = null;
        for ($i = 1; $i <= 12; $i++) {
            $case = CaseDetail::create([
                'file_no' => 'PF-'.$i,
                'title' => 'Client Case '.$i,
                'client_mobile' => '8666666666',
                'client_name' => 'Paginated Client',
                'case_date' => now()->toDateString(),
                'court_name' => 'District Court',
                'case_no' => 'PC-'.$i,
                'case_type' => 'Civil',
                'stage' => 'Hearing',
                'police_station' => '',
                'sections' => '',
                'act' => '',
                'description' => 'Desc '.$i,
                'case_status' => 'Open',
            ]);
            $firstCase ??= $case;

            TaskDetail::create([
                'create_date' => now()->toDateString(),
                'due_date' => now()->addDays($i)->toDateString(),
                'task_details' => 'Task Detail '.$i,
                'assigned_to' => 'Admin',
                'task_type' => 'Date',
                'task_priority' => 'High',
                'case_no' => 'PC-1',
                'case_title' => 'Client Case 1',
                'court' => 'District Court',
                'client_mobile' => '8666666666',
                'task_comments' => 'Comment '.$i,
                'status' => 'open',
            ]);

            PaymentDetail::create([
                'receipt_no' => 9000 + $i,
                'date' => now()->toDateString(),
                'client_mobile' => '8666666666',
                'client_name' => 'Paginated Client',
                'case_title' => 'Client Case 1',
                'comment' => 'Fee '.$i,
                'amount_fee' => 1000,
                'amount_received' => 0,
                'receiving_mode' => '',
                'paid_by' => '',
                'entry_type' => 'Fee',
            ]);
        }

        $this->actingAs($client, 'client');

        // Dashboard shares single CSS and paginates both tables independently while preserving total count
        $dashboard = $this->get('/client/dashboard')
            ->assertOk()
            ->assertSee('admin-assets/css/aka-admin.css', false)
            ->assertSee('aka-admin-hero', false)
            ->assertSee('name="cases_per_page"', false)
            ->assertSee('name="dates_per_page"', false)
            ->assertViewHas('cases', fn ($p) => $p->perPage() === 10 && $p->total() === 12)
            ->assertViewHas('upcomingDates', fn ($p) => $p->perPage() === 10 && $p->total() === 12);

        $dashboard->assertSee('<div class="aka-kpi-value">12</div>', false);

        $this->get('/client/dashboard?cases_per_page=25&dates_per_page=50')
            ->assertOk()
            ->assertViewHas('cases', fn ($p) => $p->perPage() === 25)
            ->assertViewHas('upcomingDates', fn ($p) => $p->perPage() === 50);

        $routes = [
            '/client/case-summary' => 'cases',
            route('client.cases.show', $firstCase) => 'tasks',
            '/client/payment-summary' => 'entries',
        ];

        foreach ($routes as $uri => $viewKey) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('admin-assets/css/aka-admin.css', false)
                ->assertSee('name="per_page"', false)
                ->assertViewHas($viewKey, fn ($p) => $p->perPage() === 10 && $p->total() === 12);

            $this->get($uri.'?per_page=25')
                ->assertOk()
                ->assertViewHas($viewKey, fn ($p) => $p->perPage() === 25)
                ->assertSee('value="25" selected', false);

            $this->get($uri.'?per_page=50')
                ->assertOk()
                ->assertViewHas($viewKey, fn ($p) => $p->perPage() === 50)
                ->assertSee('value="50" selected', false);

            $this->get($uri.'?per_page=999')
                ->assertOk()
                ->assertViewHas($viewKey, fn ($p) => $p->perPage() === 10);
        }
    }
}
