<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HandlesUploadsAndSlugs
{
    /**
     * Buat slug unik untuk model tertentu.
     */
    protected function makeUniqueSlug(string $modelClass, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'item';
        $slug = $base;
        $counter = 2;

        while (
            $modelClass::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Simpan file gambar ke disk public dan kembalikan URL path (/storage/...).
     */
    protected function storePublicImage(UploadedFile $file, string $directory): string
    {
        $path = $file->store($directory, 'public');

        return '/storage/' . $path;
    }

    /**
     * Hapus gambar lokal pada disk public bila merupakan file hasil unggahan (/storage/...).
     */
    protected function deletePublicImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/storage/')) {
            return;
        }

        $relative = Str::after($path, '/storage/');
        if (Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }
}
