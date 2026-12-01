<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_page_loads(): void
    {
        foreach (['/', '/about', '/tfa/5', '/tfa/6', '/tfa/7', '/customers', '/customers/create', '/users', '/users/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_unknown_activities_and_records_return_404(): void
    {
        $this->get('/tfa/9')->assertNotFound();
        $this->get('/customers/999/edit')->assertNotFound();
        $this->get('/users/999/edit')->assertNotFound();
    }
}
