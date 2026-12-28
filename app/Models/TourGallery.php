<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'tour_package_id',
        'title',
        'category',
        'image_path',
        'taken_at',
    ];

    protected $appends = [
        'img',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'taken_at' => 'date',
        ];
    }

    /**
     * Alias URL gambar untuk kompatibilitas komponen dan Alpine.js.
     */
    protected function img(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->image_path,
        );
    }

    /**
     * Tanggal dokumentasi terformat dalam Bahasa Indonesia.
     */
    protected function date(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (! $this->taken_at) {
                    return '';
                }

                return Carbon::parse($this->taken_at)->locale('id')->translatedFormat('j F Y');
            },
        );
    }

    /**
     * Relasi ke paket wisata edukasi terkait.
     */
    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }
}
