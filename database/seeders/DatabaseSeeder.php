<?php

namespace Database\Seeders;

use App\Models\CitySetting;
use App\Models\CodReconciliation;
use App\Models\CourierProfile;
use App\Models\CustomerAddress;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderMessage;
use App\Models\OrderReview;
use App\Models\OrderStatusLog;
use App\Models\PromoCode;
use App\Models\TopupRequest;
use App\Models\User;
use App\Models\WalletTransaction;
use App\Models\WithdrawRequest;
use App\Models\Zone;
use App\Services\PricingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password123');
        $pricing = app(PricingService::class);

        CitySetting::create([
            'city_name' => 'Kota Malang',
            'platform_commission_percent' => 15.00,
            'jastip_fee_idr' => 3000,
            'extra_weight_threshold_kg' => 5.00,
            'extra_weight_fare_per_kg_idr' => 2000,
            'min_courier_deposit_idr' => 20000,
            'support_whatsapp' => '081234567890',
        ]);

        // 1 Admin Kota
        $admin = $this->createUser('Admin AntarKota', 'admin@antarkota.id', '081100000001', $password, User::ROLE_ADMIN);

        // 8 Zona Kecamatan
        $zonesData = [
            ['MLG-KJN', 'Kecamatan Klojen', 'Alun-alun, Oro-oro Dowo, Rampal Celaket', -7.977800, 112.630500, 6000, 2500],
            ['MLG-LWK', 'Kecamatan Lowokwaru', 'Dinoyo, Ketawanggede, Tlogomas', -7.946500, 112.615200, 6000, 2500],
            ['MLG-BLM', 'Kecamatan Blimbing', 'Arjosari, Purwantoro, Polehan', -7.943800, 112.651800, 6500, 2500],
            ['MLG-SKN', 'Kecamatan Sukun', 'Bandulan, Pisangcandi, Gadang', -8.001200, 112.614500, 6500, 2500],
            ['MLG-KDK', 'Kecamatan Kedungkandang', 'Sawojajar, Lesanpuro, Buring', -7.986500, 112.662400, 7000, 2800],
            ['MLG-DAU', 'Kecamatan Dau', 'Landungsari, Mulyoagung, Sengkaling', -7.926500, 112.578500, 8000, 3000],
            ['MLG-KGP', 'Kecamatan Karangploso', 'Kepuharjo, Girimoyo, Ngijo', -7.893200, 112.601200, 8500, 3000],
            ['MLG-PKJ', 'Kecamatan Pakis', 'Mangliawan, Sekarpuro, Asrikaton', -7.959800, 112.712400, 8500, 3000],
        ];

        $zones = [];
        foreach ($zonesData as [$code, $name, $subs, $lat, $lng, $base, $perKm]) {
            $zones[$code] = Zone::create([
                'code' => $code,
                'name' => $name,
                'subdistricts' => $subs,
                'latitude' => $lat,
                'longitude' => $lng,
                'base_fare_idr' => $base,
                'per_km_fare_idr' => $perKm,
                'is_active' => true,
            ]);
        }

        // 2 Pelanggan + Alamat Favorit
        $raka = $this->createUser('Raka Pratama', 'raka@antarkota.id', '081211112222', $password, User::ROLE_CUSTOMER);
        $nadia = $this->createUser('Nadia Kusuma', 'nadia@antarkota.id', '081233334444', $password, User::ROLE_CUSTOMER);

        $this->createAddress($raka, $zones['MLG-LWK'], 'Rumah', 'Raka Pratama', '081211112222', 'Jl. MT Haryono No. 118, Dinoyo, Lowokwaru', 'Pagar biru depan pos ronda', true);
        $this->createAddress($raka, $zones['MLG-KJN'], 'Kantor', 'Raka Pratama', '081211112222', 'Jl. Basuki Rahmat No. 42, Klojen', 'Titip di resepsionis lantai 1', false);
        $this->createAddress($nadia, $zones['MLG-BLM'], 'Rumah', 'Nadia Kusuma', '081233334444', 'Jl. Sulfat Agung No. 19, Purwantoro, Blimbing', 'Rumah cat krem', true);
        $this->createAddress($nadia, $zones['MLG-KDK'], 'Toko', 'Toko Nadia Craft', '081233334444', 'Jl. Danau Toba Blok E4, Sawojajar, Kedungkandang', 'Ruko sebelah apotek', false);

        // 3 Mitra Kurir (2 Aktif + 1 Pending)
        $budi = $this->createCourier('Budi Santoso', 'budi.kurir@antarkota.id', '081355556661', $password, $zones['MLG-KJN'], 'Honda Vario 160', 'N 4128 AB', CourierProfile::STATUS_ACTIVE, true, 150000, 4.92, 24);
        $dimas = $this->createCourier('Dimas Wahyu', 'dimas.kurir@antarkota.id', '081355556662', $password, $zones['MLG-LWK'], 'Yamaha NMAX', 'N 5890 CD', CourierProfile::STATUS_ACTIVE, true, 95000, 4.88, 18);
        $this->createCourier('Fajar Hidayat', 'fajar.kurir@antarkota.id', '081355556663', $password, $zones['MLG-SKN'], 'Honda Beat Street', 'N 3317 EF', CourierProfile::STATUS_PENDING, false, 0, 5.00, 0);

        // 2 Kode Promo
        PromoCode::create([
            'code' => 'HEMATKOTA30',
            'title' => 'Diskon Ongkir 30% Dalam Kota',
            'discount_type' => 'percent',
            'discount_value' => 30,
            'max_discount_idr' => 8000,
            'min_order_idr' => 10000,
            'max_quota' => 100,
            'used_count' => 1,
            'per_user_limit' => 3,
            'starts_at' => now()->subDays(7),
            'ends_at' => now()->addDays(45),
            'is_active' => true,
        ]);

        PromoCode::create([
            'code' => 'KIRIMBARANG5K',
            'title' => 'Potongan Ongkir Flat Rp 5.000',
            'discount_type' => 'flat',
            'discount_value' => 5000,
            'max_discount_idr' => 5000,
            'min_order_idr' => 12000,
            'max_quota' => 50,
            'used_count' => 0,
            'per_user_limit' => 2,
            'starts_at' => now()->subDays(3),
            'ends_at' => now()->addDays(30),
            'is_active' => true,
        ]);

        // Generate clean sample proof images via GD for seeded visual proof galleries
        $pickupProof = $this->ensureSeedImage('seed-proofs/nota-warung-demo.jpg', 'Nota & Paket Terverifikasi', [29, 78, 216]);
        $deliveryProof = $this->ensureSeedImage('seed-proofs/serah-terima-demo.jpg', 'Bukti Serah Terima Penerima', [5, 150, 105]);
        $topupProof = $this->ensureSeedImage('seed-proofs/bukti-transfer-demo.jpg', 'Bukti Transfer Deposit BRI Rp 50.000', [15, 41, 107]);

        // 6 Orders representing all 5 services across statuses
        // 1. Makanan — dalam_pengantaran
        $q1 = $pricing->quote('makanan', $zones['MLG-KJN'], $zones['MLG-LWK'], 1.0, 42000);
        $o1 = $this->seedOrder([
            'resi_number' => 'AK-20261202-0001',
            'customer_id' => $raka->id,
            'courier_id' => $budi->id,
            'service_type' => 'makanan',
            'status' => 'dalam_pengantaran',
            'payment_method' => 'cod_penerima',
            'origin' => $zones['MLG-KJN'],
            'destination' => $zones['MLG-LWK'],
            'pickup_address' => 'Warung Bu Sari, Jl. Kawi No. 14, Klojen',
            'pickup_contact_name' => 'Warung Bu Sari',
            'pickup_contact_phone' => '081399900011',
            'dropoff_address' => 'Jl. MT Haryono No. 118, Dinoyo, Lowokwaru',
            'recipient_name' => 'Raka Pratama',
            'recipient_phone' => '081211112222',
            'merchant_name' => 'Warung Nusantara Bu Sari',
            'package_description' => null,
            'is_fragile' => false,
            'estimated_weight_kg' => 1.0,
            'quote' => $q1,
            'handover_pin' => '4821',
            'pickup_proof_photo' => $pickupProof,
            'customer_notes' => 'Sambal dipisah dan jangan terlalu berminyak ya Mas.',
            'accepted_at' => now()->subMinutes(22),
            'picked_up_at' => now()->subMinutes(12),
            'in_transit_at' => now()->subMinutes(6),
            'created_at' => now()->subMinutes(26),
        ], [
            ['item_name' => 'Ayam Goreng Lengkuas + Nasi Hangat', 'qty' => 2, 'unit' => 'porsi', 'notes' => 'Pedas sedang, sambal pisah', 'estimated_price_idr' => 18000],
            ['item_name' => 'Sayur Asem Jakarta', 'qty' => 1, 'unit' => 'mangkuk', 'notes' => 'Hangat', 'estimated_price_idr' => 6000],
        ], [$raka->id, $budi->id]);

        OrderMessage::create(['order_id' => $o1->id, 'sender_id' => $budi->id, 'message' => 'Siap Mas Raka, pesanan di Warung Bu Sari sudah saya beli & nota sudah difoto ya.']);
        OrderMessage::create(['order_id' => $o1->id, 'sender_id' => $raka->id, 'message' => 'Terima kasih Mas Budi, nanti langsung ketuk pagar biru saja ya.']);

        // 2. Minuman — belanja_diambil
        $q2 = $pricing->quote('minuman', $zones['MLG-LWK'], $zones['MLG-BLM'], 1.0, 54000);
        $this->seedOrder([
            'resi_number' => 'AK-20261202-0002',
            'customer_id' => $nadia->id,
            'courier_id' => $dimas->id,
            'service_type' => 'minuman',
            'status' => 'belanja_diambil',
            'payment_method' => 'saldo_transfer',
            'origin' => $zones['MLG-LWK'],
            'destination' => $zones['MLG-BLM'],
            'pickup_address' => 'Kedai Kopi Kota, Jl. Soekarno Hatta No. 88, Lowokwaru',
            'pickup_contact_name' => 'Kasir Kopi Kota',
            'pickup_contact_phone' => '081399900022',
            'dropoff_address' => 'Jl. Sulfat Agung No. 19, Purwantoro, Blimbing',
            'recipient_name' => 'Nadia Kusuma',
            'recipient_phone' => '081233334444',
            'merchant_name' => 'Kedai Kopi Kota',
            'package_description' => null,
            'is_fragile' => true,
            'estimated_weight_kg' => 1.0,
            'quote' => $q2,
            'handover_pin' => '7390',
            'pickup_proof_photo' => $pickupProof,
            'customer_notes' => 'Minta cup holder anti tumpah dan es batu dikurangi.',
            'accepted_at' => now()->subMinutes(18),
            'picked_up_at' => now()->subMinutes(5),
            'created_at' => now()->subMinutes(20),
        ], [
            ['item_name' => 'Es Kopi Susu Gula Aren', 'qty' => 2, 'unit' => 'cup', 'notes' => 'Less ice, normal sugar', 'estimated_price_idr' => 18000],
            ['item_name' => 'Matcha Boba Cream', 'qty' => 1, 'unit' => 'cup', 'notes' => 'Seal rapat anti tumpah', 'estimated_price_idr' => 18000],
        ], [$nadia->id, $dimas->id]);

        // 3. Pasar — menunggu_kurir (Siap diuji di Bursa Kurir / Live Dispatch)
        $q3 = $pricing->quote('pasar', $zones['MLG-KJN'], $zones['MLG-KDK'], 2.5, 85000);
        $this->seedOrder([
            'resi_number' => 'AK-20261202-0003',
            'customer_id' => $nadia->id,
            'courier_id' => null,
            'service_type' => 'pasar',
            'status' => 'menunggu_kurir',
            'payment_method' => 'cod_penerima',
            'origin' => $zones['MLG-KJN'],
            'destination' => $zones['MLG-KDK'],
            'pickup_address' => 'Pasar Besar Malang (Los Sayur & Ayam Pagi), Klojen',
            'pickup_contact_name' => 'Lapak Ibu Aminah',
            'pickup_contact_phone' => '081399900033',
            'dropoff_address' => 'Jl. Danau Toba Blok E4, Sawojajar, Kedungkandang',
            'recipient_name' => 'Nadia Kusuma',
            'recipient_phone' => '081233334444',
            'merchant_name' => 'Pasar Pagi Segar',
            'package_description' => null,
            'is_fragile' => false,
            'estimated_weight_kg' => 2.5,
            'quote' => $q3,
            'handover_pin' => '6248',
            'customer_notes' => 'Pilih sayur bayam yang masih segar dan ayam potong bersih.',
            'created_at' => now()->subMinutes(9),
        ], [
            ['item_name' => 'Ayam Fillet Dada Segar', 'qty' => 1, 'unit' => 'kg', 'notes' => 'Minta potong dadu', 'estimated_price_idr' => 45000],
            ['item_name' => 'Bayam & Wortel Segar', 'qty' => 2, 'unit' => 'ikat', 'notes' => 'Daun segar tidak layu', 'estimated_price_idr' => 14000],
            ['item_name' => 'Bawang Merah & Bawang Putih', 'qty' => 1, 'unit' => 'pack', 'notes' => 'Masing-masing 250gr', 'estimated_price_idr' => 18000],
            ['item_name' => 'Cabai Rawit Merah', 'qty' => 1, 'unit' => 'ons', 'notes' => 'Yang pedas segar', 'estimated_price_idr' => 8000],
        ], [$nadia->id]);

        // 4. Paket — menuju_jemput
        $q4 = $pricing->quote('paket', $zones['MLG-BLM'], $zones['MLG-SKN'], 1.5, 0);
        $this->seedOrder([
            'resi_number' => 'AK-20261202-0004',
            'customer_id' => $raka->id,
            'courier_id' => $budi->id,
            'service_type' => 'paket',
            'status' => 'menuju_jemput',
            'payment_method' => 'tunai_penjemput',
            'origin' => $zones['MLG-BLM'],
            'destination' => $zones['MLG-SKN'],
            'pickup_address' => 'Boutique Kirana Olshop, Jl. A. Yani No. 55, Blimbing',
            'pickup_contact_name' => 'Admin Kirana Olshop',
            'pickup_contact_phone' => '081399900044',
            'dropoff_address' => 'Jl. Raya Bandulan No. 72, Sukun',
            'recipient_name' => 'Tari Wulandari',
            'recipient_phone' => '085644445555',
            'merchant_name' => null,
            'package_description' => '2 dus paket baju gamis & kerudung rapi tersegel lakban',
            'is_fragile' => false,
            'estimated_weight_kg' => 1.5,
            'quote' => $q4,
            'handover_pin' => '5164',
            'customer_notes' => 'Ambil di meja packing depan.',
            'accepted_at' => now()->subMinutes(4),
            'created_at' => now()->subMinutes(10),
        ], [], [$raka->id, $budi->id]);

        // 5. Barang — selesai (berat 8 kg > 5 kg threshold + review + mutasi)
        $q5 = $pricing->quote('barang', $zones['MLG-KDK'], $zones['MLG-DAU'], 8.0, 0);
        $o5 = $this->seedOrder([
            'resi_number' => 'AK-20261202-0005',
            'customer_id' => $nadia->id,
            'courier_id' => $dimas->id,
            'service_type' => 'barang',
            'status' => 'selesai',
            'payment_method' => 'saldo_transfer',
            'origin' => $zones['MLG-KDK'],
            'destination' => $zones['MLG-DAU'],
            'pickup_address' => 'Jl. Danau Toba Blok E4, Sawojajar, Kedungkandang',
            'pickup_contact_name' => 'Nadia Craft',
            'pickup_contact_phone' => '081233334444',
            'dropoff_address' => 'Jl. Raya Tlogomas / Landungsari No. 21, Dau',
            'recipient_name' => 'Studio Desain Karya',
            'recipient_phone' => '081377778888',
            'merchant_name' => null,
            'package_description' => '2 rim kertas A4 tebal & perlengkapan cetak craft (8 kg)',
            'is_fragile' => true,
            'estimated_weight_kg' => 8.0,
            'quote' => $q5,
            'handover_pin' => '9204',
            'pickup_proof_photo' => $pickupProof,
            'delivery_proof_photo' => $deliveryProof,
            'customer_notes' => 'Ikat kuat di jok belakang dan hindari hujan.',
            'accepted_at' => now()->subHours(4),
            'picked_up_at' => now()->subHours(3)->subMinutes(40),
            'in_transit_at' => now()->subHours(3)->subMinutes(20),
            'completed_at' => now()->subHours(3),
            'created_at' => now()->subHours(4)->subMinutes(15),
        ], [], [$nadia->id, $dimas->id]);

        OrderReview::create([
            'order_id' => $o5->id,
            'customer_id' => $nadia->id,
            'courier_id' => $dimas->id,
            'rating' => 5,
            'comment' => 'Kurir datang tepat waktu, barang 8 kg aman sampai tujuan tanpa lecet!',
        ]);

        WalletTransaction::create([
            'courier_user_id' => $dimas->id,
            'order_id' => $o5->id,
            'type' => 'order_earning',
            'amount_idr' => $o5->courier_net_earning_idr,
            'balance_before_idr' => 95000 - $o5->courier_net_earning_idr,
            'balance_after_idr' => 95000,
            'description' => 'Pendapatan bersih ongkir order '.$o5->resi_number,
        ]);

        // 6. Makanan — selesai (Tunai Penjemput + Review + COD Reconciliation)
        $q6 = $pricing->quote('makanan', $zones['MLG-LWK'], $zones['MLG-KJN'], 1.0, 36000);
        $o6 = $this->seedOrder([
            'resi_number' => 'AK-20261202-0006',
            'customer_id' => $raka->id,
            'courier_id' => $budi->id,
            'service_type' => 'makanan',
            'status' => 'selesai',
            'payment_method' => 'tunai_penjemput',
            'origin' => $zones['MLG-LWK'],
            'destination' => $zones['MLG-KJN'],
            'pickup_address' => 'Bakso Bakar Tlogomas, Jl. Raya Tlogomas No. 31, Lowokwaru',
            'pickup_contact_name' => 'Bakso Bakar Tlogomas',
            'pickup_contact_phone' => '081322223333',
            'dropoff_address' => 'Jl. Basuki Rahmat No. 42, Klojen',
            'recipient_name' => 'Raka Pratama',
            'recipient_phone' => '081211112222',
            'merchant_name' => 'Bakso Bakar Tlogomas',
            'package_description' => null,
            'is_fragile' => false,
            'estimated_weight_kg' => 1.0,
            'quote' => $q6,
            'handover_pin' => '3185',
            'pickup_proof_photo' => $pickupProof,
            'delivery_proof_photo' => $deliveryProof,
            'customer_notes' => 'Kuah dipisah dalam plastik tebal.',
            'accepted_at' => now()->subDays(1)->addMinutes(5),
            'picked_up_at' => now()->subDays(1)->addMinutes(18),
            'in_transit_at' => now()->subDays(1)->addMinutes(24),
            'completed_at' => now()->subDays(1)->addMinutes(40),
            'created_at' => now()->subDays(1),
        ], [
            ['item_name' => 'Bakso Bakar Spesial Isi 10', 'qty' => 2, 'unit' => 'porsi', 'notes' => 'Bumbu kacang ekstra', 'estimated_price_idr' => 18000],
        ], [$raka->id, $budi->id]);

        OrderReview::create([
            'order_id' => $o6->id,
            'customer_id' => $raka->id,
            'courier_id' => $budi->id,
            'rating' => 5,
            'comment' => 'Makanan masih panas saat sampai kantor, kurir sangat ramah dan cepat!',
        ]);

        WalletTransaction::create([
            'courier_user_id' => $budi->id,
            'order_id' => $o6->id,
            'type' => 'commission_deduction',
            'amount_idr' => -$o6->platform_commission_idr,
            'balance_before_idr' => 190000 + $o6->platform_commission_idr,
            'balance_after_idr' => 190000,
            'description' => 'Potongan komisi platform order '.$o6->resi_number,
        ]);

        CodReconciliation::create([
            'order_id' => $o6->id,
            'courier_user_id' => $budi->id,
            'payment_method' => 'tunai_penjemput',
            'cash_collected_idr' => $o6->grand_total_idr,
            'platform_commission_idr' => $o6->platform_commission_idr,
        ]);

        // Seed 1 pending Top-Up (Dimas) and 1 pending Withdraw (Budi) for /admin/finance
        TopupRequest::create([
            'courier_user_id' => $dimas->id,
            'amount_idr' => 50000,
            'bank_sender' => 'BRI - Dimas Wahyu',
            'proof_image_path' => $topupProof,
        ]);

        $withdraw = WithdrawRequest::create([
            'courier_user_id' => $budi->id,
            'amount_idr' => 40000,
            'bank_name' => 'BCA',
            'account_number' => '8120987654',
            'account_holder' => 'Budi Santoso',
        ]);

        WalletTransaction::create([
            'courier_user_id' => $budi->id,
            'type' => 'withdraw_hold',
            'amount_idr' => -40000,
            'balance_before_idr' => 190000,
            'balance_after_idr' => 150000,
            'description' => 'Penahanan saldo untuk pengajuan Withdraw (#WD-'.$withdraw->id.')',
        ]);

        // Add initial topup log for Budi so wallet history is realistic
        WalletTransaction::create([
            'courier_user_id' => $budi->id,
            'type' => 'topup',
            'amount_idr' => 190000,
            'balance_before_idr' => 0,
            'balance_after_idr' => 190000,
            'description' => 'Deposit awal mitra kurir (#TU-INIT)',
        ]);

        // 7. Minuman — selesai (untuk genap 3 testimoni nyata di Beranda)
        $q7 = $pricing->quote('minuman', $zones['MLG-KJN'], $zones['MLG-BLM'], 1.0, 28000);
        $o7 = $this->seedOrder([
            'resi_number' => 'AK-20261202-0007',
            'customer_id' => $raka->id,
            'courier_id' => $dimas->id,
            'service_type' => 'minuman',
            'status' => 'selesai',
            'payment_method' => 'saldo_transfer',
            'origin' => $zones['MLG-KJN'],
            'destination' => $zones['MLG-BLM'],
            'pickup_address' => 'Kedai Kopi Kota, Jl. Ijen No. 12, Klojen',
            'pickup_contact_name' => 'Barista Kopi Kota',
            'pickup_contact_phone' => '081399900077',
            'dropoff_address' => 'Jl. Ahmad Yani Utara No. 8, Blimbing',
            'recipient_name' => 'Dina Maharani',
            'recipient_phone' => '081288889999',
            'merchant_name' => 'Kedai Kopi Kota',
            'package_description' => null,
            'is_fragile' => true,
            'estimated_weight_kg' => 1.0,
            'quote' => $q7,
            'handover_pin' => '6412',
            'pickup_proof_photo' => $pickupProof,
            'delivery_proof_photo' => $deliveryProof,
            'customer_notes' => 'Gunakan cup holder agar tidak tumpah.',
            'accepted_at' => now()->subDays(2)->addMinutes(4),
            'picked_up_at' => now()->subDays(2)->addMinutes(12),
            'in_transit_at' => now()->subDays(2)->addMinutes(18),
            'completed_at' => now()->subDays(2)->addMinutes(31),
            'created_at' => now()->subDays(2),
        ], [
            ['item_name' => 'Es Matcha Oat Latte', 'qty' => 2, 'unit' => 'cup', 'notes' => 'Less ice, seal rapat', 'estimated_price_idr' => 14000],
        ], [$raka->id, $dimas->id]);

        OrderReview::create([
            'order_id' => $o7->id,
            'customer_id' => $raka->id,
            'courier_id' => $dimas->id,
            'rating' => 5,
            'comment' => 'Minuman dingin tetap segar, cup tersegel rapi anti tumpah, dan PIN serah terima super aman!',
        ]);
    }

    private function createUser(string $name, string $email, string $phone, string $password, string $role): User
    {
        $user = new User;
        $user->name = $name;
        $user->email = $email;
        $user->phone = $phone;
        $user->password = $password;
        $user->role = $role;
        $user->is_active = true;
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    private function createAddress(User $user, Zone $zone, string $label, string $recipient, string $phone, string $address, string $notes, bool $isDefault): void
    {
        $addr = new CustomerAddress;
        $addr->user_id = $user->id;
        $addr->zone_id = $zone->id;
        $addr->label = $label;
        $addr->recipient_name = $recipient;
        $addr->recipient_phone = $phone;
        $addr->full_address = $address;
        $addr->notes = $notes;
        $addr->is_default = $isDefault;
        $addr->save();
    }

    private function createCourier(
        string $name,
        string $email,
        string $phone,
        string $password,
        Zone $zone,
        string $vehicleType,
        string $vehiclePlate,
        string $verificationStatus,
        bool $isOnline,
        int $depositBalance,
        float $ratingAvg,
        int $completedCount,
    ): User {
        $user = $this->createUser($name, $email, $phone, $password, User::ROLE_COURIER);

        $profile = new CourierProfile;
        $profile->user_id = $user->id;
        $profile->home_zone_id = $zone->id;
        $profile->vehicle_type = $vehicleType;
        $profile->vehicle_plate = $vehiclePlate;
        $profile->verification_status = $verificationStatus;
        $profile->is_online = $isOnline;
        $profile->deposit_balance_idr = $depositBalance;
        $profile->rating_avg = $ratingAvg;
        $profile->completed_orders_count = $completedCount;
        $profile->verified_at = $verificationStatus === CourierProfile::STATUS_ACTIVE ? now()->subDays(10) : null;
        $profile->save();

        return $user;
    }

    /**
     * @param  array<string, mixed>  $attrs
     * @param  list<array<string, mixed>>  $items
     * @param  list<int>  $actors
     */
    private function seedOrder(array $attrs, array $items, array $actors): Order
    {
        $quote = $attrs['quote'];
        $order = new Order;
        $order->resi_number = $attrs['resi_number'];
        $order->customer_id = $attrs['customer_id'];
        $order->courier_id = $attrs['courier_id'];
        $order->service_type = $attrs['service_type'];
        $order->status = $attrs['status'];
        $order->payment_method = $attrs['payment_method'];
        $order->origin_zone_id = $attrs['origin']->id;
        $order->destination_zone_id = $attrs['destination']->id;
        $order->pickup_address = $attrs['pickup_address'];
        $order->pickup_contact_name = $attrs['pickup_contact_name'];
        $order->pickup_contact_phone = $attrs['pickup_contact_phone'];
        $order->dropoff_address = $attrs['dropoff_address'];
        $order->recipient_name = $attrs['recipient_name'];
        $order->recipient_phone = $attrs['recipient_phone'];
        $order->merchant_name = $attrs['merchant_name'];
        $order->package_description = $attrs['package_description'];
        $order->is_fragile = $attrs['is_fragile'];
        $order->estimated_weight_kg = $attrs['estimated_weight_kg'];
        $order->distance_km = $quote['distance_km'];
        $order->base_fare_idr = $quote['base_fare_idr'];
        $order->distance_fare_idr = $quote['distance_fare_idr'];
        $order->weight_surcharge_idr = $quote['weight_surcharge_idr'];
        $order->jastip_fee_idr = $quote['jastip_fee_idr'];
        $order->discount_idr = $quote['discount_idr'];
        $order->delivery_fee_total_idr = $quote['delivery_fee_total_idr'];
        $order->estimated_item_cost_idr = $quote['estimated_item_cost_idr'];
        $order->grand_total_idr = $quote['grand_total_idr'];
        $order->platform_commission_idr = $quote['platform_commission_idr'];
        $order->courier_net_earning_idr = $quote['courier_net_earning_idr'];
        $order->handover_pin = $attrs['handover_pin'];
        $order->pickup_proof_photo = $attrs['pickup_proof_photo'] ?? null;
        $order->delivery_proof_photo = $attrs['delivery_proof_photo'] ?? null;
        $order->customer_notes = $attrs['customer_notes'];
        $order->accepted_at = $attrs['accepted_at'] ?? null;
        $order->picked_up_at = $attrs['picked_up_at'] ?? null;
        $order->in_transit_at = $attrs['in_transit_at'] ?? null;
        $order->completed_at = $attrs['completed_at'] ?? null;
        $order->created_at = $attrs['created_at'];
        $order->updated_at = $attrs['completed_at'] ?? $attrs['in_transit_at'] ?? $attrs['picked_up_at'] ?? $attrs['accepted_at'] ?? $attrs['created_at'];
        $order->save();

        foreach ($items as $item) {
            OrderItem::create(array_merge($item, ['order_id' => $order->id]));
        }

        $customerActor = $actors[0];
        $courierActor = $actors[1] ?? null;

        OrderStatusLog::create([
            'order_id' => $order->id,
            'actor_id' => $customerActor,
            'from_status' => null,
            'to_status' => 'menunggu_kurir',
            'note' => 'Order dibuat oleh pelanggan.',
            'created_at' => $attrs['created_at'],
            'updated_at' => $attrs['created_at'],
        ]);

        if (! empty($attrs['accepted_at']) && $courierActor) {
            OrderStatusLog::create([
                'order_id' => $order->id,
                'actor_id' => $courierActor,
                'from_status' => 'menunggu_kurir',
                'to_status' => 'menuju_jemput',
                'note' => 'Kurir menerima order dan menuju titik penjemputan.',
                'created_at' => $attrs['accepted_at'],
                'updated_at' => $attrs['accepted_at'],
            ]);
        }

        if (! empty($attrs['picked_up_at']) && $courierActor) {
            OrderStatusLog::create([
                'order_id' => $order->id,
                'actor_id' => $courierActor,
                'from_status' => 'menuju_jemput',
                'to_status' => 'belanja_diambil',
                'note' => 'Pesanan / barang sudah diambil beserta foto bukti.',
                'created_at' => $attrs['picked_up_at'],
                'updated_at' => $attrs['picked_up_at'],
            ]);
        }

        if (! empty($attrs['in_transit_at']) && $courierActor) {
            OrderStatusLog::create([
                'order_id' => $order->id,
                'actor_id' => $courierActor,
                'from_status' => 'belanja_diambil',
                'to_status' => 'dalam_pengantaran',
                'note' => 'Kurir dalam perjalanan mengantar pesanan ke tujuan.',
                'created_at' => $attrs['in_transit_at'],
                'updated_at' => $attrs['in_transit_at'],
            ]);
        }

        if (! empty($attrs['completed_at']) && $courierActor) {
            OrderStatusLog::create([
                'order_id' => $order->id,
                'actor_id' => $courierActor,
                'from_status' => 'dalam_pengantaran',
                'to_status' => 'selesai',
                'note' => 'Pesanan diterima & diverifikasi dengan PIN 4-digit.',
                'created_at' => $attrs['completed_at'],
                'updated_at' => $attrs['completed_at'],
            ]);
        }

        return $order;
    }

    /**
     * @param  array{0: int, 1: int, 2: int}  $bgRgb
     */
    private function ensureSeedImage(string $path, string $label, array $bgRgb): string
    {
        if (! Storage::disk('public')->exists($path)) {
            $img = imagecreatetruecolor(640, 400);
            $bg = imagecolorallocate($img, $bgRgb[0], $bgRgb[1], $bgRgb[2]);
            $card = imagecolorallocate($img, 255, 255, 255);
            $ink = imagecolorallocate($img, 15, 23, 42);
            $accent = imagecolorallocate($img, 249, 115, 22);
            imagefilledrectangle($img, 0, 0, 640, 400, $bg);
            imagefilledrectangle($img, 36, 48, 604, 352, $card);
            imagefilledrectangle($img, 36, 48, 604, 64, $accent);
            imagestring($img, 5, 64, 110, 'ANTARKOTA - BUKTI RESMI', $ink);
            imagestring($img, 4, 64, 160, $label, $ink);
            imagestring($img, 3, 64, 210, 'Terverifikasi Sistem Kota Malang', $ink);
            ob_start();
            imagejpeg($img, null, 90);
            $bytes = ob_get_clean();
            imagedestroy($img);
            if ($bytes !== false) {
                Storage::disk('public')->put($path, $bytes);
            }
        }

        return $path;
    }
}
