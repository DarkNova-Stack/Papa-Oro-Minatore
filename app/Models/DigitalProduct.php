<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use App\Models\Activity;
use App\Models\Book;
class DigitalProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'activity_id', 'book_id', 'preview_image',
        'sample_file', 'digital_file', 'price', 'tags', 'status',
        'featured', 'cart_enabled', 'download_limit',
    ];

    protected $casts = [
        'featured' => 'boolean',
        'cart_enabled' => 'boolean',
        'price' => 'decimal:2',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
        });
        static::updating(function ($product) {
            if ($product->isDirty('title')) {
                $product->slug = Str::slug($product->title);
            }
        });
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function getTypeAttribute()
    {
        if (! $this->digital_file) {
            return 'pdf';
        }
        $ext = strtolower(pathinfo($this->digital_file, PATHINFO_EXTENSION));
        if ($ext === 'pdf') {
            return 'pdf';
        }
        if (in_array($ext, ['mp4', 'mov', 'avi', 'webm'])) {
            return 'video';
        }

        return 'bundle';
    }
}
