<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_portal_and_tracking_pages_return_successful_responses(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertStatus(200)->assertSee('AntarKota');
        $this->get('/track')->assertStatus(200);
        $this->get('/track/AK-20261202-0001')->assertStatus(200)->assertSee('AK-20261202-0001');
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/daftar-kurir')->assertStatus(200);
    }
}
