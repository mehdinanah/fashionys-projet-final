<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'fullname',
        'address',
        'phone',
        'total',
        'status',
        'payment_status',
        'stripe_session',
        'stripe_payment_id',
        'items', 
    ];

    protected $casts = [
        'items' => 'array', 
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
