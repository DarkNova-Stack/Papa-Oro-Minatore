<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Checkout;
use App\Models\Book;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\DigitalProduct;
class CheckoutItem extends Model
{

    protected $fillable = [
        'checkout_id', 'digital_product_id', 'product_name', 'quantity', 'unit_price', 'total_price',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function checkout(): BelongsTo
    {
        return $this->belongsTo(Checkout::class);
    }

    public function digitalProduct(): BelongsTo
    {
        return $this->belongsTo(DigitalProduct::class);
    }
}
