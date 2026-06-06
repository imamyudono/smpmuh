<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationDocument extends Model
{
    protected $fillable = ['registration_id', 'document_type', 'file_path', 'original_name', 'is_verified'];

    protected function casts(): array
    {
        return ['is_verified' => 'boolean'];
    }

    public function registration() { return $this->belongsTo(Registration::class); }
}
