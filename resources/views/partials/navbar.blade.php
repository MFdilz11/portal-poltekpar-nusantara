<header x-data="{ open: false }" class="sticky top-0 z-50 bg-surface-lowest/95 backdrop-blur border-b border-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 sm:h-20 flex items-center justify-between gap-4">
            {{-- Brand Logo --}}
            <a
                href="{{ route('home') }}"
                class="flex items-center gap-3 min-w-0 rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                aria-label="Beranda Politeknik Pariwisata Nusantara"
            >
                <div class="w-10 h-10 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 2L3 7V9H21V7L12 2Z" fill="currentColor"/>
                        <path d="M5 11V18H8V11H5ZM10.5 11V18H13.5V11H10.5ZM16 11V18H19V11H16Z" fill="currentColor"/>
                        <path d="M2 20H22V22H2V20Z" fill="#D99B26"/>
                    </svg>
                </div>
                <div class="min-w-0 leading-tight">
                    <p class="font-headline text-sm sm:text-base font-bold text-on-surface truncate">Politeknik Pariwisata</p>
                    <p class="font-label text-[11px] sm:text-xs font-semibold tracking-widest text-primary uppercase">Nusantara</p>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden lg:flex items-center gap-6" aria-label="Navigasi utama">
                <a
                    href="{{ route('home') }}"
                    class="font-label text-sm font-semibold py-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary rounded {{ request()->routeIs('home') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('profil') }}"
                    class="font-label text-sm font-semibold py-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary rounded {{ request()->routeIs('profil') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                >
                    Profil
                </a>
                <a
                    href="{{ route('home') }}#program-studi"
                    class="font-label text-sm font-semibold text-on-surface-variant hover:text-primary py-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary rounded"
                >
                    Program Studi
                </a>
                <a
                    href="{{ route('home') }}#berita"
                    class="font-label text-sm font-semibold text-on-surface-variant hover:text-primary py-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary rounded"
                >
                    Berita
                </a>
                <a
                    href="{{ route('wisata.index') }}"
                    class="font-label text-sm font-semibold py-2 transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary rounded {{ request()->routeIs('wisata.*') ? 'text-primary border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                >
                    Wisata Edukasi
                </a>
            </nav>

            {{-- CTA & Mobile Toggle --}}
            <div class="flex items-center gap-2 shrink-0">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-lowest text-primary font-label text-sm font-semibold hover:bg-surface-mid transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                        >
                            <span class="material-symbols-outlined text-base" aria-hidden="true">admin_panel_settings</span>
                            <span>Panel Admin</span>
                        </a>
                    @endif
                @else
                    <a
                        href="{{ route('login') }}"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg border border-outline-variant bg-surface-lowest text-on-surface font-label text-sm font-semibold hover:bg-surface-mid hover:text-primary transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                    >
                        <span class="material-symbols-outlined text-base" aria-hidden="true">login</span>
                        <span>Login</span>
                    </a>
                @endauth
                <a
                    href="{{ route('wisata.index') }}"
                    class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep transition-colors shadow-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span>Jelajahi Wisata</span>
                </a>
                <button
                    type="button"
                    @click="open = !open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-nav"
                    aria-label="Buka menu navigasi"
                    class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-outline-variant text-on-surface hover:bg-surface-mid transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary"
                >
                    <span class="material-symbols-outlined" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div
            id="mobile-nav"
            x-show="open"
            x-cloak
            x-transition.origin.top
            class="lg:hidden border-t border-outline-variant py-3"
        >
            <nav class="flex flex-col gap-1" aria-label="Navigasi seluler">
                <a
                    href="{{ route('home') }}"
                    class="block px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-mid' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('profil') }}"
                    class="block px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('profil') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-mid' }}"
                >
                    Profil
                </a>
                <a
                    href="{{ route('home') }}#program-studi"
                    @click="open = false"
                    class="block px-3 py-2.5 rounded-lg font-label text-sm font-semibold text-on-surface-variant hover:bg-surface-mid transition-colors"
                >
                    Program Studi
                </a>
                <a
                    href="{{ route('home') }}#berita"
                    @click="open = false"
                    class="block px-3 py-2.5 rounded-lg font-label text-sm font-semibold text-on-surface-variant hover:bg-surface-mid transition-colors"
                >
                    Berita
                </a>
                <a
                    href="{{ route('wisata.index') }}"
                    class="block px-3 py-2.5 rounded-lg font-label text-sm font-semibold transition-colors {{ request()->routeIs('wisata.*') ? 'bg-primary-container text-on-primary-container' : 'text-on-surface-variant hover:bg-surface-mid' }}"
                >
                    Wisata Edukasi
                </a>
                <a
                    href="{{ route('wisata.index') }}"
                    class="mt-2 inline-flex items-center justify-center px-4 py-2.5 rounded-lg bg-primary text-on-primary font-label text-sm font-semibold hover:bg-primary-deep transition-colors"
                >
                    Jelajahi Wisata Edukasi
                </a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="mt-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-outline-variant text-primary font-label text-sm font-semibold hover:bg-surface-mid transition-colors"
                        >
                            <span class="material-symbols-outlined text-base" aria-hidden="true">admin_panel_settings</span>
                            <span>Panel Admin</span>
                        </a>
                    @endif
                @else
                    <a
                        href="{{ route('login') }}"
                        class="mt-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-outline-variant text-on-surface font-label text-sm font-semibold hover:bg-surface-mid transition-colors"
                    >
                        <span class="material-symbols-outlined text-base" aria-hidden="true">login</span>
                        <span>Login Admin</span>
                    </a>
                @endauth
            </nav>
        </div>
    </div>
</header>
