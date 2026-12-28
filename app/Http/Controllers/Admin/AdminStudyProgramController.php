<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminStudyProgramController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.prodi.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.prodi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProgram($request);
        StudyProgram::create($validated);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $prodi): View
    {
        return view('admin.prodi.edit', compact('prodi'));
    }

    public function update(Request $request, StudyProgram $prodi): RedirectResponse
    {
        $validated = $this->validateProgram($request);
        $prodi->update($validated);

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $prodi): RedirectResponse
    {
        $prodi->delete();

        return redirect()
            ->route('admin.prodi.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }

    private function validateProgram(Request $request): array
    {
        return $request->validate(
            [
                'degree' => ['required', 'string', 'max:20'],
                'name' => ['required', 'string', 'max:150'],
                'accreditation' => ['required', 'string', 'max:80'],
                'icon' => ['required', 'string', 'max:60'],
                'description' => ['required', 'string'],
                'career_prospects' => ['nullable', 'string'],
                'sort_order' => ['required', 'integer', 'min:0'],
            ],
            [
                'degree.required' => 'Jenjang wajib diisi (mis. D3 atau D4).',
                'name.required' => 'Nama program studi wajib diisi.',
                'accreditation.required' => 'Status akreditasi wajib diisi.',
                'icon.required' => 'Nama ikon Material Symbols wajib diisi.',
                'description.required' => 'Deskripsi program studi wajib diisi.',
                'sort_order.required' => 'Urutan tampil wajib diisi.',
            ]
        );
    }
}
