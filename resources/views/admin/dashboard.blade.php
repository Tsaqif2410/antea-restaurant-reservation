
<x-app-layout>
    {{-- Header halaman dashboard admin --}}
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#A87348]">
                ANTEA / MANAGEMENT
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
                class="relative mb-10 flex min-h-[210px] items-center overflow-hidden rounded-xl bg-[#30251F] px-7 py-10 text-white sm:px-12 sm:py-12"
                style="background-image: linear-gradient(90deg, rgba(48,37,31,0.98) 0%, rgba(48,37,31,0.88) 48%, rgba(48,37,31,0.25) 100%), url('https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1600&q=85'); background-position: center; background-size: cover;"
            >
                <div class="relative z-10 max-w-2xl">
                    <p class="text-[10px] font-bold uppercase tracking-[0.35em] text-[#D6A56D] sm:text-xs">
                        Restaurant Management
                    </p>

                    <h1 class="mt-4 font-serif text-3xl leading-tight sm:text-4xl">
                        Selamat Datang,
                        {{-- Menampilkan nama admin yang sedang login --}}
                        <span class="italic text-[#D6A56D]">{{ Auth::user()->name }}.</span>
                    </h1>

                    <p class="mt-3 max-w-xl text-xs leading-6 text-[#E5DCD4] sm:text-sm sm:leading-7">
                        Pantau aktivitas restoran, kelola reservasi, dan pastikan setiap pengalaman bersantap pelanggan berjalan dengan baik.
                    </p>

                    <div class="mt-6 flex items-center gap-3 text-xs text-[#D6A56D]">
                        <span class="h-px w-10 bg-[#D6A56D]"></span>
                        <span class="italic">Modern Casual Dining</span>
                    </div>
                </div>
            </section>

            {{-- Ringkasan statistik operasional restoran --}}
            <section class="mb-11">

                {{-- Judul bagian statistik --}}
                <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#A87348]">
                            Overview
                        </p>
                        <h3 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                            Ringkasan Operasional
                        </h3>
                    </div>

                    <p class="text-xs text-[#8B8179]">
                        Informasi aktivitas restoran ANTEA
                    </p>
                </div>

                {{-- Daftar statistik utama --}}
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                    {{-- Statistik jumlah seluruh menu --}}
                    <div class="flex items-center gap-5 border border-[#E4D8CA] bg-white p-5 transition hover:border-[#C99A68]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-[#F5E8D9] text-[#A87348]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 14h18M5 14a7 7 0 0114 0M4 14v3h16v-3M8 7h8"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-[#82766C]">Total Menu</p>
                            {{-- Menampilkan data total menu dari controller --}}
                            <h3 class="mt-1 font-serif text-3xl font-semibold text-[#30251F]">
                                {{ $totalMenus }}
                            </h3>
                            <p class="mt-1 text-[11px] text-[#9A8D81]">Menu terdaftar</p>
                        </div>
                    </div>

                    {{-- Statistik jumlah kategori menu --}}
                    <div class="flex items-center gap-5 border border-[#E4D8CA] bg-white p-5 transition hover:border-[#C99A68]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-[#F5E8D9] text-[#A87348]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3L3 8l9 5 9-5-9-5zM3 12l9 5 9-5M3 16l9 5 9-5"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-[#82766C]">Total Kategori</p>
                            {{-- Menampilkan jumlah kategori menu --}}
                            <h3 class="mt-1 font-serif text-3xl font-semibold text-[#30251F]">
                                {{ $totalCategories }}
                            </h3>
                            <p class="mt-1 text-[11px] text-[#9A8D81]">Kategori menu</p>
                        </div>
                    </div>

                    {{-- Statistik jumlah meja restoran --}}
                    <div class="flex items-center gap-5 border border-[#E4D8CA] bg-white p-5 transition hover:border-[#C99A68]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-[#F5E8D9] text-[#A87348]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M5 10V6h14v4M5 10v9m14-9v9M3 19h18M9 10v4m6-4v4"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-[#82766C]">Total Meja</p>
                            {{-- Menampilkan jumlah meja restoran --}}
                            <h3 class="mt-1 font-serif text-3xl font-semibold text-[#30251F]">
                                {{ $totalTables }}
                            </h3>
                            <p class="mt-1 text-[11px] text-[#9A8D81]">Meja restoran</p>
                        </div>
                    </div>

                    {{-- Statistik seluruh reservasi pelanggan --}}
                    <div class="flex items-center gap-5 border border-[#E4D8CA] bg-white p-5 transition hover:border-[#C99A68]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-[#F5E8D9] text-[#A87348]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 3v4m8-4v4M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-[#82766C]">Total Reservasi</p>
                            {{-- Menampilkan jumlah seluruh reservasi --}}
                            <h3 class="mt-1 font-serif text-3xl font-semibold text-[#30251F]">
                                {{ $totalReservations }}
                            </h3>
                            <p class="mt-1 text-[11px] text-[#9A8D81]">Seluruh reservasi</p>
                        </div>
                    </div>

                    {{-- Statistik reservasi yang masih menunggu konfirmasi --}}
                    <div class="flex items-center gap-5 border border-[#DF1317] bg-[#FF7F7F] p-5 transition hover:border-[#DF1317]">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center bg-[#DF1317] text-[#FFFFFF]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs font-medium text-[#FFFFFF]">Menunggu Konfirmasi</p>
                            {{-- Menampilkan jumlah reservasi dengan status pending --}}
                            <h3 class="mt-1 font-serif text-3xl font-semibold text-[#FFFFFF]">
                                {{ $pendingReservations }}
                            </h3>
                            <p class="mt-1 text-[11px] text-[#FFFFFF]">Reservasi pending</p>
                        </div>
                    </div>

                </div>
            </section>

            {{-- Akses cepat menuju fitur utama admin --}}
            <section class="mb-11">

                {{-- Judul bagian akses cepat --}}
                <div class="mb-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#A87348]">
                        Shortcuts
                    </p>
                    <h3 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                        Akses Cepat
                    </h3>
                    <p class="mt-1 text-sm text-[#8B8179]">
                        Akses fitur utama untuk mengelola operasional restoran.
                    </p>
                </div>

                {{-- Tiga tautan menuju fitur pengelolaan --}}
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    {{-- Tautan menuju halaman pengelolaan menu --}}
                    <a href="{{ route('admin.menus.index') }}"
                       class="group flex items-center gap-4 border border-[#E4D8CA] bg-white px-5 py-5 transition hover:border-[#B77B45] hover:bg-[#FFFCF8]">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center bg-[#F5E8D9] text-[#A87348]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Kelola Menu
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Tambah, ubah, dan hapus daftar menu restoran.
                            </p>
                        </div>

                        <span class="text-lg text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                    {{-- Tautan menuju halaman pengelolaan reservasi --}}
                    <a href="{{ route('admin.reservations.index') }}"
                       class="group flex items-center gap-4 border border-[#E4D8CA] bg-white px-5 py-5 transition hover:border-[#B77B45] hover:bg-[#FFFCF8]">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center bg-[#F5E8D9] text-[#A87348]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Kelola Reservasi
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Periksa, kelola, dan konfirmasi reservasi pelanggan.
                            </p>
                        </div>

                        <span class="text-lg text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                    {{-- Tautan menuju kalender reservasi --}}
                    <a href="{{ route('admin.calendar') }}"
                       class="group flex items-center gap-4 border border-[#E4D8CA] bg-white px-5 py-5 transition hover:border-[#B77B45] hover:bg-[#FFFCF8]">

                        <div class="flex h-11 w-11 shrink-0 items-center justify-center bg-[#F5E8D9] text-[#A87348]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Kalender Reservasi
                            </h4>
                            <p class="mt-1 text-xs leading-5 text-[#8B8179]">
                                Pantau jadwal reservasi berdasarkan tanggal.
                            </p>
                        </div>

                        <span class="text-lg text-[#B77B45] transition group-hover:translate-x-1">→</span>
                    </a>

                </div>
            </section>

            {{-- Tabel aktivitas reservasi terbaru --}}
            <section class="overflow-hidden border border-[#E4D8CA] bg-white">

                {{-- Judul tabel dan tombol menuju seluruh data reservasi --}}
                <div class="flex flex-col gap-4 border-b border-[#E4D8CA] px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-7">

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#A87348]">
                            Latest Activity
                        </p>

                        <h3 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                            Reservasi Terbaru
                        </h3>

                        <p class="mt-1 text-sm text-[#8B8179]">
                            Daftar aktivitas reservasi pelanggan ANTEA.
                        </p>
                    </div>

                    <a href="{{ route('admin.reservations.index') }}"
                       class="inline-flex items-center justify-center gap-3 self-start border border-[#B77B45] px-5 py-3 text-xs font-bold text-[#A87348] transition hover:bg-[#30251F] hover:text-white sm:self-center">
                        Lihat Semua
                        <span class="text-base">→</span>
                    </a>
                </div>

                {{-- Tabel informasi reservasi --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">

                        {{-- Judul setiap kolom tabel --}}
                        <thead class="bg-[#F8F3EC] text-[10px] uppercase tracking-wider text-[#76685D]">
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

                        <tbody class="divide-y divide-[#EEE7DE]">

                            {{-- Mengulang data reservasi terbaru dari controller --}}
                            @forelse ($recentReservations as $reservation)

                                <tr class="transition hover:bg-[#FCF9F5]">

                                    {{-- Nama pelanggan yang melakukan reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4 font-semibold text-[#30251F]">
                                        {{ $reservation->user->name }}
                                    </td>

                                    {{-- Nomor meja yang dipesan --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#6F6258]">
                                        {{ $reservation->restaurantTable->table_number }}
                                    </td>

                                    {{-- Mengubah format tanggal reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#6F6258]">
                                        {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}
                                    </td>

                                    {{-- Menampilkan waktu mulai dan selesai reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#6F6258]">
                                        {{ substr($reservation->start_time, 0, 5) }}
                                        - {{ substr($reservation->end_time, 0, 5) }}
                                    </td>

                                    {{-- Jumlah tamu dalam reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4 text-[#6F6258]">
                                        {{ $reservation->guest_count }} orang
                                    </td>

                                    {{-- Menampilkan label berdasarkan status reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4">

                                        {{-- Status menunggu konfirmasi --}}
                                        @if ($reservation->status === 'pending')
                                            <span class="inline-flex min-w-[90px] justify-center bg-[#FFF0D4] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-[#94601C]">
                                                Pending
                                            </span>

                                        {{-- Status reservasi dikonfirmasi --}}
                                        @elseif ($reservation->status === 'confirmed')
                                            <span class="inline-flex min-w-[90px] justify-center bg-[#E3F0E3] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-[#426D45]">
                                                Confirmed
                                            </span>

                                        {{-- Status reservasi selesai --}}
                                        @elseif ($reservation->status === 'completed')
                                            <span class="inline-flex min-w-[90px] justify-center bg-[#E6EDF5] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-[#456584]">
                                                Completed
                                            </span>

                                        {{-- Status reservasi ditolak --}}
                                        @elseif ($reservation->status === 'rejected')
                                            <span class="inline-flex min-w-[90px] justify-center bg-[#F7E5E2] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-[#9A5047]">
                                                Rejected
                                            </span>

                                        {{-- Status reservasi dibatalkan --}}
                                        @elseif ($reservation->status === 'cancelled')
                                            <span class="inline-flex min-w-[90px] justify-center bg-[#ECEAE7] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-[#716B65]">
                                                Cancelled
                                            </span>

                                        {{-- Tampilan untuk status selain kondisi di atas --}}
                                        @else
                                            <span class="inline-flex min-w-[90px] justify-center bg-[#F0EFED] px-3 py-1.5 text-[10px] font-bold uppercase tracking-wide text-[#77716B]">
                                                {{ ucfirst($reservation->status) }}
                                            </span>
                                        @endif

                                    </td>

                                    {{-- Tautan menuju halaman detail reservasi --}}
                                    <td class="whitespace-nowrap px-6 py-4">
                                        <a href="{{ route('admin.reservations.show', $reservation->id) }}"
                                           class="font-semibold text-[#A87348] transition hover:text-[#30251F]">
                                            Detail →
                                        </a>
                                    </td>

                                </tr>

                            {{-- Tampilan apabila belum ada data reservasi --}}
                            @empty

                                <tr>
                                    <td colspan="7" class="px-6 py-14 text-center">
                                        <p class="font-serif text-xl text-[#30251F]">
                                            Belum ada reservasi
                                        </p>
                                        <p class="mt-2 text-sm text-[#A69A8E]">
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
