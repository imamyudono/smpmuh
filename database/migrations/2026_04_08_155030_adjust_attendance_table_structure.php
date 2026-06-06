<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // schedule_id is already added by the previous migration (065024)
            if (!Schema::hasColumn('attendances', 'schedule_id')) {
                $table->foreignId('schedule_id')->after('class_id')->nullable()->constrained()->nullOnDelete();
            }

            // Drop legacy columns
            $columns = [];
            if (Schema::hasColumn('attendances', 'check_in_time')) {
                $columns[] = 'check_in_time';
            }
            if (Schema::hasColumn('attendances', 'method')) {
                $columns[] = 'method';
            }
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });

        // Handle unique constraints - check existence before modifying
        $indexes = collect(DB::select("SHOW INDEX FROM attendances"))
            ->pluck('Key_name')
            ->unique()
            ->toArray();

        if (in_array('attendances_student_id_date_unique', $indexes)) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropUnique(['student_id', 'date']);
            });
        }

        if (!in_array('attendance_unique_per_session', $indexes) && !in_array('attendances_student_date_schedule_unique', $indexes)) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->unique(['student_id', 'date', 'schedule_id'], 'attendance_unique_per_session');
            });
        }
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropUnique('attendance_unique_per_session');
            $table->unique(['student_id', 'date']);

            $table->dropConstrainedForeignId('schedule_id');
            $table->time('check_in_time')->nullable();
            $table->enum('method', ['manual', 'qr', 'geofence'])->default('manual');
        });
    }
};
