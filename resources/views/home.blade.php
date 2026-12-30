
{{-- Menggunakan layout utama aplikasi ANTEA agar halaman Home memiliki navbar dan struktur tampilan yang sama dengan halaman lainnya. --}}
<x-app-layout>

    {{-- ========================================== --}}
    {{-- HERO SECTION                              --}}
    {{-- ========================================== --}}

    {{-- Bagian pembuka halaman yang menampilkan foto restoran, identitas ANTEA, dan tombol navigasi utama. --}}
    <section class="relative min-h-[680px] flex items-center overflow-hidden bg-[#211B17]">

        {{-- Menampilkan foto utama restoran sebagai latar belakang Hero Section. --}}
        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2000&q=85"
                alt="Suasana bersantap di restoran ANTEA"
                class="w-full h-full object-cover object-center"
            >

            {{-- Memberikan lapisan gelap pada gambar agar tulisan tetap mudah dibaca. --}}
            <div class="absolute inset-0 bg-gradient-to-r from-[#211B17]/90 via-[#211B17]/55 to-[#211B17]/10"></div>
            <div class="absolute inset-0 bg-[#211B17]/15"></div>
        </div>

        {{-- Mengatur posisi dan lebar konten utama pada bagian Hero. --}}
        <div class="relative z-10 w-full max-w-7xl mx-auto px-6 lg:px-10 py-32">

            <div class="max-w-3xl">

                {{-- Menampilkan identitas singkat restoran di atas judul utama. --}}
                <div class="flex items-center gap-4 mb-8">
                    <span class="w-10 h-px bg-[#D6A56D]"></span>
                    <p class="text-[#D6A56D] uppercase tracking-[0.3em] text-xs">
                        A Dining Experience by ANTEA
                    </p>
                </div>

                {{-- Judul utama halaman yang menjadi fokus visual Hero Section. --}}
                <h1 class="font-serif text-6xl sm:text-7xl lg:text-8xl text-white leading-[0.95] mb-8">
                    Good Food,<br>
                    <span class="italic text-[#D6A56D]">Good Company.</span>
                </h1>

                {{-- Deskripsi singkat untuk memperkenalkan konsep dan pengalaman bersantap di ANTEA. --}}
                <p class="text-[#F0E9E1] text-sm md:text-base leading-8 max-w-lg mb-10">
                    Hidangan istimewa, suasana yang hangat, dan waktu
                    berkualitas bersama orang-orang yang berarti.
                    Temukan pengalaman bersantap bersama ANTEA.
                </p>

                {{-- Menyediakan tombol menuju halaman daftar menu dan halaman reservasi. --}}
                <div class="flex flex-wrap items-center gap-6">

                    {{-- Mengarahkan pengunjung ke halaman seluruh menu restoran. --}}
                    <a href="{{ route('menus.index') }}"
                       class="inline-block bg-[#B77B45] hover:bg-[#986237] text-white px-8 py-4 text-xs tracking-[0.15em] font-semibold transition duration-300">
                        EXPLORE OUR MENU
                    </a>

                    {{-- Memeriksa status autentikasi pengguna sebelum menentukan tujuan tombol reservasi. --}}
                    @auth
                        {{-- Pengguna yang sudah login langsung diarahkan ke formulir pembuatan reservasi. --}}
                        <a href="{{ route('reservations.create') }}"
                           class="inline-block text-white border-b border-[#D6A56D] pb-2 text-xs tracking-[0.15em] hover:text-[#D6A56D] transition">
                            RESERVE A TABLE →
                        </a>
                    @else
                        {{-- Pengguna yang belum login diarahkan ke halaman login sebelum melakukan reservasi. --}}
                        <a href="{{ route('login') }}"
                           class="inline-block text-white border-b border-[#D6A56D] pb-2 text-xs tracking-[0.15em] hover:text-[#D6A56D] transition">
                            RESERVE A TABLE →
                        </a>
                    @endauth

                </div>

            </div>
        </div>

        {{-- Menampilkan keterangan konsep restoran pada bagian kanan bawah Hero Section. --}}
        <div class="absolute bottom-8 right-10 hidden md:block text-white/70">
            <p class="text-[10px] tracking-[0.3em] uppercase">
                Modern Casual Dining
            </p>
        </div>

    </section>


    {{-- ========================================== --}}
    {{-- ABOUT SECTION                             --}}
    {{-- ========================================== --}}

    {{-- Bagian pengenalan restoran yang berisi foto, identitas, dan cerita singkat ANTEA. --}}
    <section class="bg-[#FAF7F2] py-24 lg:py-32">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            {{-- Menggunakan pembagian kolom agar gambar dan deskripsi memiliki komposisi yang tidak monoton. --}}
            <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                {{-- Area fotografi untuk menampilkan suasana restoran. --}}
                <div class="lg:col-span-7 relative">

                    <div class="relative">
                        <img
                            src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1200&q=85"
                            alt="Interior dan suasana restoran"
                            class="w-full h-[380px] md:h-[500px] object-cover"
                        >

                        {{-- Menampilkan nama dan konsep restoran sebagai identitas pada foto. --}}
                        <div class="absolute bottom-0 left-0 bg-[#30251F] text-white px-7 py-5">
                            <p class="font-serif text-3xl text-[#D6A56D]">
                                ANTEA
                            </p>
                            <p class="text-[9px] tracking-[0.25em] uppercase mt-1">
                                Modern Casual Dining
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Area teks yang menjelaskan cerita dan konsep restoran ANTEA. --}}
                <div class="lg:col-span-5 lg:pl-4">

                    {{-- Label kecil sebagai pengenal bagian cerita restoran. --}}
                    <div class="flex items-center gap-3 mb-6">
                        <span class="w-8 h-px bg-[#B77B45]"></span>
                        <p class="text-[#A87348] uppercase tracking-[0.3em] text-[10px] font-semibold">
                            Our Story
                        </p>
                    </div>

                    {{-- Judul pengenalan restoran menggunakan tipografi serif. --}}
                    <h2 class="font-serif text-5xl md:text-6xl text-[#30251F] leading-[1.05] mb-8">
                        More Than Just
                        <span class="italic text-[#A87348] block">
                            A Dining Place.
                        </span>
                    </h2>

                    {{-- Paragraf pertama berisi pengenalan konsep dan pilihan hidangan restoran. --}}
                    <p class="text-[#75685E] text-sm leading-8 mb-5">
                        ANTEA merupakan restoran dengan konsep modern casual dining
                        yang menghadirkan berbagai pilihan hidangan dan minuman
                        berkualitas dalam suasana yang nyaman.
                    </p>

                    {{-- Paragraf kedua menjelaskan nilai dan pengalaman yang ingin dihadirkan restoran. --}}
                    <p class="text-[#75685E] text-sm leading-8 mb-9">
                        Kami percaya bahwa makanan yang baik akan terasa lebih istimewa
                        ketika dinikmati bersama keluarga, teman, dan orang-orang terdekat.
                    </p>

                    {{-- Mengarahkan pengunjung ke halaman daftar menu untuk melihat pilihan hidangan. --}}
                    <a href="{{ route('menus.index') }}"
                       class="inline-flex items-center gap-4 text-[#30251F] text-xs font-semibold tracking-wide group">

                        Discover Our Menu

                        {{-- Memberikan efek pergeseran pada ikon panah ketika tautan diarahkan kursor. --}}
                        <span class="text-[#B77B45] group-hover:translate-x-2 transition duration-300">
                            →
                        </span>

                    </a>

                    {{-- Garis dekoratif untuk melengkapi tampilan tautan. --}}
                    <div class="w-20 h-px bg-[#B77B45] mt-3"></div>

                </div>

            </div>

        </div>

    </section>


    {{-- ========================================== --}}
    {{-- SIGNATURE MENU SECTION                    --}}
    {{-- ========================================== --}}

    {{-- Bagian yang menampilkan beberapa menu pilihan dari database restoran. --}}
    <section class="bg-white py-24 lg:py-32">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            {{-- Judul dan deskripsi singkat untuk memperkenalkan pilihan menu restoran. --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">

                <div>
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-8 h-px bg-[#B77B45]"></span>
                        <p class="text-[#A87348] uppercase tracking-[0.3em] text-[10px] font-semibold">
                            From Our Kitchen
                        </p>
                    </div>

                    {{-- Judul bagian menu unggulan. --}}
                    <h2 class="font-serif text-5xl md:text-6xl text-[#30251F]">
                        Signature
                        <span class="italic text-[#A87348]">Selection.</span>
                    </h2>
                </div>

                {{-- Deskripsi singkat mengenai pilihan hidangan yang ditampilkan. --}}
                <p class="text-[#82766C] text-sm leading-7 max-w-xs">
                    Pilihan hidangan yang disiapkan untuk melengkapi
                    pengalaman bersantap Anda bersama ANTEA.
                </p>

            </div>


            {{-- Menampilkan data menu yang dikirim dari controller melalui variabel $menus. --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-12">

                {{-- Melakukan perulangan untuk menampilkan setiap data menu dari database. --}}
                @forelse ($menus as $menu)

                    {{-- Memeriksa apakah data menu yang sedang ditampilkan merupakan menu pertama. --}}
                    @if ($loop->first)

                        {{-- Menu pertama diberikan tampilan lebih besar sebagai menu unggulan. --}}
                        <div class="lg:col-span-2 grid md:grid-cols-2 bg-[#FAF7F2]">

                            {{-- Area gambar untuk menu unggulan. --}}
                            <div class="relative h-[300px] md:h-[420px] overflow-hidden bg-[#E9E1D8]">

                                {{-- Memeriksa apakah menu memiliki file gambar yang tersimpan. --}}
                                @if ($menu->image)

                                    {{-- Menampilkan gambar menu dari folder storage apabila tersedia. --}}
                                    <img
                                        src="{{ asset('storage/' . $menu->image) }}"
                                        alt="{{ $menu->name }}"
                                        class="w-full h-full object-cover hover:scale-105 transition duration-700"
                                    >

                                @else

                                    {{-- Menampilkan identitas ANTEA sebagai pengganti apabila gambar menu belum tersedia. --}}
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="font-serif text-3xl text-[#9A897A]">
                                            ANTEA
                                        </span>
                                    </div>

                                @endif

                                {{-- Memberikan label agar pengunjung mengetahui bahwa menu tersebut merupakan menu unggulan. --}}
                                <div class="absolute top-5 left-5 bg-[#30251F] text-[#D6A56D] px-4 py-2 text-[10px] tracking-widest uppercase">
                                    Featured Dish
                                </div>

                            </div>

                            {{-- Area informasi yang menampilkan kategori, nama, deskripsi, dan harga menu unggulan. --}}
                            <div class="flex flex-col justify-center p-8 md:p-12">

                                {{-- Menampilkan nama kategori menu berdasarkan relasi kategori pada database. --}}
                                <p class="text-[#A87348] uppercase tracking-[0.25em] text-[10px] mb-6">
                                    {{ $menu->category->name }}
                                </p>

                                {{-- Menampilkan nama menu unggulan. --}}
                                <h3 class="font-serif text-4xl md:text-5xl text-[#30251F] mb-5">
                                    {{ $menu->name }}
                                </h3>

                                {{-- Menampilkan deskripsi menu yang tersimpan di database. --}}
                                <p class="text-[#82766C] text-sm leading-8 mb-9">
                                    {{ $menu->description }}
                                </p>

                                {{-- Memisahkan informasi harga dan tombol detail menu dengan garis pembatas. --}}
                                <div class="border-t border-[#DED4C8] pt-6 flex items-center justify-between gap-4">

                                    {{-- Menampilkan harga menu dengan format mata uang Rupiah. --}}
                                    <div>
                                        <p class="text-[9px] uppercase tracking-widest text-[#9A897A] mb-2">
                                            Price
                                        </p>

                                        <p class="text-[#A87348] font-semibold">
                                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    {{-- Mengarahkan pengunjung ke halaman detail menu berdasarkan ID menu yang dipilih. --}}
                                    <a href="{{ route('menus.show', $menu->id) }}"
                                       class="bg-[#30251F] hover:bg-[#604634] text-white px-5 py-3 text-[10px] tracking-widest transition duration-300">
                                        VIEW DETAIL →
                                    </a>

                                </div>

                            </div>

                        </div>

                    @else

                        {{-- Menu selain menu pertama ditampilkan menggunakan tampilan editorial yang lebih sederhana. --}}
                        <article class="group border-b border-[#E9E0D5] pb-6">

                            {{-- Gambar menu dapat diklik untuk membuka halaman detail menu tersebut. --}}
                            <a href="{{ route('menus.show', $menu->id) }}"
                               class="block overflow-hidden bg-[#E9E1D8]">

                                {{-- Memeriksa ketersediaan gambar untuk setiap menu. --}}
                                @if ($menu->image)

                                    {{-- Menampilkan gambar menu dari folder storage. --}}
                                    <img
                                        src="{{ asset('storage/' . $menu->image) }}"
                                        alt="{{ $menu->name }}"
                                        class="w-full h-[260px] object-cover group-hover:scale-105 transition duration-700"
                                    >

                                @else

                                    {{-- Menampilkan tulisan ANTEA apabila menu belum memiliki gambar. --}}
                                    <div class="w-full h-[260px] flex items-center justify-center">
                                        <span class="font-serif text-3xl text-[#9A897A]">
                                            ANTEA
                                        </span>
                                    </div>

                                @endif

                            </a>

                            {{-- Informasi kategori, nama, deskripsi, dan harga menu lainnya. --}}
                            <div class="pt-5">

                                {{-- Menampilkan kategori dari masing-masing menu. --}}
                                <p class="text-[#A87348] text-[10px] uppercase tracking-[0.2em] mb-3">
                                    {{ $menu->category->name }}
                                </p>

                                <div class="flex items-start justify-between gap-4">

                                    <div>

                                        {{-- Menampilkan nama menu. --}}
                                        <h3 class="font-serif text-3xl text-[#30251F] mb-3">
                                            {{ $menu->name }}
                                        </h3>

                                        {{-- Menampilkan deskripsi menu dari database. --}}
                                        <p class="text-[#82766C] text-xs leading-6 max-w-md">
                                            {{ $menu->description }}
                                        </p>

                                    </div>

                                    {{-- Menampilkan harga menu dalam format Rupiah tanpa angka desimal. --}}
                                    <p class="text-[#A87348] text-sm font-semibold whitespace-nowrap">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </p>

                                </div>

                                {{-- Tautan untuk membuka halaman detail dari menu yang dipilih. --}}
                                <a href="{{ route('menus.show', $menu->id) }}"
                                   class="inline-block mt-5 text-[#30251F] text-[10px] font-semibold tracking-widest border-b border-[#B77B45] pb-2 hover:text-[#B77B45] transition">
                                    DISCOVER DISH →
                                </a>

                            </div>

                        </article>

                    @endif

                {{-- Jika data menu kosong, tampilkan pesan bahwa belum ada menu yang tersedia. --}}
                @empty

                    <div class="lg:col-span-2 text-center py-16">
                        <p class="font-serif text-3xl text-[#30251F] mb-3">
                            Our menu is being prepared.
                        </p>

                        <p class="text-[#82766C] text-sm">
                            Belum ada menu yang tersedia saat ini.
                        </p>
                    </div>

                @endforelse

            </div>


            {{-- Tombol untuk melihat seluruh daftar menu yang tersedia di restoran. --}}
            <div class="mt-16 text-center">

                <a href="{{ route('menus.index') }}"
                   class="inline-block border border-[#30251F] text-[#30251F] hover:bg-[#30251F] hover:text-white px-10 py-4 text-[10px] tracking-[0.2em] font-semibold transition duration-300">
                    EXPLORE ALL MENUS
                </a>

            </div>

        </div>

    </section>


    {{-- ========================================== --}}
    {{-- RESERVATION SECTION                       --}}
    {{-- ========================================== --}}

    {{-- Bagian ajakan kepada pengunjung untuk melakukan reservasi meja di restoran ANTEA. --}}
    <section class="relative overflow-hidden bg-[#30251F]">

        {{-- Menggunakan foto suasana restoran sebagai latar belakang bagian reservasi. --}}
        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1800&q=85"
                alt=""
                class="w-full h-full object-cover opacity-30"
            >

            {{-- Menambahkan overlay gelap agar teks reservasi tetap terlihat jelas. --}}
            <div class="absolute inset-0 bg-[#211B17]/55"></div>
        </div>

        {{-- Mengatur posisi konten reservasi agar berada di tengah halaman. --}}
        <div class="relative max-w-5xl mx-auto px-6 py-28 text-center">

            {{-- Label pengantar pada bagian reservasi. --}}
            <p class="text-[#D6A56D] uppercase tracking-[0.3em] text-[10px] mb-7">
                Your Table Awaits
            </p>

            {{-- Judul utama yang mengajak pengunjung untuk melakukan reservasi. --}}
            <h2 class="font-serif text-5xl md:text-7xl text-white leading-tight mb-7">
                A Table Is Waiting
                <span class="italic text-[#D6A56D] block">
                    For You.
                </span>
            </h2>

            {{-- Penjelasan singkat mengenai pengalaman bersantap yang ditawarkan ANTEA. --}}
            <p class="text-[#E8DED3] text-sm leading-8 max-w-xl mx-auto mb-10">
                Luangkan waktu untuk menikmati hidangan dan suasana bersama
                orang-orang terdekat. Rencanakan kunjungan Anda bersama ANTEA.
            </p>

            {{-- Memeriksa status login sebelum menentukan halaman tujuan reservasi. --}}
            @auth

                {{-- Pengguna yang sudah login dapat langsung menuju formulir reservasi. --}}
                <a href="{{ route('reservations.create') }}"
                   class="inline-block bg-[#D6A56D] hover:bg-[#B77B45] text-[#30251F] px-9 py-4 text-[10px] tracking-[0.2em] font-semibold transition duration-300">
                    RESERVE YOUR TABLE
                </a>

            @else

                {{-- Pengguna yang belum login harus masuk ke akun terlebih dahulu. --}}
                <a href="{{ route('login') }}"
                   class="inline-block bg-[#D6A56D] hover:bg-[#B77B45] text-[#30251F] px-9 py-4 text-[10px] tracking-[0.2em] font-semibold transition duration-300">
                    RESERVE YOUR TABLE
                </a>

            @endauth

        </div>

    </section>


    {{-- ========================================== --}}
    {{-- FOOTER                                    --}}
    {{-- ========================================== --}}

    {{-- Bagian footer berisi identitas restoran, navigasi, filosofi, dan informasi hak cipta. --}}
    <footer class="bg-[#211B17] text-[#E9DFD0]">

        <div class="max-w-7xl mx-auto px-6 lg:px-10 pt-16 pb-8">

            {{-- Membagi footer menjadi tiga kolom informasi pada layar berukuran sedang ke atas. --}}
            <div class="grid md:grid-cols-3 gap-12 pb-12 border-b border-white/10">

                {{-- Kolom pertama: identitas dan deskripsi singkat restoran ANTEA. --}}
                <div>

                    {{-- Nama restoran ditampilkan sebagai identitas utama footer. --}}
                    <h3 class="font-serif text-4xl text-[#D6A56D] mb-4">
                        ANTEA
                    </h3>

                    {{-- Deskripsi singkat mengenai konsep restoran. --}}
                    <p class="text-[#B9AA9D] text-xs leading-7 max-w-xs">
                        Modern Casual Dining.
                        A place to enjoy good food and create great moments.
                    </p>

                </div>

                {{-- Kolom kedua: navigasi untuk memudahkan pengunjung berpindah halaman. --}}
                <div>

                    <p class="text-[#D6A56D] text-[10px] tracking-[0.2em] uppercase mb-6">
                        Explore
                    </p>

                    <div class="flex flex-col gap-4 text-xs text-[#B9AA9D]">

                        {{-- Mengarahkan pengunjung kembali ke halaman utama. --}}
                        <a href="{{ route('home') }}"
                           class="hover:text-[#D6A56D] transition">
                            Home
                        </a>

                        {{-- Mengarahkan pengunjung ke halaman daftar menu. --}}
                        <a href="{{ route('menus.index') }}"
                           class="hover:text-[#D6A56D] transition">
                            Our Menu
                        </a>

                        {{-- Mengarahkan pengunjung ke halaman login sebelum melakukan reservasi. --}}
                        <a href="{{ route('login') }}"
                           class="hover:text-[#D6A56D] transition">
                            Reservation
                        </a>

                    </div>

                </div>

                {{-- Kolom ketiga: menampilkan filosofi dan nilai yang ingin disampaikan restoran. --}}
                <div>

                    <p class="text-[#D6A56D] text-[10px] tracking-[0.2em] uppercase mb-6">
                        Our Philosophy
                    </p>

                    <p class="font-serif text-2xl text-[#E9DFD0] leading-relaxed">
                        Good food, warm atmosphere, and meaningful moments.
                    </p>

                </div>

            </div>

            {{-- Menampilkan informasi hak cipta dengan tahun yang diperbarui secara otomatis. --}}
            <div class="pt-7 text-center">

                <p class="text-[10px] tracking-wide text-[#8F8175]">
                    © {{ date('Y') }} ANTEA Modern Casual Dining. All Rights Reserved.
                </p>

            </div>

        </div>

    </footer>

</x-app-layout>
