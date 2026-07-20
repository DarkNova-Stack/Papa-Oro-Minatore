<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

use App\Models\Book;
class Character extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'role', 'bio', 'personality_traits',
        'image', 'book_id', 'status', 'display_order',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($character) {
            if (empty($character->slug)) {
                $character->slug = Str::slug($character->name);
            }
        });
        static::updating(function ($character) {
            if ($character->isDirty('name')) {
                $character->slug = Str::slug($character->name);
            }
        });
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';
        foreach ($words as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }

        return substr($initials, 0, 2);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        if (str_starts_with($this->image, 'characters/')) {
            return asset('storage/'.$this->image);
        }
        
        return asset('storage/characters/'.$this->image);
    }
}
