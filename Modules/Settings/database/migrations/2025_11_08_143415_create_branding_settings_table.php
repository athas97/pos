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
        if (!Schema::hasTable('branding_settings')) {
            Schema::create('branding_settings', function (Blueprint $table) {
                $table->id();
                $table->string('primary_color')->default('#3B82F6');
                $table->string('secondary_color')->default('#1E40AF');
                $table->string('logo')->nullable();
                $table->string('favicon')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branding_settings');
    }
};
