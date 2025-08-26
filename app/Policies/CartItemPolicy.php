<?php

namespace App\Policies;

use App\Models\User;
use App\Models\CartItem;
use Illuminate\Auth\Access\HandlesAuthorization;

class CartItemPolicy
{
    use HandlesAuthorization;

    public function update(User $user, CartItem $item)
    {
        // 
        return $user->id === $item->cart->user_id;
    }

    public function delete(User $user, CartItem $item)
    {
        
        return $user->id === $item->cart->user_id;
    }
}
