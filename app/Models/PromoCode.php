<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Checkout;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PromoCode extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'discount', 'is_active', 'max_usage', 'expires_at'];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
        'discount' => 'decimal:2',
    ];

    public function checkouts()
    {
        return $this->hasMany(Checkout::class);
    }

    public function isValid(): bool
    {
        if (!$this->is_active) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->max_usage !== null && $this->usage_count >= $this->max_usage) return false;
        return true;
    }

    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }
}
