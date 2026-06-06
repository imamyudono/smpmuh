<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'nisn', 'nis', 'class_id', 'entry_year', 'status',
        'address', 'birth_date', 'birth_place', 'gender', 'religion',
        'parent_name', 'parent_phone', 'parent_email', 'blood_type', 'photo',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function class() { return $this->belongsTo(SchoolClass::class, 'class_id'); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function reportCards() { return $this->hasMany(ReportCard::class); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }
}
