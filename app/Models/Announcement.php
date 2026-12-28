<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'published_at',
        'is_pinned',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_pinned' => 'boolean',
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
}
