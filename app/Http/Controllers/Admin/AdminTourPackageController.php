<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\TourPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminTourPackageController extends Controller
{
    use HandlesUploadsAndSlugs;

    private const CATEGORIES = [
        'hospitality' => 'Hospitality',
        'kuliner' => 'Kuliner',
        'budaya' => 'Budaya',
        'ekowisata' => 'Ekowisata',
    ];

    public function index(): View
    {
        $packages = TourPackage::withCount('galleries')->latest()->get();

        return view('admin.paket.index', compact('packages'));
    }

    public function create(): View
    {
        $categories = self::CATEGORIES;

        return view('admin.paket.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePackage($request, isUpdate: false);
        $data = $this->preparePackageData($request, $validated);
        $data['slug'] = $this->makeUniqueSlug(TourPackage::class, $validated['title']);

        TourPackage::create($data);

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket wisata edukasi berhasil ditambahkan.');
    }

    public function edit(TourPackage $paket): View
    {
        $categories = self::CATEGORIES;

        return view('admin.paket.edit', compact('paket', 'categories'));
    }

    public function update(Request $request, TourPackage $paket): RedirectResponse
    {
        $validated = $this->validatePackage($request, isUpdate: true);
        $data = $this->preparePackageData($request, $validated, $paket);
        $data['slug'] = $this->makeUniqueSlug(TourPackage::class, $validated['title'], $paket->id);

        $paket->update($data);

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket wisata edukasi berhasil diperbarui.');
    }

    public function destroy(TourPackage $paket): RedirectResponse
    {
        $this->deletePublicImage($paket->thumbnail);
        $paket->delete();

        return redirect()
            ->route('admin.paket.index')
            ->with('success', 'Paket wisata edukasi berhasil dihapus.');
    }

    private function validatePackage(Request $request, bool $isUpdate): array
    {
        $thumbnailRule = $isUpdate
            ? ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['required_without:thumbnail_url', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];

        return $request->validate(
            [
                'title' => ['required', 'string', 'max:150'],
                'category' => ['required', 'in:' . implode(',', array_keys(self::CATEGORIES))],
                'subtitle' => ['nullable', 'string', 'max:500'],
                'summary' => ['required', 'string', 'max:500'],
                'description_text' => ['required', 'string'],
                'duration' => ['required', 'string', 'max:80'],
                'duration_short' => ['required', 'string', 'max:50'],
                'duration_hours' => ['nullable', 'string', 'max:80'],
                'price' => ['required', 'integer', 'min:0'],
                'min_participants' => ['required', 'integer', 'min:1'],
                'max_participants' => ['nullable', 'integer', 'gte:min_participants'],
                'location' => ['required', 'string', 'max:150'],
                'location_short' => ['nullable', 'string', 'max:80'],
                'itinerary_text' => ['nullable', 'string'],
                'facilities_text' => ['nullable', 'string'],
                'thumbnail_file' => $thumbnailRule,
                'thumbnail_url' => ['nullable', 'string', 'max:255'],
                'thumbnail_alt' => ['nullable', 'string', 'max:255'],
                'is_active' => ['nullable', 'boolean'],
            ],
            [
                'title.required' => 'Nama paket wajib diisi.',
                'category.required' => 'Kategori paket wajib dipilih.',
                'category.in' => 'Kategori paket tidak valid.',
                'summary.required' => 'Ringkasan paket wajib diisi.',
                'description_text.required' => 'Deskripsi lengkap paket wajib diisi.',
                'duration.required' => 'Durasi lengkap wajib diisi.',
                'duration_short.required' => 'Durasi singkat wajib diisi.',
                'price.required' => 'Tarif per peserta wajib diisi.',
                'price.integer' => 'Tarif per peserta harus berupa angka.',
                'min_participants.required' => 'Minimal peserta wajib diisi.',
                'max_participants.gte' => 'Maksimal peserta harus lebih besar atau sama dengan minimal peserta.',
                'location.required' => 'Lokasi kegiatan wajib diisi.',
                'thumbnail_file.required_without' => 'Gambar sampul wajib diunggah (atau isi URL gambar).',
                'thumbnail_file.image' => 'File sampul harus berupa gambar.',
                'thumbnail_file.mimes' => 'Format gambar hanya boleh jpg, jpeg, png, atau webp.',
                'thumbnail_file.max' => 'Ukuran gambar maksimal 2 MB.',
            ]
        );
    }

    private function preparePackageData(Request $request, array $validated, ?TourPackage $existing = null): array
    {
        $thumbnail = $existing?->thumbnail ?? '';
        if ($request->hasFile('thumbnail_file')) {
            if ($existing) {
                $this->deletePublicImage($existing->thumbnail);
            }
            $thumbnail = $this->storePublicImage($request->file('thumbnail_file'), 'tour-packages');
        } elseif (! empty($validated['thumbnail_url'])) {
            $thumbnail = $validated['thumbnail_url'];
        }

        $descriptionParagraphs = collect(preg_split('/\R{2,}/', trim($validated['description_text'])))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $facilities = collect(preg_split('/\R/', (string) ($validated['facilities_text'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $itinerary = collect(preg_split('/\R/', (string) ($validated['itinerary_text'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->map(function (string $line) {
                $parts = array_map('trim', explode('|', $line, 3));

                return [
                    'time' => $parts[0] ?? '-',
                    'title' => $parts[1] ?? $parts[0] ?? 'Kegiatan',
                    'description' => $parts[2] ?? '',
                ];
            })
            ->values()
            ->all();

        return [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'category_label' => self::CATEGORIES[$validated['category']] ?? Str::title($validated['category']),
            'subtitle' => ($validated['subtitle'] ?? null) ?: $validated['summary'],
            'summary' => $validated['summary'],
            'description' => $descriptionParagraphs ?: [$validated['summary']],
            'duration' => $validated['duration'],
            'duration_short' => $validated['duration_short'],
            'duration_hours' => $validated['duration_hours'] ?? null,
            'price' => $validated['price'],
            'min_participants' => $validated['min_participants'],
            'max_participants' => $validated['max_participants'] ?? null,
            'location' => $validated['location'],
            'location_short' => ($validated['location_short'] ?? null) ?: $validated['location'],
            'itinerary' => $itinerary,
            'facilities' => $facilities,
            'thumbnail' => $thumbnail,
            'thumbnail_alt' => ($validated['thumbnail_alt'] ?? null) ?: $validated['title'],
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
