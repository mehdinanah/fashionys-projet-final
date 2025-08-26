<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role'];

    // علاقة المستخدم مع المنتجات التي يمتلكها
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // علاقة المستخدم مع الطلبات
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    // علاقة المستخدم مع قائمة المفضلة (منتجات)
    public function wishlist()
    {
        return $this->belongsToMany(Product::class, 'wishlists')->withTimestamps();
    }

    // دالة للتحقق من صلاحية الادمن
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // دالة للتحقق من صلاحية البائع
    public function isSeller()
    {
        return $this->role === 'seller';
    }
}
