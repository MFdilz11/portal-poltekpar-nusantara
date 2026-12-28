<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Politeknik Pariwisata Nusantara</title>
    <meta name="description" content="Halaman masuk pengelola portal Politeknik Pariwisata Nusantara.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-body antialiased flex flex-col justify-center py-10 px-4 sm:px-6">
    <div class="w-full max-w-md mx-auto">
        {{-- Brand Header --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 mb-4 focus-visible:outline-2 focus-visible:outline-primary rounded-lg">
                <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-soft">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 2L3 7V9H21V7L12 2Z" fill="currentColor"/>
                        <path d="M5 11V18H8V11H5ZM10.5 11V18H13.5V11H10.5ZM16 11V18H19V11H16Z" fill="currentColor"/>
                        <path d="M2 20H22V22H2V20Z" fill="#D99B26"/>
                    </svg>
                </div>
                <div class="text-left leading-tight">
                    <p class="font-headline text-base font-bold text-on-surface">Politeknik Pariwisata</p>
                    <p class="font-label text-xs font-semibold tracking-widest text-primary uppercase">Nusantara</p>
                </div>
            </a>
            <h1 class="font-headline text-2xl sm:text-3xl font-extrabold text-on-surface">Panel Pengelola Portal</h1>
            <p class="font-body text-sm text-on-surface-variant mt-2">Masuk menggunakan akun administrator untuk mengelola konten dan paket wisata edukasi.</p>
        </div>

        {{-- Login Card --}}
        <div class="bg-surface-lowest rounded-2xl border border-outline-variant shadow-lift p-6 sm:p-8">
            @if (session('status'))
                <div class="mb-5 rounded-xl bg-success-container text-on-success-container px-4 py-3 text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-error/10 border border-error/25 text-error px-4 py-3 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-2">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-xl" aria-hidden="true">mail</span>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="admin@poltekparnusantara.ac.id"
                            class="w-full h-11 pl-10 pr-4 rounded-lg border border-outline-variant bg-surface-low font-body text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="password" class="block font-label text-xs font-semibold uppercase tracking-wide text-on-surface mb-2">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-xl" aria-hidden="true">lock</span>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full h-11 pl-10 pr-4 rounded-lg border border-outline-variant bg-surface-low font-body text-sm text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none"
                        >
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3">
                    <label class="inline-flex items-center gap-2 text-sm text-on-surface-variant cursor-pointer">
                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-outline-variant text-primary focus:ring-primary"
                        >
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 px-6 py-3 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep transition-colors shadow-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span class="material-symbols-outlined text-base" aria-hidden="true">login</span>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-outline-variant text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-sm font-semibold text-primary hover:text-primary-deep transition-colors">
                    <span class="material-symbols-outlined text-base" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Portal Publik</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
