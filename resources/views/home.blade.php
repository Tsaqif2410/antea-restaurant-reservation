{{-- Menggunakan layout utama aplikasi ANTEA. --}}
<x-app-layout>

    {{-- ========================================== --}}
    {{-- HERO SECTION                              --}}
    {{-- ========================================== --}}
    {{-- Bagian pembuka yang menampilkan identitas dan pesan utama ANTEA. --}}
    <section class="relative min-h-[620px] flex items-center overflow-hidden bg-[#211B17]">

        {{-- Gambar latar dan overlay untuk memperjelas teks. --}}
        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2000&q=85"
                alt="Interior restoran ANTEA"
                class="w-full h-full object-cover opacity-45"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-[#211B17]/95 via-[#211B17]/70 to-transparent"></div>
        </div>

        {{-- Konten utama hero section. --}}
        <div class="relative max-w-7xl mx-auto px-6 lg:px-10 w-full py-28">
            <div class="max-w-2xl">

                {{-- Label sambutan untuk pengunjung. --}}
                <p class="text-[#D6A56D] uppercase tracking-[0.35em] text-sm mb-6">
                    Welcome to ANTEA
                </p>

                {{-- Judul utama halaman Home. --}}
                <h1 class="font-serif text-5xl md:text-7xl text-white leading-tight mb-7">
                    Good Food,<br>
                    <span class="italic text-[#D6A56D]">Great Moments.</span>
                </h1>

                {{-- Deskripsi singkat konsep restoran. --}}
                <p class="text-gray-200 text-base md:text-lg leading-relaxed max-w-xl mb-10">
                    Sebuah pengalaman bersantap yang menghadirkan cita rasa istimewa,
                    suasana hangat, dan momen berharga bersama orang terdekat.
                </p>

                {{-- Tombol navigasi menuju menu dan reservasi. --}}
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('menus.index') }}"
                       class="bg-[#B77B45] hover:bg-[#986237] text-white px-8 py-4 text-sm font-semibold tracking-wide transition duration-300">
                        JELAJAHI MENU
                    </a>

                    {{-- Pengguna login diarahkan ke form reservasi. --}}
                    @auth
                        <a href="{{ route('reservations.create') }}"
                           class="border border-white/70 hover:bg-white hover:text-[#211B17] text-white px-8 py-4 text-sm font-semibold tracking-wide transition duration-300">
                            BUAT RESERVASI
                        </a>
                    {{-- Pengguna yang belum login diarahkan ke halaman Login. --}}
                    @else
                        <a href="{{ route('login') }}"
                           class="border border-white/70 hover:bg-white hover:text-[#211B17] text-white px-8 py-4 text-sm font-semibold tracking-wide transition duration-300">
                            BUAT RESERVASI
                        </a>
                    @endauth
                </div>

            </div>
        </div>

        {{-- Identitas konsep restoran pada bagian bawah hero. --}}
        <div class="absolute bottom-8 right-10 hidden md:block text-white/70 text-xs tracking-[0.3em]">
            MODERN CASUAL DINING
        </div>

    </section>


    {{-- ========================================== --}}
    {{-- ABOUT SECTION                             --}}
    {{-- ========================================== --}}
    {{-- Menjelaskan konsep dan cerita singkat restoran ANTEA. --}}
    <section class="py-24 bg-[#FAF7F2]">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="grid md:grid-cols-2 gap-14 items-center">

                {{-- Menampilkan gambar suasana restoran. --}}
                <div class="relative">
                    <img
                        src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1000&q=85"
                        alt="Suasana restoran"
                        class="w-full h-[420px] object-cover"
                    >

                    {{-- Identitas ANTEA pada bagian gambar. --}}
                    <div class="absolute -bottom-6 -right-4 md:-right-6 bg-[#35271F] text-white p-7">
                        <p class="font-serif text-3xl text-[#D6A56D]">ANTEА</p>
                        <p class="text-xs tracking-widest mt-2">MODERN CASUAL DINING</p>
                    </div>
                </div>

                {{-- Deskripsi dan informasi konsep restoran. --}}
                <div class="md:pl-8 pt-5">
                    <p class="text-[#B77B45] uppercase tracking-[0.3em] text-xs font-semibold mb-4">
                        Our Story
                    </p>

                    <h2 class="font-serif text-4xl md:text-5xl text-[#30251F] leading-tight mb-7">
                        More Than Just<br>
                        <span class="italic text-[#A87348]">A Dining Place.</span>
                    </h2>

                    <p class="text-gray-600 leading-8 mb-5">
                        ANTEA merupakan restoran dengan konsep modern casual dining
                        yang menghadirkan berbagai pilihan hidangan dan minuman
                        berkualitas dalam suasana yang nyaman.
                    </p>

                    <p class="text-gray-600 leading-8 mb-8">
                        Kami percaya bahwa makanan yang baik akan terasa lebih istimewa
                        ketika dinikmati bersama keluarga, teman, dan orang-orang terdekat.
                    </p>

                    {{-- Tautan menuju halaman seluruh menu. --}}
                    <a href="{{ route('menus.index') }}"
                       class="inline-block border-b-2 border-[#B77B45] pb-2 text-[#35271F] font-semibold hover:text-[#B77B45] transition">
                        Discover Our Menu →
                    </a>
                </div>

            </div>
        </div>
    </section>


    {{-- ========================================== --}}
    {{-- FEATURED MENU SECTION                     --}}
    {{-- ========================================== --}}
    {{-- Menampilkan daftar menu unggulan dari database. --}}
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            {{-- Judul dan deskripsi bagian menu unggulan. --}}
            <div class="text-center mb-14">
                <p class="text-[#B77B45] uppercase tracking-[0.3em] text-xs font-semibold mb-4">
                    Taste the Difference
                </p>

                <h2 class="font-serif text-4xl md:text-5xl text-[#30251F] mb-5">
                    Our Signature Menu
                </h2>

                <p class="text-gray-500 max-w-xl mx-auto leading-relaxed">
                    Temukan pilihan hidangan favorit yang disiapkan
                    untuk melengkapi pengalaman bersantap Anda.
                </p>
            </div>

            {{-- Mengatur tampilan daftar menu dalam bentuk grid responsif. --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                {{-- Melakukan perulangan untuk setiap data menu yang dikirim controller. --}}
                @forelse ($menus as $menu)

                    <div class="group bg-[#FAF7F2] overflow-hidden hover:shadow-xl transition duration-500">

                        {{-- Area gambar menu. --}}
                        <div class="relative h-64 overflow-hidden bg-[#E9E1D8]">

                            {{-- Memeriksa apakah menu memiliki gambar. --}}
                            @if ($menu->image)
                                <img
                                    src="{{ asset('storage/' . $menu->image) }}"
                                    alt="{{ $menu->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                >
                            {{-- Menampilkan tampilan pengganti jika gambar tidak tersedia. --}}
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-[#9A897A]">
                                    <span class="font-serif text-3xl">ANTEА</span>
                                    <span class="text-xs tracking-[0.3em] mt-2">SIGNATURE DINING</span>
                                </div>
                            @endif

                            {{-- Menampilkan kategori menu. --}}
                            <div class="absolute top-4 left-4 bg-[#35271F] text-white text-xs px-4 py-2 tracking-wide">
                                {{ $menu->category->name }}
                            </div>

                        </div>

                        {{-- Informasi nama, deskripsi, dan harga menu. --}}
                        <div class="p-7">

                            <h3 class="font-serif text-2xl text-[#30251F] mb-3">
                                {{ $menu->name }}
                            </h3>

                            <p class="text-gray-500 text-sm leading-6 min-h-[48px]">
                                {{ $menu->description }}
                            </p>

                            <div class="flex items-center justify-between mt-7 pt-5 border-t border-[#E7DDD1]">

                                {{-- Mengubah harga menjadi format Rupiah. --}}
                                <p class="text-[#9A6338] font-semibold">
                                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                                </p>

                                {{-- Menuju halaman detail berdasarkan ID menu. --}}
                                <a href="{{ route('menus.show', $menu->id) }}"
                                   class="text-sm font-semibold text-[#35271F] hover:text-[#B77B45] transition">
                                    Lihat Detail →
                                </a>

                            </div>
                        </div>

                    </div>

                {{-- Menampilkan pesan jika belum ada data menu. --}}
                @empty

                    <p class="text-gray-500 text-center col-span-3">
                        Belum ada menu yang tersedia.
                    </p>

                @endforelse

            </div>

            {{-- Tombol menuju halaman daftar seluruh menu. --}}
            <div class="text-center mt-14">
                <a href="{{ route('menus.index') }}"
                   class="inline-block bg-[#35271F] hover:bg-[#604634] text-white px-10 py-4 text-sm tracking-widest transition duration-300">
                    VIEW ALL MENU
                </a>
            </div>

        </div>
    </section>


    {{-- ========================================== --}}
    {{-- RESERVATION SECTION                       --}}
    {{-- ========================================== --}}
    {{-- Bagian ajakan kepada pengunjung untuk melakukan reservasi. --}}
    <section class="relative py-24 bg-[#30251F] overflow-hidden">

        {{-- Gambar latar dengan transparansi. --}}
        <div class="absolute inset-0 opacity-20">
            <img
                src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1800&q=80"
                alt=""
                class="w-full h-full object-cover"
            >
        </div>

        <div class="relative max-w-4xl mx-auto px-6 text-center">

            {{-- Judul dan deskripsi ajakan reservasi. --}}
            <p class="text-[#D6A56D] uppercase tracking-[0.35em] text-xs mb-5">
                Your Table Awaits
            </p>

            <h2 class="font-serif text-4xl md:text-6xl text-white mb-7">
                Make Every Moment Special.
            </h2>

            <p class="text-gray-300 leading-relaxed max-w-2xl mx-auto mb-10">
                Nikmati pengalaman bersantap yang berkesan bersama ANTEA.
                Pesan meja Anda sekarang dan jadikan setiap momen lebih istimewa.
            </p>

            {{-- Pengguna login langsung diarahkan ke form reservasi. --}}
            @auth
                <a href="{{ route('reservations.create') }}"
                   class="inline-block bg-[#B77B45] hover:bg-[#986237] text-white px-10 py-4 text-sm font-semibold tracking-widest transition duration-300">
                    RESERVE YOUR TABLE
                </a>
            {{-- Pengguna tamu diarahkan ke halaman Login terlebih dahulu. --}}
            @else
                <a href="{{ route('login') }}"
                   class="inline-block bg-[#B77B45] hover:bg-[#986237] text-white px-10 py-4 text-sm font-semibold tracking-widest transition duration-300">
                    RESERVE YOUR TABLE
                </a>
            @endauth

        </div>
    </section>


    {{-- ========================================== --}}
    {{-- FOOTER                                    --}}
    {{-- ========================================== --}}
    {{-- Menampilkan identitas, navigasi, dan filosofi ANTEA. --}}
    <footer class="bg-[#211B17] text-white py-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="grid md:grid-cols-3 gap-10 pb-10 border-b border-white/10">

                {{-- Informasi identitas restoran. --}}
                <div>
                    <h3 class="font-serif text-3xl text-[#D6A56D] mb-3">
                        ANTEA
                    </h3>
                    <p class="text-gray-400 text-sm leading-6 max-w-xs">
                        Modern Casual Dining. A place to enjoy good food
                        and create great moments.
                    </p>
                </div>

                {{-- Tautan navigasi halaman aplikasi. --}}
                <div>
                    <h4 class="font-semibold mb-4">Explore</h4>
                    <div class="flex flex-col gap-3 text-sm text-gray-400">
                        <a href="{{ route('home') }}" class="hover:text-[#D6A56D]">Home</a>
                        <a href="{{ route('menus.index') }}" class="hover:text-[#D6A56D]">Our Menu</a>
                        <a href="{{ route('login') }}" class="hover:text-[#D6A56D]">Reservation</a>
                    </div>
                </div>

                {{-- Penjelasan filosofi restoran ANTEA. --}}
                <div>
                    <h4 class="font-semibold mb-4">Our Philosophy</h4>
                    <p class="text-gray-400 text-sm leading-6">
                        Good food, warm atmosphere, and meaningful moments.
                        That is the ANTEA experience.
                    </p>
                </div>

            </div>

            {{-- Informasi hak cipta dan tahun berjalan. --}}
            <div class="pt-7 text-center text-xs text-gray-500">
                © {{ date('Y') }} ANTEA Modern Casual Dining. All Rights Reserved.
            </div>

        </div>
    </footer>

</x-app-layout>
