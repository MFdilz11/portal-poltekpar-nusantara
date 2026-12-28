<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminFacilityController extends Controller
{
    use HandlesUploadsAndSlugs;

    public function index(): View
    {
        $facilities = Facility::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.fasilitas.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.fasilitas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:150'],
                'category' => ['nullable', 'string', 'max:80'],
                'description' => ['required', 'string'],
                'sort_order' => ['required', 'integer', 'min:0'],
                'image_file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'name.required' => 'Nama fasilitas wajib diisi.',
                'description.required' => 'Deskripsi fasilitas wajib diisi.',
                'sort_order.required' => 'Urutan tampil wajib diisi.',
                'image_file.required' => 'Gambar fasilitas wajib diunggah.',
                'image_file.image' => 'File harus berupa gambar.',
                'image_file.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
                'image_file.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );

        Facility::create([
            'name' => $validated['name'],
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'],
            'sort_order' => $validated['sort_order'],
            'image' => $this->storePublicImage($request->file('image_file'), 'facilities'),
            'image_alt' => $validated['name'],
        ]);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas kampus berhasil ditambahkan.');
    }

    public function edit(Facility $fasilita): View
    {
        return view('admin.fasilitas.edit', ['fasilitas' => $fasilita]);
    }

    public function update(Request $request, Facility $fasilita): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:150'],
                'category' => ['nullable', 'string', 'max:80'],
                'description' => ['required', 'string'],
                'sort_order' => ['required', 'integer', 'min:0'],
                'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            ],
            [
                'name.required' => 'Nama fasilitas wajib diisi.',
                'description.required' => 'Deskripsi fasilitas wajib diisi.',
                'sort_order.required' => 'Urutan tampil wajib diisi.',
                'image_file.image' => 'File harus berupa gambar.',
                'image_file.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
                'image_file.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );

        $image = $fasilita->image;
        if ($request->hasFile('image_file')) {
            $this->deletePublicImage($fasilita->image);
            $image = $this->storePublicImage($request->file('image_file'), 'facilities');
        }

        $fasilita->update([
            'name' => $validated['name'],
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'],
            'sort_order' => $validated['sort_order'],
            'image' => $image,
            'image_alt' => $validated['name'],
        ]);

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas kampus berhasil diperbarui.');
    }

    public function destroy(Facility $fasilita): RedirectResponse
    {
        $this->deletePublicImage($fasilita->image);
        $fasilita->delete();

        return redirect()
            ->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas kampus berhasil dihapus.');
    }
}
