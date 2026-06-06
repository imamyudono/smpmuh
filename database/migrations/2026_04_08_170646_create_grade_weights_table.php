<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grade_weights', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            // Weights in percentage (0-100)
            $table->integer('weight_attendance')->default(20);
            $table->integer('weight_daily')->default(20);
            $table->integer('weight_assignment')->default(20);
            $table->integer('weight_uts')->default(20);
            $table->integer('weight_uas')->default(20);
            $table->timestamps();

            $table->unique(['teacher_id', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grade_weights');
    }
};
