<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['student_id', 'class_id', 'schedule_id', 'subject_id', 'date', 'status', 'notes', 'recorded_by'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function schedule() { return $this->belongsTo(Schedule::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function recorder() { return $this->belongsTo(User::class, 'recorded_by'); }
}
