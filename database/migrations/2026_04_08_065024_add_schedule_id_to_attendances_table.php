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
        Schema::table('attendances', function (Blueprint $table) {
            $table->foreignId('schedule_id')->nullable()->after('class_id')->constrained()->nullOnDelete();
            
            // Add normal index first to satisfy FK
            $table->index('student_id');
            
            $table->dropUnique(['student_id', 'date']);
            
            $table->unique(['student_id', 'date', 'schedule_id'], 'attendances_student_date_schedule_unique');
        });
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendances_student_date_schedule_unique');
            $table->unique(['student_id', 'date']);
            $table->dropIndex(['student_id']);
            $table->dropForeign(['schedule_id']);
            $table->dropColumn('schedule_id');
        });
    }
};
