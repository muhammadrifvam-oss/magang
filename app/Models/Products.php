<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Products extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_name',
        'price',
        'stock_quantity',
        'description',
        'created_by',
        'updated_by',
        'categories_id',
        'units_id',
    ];

    public function categories()
    {
        return $this->belongsTo(Categories::class, 'categories_id');
    }
    public function units()
    {
        return $this->belongsTo(Units::class, 'units_id');
    }
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
