<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class MigrateGuestCart
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */

    public function handle(Login $event): void
    {
        $guestCart = session()->get('cart', []);
        if (empty($guestCart)) {
            return;
        }

        $userCart = session()->get('cart_' . $event->user->id, []);

        foreach ($guestCart as $productId => $item) {
            $existingQty = $userCart[$productId]['quantity'] ?? 0;
            $guestQty = $item['quantity'] ?? 0;
            $userCart[$productId] = ['quantity' => $existingQty + $guestQty];
        }

        session()->put('cart_' . $event->user->id, $userCart);
        session()->forget('cart');
    }
}
