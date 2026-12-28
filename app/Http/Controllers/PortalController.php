<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteProfile;
use App\Models\StudyProgram;
use App\Models\TourGallery;
use App\Models\TourPackage;
use Illuminate\View\View;

class PortalController extends Controller
{
    /**
     * Tampilkan halaman beranda portal Politeknik Pariwisata Nusantara.
     */
    public function home(): View
    {
        $stats = SiteProfile::where('key', 'home_stats')->value('value') ?? [];
        $programStudi = StudyProgram::orderBy('sort_order')->get();
        $featuredPackages = TourPackage::active()->orderBy('id')->take(3)->get();
        $galleryPreview = TourGallery::latest('taken_at')->take(4)->get();
        $featuredNews = News::where('is_featured', true)->latest('published_at')->first()
            ?? News::latest('published_at')->first();
        $announcements = Announcement::orderByDesc('is_pinned')
            ->latest('published_at')
            ->take(5)
            ->get();
        $facilities = Facility::orderBy('sort_order')->get();

        return view('pages.beranda', compact(
            'stats',
            'programStudi',
            'featuredPackages',
            'galleryPreview',
            'featuredNews',
            'announcements',
            'facilities'
        ));
    }

    /**
     * Tampilkan halaman profil institusi, visi & misi, serta nilai dasar.
     */
    public function profil(): View
    {
        $profiles = SiteProfile::whereIn('key', [
            'profil_milestones',
            'missions',
            'core_values',
        ])->pluck('value', 'key');

        $milestones = $profiles['profil_milestones'] ?? [];
        $missions = $profiles['missions'] ?? [];
        $coreValues = $profiles['core_values'] ?? [];

        return view('pages.profil', compact('milestones', 'missions', 'coreValues'));
    }
}
