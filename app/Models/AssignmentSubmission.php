<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    protected $fillable = [
        'assignment_id', 'student_id', 'content', 'file_path', 'score',
        'feedback', 'submitted_at', 'graded_at', 'graded_by', 'status',
    ];

    protected function casts(): array
    {
        return ['score' => 'decimal:2', 'submitted_at' => 'datetime', 'graded_at' => 'datetime'];
    }

    public function assignment() { return $this->belongsTo(Assignment::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function grader() { return $this->belongsTo(User::class, 'graded_by'); }
}
