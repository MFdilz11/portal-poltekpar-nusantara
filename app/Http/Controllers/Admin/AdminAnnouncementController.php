<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAnnouncementController extends Controller
{
    use HandlesUploadsAndSlugs;

    public function index(): View
    {
        $announcements = Announcement::orderByDesc('is_pinned')->latest('published_at')->get();

        return view('admin.pengumuman.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAnnouncement($request);

        Announcement::create([
            'title' => $validated['title'],
            'slug' => $this->makeUniqueSlug(Announcement::class, $validated['title']),
            'content' => $validated['content'],
            'published_at' => $validated['published_at'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $pengumuman): View
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Announcement $pengumuman): RedirectResponse
    {
        $validated = $this->validateAnnouncement($request);

        $pengumuman->update([
            'title' => $validated['title'],
            'slug' => $this->makeUniqueSlug(Announcement::class, $validated['title'], $pengumuman->id),
            'content' => $validated['content'],
            'published_at' => $validated['published_at'],
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validateAnnouncement(Request $request): array
    {
        return $request->validate(
            [
                'title' => ['required', 'string', 'max:180'],
                'content' => ['required', 'string'],
                'published_at' => ['required', 'date'],
                'is_pinned' => ['nullable', 'boolean'],
            ],
            [
                'title.required' => 'Judul pengumuman wajib diisi.',
                'content.required' => 'Isi pengumuman wajib diisi.',
                'published_at.required' => 'Tanggal terbit wajib diisi.',
            ]
        );
    }
}
