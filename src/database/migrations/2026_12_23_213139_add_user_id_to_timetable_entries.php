<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->after('id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->unique(
                ['user_id', 'course_id'],
                'timetable_entries_user_id_course_id_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('timetable_entries', function (Blueprint $table) {
            $table->dropUnique('timetable_entries_user_id_course_id_unique');
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};