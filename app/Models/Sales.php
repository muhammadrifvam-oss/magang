<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sales extends Model
{
    protected $fillable = ['sale_date', 'total_amount', 'user_id'];

    public function sale_details()
    {
        return $this->hasMany(SaleDetails::class, 'sale_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
