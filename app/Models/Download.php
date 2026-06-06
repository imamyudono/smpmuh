<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    protected $fillable = ['title', 'description', 'file_path', 'file_type', 'file_size', 'category', 'download_count', 'is_public', 'uploaded_by'];

    protected function casts(): array
    {
        return ['is_public' => 'boolean'];
    }

    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
    public function scopePublic($query) { return $query->where('is_public', true); }
}
