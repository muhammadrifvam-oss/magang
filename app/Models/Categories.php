<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Categories extends Model
{
    use HasFactory;
    
    // protected $table = 'categories'; // opsional jika nama tidak jamak barru pakai ini untuk memperkenalkan nama tabel

    protected $fillable = ['category_name',];

    public function products()
    {
        return $this->hasMany(Products::class, 'categories_id');
    }
}
