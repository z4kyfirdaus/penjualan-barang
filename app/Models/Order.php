<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

        protected $fillable = [
        'user_id','total','status','payment_proof','payment_confirmed_at','shipping_address','notes'
    ];

    public function user(){
        return $this->belongsTo(\App\Models\User::class);
    }

    public function items(){
        return $this->hasMany(OrderItem::class);
    }
}
