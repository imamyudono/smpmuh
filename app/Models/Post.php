<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'title', 'slug', 'content', 'excerpt', 'featured_image', 'category_id',
        'author_id', 'status', 'is_pinned', 'view_count', 'published_at',
    ];

    protected function casts(): array
    {
        return ['is_pinned' => 'boolean', 'published_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function category() { return $this->belongsTo(PostCategory::class, 'category_id'); }
    public function author() { return $this->belongsTo(User::class, 'author_id'); }

    public function scopePublished($query) { return $query->where('status', 'published'); }
    public function scopePinned($query) { return $query->where('is_pinned', true); }

    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }
}
