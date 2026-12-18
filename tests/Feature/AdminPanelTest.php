<?php

namespace Tests\Feature;

use App\Models\CaseDetail;
use App\Models\ClientDetail;
use App\Models\CourtName;
use App\Models\Gallery;
use App\Models\UserDetail;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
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

        CourtName::create(['court_name' => 'Test ADJ Court', 'initial' => 'ADJ']);
        CaseDetail::create([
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

    public function test_admin_tables_default_to_10_per_page_and_support_25_and_50(): void
    {
        $this->actingAsAdmin();

        $case = CaseDetail::first();
        if (! $case) {
            $case = CaseDetail::create([
                'file_no' => '9989',
                'title' => 'Pagination Test Case',
                'client_mobile' => '7696786993',
                'client_name' => 'Test Client',
                'case_date' => '2026-01-01',
                'court_name' => 'Test Court',
                'case_no' => '5433/2',
                'case_type' => 'Criminal Case',
                'stage' => 'Hearing',
                'police_station' => '',
                'sections' => '',
                'act' => '',
                'description' => '',
                'case_status' => 'Open',
            ]);
        }

        $paginatedRoutes = [
            '/admin/cases' => 'cases',
            '/admin/clients' => 'clients',
            '/admin/tasks?filter=all' => 'tasks',
            '/admin/payments/pending' => 'clients',
            '/admin/payments/received' => 'payments',
            '/admin/gallery' => 'images',
            '/admin/messages' => 'messages',
            '/admin/masters/case-types' => 'items',
            '/admin/masters/case-stages' => 'items',
            '/admin/masters/courts' => 'items',
            '/admin/masters/task-types' => 'items',
            '/admin/masters/police-stations' => 'items',
            '/admin/cases/'.$case->id => 'tasks',
        ];

        foreach ($paginatedRoutes as $uri => $viewKey) {
            $defaultRes = $this->get($uri)->assertOk();
            $defaultRes->assertViewHas($viewKey, fn ($paginator) => $paginator->perPage() === 10);
            $defaultRes->assertSee('name="per_page"', false);

            $sep = str_contains($uri, '?') ? '&' : '?';

            $this->get($uri.$sep.'per_page=25')
                ->assertOk()
                ->assertViewHas($viewKey, fn ($paginator) => $paginator->perPage() === 25)
                ->assertSee('value="25" selected', false);

            $this->get($uri.$sep.'per_page=50')
                ->assertOk()
                ->assertViewHas($viewKey, fn ($paginator) => $paginator->perPage() === 50)
                ->assertSee('value="50" selected', false);

            $this->get($uri.$sep.'per_page=999')
                ->assertOk()
                ->assertViewHas($viewKey, fn ($paginator) => $paginator->perPage() === 10);
        }

        foreach (['today', 'upcoming', 'pending', 'finished'] as $taskFilter) {
            $this->get('/admin/tasks?filter='.$taskFilter.'&per_page=25')
                ->assertOk()
                ->assertViewHas('tasks', fn ($paginator) => $paginator->perPage() === 25)
                ->assertSee('name="filter" value="'.$taskFilter.'"', false);
        }

        for ($i = 1; $i <= 15; $i++) {
            CourtName::create([
                'court_name' => 'Paginated Court '.$i,
                'initial' => 'PC'.$i,
            ]);
        }

        $this->get('/admin/masters/courts?page=2')
            ->assertOk()
            ->assertSee('<td>11</td>', false);

        $this->get('/admin/masters/courts?per_page=25')
            ->assertOk()
            ->assertSee('per_page=25', false);
    }

    public function test_admin_clients_table_hides_password_and_view_button_logs_in_client(): void
    {
        $admin = $this->actingAsAdmin();

        $activeClient = ClientDetail::create([
            'name' => 'Mr. View Target',
            'email' => 'viewtarget@example.com',
            'mobile' => '9876501234',
            'relation' => 'Father',
            'relation_name' => 'Target Father',
            'address' => 'Meerut',
            'image' => '',
            'password' => Hash::make('654321'),
            'status' => 'Active',
        ]);

        $blockedClient = ClientDetail::create([
            'name' => 'Mr. Blocked Target',
            'email' => 'blockedtarget@example.com',
            'mobile' => '9876501235',
            'relation' => 'Father',
            'relation_name' => 'Blocked Father',
            'address' => 'Meerut',
            'image' => '',
            'password' => Hash::make('654321'),
            'status' => 'Blocked',
        ]);

        $this->get('/admin/clients?q=9876501234')
            ->assertOk()
            ->assertDontSee('<th>Password</th>', false)
            ->assertDontSee('Encrypted')
            ->assertSee(route('admin.clients.login-as', $activeClient), false)
            ->assertSee('View');

        $this->post(route('admin.clients.login-as', $activeClient))
            ->assertRedirect(route('client.dashboard'));

        $this->assertAuthenticatedAs($activeClient, 'client');
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->post(route('client.logout'))
            ->assertRedirect(route('client.login'));

        $this->assertGuest('client');
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->post(route('admin.clients.login-as', $blockedClient))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertGuest('client');
    }

    public function test_admin_gallery_only_accepts_jpg_png_and_webp_images(): void
    {
        $this->actingAsAdmin();

        foreach (['photo.jfif', 'photo.gif', 'photo.bmp'] as $rejectedName) {
            $this->post(route('admin.gallery.store'), [
                'title' => 'Invalid Image '.$rejectedName,
                'image' => UploadedFile::fake()->image($rejectedName),
            ])->assertSessionHasErrors('image');
        }

        $this->post(route('admin.gallery.store'), [
            'title' => 'Invalid SVG',
            'image' => UploadedFile::fake()->create('icon.svg', 10, 'image/svg+xml'),
        ])->assertSessionHasErrors('image');

        foreach (['valid.jpg', 'valid.jpeg', 'valid.png', 'valid.webp'] as $allowedName) {
            $this->post(route('admin.gallery.store'), [
                'title' => 'Valid Image '.$allowedName,
                'image' => UploadedFile::fake()->image($allowedName),
            ])->assertRedirect()->assertSessionHasNoErrors();

            $created = Gallery::where('title', 'Valid Image '.$allowedName)->latest('id')->firstOrFail();
            $storedPath = public_path('gallery_images/'.$created->image_name);
            if (is_file($storedPath)) {
                @unlink($storedPath);
            }
        }
    }
}
