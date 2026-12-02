<?php

namespace Tests\Feature;

use App\Models\CodReconciliation;
use App\Models\CourierProfile;
use App\Models\Order;
use App\Models\PromoCode;
use App\Models\User;
use App\Models\Zone;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AntarKotaApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_track_hides_sensitive_customer_and_pin_fields(): void
    {
        $res = $this->getJson('/api/v1/track/AK-20261202-0001');
        $res->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.resi_number', 'AK-20261202-0001');

        $data = $res->json('data');
        $this->assertArrayNotHasKey('handover_pin', $data);
        $this->assertArrayNotHasKey('recipient_phone', $data);
        $this->assertArrayNotHasKey('pickup_address', $data);
        $this->assertArrayNotHasKey('dropoff_address', $data);
        $this->assertArrayNotHasKey('platform_commission_idr', $data);
        $this->assertSame('Budi', $data['courier']['first_name']);
    }

    public function test_customer_and_courier_registration_and_login_flow(): void
    {
        $zone = Zone::firstOrFail();

        // Customer register
        $custRes = $this->postJson('/api/v1/auth/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'phone' => '081299990001',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);
        $custRes->assertCreated()->assertJsonPath('data.user.role', 'customer');

        // Courier register starts pending_verification
        $courRes = $this->postJson('/api/v1/auth/register-courier', [
            'name' => 'Andi Kurir',
            'email' => 'andi.kurir@example.com',
            'phone' => '081399990002',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'vehicle_type' => 'Honda Scoopy',
            'vehicle_plate' => 'N 7788 ZZ',
            'home_zone_id' => $zone->id,
        ]);
        $courRes->assertCreated()
            ->assertJsonPath('data.user.role', 'courier')
            ->assertJsonPath('data.courier_profile.verification_status', 'pending_verification');

        // Pending courier blocked from pool & availability (403)
        $token = $courRes->json('data.token');
        $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/v1/courier/pool')
            ->assertStatus(403)
            ->assertJsonPath('error_code', 'COURIER_NOT_VERIFIED');
    }

    public function test_validation_422_and_idempotent_order_creation_and_cancel_restores_promo(): void
    {
        $raka = User::where('email', 'raka@antarkota.id')->firstOrFail();
        $zones = Zone::take(2)->get();
        Sanctum::actingAs($raka);

        // Missing items for makanan -> 422
        $this->postJson('/api/v1/customer/orders', [
            'service_type' => 'makanan',
            'payment_method' => 'cod_penerima',
            'origin_zone_id' => $zones[0]->id,
            'destination_zone_id' => $zones[1]->id,
            'pickup_address' => 'Jl. Kawi 10',
            'pickup_contact_name' => 'Warung',
            'pickup_contact_phone' => '081200001111',
            'dropoff_address' => 'Jl. Dinoyo 20',
            'recipient_name' => 'Raka',
            'recipient_phone' => '081211112222',
        ])->assertStatus(422);

        $promoBefore = PromoCode::where('code', 'HEMATKOTA30')->value('used_count');
        $payload = [
            'service_type' => 'pasar',
            'payment_method' => 'saldo_transfer',
            'origin_zone_id' => $zones[0]->id,
            'destination_zone_id' => $zones[1]->id,
            'pickup_address' => 'Pasar Besar Malang',
            'pickup_contact_name' => 'Ibu Pasar',
            'pickup_contact_phone' => '081200001111',
            'dropoff_address' => 'Jl. Dinoyo 20',
            'recipient_name' => 'Raka Pratama',
            'recipient_phone' => '081211112222',
            'estimated_item_cost_idr' => 50000,
            'promo_code' => 'HEMATKOTA30',
            'items' => [
                ['item_name' => 'Sayur Bayam', 'qty' => 2, 'notes' => 'Segar'],
            ],
        ];

        $first = $this->withHeader('Idempotency-Key', 'idem-test-001')
            ->postJson('/api/v1/customer/orders', $payload)
            ->assertCreated();
        $second = $this->withHeader('Idempotency-Key', 'idem-test-001')
            ->postJson('/api/v1/customer/orders', $payload)
            ->assertCreated();

        $this->assertSame($first->json('data.id'), $second->json('data.id'));
        $this->assertSame($promoBefore + 1, PromoCode::where('code', 'HEMATKOTA30')->value('used_count'));

        // Cancel restores promo quota
        $orderId = $first->json('data.id');
        $this->postJson("/api/v1/customer/orders/{$orderId}/cancel", ['reason' => 'Salah pesan'])
            ->assertOk();
        $this->assertSame($promoBefore, PromoCode::where('code', 'HEMATKOTA30')->value('used_count'));
    }

    public function test_anti_idor_between_customers_and_couriers(): void
    {
        $raka = User::where('email', 'raka@antarkota.id')->firstOrFail();
        $nadia = User::where('email', 'nadia@antarkota.id')->firstOrFail();
        $dimas = User::where('email', 'dimas.kurir@antarkota.id')->firstOrFail();

        $rakaOrder = Order::where('customer_id', $raka->id)->firstOrFail();
        $budiOrder = Order::where('resi_number', 'AK-20261202-0004')->firstOrFail();

        // Customer Nadia cannot view or cancel Raka's order
        Sanctum::actingAs($nadia);
        $this->getJson("/api/v1/customer/orders/{$rakaOrder->id}")->assertForbidden();
        $this->postJson("/api/v1/customer/orders/{$rakaOrder->id}/cancel")->assertForbidden();

        // Customer cannot access courier endpoints
        $this->getJson('/api/v1/courier/pool')->assertForbidden();

        // Courier Dimas cannot operate on Budi's assigned order
        Sanctum::actingAs($dimas);
        $this->getJson("/api/v1/courier/orders/{$budiOrder->id}")->assertForbidden();
        $this->postJson("/api/v1/courier/orders/{$budiOrder->id}/pickup")->assertForbidden();
    }

    public function test_courier_take_order_race_deposit_check_and_pin_atomic_commission(): void
    {
        $budi = User::where('email', 'budi.kurir@antarkota.id')->firstOrFail();
        $dimas = User::where('email', 'dimas.kurir@antarkota.id')->firstOrFail();
        $poolOrder = Order::where('resi_number', 'AK-20261202-0003')->firstOrFail();

        // Deposit below min_courier_deposit_idr (20000) -> 422
        CourierProfile::where('user_id', $dimas->id)->update(['deposit_balance_idr' => 5000]);
        Sanctum::actingAs($dimas);
        $this->postJson("/api/v1/courier/orders/{$poolOrder->id}/take")
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'INSUFFICIENT_DEPOSIT');

        // Budi takes order -> 200 OK
        $budiBalanceBefore = $budi->courierProfile->deposit_balance_idr;
        Sanctum::actingAs($budi);
        $this->postJson("/api/v1/courier/orders/{$poolOrder->id}/take")
            ->assertOk()
            ->assertJsonPath('data.status', 'menuju_jemput');

        // Restore Dimas deposit and attempt to take same order -> 409 Conflict
        CourierProfile::where('user_id', $dimas->id)->update(['deposit_balance_idr' => 95000]);
        Sanctum::actingAs($dimas);
        $this->postJson("/api/v1/courier/orders/{$poolOrder->id}/take")
            ->assertStatus(409)
            ->assertJsonPath('error_code', 'ORDER_ALREADY_TAKEN');

        // Budi advances pickup with sanitized image upload -> transit -> wrong PIN (422) -> right PIN (200)
        Sanctum::actingAs($budi);
        $photo = UploadedFile::fake()->image('nota.jpg', 320, 240);
        $this->post("/api/v1/courier/orders/{$poolOrder->id}/pickup", [
            'proof_photo' => $photo,
            'note' => 'Belanja pasar selesai',
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.status', 'belanja_diambil');

        $this->postJson("/api/v1/courier/orders/{$poolOrder->id}/transit")
            ->assertOk()
            ->assertJsonPath('data.status', 'dalam_pengantaran');

        // Wrong PIN rejected without mutating wallet
        $this->postJson("/api/v1/courier/orders/{$poolOrder->id}/complete", ['handover_pin' => '0000'])
            ->assertStatus(422)
            ->assertJsonPath('error_code', 'INVALID_HANDOVER_PIN');

        // Correct PIN settles COD commission atomically
        $this->postJson("/api/v1/courier/orders/{$poolOrder->id}/complete", ['handover_pin' => $poolOrder->handover_pin])
            ->assertOk()
            ->assertJsonPath('data.status', 'selesai');

        $budiProfileAfter = $budi->courierProfile->fresh();
        $this->assertSame(
            $budiBalanceBefore - $poolOrder->platform_commission_idr,
            $budiProfileAfter->deposit_balance_idr,
        );
        $this->assertDatabaseHas('cod_reconciliations', [
            'order_id' => $poolOrder->id,
            'courier_user_id' => $budi->id,
            'status' => CodReconciliation::STATUS_PENDING,
        ]);
    }

    public function test_wallet_topup_withdraw_hold_and_admin_reject_refund_atomically(): void
    {
        $dimas = User::where('email', 'dimas.kurir@antarkota.id')->firstOrFail();
        $admin = User::where('email', 'admin@antarkota.id')->firstOrFail();

        Sanctum::actingAs($dimas);
        $initialBalance = $dimas->courierProfile->deposit_balance_idr; // 95000

        // Over-balance withdraw -> 422
        $this->postJson('/api/v1/courier/wallet/withdraw', [
            'amount_idr' => 200000,
            'bank_name' => 'BCA',
            'account_number' => '123456789',
            'account_holder' => 'Dimas Wahyu',
        ])->assertStatus(422);

        // Valid withdraw holds balance immediately
        $wdRes = $this->postJson('/api/v1/courier/wallet/withdraw', [
            'amount_idr' => 30000,
            'bank_name' => 'BCA',
            'account_number' => '123456789',
            'account_holder' => 'Dimas Wahyu',
        ])->assertCreated();
        $wdId = $wdRes->json('data.id');

        $this->assertSame($initialBalance - 30000, $dimas->courierProfile->fresh()->deposit_balance_idr);

        // Admin rejects withdraw -> balance refunded atomically
        $this->actingAs($admin)
            ->withSession(['_token' => 'csrf-test'])
            ->post("/admin/finance/withdraws/{$wdId}/reject", [
                '_token' => 'csrf-test',
                'reason' => 'Nomor rekening salah',
            ])->assertRedirect();

        $this->assertSame($initialBalance, $dimas->courierProfile->fresh()->deposit_balance_idr);

        // Double reject/approve returns 409 DomainException
        $this->actingAs($admin)
            ->withSession(['_token' => 'csrf-test'])
            ->postJson("/admin/finance/withdraws/{$wdId}/approve", [
                '_token' => 'csrf-test',
                'transfer_reference' => 'TRF-1',
            ])->assertStatus(409);
    }
}
