<?php

namespace App\Models;

use App\Models\Order;

use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
        protected $fillable = [
        'name',
    ];

     public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // طريقة الدفع الواحدة يمكن استخدامها في عدة طلبات
// لكن الطلب الواحد يستخدم طريقة دفع واحدة فقط
}
