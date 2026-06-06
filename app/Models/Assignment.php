<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = [
        'subject_id', 'class_id', 'teacher_id', 'title', 'description',
        'due_date', 'max_score', 'allow_late', 'attachments', 'is_published',
    ];

    protected function casts(): array
    {
        return ['due_date' => 'datetime', 'max_score' => 'decimal:2', 'allow_late' => 'boolean', 'attachments' => 'array', 'is_published' => 'boolean'];
    }

    public function subject() { return $this->belongsTo(Subject::class); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }
}
