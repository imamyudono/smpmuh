<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'user_id', 'nip', 'nuptk', 'subject_specialty', 'education_level', 'join_date',
        'status', 'address', 'birth_date', 'birth_place', 'gender', 'religion',
        'photo', 'is_active', 'phone',
    ];

    protected function casts(): array
    {
        return [
            'join_date' => 'date',
            'birth_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function subjects() { return $this->hasMany(Subject::class, 'teacher_id', 'user_id'); }
    public function schedules() { return $this->hasMany(Schedule::class, 'teacher_id', 'user_id'); }
    public function homeroomClass() { return $this->hasOne(SchoolClass::class, 'homeroom_teacher_id', 'user_id'); }
}
