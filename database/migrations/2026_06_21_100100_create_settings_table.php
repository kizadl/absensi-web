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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('campus_name');
            $table->decimal('campus_lat', 10, 7);
            $table->decimal('campus_lng', 10, 7);
            $table->integer('radius_meters');
            $table->time('check_in_start');
            $table->time('late_after');
            $table->time('check_out_start');
            $table->string('timezone');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
