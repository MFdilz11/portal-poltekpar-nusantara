<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }
}
