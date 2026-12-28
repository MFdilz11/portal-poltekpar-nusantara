<footer class="bg-inverse-surface text-inverse-on-surface pt-14 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 pb-10 border-b border-white/15">
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 2L3 7V9H21V7L12 2Z" fill="currentColor"/>
                            <path d="M5 11V18H8V11H5ZM10.5 11V18H13.5V11H10.5ZM16 11V18H19V11H16Z" fill="currentColor"/>
                            <path d="M2 20H22V22H2V20Z" fill="#D99B26"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <p class="font-headline font-bold text-sm">Politeknik Pariwisata</p>
                        <p class="font-label text-[11px] tracking-widest text-secondary uppercase font-semibold">Nusantara</p>
                    </div>
                </div>
                <p class="font-body text-sm text-surface-high leading-relaxed">
                    Perguruan tinggi vokasi negeri unggulan di bidang perhotelan, seni kuliner, konvensi acara, dan usaha perjalanan wisata.
                </p>
            </div>

            <div>
                <h3 class="font-title text-base font-semibold text-secondary mb-4">Tautan Cepat</h3>
                <ul class="space-y-2 font-body text-sm text-surface-high">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition-colors focus-visible:outline-2 focus-visible:outline-secondary rounded">Beranda</a></li>
                    <li><a href="{{ route('profil') }}" class="hover:text-white transition-colors focus-visible:outline-2 focus-visible:outline-secondary rounded">Profil &amp; Visi Misi</a></li>
                    <li><a href="{{ route('wisata.index') }}" class="hover:text-white transition-colors focus-visible:outline-2 focus-visible:outline-secondary rounded">Paket Wisata Edukasi</a></li>
                    <li><a href="{{ route('wisata.show', 'jelajah-dapur-rempah-pastry-nusantara') }}" class="hover:text-white transition-colors focus-visible:outline-2 focus-visible:outline-secondary rounded">Detail Paket Unggulan</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-title text-base font-semibold text-secondary mb-4">Kontak &amp; Alamat</h3>
                <ul class="space-y-2.5 font-body text-sm text-surface-high">
                    <li class="flex gap-2">
                        <span class="material-symbols-outlined text-secondary text-base mt-0.5 shrink-0" aria-hidden="true">location_on</span>
                        <span>Jl. Raya Pariwisata Nusantara No. 88, Bandung 40212, Jawa Barat</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="material-symbols-outlined text-secondary text-base mt-0.5 shrink-0" aria-hidden="true">call</span>
                        <span>(022) 8765-4321</span>
                    </li>
                    <li class="flex gap-2">
                        <span class="material-symbols-outlined text-secondary text-base mt-0.5 shrink-0" aria-hidden="true">mail</span>
                        <span>info@poltekparnusantara.ac.id</span>
                    </li>
                </ul>
            </div>

            <div>
                <h3 class="font-title text-base font-semibold text-secondary mb-4">Jam Layanan</h3>
                <ul class="space-y-2 font-body text-sm text-surface-high mb-4">
                    <li class="flex justify-between gap-4"><span>Senin - Jumat</span><span class="text-white">08.00 - 16.00 WIB</span></li>
                    <li class="flex justify-between gap-4"><span>Sabtu</span><span class="text-white">08.00 - 12.00 WIB</span></li>
                    <li class="flex justify-between gap-4"><span>Minggu</span><span class="text-secondary">Tutup</span></li>
                </ul>
                <div class="flex gap-2">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram Politeknik Pariwisata Nusantara" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-secondary hover:text-on-secondary flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-secondary">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">photo_camera</span>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube Politeknik Pariwisata Nusantara" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-secondary hover:text-on-secondary flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-secondary">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">play_circle</span>
                    </a>
                    <a href="https://poltekparnusantara.ac.id" target="_blank" rel="noopener noreferrer" aria-label="Situs Resmi Politeknik Pariwisata Nusantara" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-secondary hover:text-on-secondary flex items-center justify-center transition-colors focus-visible:outline-2 focus-visible:outline-secondary">
                        <span class="material-symbols-outlined text-base" aria-hidden="true">public</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 font-body text-xs sm:text-sm text-surface-high">
            <p>&copy; {{ date('Y') }} Politeknik Pariwisata Nusantara. Hak Cipta Dilindungi.</p>
            <p>Terakreditasi Institusi Unggul &bull; BAN-PT</p>
        </div>
    </div>
</footer>
