<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\CheckoutItem;
use App\Models\PromoCode;
class Checkout extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'email', 'first_name', 'last_name', 'phone',
        'address', 'address2', 'city', 'state', 'zip', 'country',
        'card_name', 'notes', 'newsletter', 'terms_accepted',
        'subtotal', 'total', 'status', 'stripe_payment_intent_id',
        'promo_code_id',
        'discount_amount',
    ];

    protected $casts = [
        'newsletter' => 'boolean',
        'terms_accepted' => 'boolean',
        'subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(CheckoutItem::class);
    }

    public function promoCode()
    {
        return $this->belongsTo(PromoCode::class);
    }
}
