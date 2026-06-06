<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeWeight extends Model
{
    protected $fillable = [
        'teacher_id',
        'subject_id',
        'weight_attendance',
        'weight_daily',
        'weight_assignment',
        'weight_uts',
        'weight_uas'
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
}
