<?php

namespace Tests\Unit;

use App\Models\PromoCode;
use App\Models\Zone;
use App\Services\PricingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_haversine_quote_across_all_five_services_and_surcharges(): void
    {
        $this->seed(DatabaseSeeder::class);
        $pricing = app(PricingService::class);

        $klojen = Zone::where('code', 'MLG-KJN')->firstOrFail();
        $lowokwaru = Zone::where('code', 'MLG-LWK')->firstOrFail();

        // Same zone returns baseline 1.80 km
        $this->assertSame(1.80, $pricing->haversineDistanceKm($klojen, $klojen));

        // Talangan services (makanan, minuman, pasar) add jastip fee when item cost > 0
        foreach (['makanan', 'minuman', 'pasar'] as $svc) {
            $quote = $pricing->quote($svc, $klojen, $lowokwaru, 1.0, 45000);
            $this->assertSame(3000, $quote['jastip_fee_idr']);
            $this->assertSame(0, $quote['weight_surcharge_idr']);
            $this->assertSame(45000, $quote['estimated_item_cost_idr']);
            $this->assertGreaterThan(1.8, $quote['distance_km']);
        }

        // Paket & Barang > 5 kg trigger weight surcharge (8 kg -> 3 kg * 2000 = 6000) and NO jastip fee
        foreach (['paket', 'barang'] as $svc) {
            $quote = $pricing->quote($svc, $klojen, $lowokwaru, 8.0, 50000);
            $this->assertSame(0, $quote['jastip_fee_idr']);
            $this->assertSame(6000, $quote['weight_surcharge_idr']);
            $this->assertSame(0, $quote['estimated_item_cost_idr']);
        }

        // Promo code discount calculation
        $quotePromo = $pricing->quote('pasar', $klojen, $lowokwaru, 1.0, 50000, 'HEMATKOTA30');
        $this->assertTrue($quotePromo['promo_valid']);
        $this->assertGreaterThan(0, $quotePromo['discount_idr']);

        // Exhausted promo returns invalid
        PromoCode::where('code', 'HEMATKOTA30')->update(['used_count' => 100]);
        $quoteExhausted = $pricing->quote('pasar', $klojen, $lowokwaru, 1.0, 50000, 'HEMATKOTA30');
        $this->assertFalse($quoteExhausted['promo_valid']);
        $this->assertSame(0, $quoteExhausted['discount_idr']);
    }
}
