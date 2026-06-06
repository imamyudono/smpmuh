<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $fillable = ['title', 'description', 'location', 'start_date', 'end_date', 'type', 'is_public', 'created_by'];

    protected function casts(): array
    {
        return ['start_date' => 'datetime', 'end_date' => 'datetime', 'is_public' => 'boolean'];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function scopePublic($query) { return $query->where('is_public', true); }
    public function scopeUpcoming($query) { return $query->where('start_date', '>=', now())->orderBy('start_date'); }
}
