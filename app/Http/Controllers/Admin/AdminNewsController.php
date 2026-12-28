<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminNewsController extends Controller
{
    use HandlesUploadsAndSlugs;

    public function index(): View
    {
        $newsList = News::latest('published_at')->latest()->get();

        return view('admin.berita.index', compact('newsList'));
    }

    public function create(): View
    {
        return view('admin.berita.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateNews($request);
        $thumbnail = null;

        if ($request->hasFile('thumbnail_file')) {
            $thumbnail = $this->storePublicImage($request->file('thumbnail_file'), 'news');
        }

        News::create([
            'title' => $validated['title'],
            'slug' => $this->makeUniqueSlug(News::class, $validated['title']),
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'thumbnail' => $thumbnail,
            'thumbnail_alt' => $validated['title'],
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $validated['published_at'],
        ]);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita kampus berhasil ditambahkan.');
    }

    public function edit(News $beritum): View
    {
        return view('admin.berita.edit', ['berita' => $beritum]);
    }

    public function update(Request $request, News $beritum): RedirectResponse
    {
        $validated = $this->validateNews($request);
        $thumbnail = $beritum->thumbnail;

        if ($request->hasFile('thumbnail_file')) {
            $this->deletePublicImage($beritum->thumbnail);
            $thumbnail = $this->storePublicImage($request->file('thumbnail_file'), 'news');
        }

        $beritum->update([
            'title' => $validated['title'],
            'slug' => $this->makeUniqueSlug(News::class, $validated['title'], $beritum->id),
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'thumbnail' => $thumbnail,
            'thumbnail_alt' => $validated['title'],
            'is_featured' => $request->boolean('is_featured'),
            'published_at' => $validated['published_at'],
        ]);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita kampus berhasil diperbarui.');
    }

    public function destroy(News $beritum): RedirectResponse
    {
        $this->deletePublicImage($beritum->thumbnail);
        $beritum->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita kampus berhasil dihapus.');
    }

    private function validateNews(Request $request): array
    {
        return $request->validate(
            [
                'title' => ['required', 'string', 'max:180'],
                'category' => ['required', 'string', 'max:80'],
                'excerpt' => ['required', 'string', 'max:500'],
                'content' => ['required', 'string'],
                'published_at' => ['required', 'date'],
                'thumbnail_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
                'is_featured' => ['nullable', 'boolean'],
            ],
            [
                'title.required' => 'Judul berita wajib diisi.',
                'category.required' => 'Kategori berita wajib diisi.',
                'excerpt.required' => 'Ringkasan berita wajib diisi.',
                'content.required' => 'Isi berita wajib diisi.',
                'published_at.required' => 'Tanggal terbit wajib diisi.',
                'thumbnail_file.image' => 'File gambar tidak valid.',
                'thumbnail_file.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
                'thumbnail_file.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );
    }
}
