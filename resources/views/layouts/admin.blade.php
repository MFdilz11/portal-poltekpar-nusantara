<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') - Politeknik Pariwisata Nusantara</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased overflow-x-hidden">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex bg-surface">
        {{-- Mobile Sidebar Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-40 bg-inverse-surface/60 lg:hidden"
            aria-hidden="true"
        ></div>

        {{-- Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-inverse-surface text-inverse-on-surface flex flex-col transition-transform duration-200 ease-out lg:static lg:shrink-0"
            aria-label="Navigasi panel admin"
        >
            <div class="h-16 px-5 flex items-center justify-between border-b border-white/15">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-xl text-secondary" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <div class="min-w-0 leading-tight">
                        <p class="font-headline text-sm font-bold text-white truncate">Panel Admin</p>
                        <p class="font-label text-[10px] tracking-widest text-secondary uppercase">Poltekpar</p>
                    </div>
                </a>
                <button
                    type="button"
                    @click="sidebarOpen = false"
                    class="lg:hidden w-8 h-8 rounded-lg text-surface-high hover:bg-white/10 flex items-center justify-center"
                    aria-label="Tutup menu admin"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">close</span>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-surface-high hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">dashboard</span>
                    <span>Dashboard</span>
                </a>

                <p class="px-3 pt-4 pb-1 font-label text-[11px] font-semibold uppercase tracking-wider text-secondary/90">
                    Modul Wisata Edukasi
                </p>
                <a
                    href="{{ route('admin.paket.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('admin.paket.*') ? 'bg-primary text-white' : 'text-surface-high hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">tour</span>
                    <span>Paket Wisata</span>
                </a>
                <a
                    href="{{ route('admin.galeri.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('admin.galeri.*') ? 'bg-primary text-white' : 'text-surface-high hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">photo_library</span>
                    <span>Galeri Wisata</span>
                </a>

                <p class="px-3 pt-4 pb-1 font-label text-[11px] font-semibold uppercase tracking-wider text-secondary/90">
                    Konten Portal
                </p>
                <a
                    href="{{ route('admin.prodi.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('admin.prodi.*') ? 'bg-primary text-white' : 'text-surface-high hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">school</span>
                    <span>Program Studi</span>
                </a>
                <a
                    href="{{ route('admin.berita.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('admin.berita.*') ? 'bg-primary text-white' : 'text-surface-high hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">newspaper</span>
                    <span>Berita</span>
                </a>
                <a
                    href="{{ route('admin.pengumuman.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('admin.pengumuman.*') ? 'bg-primary text-white' : 'text-surface-high hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">campaign</span>
                    <span>Pengumuman</span>
                </a>
                <a
                    href="{{ route('admin.fasilitas.index') }}"
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('admin.fasilitas.*') ? 'bg-primary text-white' : 'text-surface-high hover:bg-white/10 hover:text-white' }}"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">apartment</span>
                    <span>Fasilitas</span>
                </a>
            </nav>

            <div class="p-3 border-t border-white/15 space-y-2">
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-label font-semibold text-surface-high hover:bg-white/10 hover:text-white transition-colors"
                >
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">open_in_new</span>
                    <span>Lihat Situs Publik</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-label font-semibold text-secondary hover:bg-white/10 transition-colors text-left"
                    >
                        <span class="material-symbols-outlined text-lg" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Wrapper --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-30 h-16 bg-surface-lowest border-b border-outline-variant px-4 sm:px-6 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-outline-variant text-on-surface hover:bg-surface-mid shrink-0"
                        aria-label="Buka menu navigasi admin"
                    >
                        <span class="material-symbols-outlined" aria-hidden="true">menu</span>
                    </button>
                    <h1 class="font-headline text-base sm:text-lg font-bold text-on-surface truncate">
                        @yield('page_title', 'Dashboard')
                    </h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <div class="hidden sm:block text-right leading-tight">
                        <p class="font-title text-xs font-semibold text-on-surface">{{ auth()->user()->name }}</p>
                        <p class="font-body text-[11px] text-primary">Administrator</p>
                    </div>
                    <span class="w-9 h-9 rounded-full bg-primary-container text-primary font-label text-sm font-bold flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-6 rounded-xl bg-success-container border border-success/25 text-on-success-container px-4 py-3 text-sm font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg shrink-0" aria-hidden="true">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 rounded-xl bg-error/10 border border-error/25 text-error px-4 py-3 text-sm font-medium flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg shrink-0" aria-hidden="true">error</span>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl bg-error/10 border border-error/25 text-error px-4 py-3 text-sm">
                        <p class="font-semibold mb-1">Mohon periksa kembali isian formulir:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
