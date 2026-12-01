<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_can_browse_public_pages_and_are_prompted_to_login_for_protected_pages(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Jelajahi Beasiswa');
        $this->get(route('scholarships.index'))->assertOk();
        $this->get(route('announcements.index'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('admin.dashboard'))->assertRedirectToRoute('login');
        $this->get(route('applicant.account-status'))->assertRedirectToRoute('login');
    }
}
