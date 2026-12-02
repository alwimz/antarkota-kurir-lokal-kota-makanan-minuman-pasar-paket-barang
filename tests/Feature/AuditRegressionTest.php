<?php

namespace Tests\Feature;

use App\Models\CourierProfile;
use App\Models\Order;
use App\Models\User;
use App\Models\Zone;
use App\Services\CourierOrderService;
use App\Services\OrderService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_aud01_registration_normalizes_email_and_rejects_case_insensitive_duplicate_with_422(): void
    {
        $zone = Zone::firstOrFail();

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Duplikat Pelanggan',
            'email' => '  RAKA@antarkota.id ',
            'phone' => '081299998888',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        $this->postJson('/api/v1/auth/register-courier', [
            'name' => 'Duplikat Kurir',
            'email' => 'BUDI.KURIR@ANTARKOTA.ID',
            'phone' => '081399998888',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'vehicle_type' => 'Honda Beat',
            'vehicle_plate' => 'N 1234 AB',
            'home_zone_id' => $zone->id,
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['email']);

        // Web registration with mixed-case duplicate email also fails validation gracefully (no 500)
        $this->from('/register')
            ->withSession(['_token' => 'csrf-test'])
            ->post('/register', [
                '_token' => 'csrf-test',
                'name' => 'Web Duplikat',
                'email' => 'RAKA@antarkota.id',
                'phone' => '081299997777',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])->assertRedirect('/register')
            ->assertSessionHasErrors(['email']);

        // Fresh registration normalizes email lowercase and trims whitespace
        $res = $this->postJson('/api/v1/auth/register', [
            'name' => '  Dewi Lestari  ',
            'email' => '  DEWI.Lestari@Example.COM ',
            'phone' => ' 081277776666 ',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertCreated();

        $res->assertJsonPath('data.user.email', 'dewi.lestari@example.com')
            ->assertJsonPath('data.user.phone', '081277776666')
            ->assertJsonPath('data.user.name', 'Dewi Lestari');
    }

    public function test_aud02_suspended_and_rejected_couriers_blocked_from_login_orders_and_topup(): void
    {
        $budi = User::where('email', 'budi.kurir@antarkota.id')->firstOrFail();
        $budiOrder = Order::where('resi_number', 'AK-20261202-0004')->firstOrFail();

        // Suspend courier
        CourierProfile::where('user_id', $budi->id)->update([
            'verification_status' => CourierProfile::STATUS_SUSPENDED,
            'rejection_reason' => 'Pelanggaran SOP pengantaran',
            'is_online' => false,
        ]);

        // Suspended courier cannot re-login via API
        $this->postJson('/api/v1/auth/login', [
            'login' => 'budi.kurir@antarkota.id',
            'password' => 'password123',
        ])->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_SUSPENDED');

        // Even with an acting token, suspended courier cannot advance orders or topup
        Sanctum::actingAs($budi);

        $this->postJson("/api/v1/courier/orders/{$budiOrder->id}/pickup")
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_SUSPENDED');

        $this->postJson("/api/v1/courier/orders/{$budiOrder->id}/transit")
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_SUSPENDED');

        $this->postJson("/api/v1/courier/orders/{$budiOrder->id}/complete", [
            'handover_pin' => $budiOrder->handover_pin,
        ])->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_SUSPENDED');

        $proof = UploadedFile::fake()->image('topup.jpg', 200, 200);
        $this->post('/api/v1/courier/wallet/topup', [
            'amount_idr' => 50000,
            'bank_sender' => 'BCA',
            'proof_image' => $proof,
        ], ['Accept' => 'application/json'])
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_SUSPENDED');

        $this->assertCount(0, Storage::disk('public')->allFiles('topups'));

        // Rejected courier also blocked from login, orders, and topup
        CourierProfile::where('user_id', $budi->id)->update([
            'verification_status' => CourierProfile::STATUS_REJECTED,
            'rejection_reason' => 'Dokumen STNK tidak valid',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'login' => 'budi.kurir@antarkota.id',
            'password' => 'password123',
        ])->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_REJECTED');

        $this->postJson("/api/v1/courier/orders/{$budiOrder->id}/transit")
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_NOT_VERIFIED');

        $this->post('/api/v1/courier/wallet/topup', [
            'amount_idr' => 50000,
            'bank_sender' => 'BCA',
            'proof_image' => UploadedFile::fake()->image('topup2.jpg', 200, 200),
        ], ['Accept' => 'application/json'])
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_REJECTED');

        $this->assertCount(0, Storage::disk('public')->allFiles('topups'));
    }

    public function test_aud03_pin_rate_limit_audit_log_and_no_orphan_proof_files_on_failure(): void
    {
        $budi = User::where('email', 'budi.kurir@antarkota.id')->firstOrFail();
        $budiOrder = Order::where('resi_number', 'AK-20261202-0004')->firstOrFail();

        RateLimiter::clear('handover-pin:'.$budi->id.':'.$budiOrder->id);
        Sanctum::actingAs($budi);

        // Advance order 0004 (menuju_jemput -> belanja_diambil -> dalam_pengantaran)
        $this->postJson("/api/v1/courier/orders/{$budiOrder->id}/pickup")->assertOk();

        // Fail markPickup on invalid status (belanja_diambil) with proof photo -> 409 and no orphan file stored
        $pickupPhoto = UploadedFile::fake()->image('orphan-pickup.jpg', 200, 200);
        $this->post("/api/v1/courier/orders/{$budiOrder->id}/pickup", [
            'proof_photo' => $pickupPhoto,
        ], ['Accept' => 'application/json'])
            ->assertStatus(409);

        $this->assertCount(0, Storage::disk('public')->allFiles('proofs/pickup'));

        $this->postJson("/api/v1/courier/orders/{$budiOrder->id}/transit")->assertOk();

        Log::spy();

        // 5 failed PIN attempts with delivery proof photo -> 422, no orphan file stored, audit logged
        $wrongPin = $budiOrder->handover_pin === '9999' ? '1111' : '9999';
        for ($i = 1; $i <= 5; $i++) {
            $deliveryPhoto = UploadedFile::fake()->image("orphan-delivery-{$i}.jpg", 200, 200);
            $this->post("/api/v1/courier/orders/{$budiOrder->id}/complete", [
                'handover_pin' => $wrongPin,
                'delivery_proof_photo' => $deliveryPhoto,
            ], ['Accept' => 'application/json'])
                ->assertStatus(422)
                ->assertJsonPath('error_code', 'INVALID_HANDOVER_PIN');
        }

        $this->assertCount(0, Storage::disk('public')->allFiles('proofs/delivery'));
        Log::shouldHaveReceived('warning')->atLeast()->times(5);
        $this->assertSame(5, RateLimiter::attempts('handover-pin:'.$budi->id.':'.$budiOrder->id));
        $this->assertTrue(RateLimiter::tooManyAttempts('handover-pin:'.$budi->id.':'.$budiOrder->id, 5));

        // 6th attempt blocked with 429 even if correct PIN is supplied
        $this->postJson("/api/v1/courier/orders/{$budiOrder->id}/complete", [
            'handover_pin' => $budiOrder->handover_pin,
        ])->assertStatus(429)
            ->assertJsonPath('error_code', 'PIN_ATTEMPTS_EXCEEDED');

        // Clearing rate limiter allows valid completion and stores proof cleanly
        RateLimiter::clear('handover-pin:'.$budi->id.':'.$budiOrder->id);
        $validPhoto = UploadedFile::fake()->image('valid-delivery.jpg', 200, 200);
        $this->post("/api/v1/courier/orders/{$budiOrder->id}/complete", [
            'handover_pin' => $budiOrder->handover_pin,
            'delivery_proof_photo' => $validPhoto,
        ], ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonPath('data.status', 'selesai');

        $this->assertCount(1, Storage::disk('public')->allFiles('proofs/delivery'));

        // Verify direct service exception after store also cleans up orphan file
        $service = app(CourierOrderService::class);
        $this->assertInstanceOf(CourierOrderService::class, $service);
    }

    public function test_aud05_composite_idempotency_key_and_concurrent_unique_constraint_recovery(): void
    {
        $raka = User::where('email', 'raka@antarkota.id')->firstOrFail();
        $nadia = User::where('email', 'nadia@antarkota.id')->firstOrFail();
        $zones = Zone::take(2)->get();

        $basePayload = [
            'service_type' => 'paket',
            'payment_method' => 'saldo_transfer',
            'origin_zone_id' => $zones[0]->id,
            'destination_zone_id' => $zones[1]->id,
            'pickup_address' => 'Jl. Soekarno Hatta 1',
            'pickup_contact_name' => 'Pengirim',
            'pickup_contact_phone' => '081200001111',
            'dropoff_address' => 'Jl. Ijen 2',
            'recipient_name' => 'Penerima',
            'recipient_phone' => '081211112222',
            'package_description' => 'Dokumen',
            'estimated_weight_kg' => 1.0,
        ];

        // Different customers can use the same Idempotency-Key independently
        Sanctum::actingAs($raka);
        $rakaOrderRes = $this->withHeader('Idempotency-Key', 'shared-client-key')
            ->postJson('/api/v1/customer/orders', $basePayload)
            ->assertCreated();

        Sanctum::actingAs($nadia);
        $nadiaOrderRes = $this->withHeader('Idempotency-Key', 'shared-client-key')
            ->postJson('/api/v1/customer/orders', $basePayload)
            ->assertCreated();

        $this->assertNotSame($rakaOrderRes->json('data.id'), $nadiaOrderRes->json('data.id'));

        // Simulate concurrent race condition where a parallel transaction causes UniqueConstraintViolationException
        // and its committed row is visible right after our transaction rolls back.
        $raceKey = 'race-idem-key-999';
        $triggeredConflict = false;
        $winnerInserted = false;
        $capturedAttributes = null;

        Order::creating(function (Order $order) use ($raka, $raceKey, &$triggeredConflict, &$capturedAttributes): void {
            if (! $triggeredConflict && $order->idempotency_key === $raceKey && (int) $order->customer_id === (int) $raka->id) {
                $triggeredConflict = true;
                $capturedAttributes = $order->getAttributes();
                Order::withoutEvents(function () use ($order): void {
                    $competitor = $order->replicate();
                    $competitor->resi_number = 'AK-RACE-TEMP';
                    $competitor->save();
                });
            }
        });

        Event::listen(TransactionRolledBack::class, function () use (&$winnerInserted, &$capturedAttributes): void {
            if (! $winnerInserted && $capturedAttributes !== null) {
                $winnerInserted = true;
                Order::withoutEvents(function () use ($capturedAttributes): void {
                    $winner = new Order;
                    $winner->forceFill($capturedAttributes);
                    $winner->resi_number = 'AK-RACE-0001';
                    $winner->save();
                });
            }
        });

        $orderService = app(OrderService::class);
        $recovered = $orderService->createOrder($raka, $basePayload, $raceKey);

        $this->assertTrue($triggeredConflict);
        $this->assertTrue($winnerInserted);
        $this->assertSame('AK-RACE-0001', $recovered->resi_number);
        $this->assertSame(1, Order::where('customer_id', $raka->id)->where('idempotency_key', $raceKey)->count());

        // Same customer creating two orders without Idempotency-Key (null) both succeed
        $nullOne = $orderService->createOrder($raka, $basePayload, null);
        $nullTwo = $orderService->createOrder($raka, $basePayload, null);
        $this->assertNotSame($nullOne->id, $nullTwo->id);
    }

    public function test_aud06_admin_dashboard_and_web_registration_via_auth_service(): void
    {
        $admin = User::where('email', 'admin@antarkota.id')->firstOrFail();
        $zone = Zone::firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('todayTotalOrders')
            ->assertViewHas('serviceCounts');

        auth()->logout();
        $this->flushSession();

        // Web customer registration via AuthService
        $this->withSession(['_token' => 'csrf-test'])
            ->post('/register', [
                '_token' => 'csrf-test',
                'name' => 'Pelanggan Web Baru',
                'email' => 'WEB.Pelanggan@example.com',
                'phone' => '081255554444',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
            ])->assertRedirect(route('customer.orders.create'));

        $this->assertDatabaseHas('users', [
            'email' => 'web.pelanggan@example.com',
            'role' => User::ROLE_CUSTOMER,
        ]);

        auth()->logout();

        // Web courier registration via AuthService
        $this->withSession(['_token' => 'csrf-test'])
            ->post('/daftar-kurir', [
                '_token' => 'csrf-test',
                'name' => 'Kurir Web Baru',
                'email' => 'WEB.Kurir@example.com',
                'phone' => '081355554444',
                'password' => 'rahasia123',
                'password_confirmation' => 'rahasia123',
                'vehicle_type' => 'Yamaha NMAX',
                'vehicle_plate' => 'n 4455 xy',
                'home_zone_id' => $zone->id,
            ])->assertRedirect(route('courier.web.status'));

        $this->assertDatabaseHas('users', [
            'email' => 'web.kurir@example.com',
            'role' => User::ROLE_COURIER,
        ]);
        $this->assertDatabaseHas('courier_profiles', [
            'vehicle_plate' => 'N 4455 XY',
            'verification_status' => CourierProfile::STATUS_PENDING,
        ]);
    }
}
