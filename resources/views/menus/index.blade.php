
{{-- Menggunakan layout utama aplikasi ANTEA agar halaman menu memiliki navbar dan struktur yang konsisten. --}}
<x-app-layout>

    {{-- ========================================== --}}
    {{-- PAGE HEADER                               --}}
    {{-- ========================================== --}}

    {{-- Bagian pembuka halaman yang memperkenalkan daftar menu restoran. --}}
    <section class="relative bg-[#211B17] overflow-hidden">

        {{-- Elemen dekoratif berupa garis vertikal untuk memperkuat tampilan editorial. --}}
        <div class="absolute top-0 right-10 md:right-24 w-px h-full bg-white/10"></div>

        <div class="relative max-w-7xl mx-auto px-6 lg:px-10 py-24 lg:py-32">

            {{-- Label pengenal halaman menu. --}}
            <div class="flex items-center gap-4 mb-8">
                <span class="w-10 h-px bg-[#D6A56D]"></span>

                <p class="text-[#D6A56D] uppercase tracking-[0.3em] text-[10px] font-semibold">
                    Discover Our Taste
                </p>
            </div>

            {{-- Judul utama halaman daftar menu. --}}
            <div class="grid lg:grid-cols-12 gap-10 items-end">

                <div class="lg:col-span-7">

                    <h1 class="font-serif text-6xl md:text-7xl lg:text-8xl text-white leading-[0.95]">
                        Our
                        <span class="italic text-[#D6A56D]">Menu.</span>
                    </h1>

                </div>

                {{-- Deskripsi singkat mengenai pilihan hidangan ANTEA. --}}
                <div class="lg:col-span-5 lg:pb-3">

                    <p class="text-[#C9BDB1] text-sm md:text-base leading-8 max-w-lg">
                        Temukan berbagai pilihan hidangan istimewa yang disiapkan
                        untuk menghadirkan pengalaman bersantap terbaik bersama ANTEA.
                    </p>

                    {{-- Menampilkan jumlah menu yang tersedia dengan ukuran lebih besar. --}}
                    <div class="flex items-center gap-5 mt-8">

                        {{-- Angka jumlah menu dibuat lebih menonjol. --}}
                        <span class="text-[#D6A56D] font-serif text-6xl md:text-7xl leading-none">
                            {{ $menus->count() }}
                        </span>

                        {{-- Informasi jumlah dan keterangan koleksi menu. --}}
                        <div class="flex flex-col gap-2">

                            <p class="text-white text-base md:text-lg font-semibold tracking-wide">
                                Menu Selection
                            </p>

                            <p class="text-[#B9AA9D] text-sm md:text-base">
                                Explore our collection
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- ========================================== --}}
    {{-- MENU CONTENT                              --}}
    {{-- ========================================== --}}

    {{-- Bagian utama yang menampilkan seluruh pilihan menu dari database. --}}
    <section class="bg-[#FAF7F2] py-20 lg:py-28">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            {{-- Judul dan informasi jumlah menu yang tersedia. --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-14">

                <div>

                    {{-- Label pengenal bagian daftar menu. --}}
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-8 h-px bg-[#B77B45]"></span>

                        <p class="text-[#A87348] uppercase tracking-[0.3em] text-[10px] font-semibold">
                            Made With Quality
                        </p>
                    </div>

                    {{-- Judul bagian pilihan menu. --}}
                    <h2 class="font-serif text-4xl md:text-5xl text-[#30251F]">
                        Explore Our
                        <span class="italic text-[#A87348]">Selection.</span>
                    </h2>

                </div>

                {{-- Menampilkan jumlah seluruh data menu yang diterima dari controller. --}}
                <p class="text-[#82766C] text-xs tracking-wide">
                    {{ $menus->count() }} pilihan menu tersedia
                </p>

            </div>


            {{-- ========================================== --}}
            {{-- MENU GRID                                 --}}
            {{-- ========================================== --}}

            {{-- Menyusun daftar menu dalam tiga kolom pada layar besar dan menyesuaikannya pada perangkat kecil. --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-14">

                {{-- Melakukan perulangan untuk menampilkan setiap menu dari database. --}}
                @forelse ($menus as $menu)

                    {{-- Setiap menu ditampilkan sebagai satu artikel yang memiliki gambar dan informasi produk. --}}
                    <article class="group">

                        {{-- ========================================== --}}
                        {{-- MENU IMAGE                                --}}
                        {{-- ========================================== --}}

                        {{-- Area gambar menu sekaligus tempat menampilkan kategori dan status ketersediaan. --}}
                        <div class="relative h-[300px] md:h-[340px] overflow-hidden bg-[#E9E1D8]">

                            {{-- Memeriksa apakah menu mempunyai gambar yang tersimpan di folder storage. --}}
                            @if ($menu->image)

                                {{-- Menampilkan gambar menu apabila tersedia. --}}
                                <img
                                    src="{{ asset('storage/' . $menu->image) }}"
                                    alt="{{ $menu->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                >

                            @else

                                {{-- Menampilkan identitas ANTEA sebagai pengganti apabila gambar belum tersedia. --}}
                                <div class="w-full h-full flex flex-col items-center justify-center text-[#9A806B]">

                                    <span class="font-serif text-4xl">
                                        ANTEA
                                    </span>

                                    <span class="text-[10px] tracking-[0.35em] mt-3">
                                        MODERN CASUAL DINING
                                    </span>

                                </div>

                            @endif

                            {{-- Menampilkan kategori menu pada bagian kiri atas gambar. --}}
                            <div class="absolute top-5 left-5 bg-[#30251F] text-[#E9C18F] text-[10px] tracking-widest uppercase px-4 py-3">
                                {{ $menu->category->name }}
                            </div>

                            {{-- Memeriksa status ketersediaan menu berdasarkan nilai is_available. --}}
                            @if (!$menu->is_available)

                                {{-- Memberikan lapisan gelap dan informasi apabila menu sedang tidak tersedia. --}}
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">

                                    <span class="bg-[#FAF7F2] text-[#30251F] px-5 py-3 text-[10px] font-semibold tracking-widest">
                                        CURRENTLY UNAVAILABLE
                                    </span>

                                </div>

                            @endif

                        </div>


                        {{-- ========================================== --}}
                        {{-- MENU INFORMATION                          --}}
                        {{-- ========================================== --}}

                        {{-- Menampilkan nama, deskripsi, harga, dan tautan detail menu. --}}
                        <div class="pt-6">

                            {{-- Menjaga area nama dan deskripsi memiliki ruang yang konsisten. --}}
                            <div class="min-h-[105px]">

                                {{-- Menampilkan nama menu dari database. --}}
                                <h3 class="font-serif text-3xl text-[#30251F] mb-3 group-hover:text-[#A87348] transition duration-300">
                                    {{ $menu->name }}
                                </h3>

                                {{-- Menampilkan deskripsi menu dengan maksimal tiga baris agar susunan kartu tetap rapi. --}}
                                <p class="text-[#82766C] text-xs leading-7 line-clamp-3">
                                    {{ $menu->description }}
                                </p>

                            </div>


                            {{-- ========================================== --}}
                            {{-- PRICE AND DETAIL                         --}}
                            {{-- ========================================== --}}

                            {{-- Memisahkan informasi harga dan tombol detail menggunakan garis pembatas. --}}
                            <div class="flex items-center justify-between gap-4 border-t border-[#DED4C8] pt-5 mt-5">

                                {{-- Menampilkan harga menu dalam format mata uang Rupiah. --}}
                                <div>

                                    <p class="text-[9px] text-[#9A897A] uppercase tracking-[0.2em] mb-2">
                                        Price
                                    </p>

                                    <p class="text-[#A87348] font-semibold text-base">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </p>

                                </div>

                                {{-- Mengarahkan pengunjung ke halaman detail berdasarkan ID menu yang dipilih. --}}
                                <a
                                    href="{{ route('menus.show', $menu->id) }}"
                                    class="inline-flex items-center gap-3 bg-[#30251F] hover:bg-[#805B3D] text-white px-5 py-3 text-[10px] font-semibold tracking-widest transition duration-300"
                                >
                                    VIEW DETAIL

                                    {{-- Ikon panah sebagai penanda navigasi menuju detail menu. --}}
                                    <span>→</span>

                                </a>

                            </div>

                        </div>

                    </article>

                {{-- Menampilkan pesan alternatif apabila belum terdapat data menu di database. --}}
                @empty

                    <div class="col-span-full text-center py-20 bg-white border border-[#EAE1D7]">

                        <p class="font-serif text-3xl text-[#30251F] mb-3">
                            No Menu Available
                        </p>

                        <p class="text-[#82766C] text-sm">
                            Belum ada pilihan menu yang tersedia saat ini.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>


    {{-- ========================================== --}}
    {{-- RESERVATION CTA                           --}}
    {{-- ========================================== --}}

    {{-- Bagian ajakan reservasi yang ditampilkan setelah pengunjung melihat daftar menu. --}}
    <section class="relative bg-[#E9DFD0] overflow-hidden">

        {{-- Elemen dekoratif untuk memberikan pembatas visual pada bagian reservasi. --}}
        <div class="absolute left-0 top-0 w-2 h-full bg-[#B77B45]"></div>

        <div class="max-w-5xl mx-auto px-6 py-24 lg:py-28 text-center">

            {{-- Label pengantar untuk bagian reservasi. --}}
            <p class="text-[#A87348] uppercase tracking-[0.3em] text-[10px] font-semibold mb-6">
                Complete Your Experience
            </p>

            {{-- Judul utama yang mengajak pengunjung untuk menikmati hidangan di ANTEA. --}}
            <h2 class="font-serif text-5xl md:text-6xl text-[#30251F] leading-tight mb-7">
                A Table Is Waiting
                <span class="italic text-[#A87348] block">
                    For You.
                </span>
            </h2>

            {{-- Deskripsi singkat untuk mengarahkan pengunjung melakukan reservasi. --}}
            <p class="text-[#75685E] text-sm leading-8 max-w-xl mx-auto mb-10">
                Sudah menemukan hidangan favorit Anda?
                Rencanakan kunjungan dan pesan meja Anda bersama ANTEA.
            </p>

            {{-- Memeriksa status login untuk menentukan tujuan tombol reservasi. --}}
            @auth

                {{-- Pengguna yang sudah login dapat langsung menuju halaman pembuatan reservasi. --}}
                <a href="{{ route('reservations.create') }}"
                   class="inline-block bg-[#30251F] hover:bg-[#805B3D] text-white px-9 py-4 text-[10px] tracking-[0.2em] font-semibold transition duration-300">
                    RESERVE YOUR TABLE
                </a>

            @else

                {{-- Pengguna yang belum login diarahkan ke halaman login terlebih dahulu. --}}
                <a href="{{ route('login') }}"
                   class="inline-block bg-[#30251F] hover:bg-[#805B3D] text-white px-9 py-4 text-[10px] tracking-[0.2em] font-semibold transition duration-300">
                    LOGIN TO RESERVE
                </a>

            @endauth

        </div>

    </section>

</x-app-layout>
