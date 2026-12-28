@extends('layouts.admin')

@section('title', 'Ubah Paket Wisata Edukasi')
@section('page_title', 'Ubah Paket Wisata')

@section('content')
    <div class="bg-surface-lowest rounded-xl border border-outline-variant p-6 shadow-soft max-w-4xl">
        <form method="POST" action="{{ route('admin.paket.update', $paket) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.paket._form', ['paket' => $paket])

            <div class="pt-4 border-t border-outline-variant flex items-center justify-end gap-3">
                <a href="{{ route('admin.paket.index') }}" class="px-5 py-2.5 rounded-lg border border-outline-variant font-label text-sm font-semibold text-on-surface-variant hover:bg-surface-mid">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection
