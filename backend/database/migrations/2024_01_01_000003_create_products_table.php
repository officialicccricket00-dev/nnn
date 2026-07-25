<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('gender',['girls','boys','unisex'])->default('girls');
            $table->unsignedSmallInteger('age_min')->default(3);
            $table->unsignedSmallInteger('age_max')->default(12);
            $table->decimal('price',10,2);
            $table->decimal('compare_at_price',10,2)->nullable();
            $table->string('sku',64)->nullable();
            $table->string('tag',30)->nullable();
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->decimal('rating_avg',3,2)->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->string('primary_image')->nullable();
            $table->string('secondary_image')->nullable();
            $table->string('primary_image_url',500)->nullable();
            $table->string('secondary_image_url',500)->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });

        Schema::create('product_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('size_label',20);
            $table->decimal('price_adjustment',8,2)->default(0);
            $table->unsignedInteger('stock_quantity')->default(10);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('product_sizes'); Schema::dropIfExists('products'); }
};
