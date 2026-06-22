<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['check_in_start', 'late_after', 'check_out_start']);
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->time('check_in_start')->after('radius_meters');
            $table->time('late_after')->after('check_in_start');
            $table->time('check_out_start')->after('late_after');
        });
    }
};
