<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MediaFile extends Model
{
    protected $table = 'media_library';

    protected $fillable = ['file_name', 'file_path', 'file_type', 'file_size', 'alt_text', 'folder', 'uploaded_by'];

    public function uploader() { return $this->belongsTo(User::class, 'uploaded_by'); }
}
