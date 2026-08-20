<footer class="bg-neutral mt-auto border-t border-neutral/80">
    <div class="container py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-12">
            <div class="md:col-span-5">
                <a href="{{ route('home') }}" class="block mb-6">
                    <img src="{{ asset('images/Logo Banner.png') }}" alt="Kinarya" class="h-10 w-auto">
                </a>
                <p class="text-tertiary/80 text-balance mb-6 max-w-sm">
                    Platform digital eksplorasi potensi, UMKM, dan pemetaan Desa Karanganyar. Membangun desa melalui teknologi.
                </p>
            </div>
            <div class="md:col-span-3">
                <h3 class="font-heading font-semibold text-lg mb-4 text-tertiary">Menu Utama</h3>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-tertiary/80 hover:text-primary transition-colors">Beranda</a></li>
                    <li><a href="{{ route('umkm.index') }}" class="text-tertiary/80 hover:text-primary transition-colors">UMKM</a></li>
                    <li><a href="{{ route('peta.index') }}" class="text-tertiary/80 hover:text-primary transition-colors">Peta Desa</a></li>
                </ul>
            </div>
            <div class="md:col-span-4">
                <h3 class="font-heading font-semibold text-lg mb-4 text-tertiary">Kontak</h3>
                <ul class="space-y-3 text-tertiary/80">
                    <li>Desa Karanganyar</li>
                    <li>Kecamatan Sukoharjo, Kabupaten Wonosobo</li>
                    <li>Jawa Tengah, Indonesia</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-tertiary/10 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center text-tertiary/60 text-sm gap-4">
            <p>&copy; {{ date('Y') }} Desa Karanganyar. Hak Cipta Dilindungi.</p>
        </div>
    </div>
</footer>
