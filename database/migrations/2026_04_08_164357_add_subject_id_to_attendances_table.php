<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('attendances', 'subject_id')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->foreignId('subject_id')->after('schedule_id')->nullable()->constrained()->nullOnDelete();
            });
        }

        // Robust back-fill
        $rawAttendances = DB::table('attendances')->whereNotNull('schedule_id')->whereNull('subject_id')->get();
        foreach ($rawAttendances as $att) {
            $schedule = DB::table('schedules')->where('id', $att->schedule_id)->first();
            if ($schedule) {
                DB::table('attendances')->where('id', $att->id)->update(['subject_id' => $schedule->subject_id]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropConstrainedForeignId('subject_id');
        });
    }
};
