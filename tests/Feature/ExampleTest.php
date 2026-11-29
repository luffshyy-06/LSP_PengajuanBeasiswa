<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guest_is_directed_to_login(): void
    {
        $this->get('/')->assertRedirectToRoute('login');
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
        $this->get(route('admin.dashboard'))->assertRedirectToRoute('login');
        $this->get(route('applicant.account-status'))->assertRedirectToRoute('login');
    }
}
