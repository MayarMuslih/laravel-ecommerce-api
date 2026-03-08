<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $guarded = [
        'id'
    ];



    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'product_order')
        ->withPivot('quantity')
        ->withTimestamps();
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
