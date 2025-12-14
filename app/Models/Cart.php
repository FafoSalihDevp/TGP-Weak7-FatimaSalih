<?php

namespace App\Models;

use App\Models\User;
use App\Models\PaymentMethod;
use App\Models\CartItem;


use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'payment_method_id',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    // items incorrect
    public function items()
    {
        return $this->hasMany(CartItems::class);
    }
}
