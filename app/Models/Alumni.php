<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumni extends Model
{
    protected $table = 'alumni';

    protected $fillable = [
        'student_id', 'name', 'nisn', 'graduation_year', 'class_name',
        'current_education', 'current_workplace', 'phone', 'email', 'address', 'testimonial',
    ];

    public function student() { return $this->belongsTo(Student::class); }
}
