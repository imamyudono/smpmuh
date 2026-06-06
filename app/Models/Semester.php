<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    protected $fillable = ['academic_year_id', 'name', 'start_date', 'end_date', 'is_active'];

    protected function casts(): array
    {
        return ['start_date' => 'date', 'end_date' => 'date', 'is_active' => 'boolean'];
    }

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function grades() { return $this->hasMany(Grade::class); }
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function reportCards() { return $this->hasMany(ReportCard::class); }

    public function scopeActive($query) { return $query->where('is_active', true); }

    public static function current(): ?self
    {
        return static::where('is_active', true)->first();
    }
}
