<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->string('student_name');
            $table->date('birth_date');
            $table->string('birth_place');
            $table->enum('gender', ['L', 'P']);
            $table->text('address');
            $table->string('previous_school')->nullable();
            $table->string('parent_name');
            $table->string('parent_phone');
            $table->string('parent_email')->nullable();
            $table->string('nisn_previous')->nullable();
            $table->json('grades_report')->nullable();
            $table->json('documents')->nullable();
            $table->enum('status', ['pending', 'verified', 'accepted', 'rejected', 'enrolled'])->default('pending');
            $table->text('notes')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('registration_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->cascadeOnDelete();
            $table->enum('document_type', ['photo', 'birth_cert', 'family_card', 'report_card', 'other']);
            $table->string('file_path');
            $table->string('original_name');
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });

        Schema::create('alumni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('nisn')->nullable();
            $table->year('graduation_year');
            $table->string('class_name')->nullable();
            $table->string('current_education')->nullable();
            $table->string('current_workplace')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->text('testimonial')->nullable();
            $table->timestamps();
        });

        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('file_type');
            $table->unsignedInteger('file_size')->default(0);
            $table->enum('category', ['document', 'form', 'report', 'other'])->default('document');
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_public')->default(true);
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('media_library', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type');
            $table->unsignedInteger('file_size')->default(0);
            $table->string('alt_text')->nullable();
            $table->string('folder')->default('general');
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();
        });

        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->enum('category', ['furniture', 'electronic', 'book', 'lab_equipment', 'sports', 'other'])->default('other');
            $table->string('location')->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->enum('condition', ['good', 'fair', 'poor', 'damaged'])->default('good');
            $table->date('acquisition_date')->nullable();
            $table->string('acquisition_source')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
        Schema::dropIfExists('media_library');
        Schema::dropIfExists('downloads');
        Schema::dropIfExists('alumni');
        Schema::dropIfExists('registration_documents');
        Schema::dropIfExists('registrations');
    }
};
