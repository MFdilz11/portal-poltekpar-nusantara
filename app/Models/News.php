<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'thumbnail',
        'thumbnail_alt',
        'is_featured',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'published_at' => 'date',
        ];
    }

    protected function date(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->published_at
                ? Carbon::parse($this->published_at)->locale('id')->translatedFormat('j F Y')
                : '',
        );
    }

    protected function image(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->thumbnail,
        );
    }

    protected function imageAlt(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->thumbnail_alt ?? $this->title,
        );
    }
}
