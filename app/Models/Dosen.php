<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    use HasFactory;

    protected $fillable = [
        'dosen_id',
        'first_name',
        'last_name',
        'email',
        'nidn',
        'phone',
        'address',
    ];

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
