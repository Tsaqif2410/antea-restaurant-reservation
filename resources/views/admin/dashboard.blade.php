<x-app-layout>
    {{-- Header halaman dashboard admin --}}
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                ANTEA Management
            </p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                Dashboard Admin
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#FAF7F2] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Banner sambutan admin --}}
            <section
                class="relative mb-10 flex min-h-[210px] items-center overflow-hidden rounded-2xl bg-[#30251F] px-7 py-10 text-white shadow-md sm:px-12 sm:py-12"
                style="background-image: linear-gradient(90deg, rgba(48,37,31,0.98) 0%, rgba(48,37,31,0.92) 42%, rgba(48,37,31,0.48) 72%, rgba(48,37,31,0.12) 100%), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=85'); background-position: center; background-size: cover;"
            >
                <div class="relative z-10 max-w-2xl py-2">
                    <p class="text-[10px] font-bold uppercase tracking-[0.35em] text-[#D6A56D] sm:text-xs">
                        ANTEA Management System
                    </p>

                    <h1 class="mt-4 font-serif text-2xl leading-tight sm:text-4xl">
                        Selamat Datang,
                        {{-- Menampilkan nama admin yang sedang login --}}
                        <span class="italic text-[#D6A56D]">{{ Auth::user()->name }}.</span>
                    </h1>

                    <p class="mt-3 max-w-xl text-xs leading-6 text-[#E5DCD4] sm:text-sm sm:leading-7">
                        Pantau aktivitas restoran, kelola reservasi, dan pastikan setiap pengalaman bersantap pelanggan berjalan dengan baik.
                    </p>

                    <div class="mt-6 flex items-center gap-3 text-xs text-[#D6A56D]">
                        <span class="h-[2px] w-10 bg-[#D6A56D]"></span>
                        <span class="italic">Modern Casual Dining</span>
                    </div>
                </div>

                {{-- Elemen dekoratif pada banner --}}
                <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border border-[#D6A56D]/20"></div>
                <div class="pointer-events-none absolute -right-5 -top-10 h-48 w-48 rounded-full border border-[#D6A56D]/15"></div>
            </section>

            {{-- Bagian statistik operasional restoran --}}
            <section class="mb-10">

                <div class="mb-5 flex items-start gap-4">
                    <div class="mt-1 h-11 w-1.5 rounded-full bg-[#D6A56D]"></div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#B77B45]">
                            Overview
                        </p>
                        <h3 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                            Ringkasan Operasional
                        </h3>
                        <p class="mt-1 text-sm text-[#8B8179]">
                            Informasi terkini mengenai aktivitas restoran ANTEA.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                    {{-- Statistik jumlah seluruh menu --}}
                    <div class="group relative flex min-h-[122px] items-center gap-5 overflow-hidden rounded-xl border border-[#E8B77E] bg-[#FFF6EC] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#FFDDB5] text-[#98500D]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 14h18M5 14a7 7 0 0114 0M4 14v3h16v-3M8 7h8"/>
                            </svg>
                        </div>

                        <div class="relative z-10 h-16 w-px shrink-0 bg-[#D7B58F]"></div>

                        <div class="relative z-10">
                            <p class="text-sm font-semibold text-[#30251F]">Total Menu</p>
                            {{-- Menampilkan data total menu dari controller --}}
                            <h3 class="mt-1 font-serif text-4xl font-semibold text-[#30251F]">
                                {{ $totalMenus }}
                            </h3>
                            <p class="mt-1 text-xs text-[#76685D]">Menu terdaftar</p>
                        </div>

                        <div class="pointer-events-none absolute -bottom-16 -right-12 h-28 w-40 rotate-[-25deg] rounded-full bg-[#F6D6B3]/60"></div>
                    </div>

                    {{-- Statistik jumlah kategori menu --}}
                    <div class="group relative flex min-h-[122px] items-center gap-5 overflow-hidden rounded-xl border border-[#AFCDF0] bg-[#F1F6FD] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#C7E0FC] text-[#14558E]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3L3 8l9 5 9-5-9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/>
                            </svg>
                        </div>

                        <div class="relative z-10 h-16 w-px shrink-0 bg-[#A7C4E6]"></div>

                        <div class="relative z-10">
                            <p class="text-sm font-semibold text-[#30251F]">Total Kategori</p>
                            {{-- Menampilkan jumlah kategori menu --}}
                            <h3 class="mt-1 font-serif text-4xl font-semibold text-[#30251F]">
                                {{ $totalCategories }}
                            </h3>
                            <p class="mt-1 text-xs text-[#76685D]">Kategori menu</p>
                        </div>

                        <div class="pointer-events-none absolute -bottom-16 -right-12 h-28 w-40 rotate-[-25deg] rounded-full bg-[#C8DDF5]/70"></div>
                    </div>

                    {{-- Statistik jumlah meja restoran --}}
                    <div class="group relative flex min-h-[122px] items-center gap-5 overflow-hidden rounded-xl border border-[#D1B8E5] bg-[#F7F2FB] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#E6D4F4] text-[#70418E]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M5 10V6h14v4M5 10v9m14-9v9M3 19h18M9 10v4m6-4v4"/>
                            </svg>
                        </div>

                        <div class="relative z-10 h-16 w-px shrink-0 bg-[#C9B3DC]"></div>

                        <div class="relative z-10">
                            <p class="text-sm font-semibold text-[#30251F]">Total Meja</p>
                            {{-- Menampilkan jumlah meja restoran --}}
                            <h3 class="mt-1 font-serif text-4xl font-semibold text-[#30251F]">
                                {{ $totalTables }}
                            </h3>
                            <p class="mt-1 text-xs text-[#76685D]">Meja restoran</p>
                        </div>

                        <div class="pointer-events-none absolute -bottom-16 -right-12 h-28 w-40 rotate-[-25deg] rounded-full bg-[#E5D5F1]/70"></div>
                    </div>

                    {{-- Statistik seluruh reservasi pelanggan --}}
                    <div class="group relative flex min-h-[122px] items-center gap-5 overflow-hidden rounded-xl border border-[#A9D1AE] bg-[#F0F8F0] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#C9EED0] text-[#17633B]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v4m8-4v4M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div class="relative z-10 h-16 w-px shrink-0 bg-[#B5D3B8]"></div>

                        <div class="relative z-10">
                            <p class="text-sm font-semibold text-[#30251F]">Total Reservasi</p>
                            {{-- Menampilkan jumlah seluruh reservasi --}}
                            <h3 class="mt-1 font-serif text-4xl font-semibold text-[#30251F]">
                                {{ $totalReservations }}
                            </h3>
                            <p class="mt-1 text-xs text-[#76685D]">Seluruh reservasi</p>
                        </div>

                        <div class="pointer-events-none absolute -bottom-16 -right-12 h-28 w-40 rotate-[-25deg] rounded-full bg-[#CDEACF]/70"></div>
                    </div>

                    {{-- Statistik reservasi yang masih menunggu konfirmasi --}}
                    <div class="group relative flex min-h-[122px] items-center gap-5 overflow-hidden rounded-xl border border-[#EBCB87] bg-[#FFF7E8] p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-[#FFE1A7] text-[#92540B]">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div class="relative z-10 h-16 w-px shrink-0 bg-[#DCC28F]"></div>

                        <div class="relative z-10">
                            <p class="text-sm font-semibold text-[#30251F]">Menunggu Konfirmasi</p>
                            {{-- Menampilkan jumlah reservasi dengan status pending --}}
                            <h3 class="mt-1 font-serif text-4xl font-semibold text-[#A36A24]">
                                {{ $pendingReservations }}
                            </h3>
                            <p class="mt-1 text-xs text-[#76685D]">Reservasi pending</p>
                        </div>

                        <div class="pointer-events-none absolute -bottom-16 -right-12 h-28 w-40 rotate-[-25deg] rounded-full bg-[#F9E5B9]/70"></div>
                    </div>

                </div>
            </section>

            {{-- Menu akses cepat menuju fitur utama admin --}}
            <section class="mb-10">

                <div class="mb-5 flex items-start gap-4">
                    <div class="mt-1 h-9 w-1.5 rounded-full bg-[#D6A56D]"></div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#B77B45]">
                            Shortcuts
                        </p>
                        <h3 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                            Akses Cepat
                        </h3>
                        <p class="mt-1 text-sm text-[#8B8179]">
                            Akses fitur utama untuk mengelola operasional restoran.
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    {{-- Tautan menuju halaman pengelolaan menu --}}
                    <a href="{{ route('admin.menus.index') }}"
                       class="group flex items-center gap-4 rounded-xl border border-[#DCCBB8] bg-white px-5 py-4 transition hover:border-[#C99A68] hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F9E6D0] text-[#A96832]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </div>

                        <div class="h-12 w-px shrink-0 bg-[#D8C6B3]"></div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Kelola Menu
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Tambah, ubah, dan hapus daftar menu restoran.
                            </p>
                        </div>

                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                    {{-- Tautan menuju halaman pengelolaan reservasi --}}
                    <a href="{{ route('admin.reservations.index') }}"
                       class="group flex items-center gap-4 rounded-xl border border-[#DCCBB8] bg-white px-5 py-4 transition hover:border-[#C99A68] hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F9E6D0] text-[#A96832]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div class="h-12 w-px shrink-0 bg-[#D8C6B3]"></div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Kelola Reservasi
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Periksa, kelola, dan konfirmasi reservasi pelanggan.
                            </p>
                        </div>

                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                    {{-- Tautan menuju kalender reservasi --}}
                    <a href="{{ route('admin.calendar') }}"
                       class="group flex items-center gap-4 rounded-xl border border-[#DCCBB8] bg-white px-5 py-4 transition hover:border-[#C99A68] hover:shadow-md">

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F9E6D0] text-[#A96832]">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div class="h-12 w-px shrink-0 bg-[#D8C6B3]"></div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Kalender Reservasi
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Pantau jadwal reservasi berdasarkan tanggal.
                            </p>
                        </div>

                        <span class="text-xl text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                </div>
            </section>

            {{-- Tabel yang menampilkan aktivitas reservasi terbaru --}}
            <section class="overflow-hidden rounded-2xl border-[3px] border-[#D6A56D] bg-white shadow-lg">

                {{-- Judul tabel dan tombol untuk melihat seluruh reservasi --}}
                <div class="flex flex-col gap-4 border-b border-[#B77B45] bg-[#30251F] px-7 py-6 text-white sm:flex-row sm:items-center sm:justify-between">

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#E9BD78]">
                            Latest Activity
                        </p>

                        <h3 class="mt-1 font-serif text-2xl font-semibold text-white sm:text-3xl">
                            Reservasi Terbaru
                        </h3>

                        <p class="mt-1 text-sm text-[#E2D5C9]">
                            Daftar aktivitas reservasi pelanggan ANTEA.
                        </p>
                    </div>

                    <a href="{{ route('admin.reservations.index') }}"
                       class="inline-flex items-center justify-center gap-3 self-start rounded-lg border border-[#F3C46E] bg-[#F3C46E] px-5 py-3 text-xs font-bold text-[#30251F] transition hover:bg-[#D6A56D] sm:self-center">
                        Lihat Semua
                        <span class="text-base">→</span>
                    </a>
                </div>

                {{-- Tabel informasi reservasi --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">

                        {{-- Judul setiap kolom tabel --}}
                        <thead class="bg-[#F3E8D9] text-[10px] uppercase tracking-wider text-[#5B4535]">
                            <tr>
                                <th class="whitespace-nowrap px-6 py-4 font-bold">Pelanggan</th>
                                <th class="whitespace-nowrap px-6 py-4 font-bold">Meja</th>
                                <th class="whitespace-nowrap px-6 py-4 font-bold">Tanggal</th>
                                <th class="whitespace-nowrap px-6 py-4 font-bold">Waktu</th>
                                <th class="whitespace-nowrap px-6 py-4 font-bold">Tamu</th>
                                <th class="whitespace-nowrap px-6 py-4 font-bold">Status</th>
                                <th class="whitespace-nowrap px-6 py-4 font-bold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#E9DED2]">

                            {{-- Mengulang data reservasi terbaru dari controller --}}
                            @forelse ($recentReservations as $reservation)

                                <tr class="transition hover:bg-[#FCF7F0]">

                                    {{-- Nama pelanggan yang melakukan reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4 font-medium text-[#30251F]">
                                        {{ $reservation->user->name }}
                                    </td>

                                    {{-- Nomor meja yang dipesan --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#5F5146]">
                                        {{ $reservation->restaurantTable->table_number }}
                                    </td>

                                    {{-- Mengubah format tanggal reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#5F5146]">
                                        {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}
                                    </td>

                                    {{-- Menampilkan waktu mulai dan selesai reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#5F5146]">
                                        {{ substr($reservation->start_time, 0, 5) }}
                                        - {{ substr($reservation->end_time, 0, 5) }}
                                    </td>

                                    {{-- Jumlah tamu dalam reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#5F5146]">
                                        {{ $reservation->guest_count }} orang
                                    </td>

                                    {{-- Menampilkan label berdasarkan status reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        {{-- Status menunggu konfirmasi --}}
                                        @if ($reservation->status === 'pending')
                                            <span class="inline-flex min-w-[90px] justify-center rounded-full bg-[#FFE5A8] px-3 py-1 text-[11px] font-bold text-[#8A570A]">
                                                Pending
                                            </span>

                                        {{-- Status reservasi dikonfirmasi --}}
                                        @elseif ($reservation->status === 'confirmed')
                                            <span class="inline-flex min-w-[90px] justify-center rounded-full bg-[#BDE8BF] px-3 py-1 text-[11px] font-bold text-[#236638]">
                                                Confirmed
                                            </span>

                                        {{-- Status reservasi selesai --}}
                                        @elseif ($reservation->status === 'completed')
                                            <span class="inline-flex min-w-[90px] justify-center rounded-full bg-[#C9DCF5] px-3 py-1 text-[11px] font-bold text-[#345D91]">
                                                Completed
                                            </span>

                                        {{-- Status reservasi ditolak --}}
                                        @elseif ($reservation->status === 'rejected')
                                            <span class="inline-flex min-w-[90px] justify-center rounded-full bg-[#F5CDCA] px-3 py-1 text-[11px] font-bold text-[#963F36]">
                                                Rejected
                                            </span>

                                        {{-- Status reservasi dibatalkan --}}
                                        @elseif ($reservation->status === 'cancelled')
                                            <span class="inline-flex min-w-[90px] justify-center rounded-full bg-[#DEDEDE] px-3 py-1 text-[11px] font-bold text-[#555555]">
                                                Cancelled
                                            </span>

                                        {{-- Tampilan untuk status selain kondisi di atas --}}
                                        @else
                                            <span class="inline-flex min-w-[90px] justify-center rounded-full bg-[#F0EFED] px-3 py-1 text-[11px] font-bold text-[#77716B]">
                                                {{ ucfirst($reservation->status) }}
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Tautan menuju halaman detail reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <a href="{{ route('admin.reservations.show', $reservation->id) }}"
                                           class="inline-flex items-center gap-2 font-semibold text-[#A96832] transition hover:text-[#30251F]">
                                            Detail <span>→</span>
                                        </a>
                                    </td>

                                </tr>

                            {{-- Tampilan apabila belum ada data reservasi --}}
                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <p class="font-serif text-lg text-[#30251F]">
                                            Belum ada reservasi
                                        </p>
                                        <p class="mt-1 text-sm text-[#A69A8E]">
                                            Aktivitas reservasi pelanggan akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Footer halaman dashboard admin --}}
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
