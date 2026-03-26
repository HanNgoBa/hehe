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
        Schema::table('stores', function (Blueprint $table) {
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('open_hours')->nullable();
            $table->string('weblink')->nullable();
            $table->string('img_local')->nullable();
            $table->string('icon_local')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn([
                'city',
                'country',
                'open_hours',
                'weblink',
                'img_local',
                'icon_local'
            ]);
        });
    }
};
