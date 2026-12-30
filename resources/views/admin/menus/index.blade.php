{{-- Menggunakan layout utama aplikasi ANTEA. --}}
<x-app-layout>

    {{-- Header halaman pengelolaan menu. --}}
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                ANTEA Management
            </p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                Kelola Menu
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#FAF7F2] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- ====================================== --}}
            {{-- PAGE HEADING                           --}}
            {{-- ====================================== --}}

            {{-- Menampilkan judul dan deskripsi halaman. --}}
            <div class="mb-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#B77B45]">
                    Menu Management
                </p>

                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#30251F]">
                    Daftar Menu ANTEA
                </h1>

                <p class="mt-2 text-sm text-[#8B8179]">
                    Kelola seluruh menu makanan dan minuman restoran ANTEA.
                </p>
            </div>

            {{-- ====================================== --}}
            {{-- MAIN CONTENT                           --}}
            {{-- ====================================== --}}

            <div class="overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                {{-- Header card dan tombol tambah menu. --}}
                <div class="flex flex-col gap-5 border-b border-[#E8DCCF] bg-[#FFFDF9] px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                    <div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F9E6D0] text-[#A96832]">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="font-serif text-xl font-semibold text-[#30251F]">
                                    Daftar Menu
                                </h3>
                                <p class="mt-1 text-xs text-[#8B8179]">
                                    Informasi menu makanan dan minuman ANTEA.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Mengarahkan admin ke halaman tambah menu. --}}
                    <a href="{{ route('admin.menus.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#D6A56D] bg-[#D6A56D] px-5 py-3 text-sm font-bold text-[#30251F] shadow-sm transition hover:bg-[#C28E53] hover:shadow-md">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                        </svg>
                        Tambah Menu
                    </a>
                </div>

                {{-- ====================================== --}}
                {{-- NOTIFICATIONS                         --}}
                {{-- ====================================== --}}

                {{-- Menampilkan pesan keberhasilan atau kesalahan dari session. --}}
                <div class="px-6 pt-6 sm:px-8">

                    {{-- Notifikasi ketika proses berhasil. --}}
                    @if (session('success'))
                        <div class="mb-5 flex items-center gap-3 rounded-xl border border-[#A9D1AE] bg-[#F0F8F0] p-4 text-sm text-[#236638]">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Notifikasi ketika terjadi kesalahan. --}}
                    @if (session('error'))
                        <div class="mb-5 flex items-center gap-3 rounded-xl border border-[#F0C5C0] bg-[#FFF1EF] p-4 text-sm text-[#963F36]">
                            <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                            </svg>
                            {{ session('error') }}
                        </div>
                    @endif

                </div>

                {{-- ====================================== --}}
                {{-- MENU TABLE                            --}}
                {{-- ====================================== --}}

                <div class="px-4 pb-6 sm:px-8">

                    <div class="overflow-hidden rounded-xl border border-[#E7D8C8]">
                        <div class="overflow-x-auto">

                            {{-- ID menu-table digunakan untuk inisialisasi DataTables. --}}
                            <table id="menu-table" class="w-full text-left text-sm">

                                {{-- Judul setiap kolom tabel. --}}
                                <thead class="bg-[#30251F] text-[10px] uppercase tracking-wider text-[#F5E6D5]">
                                    <tr>
                                        <th class="whitespace-nowrap px-5 py-5 font-bold">No.</th>
                                        <th class="whitespace-nowrap px-5 py-5 font-bold">Gambar</th>
                                        <th class="whitespace-nowrap px-5 py-5 font-bold">Nama Menu</th>
                                        <th class="whitespace-nowrap px-5 py-5 font-bold">Kategori</th>
                                        <th class="whitespace-nowrap px-5 py-5 font-bold">Harga</th>
                                        <th class="whitespace-nowrap px-5 py-5 font-bold">Status</th>
                                        <th class="whitespace-nowrap px-5 py-5 text-center font-bold">Aksi</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#E9DED2] bg-white">

                                    {{-- Melakukan perulangan terhadap seluruh data menu. --}}
                                    @forelse ($menus as $menu)

                                        <tr class="transition hover:bg-[#FCF7F0]">

                                            {{-- Menampilkan nomor urut data. --}}
                                            <td class="whitespace-nowrap px-5 py-4 text-[#8B8179]">
                                                {{ $loop->iteration }}
                                            </td>

                                            {{-- Menampilkan gambar menu atau gambar pengganti. --}}
                                            <td class="px-5 py-4">
                                                @if ($menu->image)
                                                    <img
                                                        src="{{ asset('storage/' . $menu->image) }}"
                                                        alt="{{ $menu->name }}"
                                                        class="h-16 w-16 rounded-xl border border-[#E7D8C8] object-cover shadow-sm"
                                                    >
                                                @else
                                                    <div class="flex h-16 w-16 items-center justify-center rounded-xl border border-[#E7D8C8] bg-[#F5EEE5] text-center text-[10px] text-[#9A8978]">
                                                        No Image
                                                    </div>
                                                @endif
                                            </td>

                                            {{-- Menampilkan nama menu. --}}
                                            <td class="whitespace-nowrap px-5 py-4">
                                                <p class="font-semibold text-[#30251F]">
                                                    {{ $menu->name }}
                                                </p>
                                            </td>

                                            {{-- Mengambil nama kategori melalui relasi model Menu. --}}
                                            <td class="whitespace-nowrap px-5 py-4">
                                                <span class="inline-flex rounded-full border border-[#E8D4BD] bg-[#FBF1E5] px-3 py-1 text-xs font-medium text-[#8D603A]">
                                                    {{ $menu->category->name }}
                                                </span>
                                            </td>

                                            {{-- Menampilkan harga dalam format Rupiah. --}}
                                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-[#30251F]">
                                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                                            </td>

                                            {{-- Menentukan label berdasarkan ketersediaan menu. --}}
                                            <td class="whitespace-nowrap px-5 py-4">
                                                @if ($menu->is_available)
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#DDF2DF] px-3 py-1.5 text-[11px] font-bold text-[#236638]">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-[#399451]"></span>
                                                        Tersedia
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F8DEDB] px-3 py-1.5 text-[11px] font-bold text-[#963F36]">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-[#C45A50]"></span>
                                                        Tidak Tersedia
                                                    </span>
                                                @endif
                                            </td>

                                            {{-- ====================================== --}}
                                            {{-- ACTIONS                                --}}
                                            {{-- ====================================== --}}

                                            <td class="whitespace-nowrap px-5 py-4">
                                                <div class="flex items-center justify-center gap-2">

                                                    {{-- Tombol menuju halaman edit menu. --}}
                                                    <a href="{{ route('admin.menus.edit', $menu->id) }}"
                                                       class="inline-flex items-center gap-1.5 rounded-lg border border-[#C9DDF3] bg-[#EFF6FD] px-3 py-2 text-xs font-bold text-[#345D91] transition hover:bg-[#DCEBFA]">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16.862 4.487l2.651 2.651M5 19l4.5-.9L19.5 8.1a2 2 0 00-2.8-2.8L6.7 15.3 5 19z"/>
                                                        </svg>
                                                        Edit
                                                    </a>

                                                    {{-- Form untuk menghapus menu berdasarkan ID. --}}
                                                    <form
                                                        action="{{ route('admin.menus.destroy', $menu->id) }}"
                                                        method="POST"
                                                        class="delete-menu-form"
                                                        data-menu-name="{{ $menu->name }}"
                                                    >
                                                        {{-- Token keamanan dan metode DELETE. --}}
                                                        @csrf
                                                        @method('DELETE')

                                                        {{-- Tombol pengajuan penghapusan menu. --}}
                                                        <button
                                                            type="submit"
                                                            class="inline-flex items-center gap-1.5 rounded-lg border border-[#F0C5C0] bg-[#FFF1EF] px-3 py-2 text-xs font-bold text-[#963F36] transition hover:bg-[#F9DEDA]"
                                                        >
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                                            </svg>
                                                            Hapus
                                                        </button>
                                                    </form>

                                                </div>
                                            </td>

                                        </tr>

                                    {{-- Menampilkan pesan jika belum ada menu dalam database. --}}
                                    @empty

                                        <tr>
                                            <td colspan="7" class="px-5 py-14 text-center">
                                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#F5EEE5] text-[#A96832]">
                                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/>
                                                    </svg>
                                                </div>

                                                <p class="mt-4 font-serif text-lg font-semibold text-[#30251F]">
                                                    Belum Ada Menu
                                                </p>

                                                <p class="mt-1 text-sm text-[#9A8978]">
                                                    Silakan tambahkan menu pertama restoran ANTEA.
                                                </p>
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>
                            </table>

                        </div>
                    </div>

                    {{-- Tombol kembali ke dashboard administrator. --}}
                    <div class="mt-7">
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-[#9A704C] transition hover:text-[#30251F]">
                            <span>←</span>
                            Kembali ke Dashboard
                        </a>
                    </div>

                </div>
            </div>

            {{-- Footer halaman pengelolaan menu. --}}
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

{{-- ========================================== --}}
{{-- SWEETALERT2 KONFIRMASI HAPUS              --}}
{{-- ========================================== --}}

{{-- Mengatur konfirmasi sebelum form penghapusan dikirim. --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Mengambil seluruh form yang memiliki class delete-menu-form.
        document.querySelectorAll('.delete-menu-form').forEach(function (form) {

            // Menangani proses submit form penghapusan.
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                // Mengambil nama menu dari atribut data-menu-name.
                const menuName = this.dataset.menuName;

                // Menampilkan dialog konfirmasi menggunakan SweetAlert2.
                Swal.fire({
                    title: 'Hapus Menu?',
                    text: `Apakah kamu yakin ingin menghapus ${menuName}?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#963F36',
                    cancelButtonColor: '#8B8179',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {

                    // Mengirim form jika administrator menyetujui penghapusan.
                    if (result.isConfirmed) {
                        this.submit();
                    }
                });
            });
        });
    });
</script>
