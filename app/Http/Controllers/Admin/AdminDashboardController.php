<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\TourGallery;
use App\Models\TourPackage;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan dashboard ringkasan admin dengan statistik asli dari database.
     */
    public function index(): View
    {
        $stats = [
            'total_packages' => TourPackage::count(),
            'active_packages' => TourPackage::active()->count(),
            'total_categories' => TourPackage::distinct('category')->count('category'),
            'total_galleries' => TourGallery::count(),
            'total_programs' => StudyProgram::count(),
            'total_news' => News::count(),
            'total_announcements' => Announcement::count(),
            'total_facilities' => Facility::count(),
        ];

        $recentPackages = TourPackage::latest()->take(5)->get();
        $recentGalleries = TourGallery::with('tourPackage')->latest()->take(4)->get();

        return view('admin.dashboard', compact('stats', 'recentPackages', 'recentGalleries'));
    }
}
