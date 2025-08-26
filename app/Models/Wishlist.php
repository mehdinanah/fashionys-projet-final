<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    // اسم الجدول (إذا ما اتبعنا التسمية الافتراضية)
    protected $table = 'wishlists';

    // الحقول اللي ممكن نعبيها (fillable)
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    // العلاقة مع المستخدم (كل عنصر في القائمة تابع لمستخدم واحد)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // العلاقة مع المنتج (كل عنصر في القائمة تابع لمنتج واحد)
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
