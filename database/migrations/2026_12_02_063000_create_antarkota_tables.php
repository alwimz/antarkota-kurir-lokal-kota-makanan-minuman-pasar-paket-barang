<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('zones', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->string('subdistricts', 255)->nullable();
            $table->decimal('latitude', 10, 6);
            $table->decimal('longitude', 10, 6);
            $table->unsignedInteger('base_fare_idr');
            $table->unsignedInteger('per_km_fare_idr');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('courier_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('home_zone_id')->constrained('zones')->restrictOnDelete();
            $table->string('vehicle_type', 100);
            $table->string('vehicle_plate', 30);
            $table->string('verification_status', 32)->default('pending_verification')->index();
            $table->text('rejection_reason')->nullable();
            $table->boolean('is_online')->default(false)->index();
            $table->bigInteger('deposit_balance_idr')->default(0);
            $table->decimal('rating_avg', 3, 2)->default(5.00);
            $table->unsignedInteger('completed_orders_count')->default(0);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index('home_zone_id');
        });

        Schema::create('customer_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('zone_id')->constrained('zones')->restrictOnDelete();
            $table->string('label', 50);
            $table->string('recipient_name', 120);
            $table->string('recipient_phone', 30);
            $table->text('full_address');
            $table->string('notes', 255)->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->index('user_id');
        });

        Schema::create('city_settings', function (Blueprint $table) {
            $table->id();
            $table->string('city_name', 100);
            $table->decimal('platform_commission_percent', 5, 2)->default(15.00);
            $table->unsignedInteger('jastip_fee_idr')->default(3000);
            $table->decimal('extra_weight_threshold_kg', 5, 2)->default(5.00);
            $table->unsignedInteger('extra_weight_fare_per_kg_idr')->default(2000);
            $table->unsignedInteger('min_courier_deposit_idr')->default(20000);
            $table->string('support_whatsapp', 30);
            $table->timestamps();
        });

        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 24)->unique();
            $table->string('title', 120);
            $table->string('discount_type', 16); // flat | percent
            $table->unsignedInteger('discount_value');
            $table->unsignedInteger('max_discount_idr')->nullable();
            $table->unsignedInteger('min_order_idr')->default(0);
            $table->unsignedInteger('max_quota');
            $table->unsignedInteger('used_count')->default(0);
            $table->unsignedInteger('per_user_limit')->default(1);
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('resi_number', 32)->unique();
            $table->string('idempotency_key', 100)->nullable();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('service_type', 24)->index(); // makanan, minuman, pasar, paket, barang
            $table->string('status', 32)->default('menunggu_kurir')->index();
            $table->string('payment_method', 32)->index(); // tunai_penjemput, cod_penerima, saldo_transfer
            $table->foreignId('origin_zone_id')->constrained('zones')->restrictOnDelete();
            $table->foreignId('destination_zone_id')->constrained('zones')->restrictOnDelete();
            $table->text('pickup_address');
            $table->string('pickup_contact_name', 120);
            $table->string('pickup_contact_phone', 30);
            $table->text('dropoff_address');
            $table->string('recipient_name', 120);
            $table->string('recipient_phone', 30);
            $table->string('merchant_name', 150)->nullable();
            $table->text('package_description')->nullable();
            $table->boolean('is_fragile')->default(false);
            $table->decimal('estimated_weight_kg', 6, 2)->default(1.00);
            $table->decimal('distance_km', 6, 2);
            $table->unsignedInteger('base_fare_idr');
            $table->unsignedInteger('distance_fare_idr');
            $table->unsignedInteger('weight_surcharge_idr')->default(0);
            $table->unsignedInteger('jastip_fee_idr')->default(0);
            $table->foreignId('promo_code_id')->nullable()->constrained('promo_codes')->nullOnDelete();
            $table->unsignedInteger('discount_idr')->default(0);
            $table->unsignedInteger('delivery_fee_total_idr');
            $table->unsignedInteger('estimated_item_cost_idr')->default(0);
            $table->unsignedInteger('grand_total_idr');
            $table->unsignedInteger('platform_commission_idr')->default(0);
            $table->unsignedInteger('courier_net_earning_idr')->default(0);
            $table->string('handover_pin', 4);
            $table->string('pickup_proof_photo')->nullable();
            $table->string('delivery_proof_photo')->nullable();
            $table->text('customer_notes')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('in_transit_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->unique(['customer_id', 'idempotency_key']);
            $table->index('customer_id');
            $table->index('courier_id');
            $table->index('origin_zone_id');
            $table->index('destination_zone_id');
            $table->index('created_at');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('item_name', 150);
            $table->unsignedInteger('qty')->default(1);
            $table->string('unit', 40)->nullable();
            $table->string('notes', 255)->nullable();
            $table->unsignedInteger('estimated_price_idr')->default(0);
            $table->timestamps();

            $table->index('order_id');
        });

        Schema::create('order_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32);
            $table->string('note', 255)->nullable();
            $table->timestamps();

            $table->index('order_id');
        });

        Schema::create('promo_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_code_id')->constrained('promo_codes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->unsignedInteger('discount_idr');
            $table->timestamps();

            $table->index(['promo_code_id', 'user_id']);
        });

        Schema::create('order_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('message');
            $table->timestamps();

            $table->index('order_id');
            $table->index('sender_id');
        });

        Schema::create('order_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('courier_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();

            $table->index('customer_id');
            $table->index('courier_id');
        });

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courier_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->string('type', 32)->index();
            $table->bigInteger('amount_idr');
            $table->bigInteger('balance_before_idr');
            $table->bigInteger('balance_after_idr');
            $table->string('description', 255);
            $table->timestamps();

            $table->index('courier_user_id');
            $table->index('order_id');
        });

        Schema::create('topup_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courier_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('amount_idr');
            $table->string('bank_sender', 100);
            $table->string('proof_image_path');
            $table->string('status', 24)->default('pending')->index();
            $table->text('admin_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index('courier_user_id');
        });

        Schema::create('withdraw_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('courier_user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('amount_idr');
            $table->string('bank_name', 100);
            $table->string('account_number', 60);
            $table->string('account_holder', 120);
            $table->string('status', 24)->default('pending')->index();
            $table->string('transfer_reference', 100)->nullable();
            $table->text('admin_note')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();

            $table->index('courier_user_id');
        });

        Schema::create('cod_reconciliations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained('orders')->cascadeOnDelete();
            $table->foreignId('courier_user_id')->constrained('users')->cascadeOnDelete();
            $table->string('payment_method', 32);
            $table->unsignedInteger('cash_collected_idr');
            $table->unsignedInteger('platform_commission_idr');
            $table->string('status', 24)->default('pending')->index();
            $table->foreignId('reconciled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reconciled_at')->nullable();
            $table->timestamps();

            $table->index('courier_user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cod_reconciliations');
        Schema::dropIfExists('withdraw_requests');
        Schema::dropIfExists('topup_requests');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('order_reviews');
        Schema::dropIfExists('order_messages');
        Schema::dropIfExists('promo_usages');
        Schema::dropIfExists('order_status_logs');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('city_settings');
        Schema::dropIfExists('customer_addresses');
        Schema::dropIfExists('courier_profiles');
        Schema::dropIfExists('zones');
    }
};
