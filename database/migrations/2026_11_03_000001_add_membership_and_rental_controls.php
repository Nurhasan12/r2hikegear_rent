<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->unique();
            $table->string('role')->default('member')->index();
            $table->string('member_status')->default('active');
            $table->bigInteger('point_units')->default(0);
        });
        // Existing accounts used the admin panel before roles existed.
        DB::table('users')->update(['role' => 'admin']);
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('stock_inspection')->default(0);
            $table->unsignedInteger('discount_bps')->default(0);
            $table->boolean('discount_active')->default(false);
        });
        DB::table('products')->where('status', 'Perbaikan')->where('stock_perbaikan', 0)->update(['stock_perbaikan' => DB::raw('stock')]);
        Schema::create('business_locks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('version')->default(0);
        });
        DB::table('business_locks')->insert(['id' => 1, 'version' => 0]);
        Schema::create('point_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('earn_rupiah');
            $table->unsignedBigInteger('earn_units');
            $table->unsignedBigInteger('redeem_min_units');
            $table->unsignedBigInteger('redeem_step_units');
            $table->unsignedInteger('redeem_value');
            $table->timestamp('effective_at')->index();
            $table->foreignId('admin_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
        DB::table('point_rules')->insert([
            'earn_rupiah' => 10000, 'earn_units' => 10000,
            'redeem_min_units' => 200000, 'redeem_step_units' => 200000,
            'redeem_value' => 5000, 'effective_at' => '2026-01-01 00:00:00',
            'created_at' => now(), 'updated_at' => now(),
        ]);
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('type');
            $table->unsignedInteger('value');
            $table->unsignedInteger('min_rental')->default(0);
            $table->unsignedInteger('max_discount')->nullable();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->unsignedInteger('quota');
            $table->unsignedInteger('per_member_limit')->default(1);
            $table->foreignId('member_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::table('sewas', function (Blueprint $table) {
            $table->foreignId('member_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('recognized_at')->nullable()->index();
            $table->timestamp('points_processed_at')->nullable();
            $table->json('point_rule_snapshot')->nullable();
            $table->unsignedInteger('rental_subtotal')->nullable();
            $table->unsignedInteger('voucher_discount')->default(0);
            $table->unsignedInteger('point_discount')->default(0);
            $table->unsignedInteger('refunded_rental')->default(0);
            $table->string('requested_voucher', 50)->nullable();
            $table->boolean('loyalty_eligible')->default(false);
        });
        Schema::table('sewa_items', function (Blueprint $table) {
            $table->unsignedInteger('normal_price')->nullable();
            $table->unsignedInteger('discount_bps')->default(0);
            $table->unsignedInteger('damaged_qty')->default(0);
            $table->unsignedInteger('inspection_qty')->default(0);
            $table->text('return_notes')->nullable();
        });
        Schema::create('point_ledgers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('sewa_id')->nullable()->constrained('sewas')->restrictOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->string('kind');
            $table->bigInteger('delta_units');
            $table->bigInteger('before_units');
            $table->bigInteger('after_units');
            $table->string('idempotency_key')->nullable()->unique();
            $table->text('reason');
            $table->timestamps();
        });
        Schema::create('point_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sewa_id')->unique()->constrained('sewas')->restrictOnDelete();
            $table->foreignId('member_id')->constrained('users')->restrictOnDelete();
            $table->unsignedBigInteger('units');
            $table->json('rule_snapshot');
            $table->unsignedInteger('discount');
            $table->string('status')->default('pending');
            $table->foreignId('admin_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
        Schema::create('voucher_uses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained()->restrictOnDelete();
            $table->foreignId('member_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('sewa_id')->unique()->constrained('sewas')->restrictOnDelete();
            $table->unsignedInteger('discount');
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
        });
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sewa_id')->constrained('sewas')->restrictOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            $table->string('kind');
            $table->unsignedInteger('qty');
            $table->dateTime('occurred_at');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['sewa_id', 'product_id', 'kind']);
        });
        Schema::create('rental_refunds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sewa_id')->constrained('sewas')->restrictOnDelete();
            $table->foreignId('admin_id')->constrained('users')->restrictOnDelete();
            $table->unsignedInteger('amount');
            $table->unsignedInteger('cumulative_amount');
            $table->text('reason');
            $table->timestamps();
            $table->unique(['sewa_id', 'cumulative_amount']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_refunds');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('voucher_uses');
        Schema::dropIfExists('point_redemptions');
        Schema::dropIfExists('point_ledgers');
        Schema::table('sewa_items', fn (Blueprint $table) => $table->dropColumn(['normal_price', 'discount_bps', 'damaged_qty', 'inspection_qty', 'return_notes']));
        Schema::table('sewas', function (Blueprint $table) {
            $table->dropIndex(['recognized_at']);
            $table->dropConstrainedForeignId('member_id');
            $table->dropColumn(['confirmed_at', 'completed_at', 'paid_at', 'recognized_at', 'points_processed_at', 'point_rule_snapshot', 'rental_subtotal', 'voucher_discount', 'point_discount', 'refunded_rental', 'requested_voucher', 'loyalty_eligible']);
        });
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('point_rules');
        Schema::dropIfExists('business_locks');
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['discount_bps', 'discount_active', 'stock_inspection']));
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['phone']);
            $table->dropIndex(['role']);
            $table->dropColumn(['phone', 'role', 'member_status', 'point_units']);
        });
    }
};
