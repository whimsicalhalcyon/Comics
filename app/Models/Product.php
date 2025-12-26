<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
    public function category(){
        return $this->belongsTo(Category::class);
    }
}
