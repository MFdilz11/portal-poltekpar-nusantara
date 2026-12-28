@extends('layouts.admin')

@section('title', 'Ubah Program Studi')
@section('page_title', 'Ubah Program Studi')

@section('content')
    <div class="bg-surface-lowest rounded-xl border border-outline-variant p-6 shadow-soft max-w-3xl">
        <form method="POST" action="{{ route('admin.prodi.update', $prodi) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.prodi._form', ['prodi' => $prodi])
            <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
                <a href="{{ route('admin.prodi.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label text-sm font-semibold text-on-surface-variant hover:bg-surface-mid">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
