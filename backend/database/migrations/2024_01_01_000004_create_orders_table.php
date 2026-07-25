<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code',40)->unique();
            $table->enum('discount_type',['percent','fixed'])->default('percent');
            $table->decimal('discount_value',10,2);
            $table->decimal('min_subtotal',10,2)->default(0);
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('usage_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('expires_at')->nullable();
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number',20)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status',['pending','confirmed','packed','shipped','delivered','cancelled','returned'])->default('pending');
            $table->enum('payment_method',['cod','jazzcash','easypaisa','bank_transfer'])->default('cod');
            $table->enum('payment_status',['unpaid','pending_review','paid','refunded','failed'])->default('unpaid');
            $table->decimal('subtotal',10,2)->default(0);
            $table->decimal('shipping_fee',10,2)->default(0);
            $table->decimal('discount_amount',10,2)->default(0);
            $table->decimal('total',10,2)->default(0);
            $table->string('guest_name')->nullable();
            $table->string('guest_email')->nullable();
            $table->string('guest_phone',20)->nullable();
            $table->string('shipping_full_name');
            $table->string('shipping_phone',20);
            $table->string('shipping_street');
            $table->string('shipping_city');
            $table->string('shipping_province')->nullable();
            $table->string('shipping_postal_code',20)->nullable();
            $table->text('notes')->nullable();
            $table->string('gateway_txn_ref',100)->nullable();
            $table->string('payment_proof')->nullable();
            $table->boolean('whatsapp_sent')->default(false);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('size_id')->nullable()->constrained('product_sizes')->nullOnDelete();
            $table->string('size_label',20)->nullable();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->decimal('unit_price',10,2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('order_items'); Schema::dropIfExists('orders'); Schema::dropIfExists('coupons'); }
};
