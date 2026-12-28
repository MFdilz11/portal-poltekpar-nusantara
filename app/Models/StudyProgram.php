<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'degree',
        'accreditation',
        'icon',
        'description',
        'career_prospects',
        'image',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Judul gabungan jenjang dan nama program studi.
     */
    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn () => trim("{$this->degree} {$this->name}"),
        );
    }
}
