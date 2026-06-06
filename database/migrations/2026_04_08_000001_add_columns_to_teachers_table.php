<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('religion');
            $table->boolean('is_active')->default(true)->after('photo');
            $table->string('phone')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['photo', 'is_active', 'phone']);
        });
    }
};
