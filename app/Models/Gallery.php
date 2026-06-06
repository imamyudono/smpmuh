<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['title', 'slug', 'description', 'category', 'event_date', 'is_published', 'created_by'];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'is_published' => 'boolean'];
    }

    public function images() { return $this->hasMany(GalleryImage::class); }
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }

    public function scopePublished($query) { return $query->where('is_published', true); }
}
