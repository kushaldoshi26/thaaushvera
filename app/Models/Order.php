<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'total_amount', 'status', 'payment_status', 'payment_method', 'transaction_id', 'razorpay_order_id', 'shipping_address', 'shipping_amount'];
    protected $casts = ['shipping_address' => 'array', 'shipping_amount' => 'decimal:2'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
