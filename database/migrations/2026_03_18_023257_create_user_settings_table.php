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
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Map Settings
            $table->decimal('map_lat', 10, 8)->default(16.4637);
            $table->decimal('map_lng', 11, 8)->default(107.5909);
            $table->integer('map_zoom')->default(10);
            
            // Allowed Domains (Lưu dưới dạng JSON array)
            $table->json('allowed_domains')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
