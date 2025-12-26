<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model

{
    protected $fillable = ['status', 'user_id'];

    public function cart(){
        return $this->hasMany(Cart::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function product(){
        return $this->hasManyThrough(Product::class, Cart::class);
    }
}
