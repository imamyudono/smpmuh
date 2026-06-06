<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Extracurricular extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'image', 'schedule', 'advisor_id', 'max_members', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function advisor() { return $this->belongsTo(User::class, 'advisor_id'); }
}
