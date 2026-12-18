<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use DatabaseTransactions;

    public function test_all_public_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/about-us',
            '/our-team',
            '/our-expertise',
            '/gallery',
            '/careers',
            '/contact-us',
            '/privacy-policy',
            '/terms-and-conditions',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_contact_form_validates_and_saves_message(): void
    {
        $this->post(route('public.contact.store'), [])
            ->assertSessionHasErrors(['name', 'mobile']);

        $response = $this->post(route('public.contact.store'), [
            'name' => 'Rahul Sharma',
            'mobile' => '9876543210',
            'subject' => 'Legal Consultation',
            'area' => 'Corporate Law',
            'msg' => 'Need consultation regarding company registration.',
        ]);

        $response->assertRedirect(route('public.contact'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_us', [
            'name' => 'Rahul Sharma',
            'mobile' => '9876543210',
            'status' => 'New',
        ]);
    }
}
