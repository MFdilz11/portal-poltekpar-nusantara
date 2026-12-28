<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'category_label',
        'subtitle',
        'summary',
        'description',
        'duration',
        'duration_short',
        'duration_hours',
        'price',
        'min_participants',
        'max_participants',
        'location',
        'location_short',
        'itinerary',
        'facilities',
        'thumbnail',
        'thumbnail_alt',
        'is_active',
    ];

    protected $appends = [
        'price_formatted',
    ];

    protected function casts(): array
    {
        return [
            'description' => 'array',
            'itinerary' => 'array',
            'facilities' => 'array',
            'price' => 'integer',
            'min_participants' => 'integer',
            'max_participants' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Format tarif per peserta ke dalam format Rupiah.
     */
    protected function priceFormatted(): Attribute
    {
        return Attribute::make(
            get: fn () => 'Rp ' . number_format((int) $this->price, 0, ',', '.'),
        );
    }

    /**
     * Scope paket yang aktif untuk ditampilkan ke publik.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Relasi ke foto galeri dokumentasi paket wisata edukasi.
     */
    public function galleries(): HasMany
    {
        return $this->hasMany(TourGallery::class);
    }
}
