<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Units extends Model
{
    use HasFactory;

    // protected $table = 'units';

    protected $fillable = ['unit_name',];

    public function products()
    {
        return $this->hasMany(Products::class, 'units_id');
    }
}

