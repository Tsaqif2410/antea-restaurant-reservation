<x-app-layout>
    {{-- Header halaman dashboard pelanggan --}}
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

    <div class="min-h-screen bg-[#FAF7F2] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Banner sambutan pelanggan --}}
            <section
                class="relative mb-8 flex min-h-[220px] items-center overflow-hidden rounded-2xl bg-[#30251F] px-7 py-10 text-white shadow-md sm:px-12"
                style="background-image: linear-gradient(90deg, rgba(48,37,31,0.98) 0%, rgba(48,37,31,0.91) 48%, rgba(48,37,31,0.35) 100%), url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=85'); background-position: center; background-size: cover;"
            >
                <div class="relative z-10 max-w-2xl">
                    <p class="text-[10px] font-bold uppercase tracking-[0.35em] text-[#D6A56D] sm:text-xs">
                        Welcome to ANTEA
                    </p>

                    <h1 class="mt-4 font-serif text-3xl leading-tight sm:text-4xl">
                        Selamat Datang,
                        {{-- Menampilkan nama pelanggan yang sedang login --}}
                        <span class="italic text-[#D6A56D]">{{ Auth::user()->name }}.</span>
                    </h1>

                    <p class="mt-3 max-w-xl text-sm leading-7 text-[#E5DCD4]">
                        Nikmati pengalaman bersantap yang istimewa bersama ANTEA.
                        Kelola reservasi dan temukan pengalaman kuliner favorit Anda.
                    </p>

                    {{-- Tombol menuju halaman pembuatan reservasi --}}
                    <a href="{{ route('reservations.create') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-lg bg-[#D6A56D] px-5 py-3 text-sm font-bold text-[#30251F] transition hover:bg-[#E9BD78]">
                        Buat Reservasi
                        <span>→</span>
                    </a>
                </div>

                {{-- Elemen dekoratif pada banner --}}
                <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border border-[#D6A56D]/20"></div>
                <div class="pointer-events-none absolute -right-5 -top-10 h-48 w-48 rounded-full border border-[#D6A56D]/15"></div>
            </section>

            {{-- Bagian statistik aktivitas reservasi pelanggan --}}
            <section class="mb-9">

                <div class="mb-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#B77B45]">
                        Reservation Overview
                    </p>

                    <h3 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                        Ringkasan Reservasi
                    </h3>

                    <p class="mt-1 text-sm text-[#8B8179]">
                        Informasi aktivitas reservasi akun Anda.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">

                    {{-- Menampilkan jumlah seluruh reservasi pelanggan --}}
                    <div class="flex items-center gap-4 rounded-xl border border-[#E8B77E] bg-[#FFF6EC] p-5 shadow-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FFDDB5] text-[#98500D]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v4m8-4v4M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-[#76685D]">Total Reservasi</p>
                            {{-- Data jumlah reservasi dikirim oleh controller --}}
                            <h3 class="mt-1 font-serif text-3xl font-bold text-[#30251F]">
                                {{ $totalReservations }}
                            </h3>
                        </div>
                    </div>

                    {{-- Menampilkan jumlah reservasi yang menunggu konfirmasi --}}
                    <div class="flex items-center gap-4 rounded-xl border border-[#EBCB87] bg-[#FFF7E8] p-5 shadow-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#FFE1A7] text-[#92540B]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-[#76685D]">Menunggu</p>
                            <h3 class="mt-1 font-serif text-3xl font-bold text-[#A36A24]">
                                {{ $pendingReservations }}
                            </h3>
                        </div>
                    </div>

                    {{-- Menampilkan jumlah reservasi yang telah dikonfirmasi --}}
                    <div class="flex items-center gap-4 rounded-xl border border-[#A9D1AE] bg-[#F0F8F0] p-5 shadow-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#C9EED0] text-[#17633B]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-[#76685D]">Terkonfirmasi</p>
                            <h3 class="mt-1 font-serif text-3xl font-bold text-[#236638]">
                                {{ $confirmedReservations }}
                            </h3>
                        </div>
                    </div>

                    {{-- Menampilkan jumlah reservasi yang dibatalkan --}}
                    <div class="flex items-center gap-4 rounded-xl border border-[#D8D3CE] bg-[#F4F2F0] p-5 shadow-sm">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#E2DEDA] text-[#625D57]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-[#76685D]">Dibatalkan</p>
                            <h3 class="mt-1 font-serif text-3xl font-bold text-[#625D57]">
                                {{ $cancelledReservations }}
                            </h3>
                        </div>
                    </div>

                </div>
            </section>

            {{-- Bagian informasi reservasi terdekat milik pelanggan --}}
            <section class="mb-9">

                <div class="mb-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#B77B45]">
                        Upcoming Booking
                    </p>

                    <h3 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                        Reservasi Terdekat
                    </h3>
                </div>

                <div class="overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                    {{-- Memeriksa apakah pelanggan mempunyai reservasi mendatang --}}
                    @if ($upcomingReservation)

                        <div class="grid grid-cols-1 md:grid-cols-[1fr_auto]">

                            <div class="p-6 sm:p-8">

                                <div class="mb-5 flex flex-wrap items-center gap-3">

                                    {{-- Menampilkan label berdasarkan status reservasi --}}
                                    @if ($upcomingReservation->status === 'confirmed')
                                        <span class="rounded-full bg-[#E8F5E9] px-3 py-1.5 text-[11px] font-bold text-[#397A47]">
                                            Confirmed
                                        </span>
                                    @else
                                        <span class="rounded-full bg-[#FFF3D9] px-3 py-1.5 text-[11px] font-bold text-[#94600D]">
                                            Pending Confirmation
                                        </span>
                                    @endif

                                    {{-- Membuat kode tiket reservasi dengan format enam digit --}}
                                    <span class="text-xs text-[#9A8978]">
                                        ANT-{{ str_pad($upcomingReservation->id, 6, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>

                                {{-- Mengubah tanggal reservasi menjadi format hari, tanggal, bulan, dan tahun --}}
                                <h4 class="font-serif text-2xl font-semibold text-[#30251F]">
                                    {{ \Carbon\Carbon::parse($upcomingReservation->reservation_date)->translatedFormat('l, d F Y') }}
                                </h4>

                                {{-- Menampilkan waktu mulai dan selesai reservasi --}}
                                <p class="mt-2 text-sm text-[#80614A]">
                                    {{ substr($upcomingReservation->start_time, 0, 5) }}
                                    -
                                    {{ substr($upcomingReservation->end_time, 0, 5) }}
                                </p>

                                {{-- Menampilkan detail meja, jumlah tamu, dan durasi reservasi --}}
                                <div class="mt-6 grid grid-cols-2 gap-5 sm:grid-cols-3">

                                    <div>
                                        <p class="text-xs text-[#9A8978]">Nomor Meja</p>
                                        <p class="mt-1 font-semibold text-[#30251F]">
                                            {{ $upcomingReservation->restaurantTable->table_number }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-[#9A8978]">Jumlah Tamu</p>
                                        <p class="mt-1 font-semibold text-[#30251F]">
                                            {{ $upcomingReservation->guest_count }} orang
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-[#9A8978]">Durasi</p>
                                        <p class="mt-1 font-semibold text-[#30251F]">
                                            {{ $upcomingReservation->duration_minutes }} menit
                                        </p>
                                    </div>

                                </div>
                            </div>

                            {{-- Tombol untuk melihat tiket dan riwayat reservasi --}}
                            <div class="flex flex-col justify-center gap-3 bg-[#F8F4EE] p-6 md:w-52">

                                {{-- Membuka tiket berdasarkan ID reservasi --}}
                                <a href="{{ route('reservations.ticket', $upcomingReservation->id) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#30251F] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#49382D]">
                                    Lihat Tiket
                                    <span>→</span>
                                </a>

                                {{-- Membuka daftar riwayat reservasi --}}
                                <a href="{{ route('reservations.index') }}"
                                   class="inline-flex items-center justify-center rounded-lg border border-[#D8C6B3] px-4 py-3 text-xs font-semibold text-[#80614A] transition hover:bg-white">
                                    Riwayat Reservasi
                                </a>

                            </div>

                        </div>

                    {{-- Tampilan alternatif jika pelanggan belum mempunyai reservasi mendatang --}}
                    @else

                        <div class="flex flex-col items-center px-6 py-12 text-center">

                            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#F8F0E6] text-[#A96832]">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v4m8-4v4M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <h4 class="mt-4 font-serif text-xl font-semibold text-[#30251F]">
                                Belum Ada Reservasi Mendatang
                            </h4>

                            <p class="mt-2 max-w-md text-sm leading-6 text-[#9A8978]">
                                Anda belum memiliki jadwal reservasi aktif. Buat reservasi untuk menikmati pengalaman bersantap di ANTEA.
                            </p>

                            {{-- Tombol untuk membuat reservasi baru --}}
                            <a href="{{ route('reservations.create') }}"
                               class="mt-5 rounded-lg bg-[#D6A56D] px-5 py-3 text-sm font-bold text-[#30251F] transition hover:bg-[#C28E53]">
                                Buat Reservasi Sekarang
                            </a>

                        </div>

                    @endif

                </div>
            </section>

            {{-- Menu akses cepat untuk pelanggan --}}
            <section class="mb-9">

                <div class="mb-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#B77B45]">
                        Quick Access
                    </p>

                    <h3 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                        Akses Cepat
                    </h3>

                    <p class="mt-1 text-sm text-[#8B8179]">
                        Temukan fitur yang Anda butuhkan dengan mudah.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    {{-- Tautan menuju daftar menu restoran --}}
                    <a href="{{ route('menus.index') }}"
                       class="group flex items-center gap-4 rounded-xl border border-[#DCCBB8] bg-white p-5 transition hover:border-[#C99A68] hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F9E6D0] text-[#A96832]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 14h18M5 14a7 7 0 0114 0M4 14v3h16v-3M8 7h8"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Jelajahi Menu
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Temukan hidangan favorit Anda.
                            </p>
                        </div>

                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                    {{-- Tautan menuju riwayat reservasi pelanggan --}}
                    <a href="{{ route('reservations.index') }}"
                       class="group flex items-center gap-4 rounded-xl border border-[#DCCBB8] bg-white p-5 transition hover:border-[#C99A68] hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F9E6D0] text-[#A96832]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v4m8-4v4M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Riwayat Reservasi
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Lihat seluruh pemesanan meja Anda.
                            </p>
                        </div>

                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                    {{-- Tautan menuju halaman pengaturan profil pelanggan --}}
                    <a href="{{ route('profile.edit') }}"
                       class="group flex items-center gap-4 rounded-xl border border-[#DCCBB8] bg-white p-5 transition hover:border-[#C99A68] hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F9E6D0] text-[#A96832]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Profil Saya
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Perbarui informasi akun Anda.
                            </p>
                        </div>

                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                </div>
            </section>

            {{-- Bagian informasi dan panduan reservasi untuk pelanggan --}}
            <section class="overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                <div class="bg-[#30251F] px-6 py-5 sm:px-8">
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#D6A56D]">
                        Guest Information
                    </p>

                    <h3 class="mt-1 font-serif text-xl font-semibold text-white">
                        Informasi Reservasi ANTEA
                    </h3>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-3 sm:p-8">

                    {{-- Informasi mengenai durasi penggunaan meja --}}
                    <div class="flex gap-3">
                        <span class="font-serif text-2xl font-bold text-[#D6A56D]">01</span>
                        <div>
                            <h4 class="text-sm font-bold text-[#30251F]">Durasi Reservasi</h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Setiap reservasi memiliki durasi penggunaan meja selama 120 menit.
                            </p>
                        </div>
                    </div>

                    {{-- Informasi mengenai proses konfirmasi reservasi --}}
                    <div class="flex gap-3">
                        <span class="font-serif text-2xl font-bold text-[#D6A56D]">02</span>
                        <div>
                            <h4 class="text-sm font-bold text-[#30251F]">Konfirmasi</h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Reservasi berstatus Pending masih menunggu konfirmasi dari admin.
                            </p>
                        </div>
                    </div>

                    {{-- Informasi penggunaan tiket reservasi --}}
                    <div class="flex gap-3">
                        <span class="font-serif text-2xl font-bold text-[#D6A56D]">03</span>
                        <div>
                            <h4 class="text-sm font-bold text-[#30251F]">Tiket Reservasi</h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Tunjukkan tiket reservasi kepada staf ANTEA saat kedatangan.
                            </p>
                        </div>
                    </div>

                </div>
            </section>

            {{-- Footer halaman dashboard pelanggan --}}
            <footer class="mt-10 pb-4">
                <div class="flex items-center justify-center gap-4">
                    <span class="h-px w-16 bg-[#D8C6B3] sm:w-32"></span>

                    <p class="whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.3em] text-[#80614A]">
                        ANTEA — Modern Casual Dining
                    </p>

                    <span class="h-px w-16 bg-[#D8C6B3] sm:w-32"></span>
                </div>
            </footer>

        </div>
    </div>
</x-app-layout>
