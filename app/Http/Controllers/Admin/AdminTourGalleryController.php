<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\TourGallery;
use App\Models\TourPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminTourGalleryController extends Controller
{
    use HandlesUploadsAndSlugs;

    public function index(): View
    {
        $galleries = TourGallery::with('tourPackage')->latest('taken_at')->latest()->get();

        return view('admin.galeri.index', compact('galleries'));
    }

    public function create(): View
    {
        $packages = TourPackage::orderBy('title')->get();

        return view('admin.galeri.create', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'tour_package_id' => ['nullable', 'exists:tour_packages,id'],
                'title' => ['required', 'string', 'max:150'],
                'category' => ['required', 'string', 'max:80'],
                'taken_at' => ['nullable', 'date'],
                'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'title.required' => 'Judul foto wajib diisi.',
                'category.required' => 'Kategori foto wajib diisi.',
                'image_file.required' => 'File gambar wajib diunggah.',
                'image_file.image' => 'File harus berupa gambar.',
                'image_file.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
                'image_file.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );

        TourGallery::create([
            'tour_package_id' => $validated['tour_package_id'] ?? null,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'taken_at' => $validated['taken_at'] ?? now()->toDateString(),
            'image_path' => $this->storePublicImage($request->file('image_file'), 'tour-galleries'),
        ]);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diunggah.');
    }

    public function edit(TourGallery $galeri): View
    {
        $packages = TourPackage::orderBy('title')->get();

        return view('admin.galeri.edit', compact('galeri', 'packages'));
    }

    public function update(Request $request, TourGallery $galeri): RedirectResponse
    {
        $validated = $request->validate(
            [
                'tour_package_id' => ['nullable', 'exists:tour_packages,id'],
                'title' => ['required', 'string', 'max:150'],
                'category' => ['required', 'string', 'max:80'],
                'taken_at' => ['nullable', 'date'],
                'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'title.required' => 'Judul foto wajib diisi.',
                'category.required' => 'Kategori foto wajib diisi.',
                'image_file.image' => 'File harus berupa gambar.',
                'image_file.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
                'image_file.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );

        $imagePath = $galeri->image_path;
        if ($request->hasFile('image_file')) {
            $this->deletePublicImage($galeri->image_path);
            $imagePath = $this->storePublicImage($request->file('image_file'), 'tour-galleries');
        }

        $galeri->update([
            'tour_package_id' => $validated['tour_package_id'] ?? null,
            'title' => $validated['title'],
            'category' => $validated['category'],
            'taken_at' => $validated['taken_at'] ?? $galeri->taken_at,
            'image_path' => $imagePath,
        ]);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(TourGallery $galeri): RedirectResponse
    {
        $this->deletePublicImage($galeri->image_path);
        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
