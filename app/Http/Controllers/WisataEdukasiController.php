<?php

namespace App\Http\Controllers;

use App\Models\TourGallery;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WisataEdukasiController extends Controller
{
    /**
     * Tampilkan halaman katalog paket wisata edukasi dan galeri.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
        ]);

        $allPackages = TourPackage::active()->orderBy('id')->get();
        $galleries = TourGallery::latest('taken_at')->get();

        $categories = collect([
            ['value' => 'all', 'label' => 'Semua Paket'],
        ])->merge(
            $allPackages
                ->unique('category')
                ->map(fn (TourPackage $pkg) => [
                    'value' => $pkg->category,
                    'label' => $pkg->category_label,
                ])
                ->values()
        )->all();

        $alpinePackages = $allPackages->map(fn (TourPackage $pkg) => [
            'slug' => $pkg->slug,
            'title' => $pkg->title,
            'category' => $pkg->category,
            'categoryLabel' => $pkg->category_label,
            'summary' => $pkg->summary,
            'duration' => $pkg->duration,
            'price' => $pkg->price_formatted,
            'min' => $pkg->min_participants,
            'location' => $pkg->location,
            'img' => $pkg->thumbnail,
            'alt' => $pkg->thumbnail_alt ?? $pkg->title,
            'url' => route('wisata.show', $pkg->slug),
        ])->values()->all();

        $alpineGallery = $galleries->map(fn (TourGallery $item) => [
            'img' => $item->image_path,
            'title' => $item->title,
            'category' => $item->category,
            'date' => $item->date,
        ])->values()->all();

        return view('pages.wisata-edukasi', [
            'categories' => $categories,
            'packages' => $alpinePackages,
            'gallery' => $alpineGallery,
            'initialQuery' => $validated['q'] ?? '',
            'initialCategory' => $validated['kategori'] ?? 'all',
        ]);
    }

    /**
     * Tampilkan halaman detail paket wisata edukasi berdasarkan slug.
     */
    public function show(string $slug): View
    {
        $paket = TourPackage::active()
            ->with(['galleries' => fn ($query) => $query->latest('taken_at')])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPackages = TourPackage::active()
            ->where('id', '!=', $paket->id)
            ->orderBy('id')
            ->take(3)
            ->get();

        $relatedGallery = $paket->galleries;

        return view('pages.detail-paket', [
            'paket' => $paket,
            'relatedPackages' => $relatedPackages,
            'relatedGallery' => $relatedGallery,
        ]);
    }
}
