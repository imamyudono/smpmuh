<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['title', 'content', 'type', 'target_roles', 'start_date', 'end_date', 'is_active', 'priority', 'created_by'];

    protected function casts(): array
    {
        return ['target_roles' => 'array', 'start_date' => 'datetime', 'end_date' => 'datetime', 'is_active' => 'boolean'];
    }

    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('start_date', '<=', now())->where('end_date', '>=', now());
    }

    public function scopeForRole($query, string $role)
    {
        return $query->where(function ($q) use ($role) {
            $q->whereNull('target_roles')->orWhereJsonContains('target_roles', $role);
        });
    }
}
