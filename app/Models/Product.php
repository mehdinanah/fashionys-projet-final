<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'category_id', 
        'title', 
        'description', 
        'image', 
        'price', 
        'stock', 
        'approved'
    ];

    // العلاقة مع المستخدم (البائع)
    public function seller()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // العلاقة مع التصنيف
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // العلاقة مع قائمة الرغبات (Wishlist)
    public function wishlists()
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }
}
