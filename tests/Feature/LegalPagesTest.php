<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    public function test_privacy_policy_page_renders_successfully(): void
    {
        $response = $this->get(route('legal.privacy'));

        $response->assertOk();
        $response->assertSee('Kebijakan Privasi');
        $response->assertSee('Google OAuth');
        $response->assertSee('landeuhvillage@gmail.com');
    }

    public function test_terms_of_service_page_renders_successfully(): void
    {
        $response = $this->get(route('legal.terms'));

        $response->assertOk();
        $response->assertSee('Syarat &amp; Ketentuan Layanan', false);
        $response->assertSee('Kebijakan Reschedule dan Pembatalan');
        $response->assertSee('Check-In &amp; Check-Out', false);
    }

    public function test_homepage_footer_contains_legal_page_links(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(route('legal.privacy'), false);
        $response->assertSee(route('legal.terms'), false);
    }
}
