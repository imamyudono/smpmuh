<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    protected $table = 'staffs';

    protected $fillable = [
        'user_id', 'nip', 'position', 'department', 'join_date',
        'status', 'address', 'birth_date', 'birth_place', 'gender',
    ];

    protected function casts(): array
    {
        return ['join_date' => 'date', 'birth_date' => 'date'];
    }

    public function user() { return $this->belongsTo(User::class); }
}
