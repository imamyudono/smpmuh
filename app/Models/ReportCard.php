<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportCard extends Model
{
    protected $fillable = [
        'student_id', 'semester_id', 'class_id', 'total_score', 'rank',
        'teacher_notes', 'principal_notes', 'status', 'generated_at',
    ];

    protected function casts(): array
    {
        return ['total_score' => 'decimal:2', 'generated_at' => 'datetime'];
    }

    public function student() { return $this->belongsTo(Student::class); }
    public function semester() { return $this->belongsTo(Semester::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
}
