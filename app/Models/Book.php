<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_number',
        'title',
        'subtitle',
        'short_description',
        'description',
        'cover_image',
        'status',
        'age_range',
        'buy_link',
        'themes',
    ];

    protected $casts = [
        'themes' => 'array',
    ];
}
