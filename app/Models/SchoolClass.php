<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = ['name', 'grade_level', 'academic_year_id', 'homeroom_teacher_id', 'capacity'];

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function homeroomTeacher() { return $this->belongsTo(User::class, 'homeroom_teacher_id'); }
    public function students() { return $this->hasMany(Student::class, 'class_id'); }
    public function schedules() { return $this->hasMany(Schedule::class, 'class_id'); }
    public function attendances() { return $this->hasMany(Attendance::class, 'class_id'); }
}
