<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $fillable = ['name', 'code', 'category', 'location', 'quantity', 'condition', 'acquisition_date', 'acquisition_source', 'notes'];

    protected function casts(): array
    {
        return ['acquisition_date' => 'date'];
    }
}
