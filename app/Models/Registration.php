<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'registration_number', 'academic_year_id', 'student_name', 'birth_date', 'birth_place',
        'gender', 'address', 'previous_school', 'parent_name', 'parent_phone', 'parent_email',
        'nisn_previous', 'grades_report', 'documents', 'status', 'notes', 'verified_by', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date', 'grades_report' => 'array', 'documents' => 'array', 'verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($reg) {
            if (empty($reg->registration_number)) {
                $year = now()->year;
                $count = static::whereYear('created_at', $year)->count() + 1;
                $reg->registration_number = sprintf('PPDB-%d-%04d', $year, $count);
            }
        });
    }

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function verifier() { return $this->belongsTo(User::class, 'verified_by'); }
    public function registrationDocuments() { return $this->hasMany(RegistrationDocument::class); }
}
