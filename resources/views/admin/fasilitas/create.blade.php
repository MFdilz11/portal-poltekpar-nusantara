@extends('layouts.admin')

@section('title', 'Tambah Fasilitas Kampus')
@section('page_title', 'Tambah Fasilitas Kampus')

@section('content')
    <div class="bg-surface-lowest rounded-xl border border-outline-variant p-6 shadow-soft max-w-2xl">
        <form method="POST" action="{{ route('admin.fasilitas.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('admin.fasilitas._form')
            <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
                <a href="{{ route('admin.fasilitas.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label text-sm font-semibold text-on-surface-variant hover:bg-surface-mid">Batal</a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep">Simpan</button>
            </div>
        </form>
    </div>
@endsection
