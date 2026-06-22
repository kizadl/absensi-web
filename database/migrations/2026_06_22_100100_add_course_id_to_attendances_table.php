<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL cannot drop a unique index while a FK column is part of that index.
        // Drop the FK first (by column array — SQLite-compatible), then the unique
        // index (also by column array), then re-add course_id + new unique + FK.
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id', 'date']);
        });

        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('course_id')
                ->after('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unique(['user_id', 'course_id', 'date']);

            // Re-add the user_id FK that was dropped above.
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id', 'course_id', 'date']);
            $table->dropConstrainedForeignId('course_id');
            $table->unique(['user_id', 'date']);
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });
    }
};
