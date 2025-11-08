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
        if (!Schema::hasTable('plans')) {
            Schema::create('plans', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('stripe_price_id')->nullable();
                $table->string('stripe_product_id')->nullable();
                $table->decimal('price', 10, 2);
                $table->string('currency', 3)->default('usd');
                $table->enum('interval', ['month', 'year'])->default('month');
                $table->integer('interval_count')->default(1);
                $table->text('description')->nullable();
                $table->json('features')->nullable();
                $table->boolean('is_active')->default(true);
                $table->integer('max_users')->nullable();
                $table->integer('max_products')->nullable();
                $table->integer('max_stores')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
