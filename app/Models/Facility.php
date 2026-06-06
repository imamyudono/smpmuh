<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'images', 'category', 'capacity', 'condition'];

    protected function casts(): array
    {
        return ['images' => 'array'];
    }
}
