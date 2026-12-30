
<x-app-layout>

    {{-- ========================================== --}}
    {{-- HEADER DASHBOARD                          --}}
    {{-- ========================================== --}}

    {{-- Header halaman dashboard pelanggan yang ditampilkan melalui slot layout utama. --}}
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                ANTEA — Customer Area
            </p>

            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                Dashboard Pelanggan
            </h2>
        </div>
    </x-slot>


    {{-- ========================================== --}}
    {{-- MAIN DASHBOARD                            --}}
    {{-- ========================================== --}}

    {{-- Latar belakang dan pembungkus seluruh konten dashboard pelanggan. --}}
    <div class="min-h-screen bg-[#FAF7F2] py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-10">


            {{-- ========================================== --}}
            {{-- WELCOME BANNER                            --}}
            {{-- ========================================== --}}

            {{-- Banner sambutan yang menampilkan nama pelanggan dan tombol pembuatan reservasi. --}}
            <section
                class="relative mb-14 flex min-h-[260px] items-center overflow-hidden bg-[#211B17] px-7 py-12 text-white sm:px-12 lg:px-16"
                style="background-image: linear-gradient(90deg, rgba(33,27,23,0.97) 0%, rgba(33,27,23,0.87) 48%, rgba(33,27,23,0.30) 100%), url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=85'); background-position: center; background-size: cover;"
            >

                <div class="relative z-10 max-w-2xl">

                    {{-- Label pengenal area pelanggan. --}}
                    <div class="mb-7 flex items-center gap-4">
                        <span class="h-px w-9 bg-[#D6A56D]"></span>

                        <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#D6A56D]">
                            Welcome to ANTEA
                        </p>
                    </div>

                    {{-- Menampilkan sapaan dan nama pelanggan yang sedang login. --}}
                    <h1 class="font-serif text-4xl leading-tight sm:text-5xl lg:text-6xl">
                        Selamat Datang,
                        <span class="block italic text-[#D6A56D]">
                            {{ Auth::user()->name }}.
                        </span>
                    </h1>

                    {{-- Deskripsi singkat mengenai fungsi dashboard pelanggan. --}}
                    <p class="mt-5 max-w-xl text-sm leading-8 text-[#E5DCD4]">
                        Nikmati pengalaman bersantap yang istimewa bersama ANTEA.
                        Kelola reservasi dan temukan pengalaman kuliner favorit Anda.
                    </p>

                    {{-- Tombol untuk menuju halaman pembuatan reservasi baru. --}}
                    <a href="{{ route('reservations.create') }}"
                       class="mt-8 inline-flex items-center gap-4 border border-[#D6A56D] bg-[#D6A56D] px-7 py-4 text-[10px] font-semibold uppercase tracking-[0.15em] text-[#30251F] transition duration-300 hover:bg-transparent hover:text-[#D6A56D]">

                        Buat Reservasi

                        <span class="text-base">→</span>

                    </a>

                </div>

                {{-- Elemen dekoratif berbentuk lingkaran pada sisi kanan banner. --}}
                <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border border-[#D6A56D]/20"></div>
                <div class="pointer-events-none absolute -right-5 -top-10 h-48 w-48 rounded-full border border-[#D6A56D]/15"></div>

            </section>


            {{-- ========================================== --}}
            {{-- RESERVATION STATISTICS                   --}}
            {{-- ========================================== --}}

            {{-- Bagian ringkasan untuk memperlihatkan jumlah aktivitas reservasi pelanggan. --}}
            <section class="mb-16">

                {{-- Judul bagian statistik reservasi. --}}
                <div class="mb-7 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">

                    <div>
                        <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#A87348]">
                            Reservation Overview
                        </p>

                        <h3 class="mt-2 font-serif text-3xl text-[#30251F]">
                            Ringkasan Reservasi
                        </h3>
                    </div>

                    <p class="text-xs text-[#8B8179]">
                        Informasi aktivitas reservasi akun Anda.
                    </p>

                </div>


                {{-- Menampilkan empat statistik reservasi dalam susunan responsif. --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">


                    {{-- Statistik seluruh reservasi milik pelanggan. --}}
                    <div class="border-t-2 border-[#B77B45] bg-white p-6">

                        <p class="text-xs font-medium text-[#82766C]">
                            Total Reservasi
                        </p>

                        {{-- Menampilkan jumlah seluruh reservasi yang dikirim controller. --}}
                        <h3 class="mt-5 font-serif text-5xl text-[#30251F]">
                            {{ $totalReservations }}
                        </h3>

                        <p class="mt-3 text-[10px] uppercase tracking-[0.15em] text-[#A87348]">
                            All Bookings
                        </p>

                    </div>


                    {{-- Statistik reservasi yang masih menunggu konfirmasi admin. --}}
                    <div class="border-t-2 border-[#D6A56D] bg-white p-6">

                        <p class="text-xs font-medium text-[#82766C]">
                            Menunggu
                        </p>

                        {{-- Menampilkan jumlah reservasi dengan status pending. --}}
                        <h3 class="mt-5 font-serif text-5xl text-[#A36A24]">
                            {{ $pendingReservations }}
                        </h3>

                        <p class="mt-3 text-[10px] uppercase tracking-[0.15em] text-[#A36A24]">
                            Pending Confirmation
                        </p>

                    </div>


                    {{-- Statistik reservasi yang telah dikonfirmasi. --}}
                    <div class="border-t-2 border-[#6B9A72] bg-white p-6">

                        <p class="text-xs font-medium text-[#82766C]">
                            Terkonfirmasi
                        </p>

                        {{-- Menampilkan jumlah reservasi dengan status confirmed. --}}
                        <h3 class="mt-5 font-serif text-5xl text-[#397A47]">
                            {{ $confirmedReservations }}
                        </h3>

                        <p class="mt-3 text-[10px] uppercase tracking-[0.15em] text-[#397A47]">
                            Confirmed Bookings
                        </p>

                    </div>


                    {{-- Statistik reservasi yang telah dibatalkan. --}}
                    <div class="border-t-2 border-[#A9A19A] bg-white p-6">

                        <p class="text-xs font-medium text-[#82766C]">
                            Dibatalkan
                        </p>

                        {{-- Menampilkan jumlah reservasi dengan status cancelled. --}}
                        <h3 class="mt-5 font-serif text-5xl text-[#625D57]">
                            {{ $cancelledReservations }}
                        </h3>

                        <p class="mt-3 text-[10px] uppercase tracking-[0.15em] text-[#82766C]">
                            Cancelled Bookings
                        </p>

                    </div>

                </div>

            </section>


            {{-- ========================================== --}}
            {{-- UPCOMING RESERVATION                      --}}
            {{-- ========================================== --}}

            {{-- Menampilkan reservasi terdekat yang dimiliki oleh pelanggan. --}}
            <section class="mb-16">

                {{-- Judul dan pengantar bagian reservasi terdekat. --}}
                <div class="mb-7">

                    <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#A87348]">
                        Upcoming Booking
                    </p>

                    <h3 class="mt-2 font-serif text-3xl text-[#30251F]">
                        Reservasi Terdekat
                    </h3>

                </div>


                {{-- Membungkus informasi reservasi dengan latar putih. --}}
                <div class="border border-[#E7D8C8] bg-white">

                    {{-- Memeriksa apakah pelanggan mempunyai reservasi mendatang. --}}
                    @if ($upcomingReservation)

                        <div class="grid grid-cols-1 md:grid-cols-[1fr_230px]">

                            {{-- Informasi utama mengenai reservasi pelanggan. --}}
                            <div class="p-7 sm:p-9">

                                {{-- Status reservasi dan kode tiket. --}}
                                <div class="mb-7 flex flex-wrap items-center gap-4">

                                    {{-- Menampilkan label sesuai status reservasi. --}}
                                    @if ($upcomingReservation->status === 'confirmed')

                                        <span class="bg-[#E8F5E9] px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-[#397A47]">
                                            Confirmed
                                        </span>

                                    @else

                                        <span class="bg-[#FFF3D9] px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-[#94600D]">
                                            Pending Confirmation
                                        </span>

                                    @endif

                                    {{-- Membentuk kode tiket dengan enam digit angka berdasarkan ID reservasi. --}}
                                    <span class="text-xs tracking-wide text-[#9A8978]">
                                        ANT-{{ str_pad($upcomingReservation->id, 6, '0', STR_PAD_LEFT) }}
                                    </span>

                                </div>


                                {{-- Menampilkan tanggal reservasi dengan format hari, tanggal, bulan, dan tahun. --}}
                                <h4 class="font-serif text-3xl text-[#30251F] sm:text-4xl">
                                    {{ \Carbon\Carbon::parse($upcomingReservation->reservation_date)->translatedFormat('l, d F Y') }}
                                </h4>

                                {{-- Menampilkan waktu mulai dan selesai reservasi. --}}
                                <p class="mt-3 text-sm font-medium tracking-wide text-[#A87348]">
                                    {{ substr($upcomingReservation->start_time, 0, 5) }}
                                    —
                                    {{ substr($upcomingReservation->end_time, 0, 5) }}
                                </p>


                                {{-- Menampilkan detail meja, jumlah tamu, dan durasi reservasi. --}}
                                <div class="mt-9 grid grid-cols-2 gap-6 border-t border-[#EAE1D7] pt-7 sm:grid-cols-3">

                                    {{-- Informasi nomor meja yang telah dipesan. --}}
                                    <div>
                                        <p class="text-[10px] uppercase tracking-wider text-[#9A8978]">
                                            Nomor Meja
                                        </p>

                                        <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                            {{ $upcomingReservation->restaurantTable->table_number }}
                                        </p>
                                    </div>

                                    {{-- Informasi jumlah tamu pada reservasi. --}}
                                    <div>
                                        <p class="text-[10px] uppercase tracking-wider text-[#9A8978]">
                                            Jumlah Tamu
                                        </p>

                                        <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                            {{ $upcomingReservation->guest_count }} orang
                                        </p>
                                    </div>

                                    {{-- Informasi durasi penggunaan meja. --}}
                                    <div>
                                        <p class="text-[10px] uppercase tracking-wider text-[#9A8978]">
                                            Durasi
                                        </p>

                                        <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                            {{ $upcomingReservation->duration_minutes }} menit
                                        </p>
                                    </div>

                                </div>

                            </div>


                            {{-- Area tombol untuk mengakses tiket dan riwayat reservasi. --}}
                            <div class="flex flex-col justify-center gap-3 border-t border-[#E7D8C8] bg-[#F5F0E9] p-7 md:border-l md:border-t-0">

                                {{-- Mengarahkan pelanggan ke tiket reservasi berdasarkan ID reservasi. --}}
                                <a href="{{ route('reservations.ticket', $upcomingReservation->id) }}"
                                   class="inline-flex items-center justify-center gap-3 bg-[#30251F] px-5 py-4 text-xs font-semibold text-white transition hover:bg-[#604634]">

                                    Lihat Tiket

                                    <span>→</span>

                                </a>

                                {{-- Mengarahkan pelanggan ke daftar riwayat reservasi. --}}
                                <a href="{{ route('reservations.index') }}"
                                   class="inline-flex items-center justify-center border border-[#D8C6B3] px-5 py-4 text-xs font-semibold text-[#80614A] transition hover:bg-white">

                                    Riwayat Reservasi

                                </a>

                            </div>

                        </div>


                    {{-- Tampilan alternatif apabila pelanggan belum mempunyai reservasi mendatang. --}}
                    @else

                        <div class="px-6 py-16 text-center">

                            {{-- Ikon ilustrasi untuk kondisi belum terdapat reservasi. --}}
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#F5EBDD] text-[#A96832]">

                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v4m8-4v4M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                </svg>

                            </div>

                            <h4 class="mt-5 font-serif text-2xl text-[#30251F]">
                                Belum Ada Reservasi Mendatang
                            </h4>

                            <p class="mx-auto mt-3 max-w-md text-sm leading-7 text-[#82766C]">
                                Anda belum memiliki jadwal reservasi aktif.
                                Buat reservasi untuk menikmati pengalaman bersantap di ANTEA.
                            </p>

                            {{-- Tombol untuk membuat reservasi baru. --}}
                            <a href="{{ route('reservations.create') }}"
                               class="mt-7 inline-block bg-[#30251F] px-7 py-4 text-xs font-semibold tracking-wide text-white transition hover:bg-[#604634]">

                                Buat Reservasi Sekarang →

                            </a>

                        </div>

                    @endif

                </div>

            </section>


            {{-- ========================================== --}}
            {{-- QUICK ACCESS                              --}}
            {{-- ========================================== --}}

            {{-- Menyediakan akses langsung menuju fitur utama yang sering digunakan pelanggan. --}}
            <section class="mb-16">

                {{-- Judul bagian akses cepat. --}}
                <div class="mb-7">

                    <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#A87348]">
                        Quick Access
                    </p>

                    <h3 class="mt-2 font-serif text-3xl text-[#30251F]">
                        Akses Cepat
                    </h3>

                    <p class="mt-2 text-sm text-[#82766C]">
                        Temukan fitur yang Anda butuhkan dengan mudah.
                    </p>

                </div>


                {{-- Menampilkan tiga tautan utama dashboard pelanggan. --}}
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">


                    {{-- Tautan menuju halaman daftar menu restoran. --}}
                    <a href="{{ route('menus.index') }}"
                       class="group flex items-center gap-5 border border-[#E7D8C8] bg-white p-6 transition duration-300 hover:border-[#B77B45]">

                        {{-- Ikon menu restoran. --}}
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-[#F5EBDD] text-[#A96832]">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 14h18M5 14a7 7 0 0114 0M4 14v3h16v-3M8 7h8"/>
                            </svg>

                        </div>

                        <div class="min-w-0 flex-1">

                            <h4 class="font-serif text-xl text-[#30251F]">
                                Jelajahi Menu
                            </h4>

                            <p class="mt-1 text-xs leading-5 text-[#82766C]">
                                Temukan hidangan favorit Anda.
                            </p>

                        </div>

                        {{-- Ikon panah memberikan petunjuk bahwa bagian dapat diklik. --}}
                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">
                            →
                        </span>

                    </a>


                    {{-- Tautan menuju daftar riwayat reservasi pelanggan. --}}
                    <a href="{{ route('reservations.index') }}"
                       class="group flex items-center gap-5 border border-[#E7D8C8] bg-white p-6 transition duration-300 hover:border-[#B77B45]">

                        {{-- Ikon riwayat reservasi. --}}
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-[#F5EBDD] text-[#A96832]">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v4m8-4v4M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>

                        </div>

                        <div class="min-w-0 flex-1">

                            <h4 class="font-serif text-xl text-[#30251F]">
                                Riwayat Reservasi
                            </h4>

                            <p class="mt-1 text-xs leading-5 text-[#82766C]">
                                Lihat seluruh pemesanan meja Anda.
                            </p>

                        </div>

                        {{-- Ikon navigasi untuk membuka halaman riwayat. --}}
                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">
                            →
                        </span>

                    </a>


                    {{-- Tautan menuju halaman pengaturan profil pelanggan. --}}
                    <a href="{{ route('profile.edit') }}"
                       class="group flex items-center gap-5 border border-[#E7D8C8] bg-white p-6 transition duration-300 hover:border-[#B77B45]">

                        {{-- Ikon profil pengguna. --}}
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-[#F5EBDD] text-[#A96832]">

                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>

                        </div>

                        <div class="min-w-0 flex-1">

                            <h4 class="font-serif text-xl text-[#30251F]">
                                Profil Saya
                            </h4>

                            <p class="mt-1 text-xs leading-5 text-[#82766C]">
                                Perbarui informasi akun Anda.
                            </p>

                        </div>

                        {{-- Ikon navigasi menuju halaman profil. --}}
                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">
                            →
                        </span>

                    </a>

                </div>

            </section>


            {{-- ========================================== --}}
            {{-- RESERVATION INFORMATION                   --}}
            {{-- ========================================== --}}

            {{-- Menampilkan panduan singkat mengenai ketentuan dan proses reservasi ANTEA. --}}
            <section class="border border-[#E7D8C8] bg-white">

                {{-- Header informasi reservasi dengan warna utama restoran. --}}
                <div class="bg-[#30251F] px-7 py-7 sm:px-9">

                    <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#D6A56D]">
                        Guest Information
                    </p>

                    <h3 class="mt-2 font-serif text-2xl text-white">
                        Informasi Reservasi ANTEA
                    </h3>

                </div>


                {{-- Menyusun tiga informasi reservasi dalam kolom responsif. --}}
                <div class="grid grid-cols-1 gap-8 p-7 sm:grid-cols-3 sm:p-9">


                    {{-- Informasi mengenai durasi penggunaan meja. --}}
                    <div class="flex gap-4">

                        <span class="font-serif text-3xl text-[#D6A56D]">
                            01
                        </span>

                        <div>

                            <h4 class="text-sm font-semibold text-[#30251F]">
                                Durasi Reservasi
                            </h4>

                            <p class="mt-2 text-xs leading-6 text-[#82766C]">
                                Setiap reservasi memiliki durasi penggunaan meja selama 120 menit.
                            </p>

                        </div>

                    </div>


                    {{-- Informasi mengenai proses konfirmasi reservasi oleh admin. --}}
                    <div class="flex gap-4">

                        <span class="font-serif text-3xl text-[#D6A56D]">
                            02
                        </span>

                        <div>

                            <h4 class="text-sm font-semibold text-[#30251F]">
                                Konfirmasi
                            </h4>

                            <p class="mt-2 text-xs leading-6 text-[#82766C]">
                                Reservasi berstatus Pending masih menunggu konfirmasi dari admin.
                            </p>

                        </div>

                    </div>


                    {{-- Informasi mengenai penggunaan tiket ketika pelanggan datang ke restoran. --}}
                    <div class="flex gap-4">

                        <span class="font-serif text-3xl text-[#D6A56D]">
                            03
                        </span>

                        <div>

                            <h4 class="text-sm font-semibold text-[#30251F]">
                                Tiket Reservasi
                            </h4>

                            <p class="mt-2 text-xs leading-6 text-[#82766C]">
                                Tunjukkan tiket reservasi kepada staf ANTEA saat kedatangan.
                            </p>

                        </div>

                    </div>

                </div>

            </section>


            {{-- ========================================== --}}
            {{-- DASHBOARD FOOTER                          --}}
            {{-- ========================================== --}}

            {{-- Footer sederhana sebagai penutup halaman dashboard pelanggan. --}}
            <footer class="mt-14 pb-5">

                <div class="flex items-center justify-center gap-5">

                    <span class="h-px w-12 bg-[#D8C6B3] sm:w-32"></span>

                    <p class="whitespace-nowrap text-[9px] font-semibold uppercase tracking-[0.25em] text-[#80614A]">
                        ANTEA — Modern Casual Dining
                    </p>

                    <span class="h-px w-12 bg-[#D8C6B3] sm:w-32"></span>

                </div>

            </footer>

        </div>

    </div>

</x-app-layout>
