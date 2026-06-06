<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = ['title', 'description', 'image', 'level', 'category', 'date', 'participants'];

    protected function casts(): array
    {
        return ['date' => 'date', 'participants' => 'array'];
    }
}
