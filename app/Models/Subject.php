<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'code', 'grade_level', 'teacher_id', 'credits', 'description', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function materials() { return $this->hasMany(Material::class); }
    public function assignments() { return $this->hasMany(Assignment::class); }
}
