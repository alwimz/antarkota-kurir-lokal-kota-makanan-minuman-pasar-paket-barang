<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use App\Services\AdminDispatchService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSecurityAndCsvTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_non_admin_cannot_access_admin_routes(): void
    {
        $customer = User::where('email', 'raka@antarkota.id')->firstOrFail();

        $this->actingAs($customer)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($customer)->get('/admin/orders')->assertForbidden();
        $this->actingAs($customer)->get('/admin/finance')->assertForbidden();
        $this->actingAs($customer)->get('/admin/settings')->assertForbidden();
    }

    public function test_admin_pages_load_and_csv_export_neutralizes_formula_injection(): void
    {
        $admin = User::where('email', 'admin@antarkota.id')->firstOrFail();
        $order = Order::firstOrFail();
        $order->customer_notes = '=CMD("calc")';
        $order->save();

        $this->assertSame("'=CMD()", AdminDispatchService::safeCsvCell('=CMD()'));
        $this->assertSame("'+SUM(A1)", AdminDispatchService::safeCsvCell('+SUM(A1)'));
        $this->assertSame("'-1+1", AdminDispatchService::safeCsvCell('-1+1'));
        $this->assertSame("'@SUM(1)", AdminDispatchService::safeCsvCell('@SUM(1)'));

        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/orders')->assertOk();
        $this->actingAs($admin)->get('/admin/zones')->assertOk();
        $this->actingAs($admin)->get('/admin/couriers')->assertOk();
        $this->actingAs($admin)->get('/admin/finance')->assertOk();
        $this->actingAs($admin)->get('/admin/promos')->assertOk();
        $this->actingAs($admin)->get('/admin/customers')->assertOk();
        $this->actingAs($admin)->get('/admin/settings')->assertOk();

        $csvRes = $this->actingAs($admin)->get('/admin/orders/download-csv');
        $csvRes->assertOk();
        $csvContent = $csvRes->streamedContent();
        $this->assertStringContainsString("'=CMD(", $csvContent);
    }
}
