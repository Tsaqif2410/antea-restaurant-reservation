<x-app-layout>
    {{-- Header halaman pada layout utama ANTEA --}}
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                ANTEA Management
            </p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                Detail Reservasi
            </h2>
        </div>
    </x-slot>

    {{-- Kontainer utama halaman detail reservasi --}}
    <div class="min-h-screen bg-[#FAF7F2] py-8">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            <!-- Page Heading: Judul dan deskripsi halaman -->
            <div class="mb-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#B77B45]">
                    Reservation Details
                </p>

                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#30251F]">
                    Informasi Reservasi
                </h1>

                <p class="mt-2 text-sm text-[#8B8179]">
                    Informasi lengkap dan pengelolaan status reservasi pelanggan ANTEA.
                </p>
            </div>

            <!-- Reservation Information Card: Wadah informasi utama reservasi -->
            <div class="mb-7 overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                {{-- Header kartu menampilkan identitas reservasi dan status saat ini --}}
                <div class="flex flex-col gap-4 border-b border-[#E8DCCF] bg-[#30251F] px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6A56D] text-[#30251F]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#E9BD78]">
                                Reservation Information
                            </p>
                            <h3 class="mt-1 font-serif text-xl font-semibold text-white">
                                Data Reservasi
                            </h3>
                            <p class="mt-1 text-xs text-[#E2D5C9]">
                                Informasi pelanggan dan jadwal reservasi.
                            </p>
                        </div>
                    </div>

                    {{-- Menampilkan label status reservasi berdasarkan kondisi saat ini --}}
                    <div>
                        @if ($reservation->status === 'pending')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#FFF3D9] px-4 py-2 text-xs font-bold text-[#A36B16]">
                                <span class="h-2 w-2 rounded-full bg-[#D99A2B]"></span>
                                Pending
                            </span>
                        @elseif ($reservation->status === 'confirmed')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#E8F5E9] px-4 py-2 text-xs font-bold text-[#397A47]">
                                <span class="h-2 w-2 rounded-full bg-[#4D9B5D]"></span>
                                Confirmed
                            </span>
                        @elseif ($reservation->status === 'rejected')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#FCE8E6] px-4 py-2 text-xs font-bold text-[#B5473F]">
                                <span class="h-2 w-2 rounded-full bg-[#D45A50]"></span>
                                Rejected
                            </span>
                        @elseif ($reservation->status === 'cancelled')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#F0EFED] px-4 py-2 text-xs font-bold text-[#746F69]">
                                <span class="h-2 w-2 rounded-full bg-[#99918A]"></span>
                                Cancelled
                            </span>
                        @elseif ($reservation->status === 'completed')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#E8F0FA] px-4 py-2 text-xs font-bold text-[#356A9C]">
                                <span class="h-2 w-2 rounded-full bg-[#4B83B8]"></span>
                                Completed
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    <!-- Customer Information: Menampilkan identitas pelanggan -->
                    <div class="mb-8">
                        <div class="mb-5 flex items-center gap-3 border-b border-[#E9DED2] pb-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F1E5D6] text-[#A96832]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm10 10v-2a4 4 0 00-3-3.87m-1-12.13a4 4 0 010 7.75"/>
                                </svg>
                            </div>

                            <div>
                                <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                    Informasi Pelanggan
                                </h4>
                                <p class="text-xs text-[#9A8978]">
                                    Identitas pelanggan yang melakukan reservasi.
                                </p>
                            </div>
                        </div>

                        {{-- Menampilkan nama dan email pelanggan melalui relasi User --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">
                                <p class="text-xs font-medium text-[#9A8978]">
                                    Nama Pelanggan
                                </p>
                                <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->user->name }}
                                </p>
                            </div>

                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">
                                <p class="text-xs font-medium text-[#9A8978]">
                                    Email
                                </p>
                                <p class="mt-2 break-all text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->user->email }}
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Reservation Details: Menampilkan informasi jadwal dan meja -->
                    <div class="mb-8">
                        <div class="mb-5 flex items-center gap-3 border-b border-[#E9DED2] pb-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#F1E5D6] text-[#A96832]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <div>
                                <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                    Detail Reservasi
                                </h4>
                                <p class="text-xs text-[#9A8978]">
                                    Jadwal, meja, dan jumlah tamu.
                                </p>
                            </div>
                        </div>

                        {{-- Menampilkan detail reservasi dalam beberapa kartu informasi --}}
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                            {{-- Mengubah format tanggal reservasi --}}
                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">
                                <p class="text-xs font-medium text-[#9A8978]">
                                    Tanggal Reservasi
                                </p>
                                <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                    {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}
                                </p>
                            </div>

                            {{-- Menampilkan waktu mulai dan selesai reservasi --}}
                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">
                                <p class="text-xs font-medium text-[#9A8978]">
                                    Waktu Reservasi
                                </p>
                                <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                    {{ substr($reservation->start_time, 0, 5) }}
                                    - {{ substr($reservation->end_time, 0, 5) }}
                                </p>
                            </div>

                            {{-- Menampilkan nomor meja yang dipilih pelanggan --}}
                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">
                                <p class="text-xs font-medium text-[#9A8978]">
                                    Nomor Meja
                                </p>
                                <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->restaurantTable->table_number }}
                                </p>
                            </div>

                            {{-- Menampilkan jumlah tamu --}}
                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">
                                <p class="text-xs font-medium text-[#9A8978]">
                                    Jumlah Tamu
                                </p>
                                <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->guest_count }} orang
                                </p>
                            </div>

                            {{-- Menampilkan durasi reservasi dalam satuan menit --}}
                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">
                                <p class="text-xs font-medium text-[#9A8978]">
                                    Durasi Reservasi
                                </p>
                                <p class="mt-2 text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->duration_minutes }} menit
                                </p>
                            </div>

                            {{-- Menampilkan status reservasi saat ini --}}
                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">
                                <p class="text-xs font-medium text-[#9A8978]">
                                    Status Saat Ini
                                </p>
                                <p class="mt-2 text-sm font-semibold capitalize text-[#30251F]">
                                    {{ $reservation->status }}
                                </p>
                            </div>

                        </div>

                        <!-- Customer Notes: Menampilkan catatan tambahan dari pelanggan -->
                        <div class="mt-4 rounded-xl border border-[#E7D8C8] bg-[#F8F0E6] p-5">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#8D603A]">
                                Catatan Pelanggan
                            </p>

                            {{-- Jika catatan kosong, tampilkan teks default --}}
                            <p class="mt-2 text-sm leading-relaxed text-[#514236]">
                                {{ $reservation->notes ?: 'Tidak ada catatan.' }}
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Update Status Card: Form untuk mengubah status reservasi -->
            <div class="mb-7 overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                <div class="border-b border-[#E8DCCF] px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F1E5D6] text-[#A96832]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-serif text-lg font-semibold text-[#30251F]">
                                Kelola Status Reservasi
                            </h3>
                            <p class="mt-1 text-xs text-[#9A8978]">
                                Perbarui status dan tambahkan catatan admin.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    {{-- Form mengirim perubahan status ke controller admin --}}
                    <form action="{{ route('admin.reservations.updateStatus', $reservation->id) }}"
                          method="POST"
                          id="update-reservation-status-form">

                        {{-- Token keamanan CSRF --}}
                        @csrf

                        {{-- Menggunakan method PATCH untuk memperbarui status reservasi --}}
                        @method('PATCH')

                        <div class="mb-5">
                            <label for="status" class="mb-2 block text-sm font-semibold text-[#514236]">
                                Pilih Status Baru
                            </label>

                            {{-- Dropdown pilihan status reservasi --}}
                            <select name="status"
                                    id="status"
                                    required
                                    class="w-full rounded-lg border border-[#DCCBB8] bg-[#FFFDFA] px-4 py-3 text-sm text-[#30251F] focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20">

                                {{-- Memilih pending jika status saat ini pending --}}
                                <option value="pending"
                                    {{ $reservation->status === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                {{-- Memilih confirmed jika status saat ini confirmed --}}
                                <option value="confirmed"
                                    {{ $reservation->status === 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>

                                {{-- Memilih cancelled jika status saat ini cancelled --}}
                                <option value="cancelled"
                                    {{ $reservation->status === 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                            </select>
                        </div>

                        {{-- Input catatan tambahan dari admin, bersifat opsional --}}
                        <div class="mb-6">
                            <label for="notes" class="mb-2 block text-sm font-semibold text-[#514236]">
                                Catatan Admin
                                <span class="font-normal text-[#A69A8E]">(Opsional)</span>
                            </label>

                            <textarea name="notes"
                                      id="notes"
                                      rows="4"
                                      placeholder="Tambahkan catatan perubahan status..."
                                      class="w-full rounded-lg border border-[#DCCBB8] bg-[#FFFDFA] px-4 py-3 text-sm text-[#30251F] placeholder:text-[#B6A99B] focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"></textarea>
                        </div>

                        {{-- Tombol mengirim perubahan status ke server --}}
                        <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#D6A56D] bg-[#D6A56D] px-6 py-3 text-sm font-bold text-[#30251F] shadow-sm transition hover:bg-[#C28E53] hover:shadow-md">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <!-- Status History Card: Menampilkan riwayat perubahan status -->
            <div class="mb-7 overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                <div class="border-b border-[#E8DCCF] px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F1E5D6] text-[#A96832]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-serif text-lg font-semibold text-[#30251F]">
                                Riwayat Status Reservasi
                            </h3>
                            <p class="mt-1 text-xs text-[#9A8978]">
                                Catatan setiap perubahan status reservasi.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    {{-- Mengambil riwayat status dan mengurutkannya dari yang terbaru --}}
                    @forelse ($reservation->statusLogs->sortByDesc('created_at') as $log)

                        {{-- Setiap riwayat ditampilkan dalam bentuk timeline --}}
                        <div class="relative border-l-2 border-[#E7D8C8] pb-6 pl-6 last:border-transparent last:pb-0">

                            <div class="absolute -left-[7px] top-1 h-3 w-3 rounded-full border-2 border-white bg-[#D6A56D] ring-2 ring-[#F1E5D6]"></div>

                            <div class="rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-4">

                                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">

                                    <div>
                                        {{-- Menampilkan status pada riwayat perubahan --}}
                                        <p class="text-sm font-bold capitalize text-[#30251F]">
                                            {{ $log->status }}
                                        </p>

                                        {{-- Menampilkan nama admin atau Sistem jika tidak ada pengguna terkait --}}
                                        <p class="mt-1 text-xs text-[#9A8978]">
                                            Oleh {{ $log->changedBy->name ?? 'Sistem' }}
                                        </p>
                                    </div>

                                    {{-- Menampilkan tanggal dan waktu perubahan status --}}
                                    <span class="text-xs font-medium text-[#A96832]">
                                        {{ $log->created_at->format('d M Y, H:i') }}
                                    </span>

                                </div>

                                {{-- Menampilkan catatan jika riwayat memiliki catatan --}}
                                @if ($log->notes)
                                    <div class="mt-3 border-t border-[#E9DED2] pt-3">
                                        <p class="text-xs font-semibold text-[#80614A]">
                                            Catatan
                                        </p>

                                        <p class="mt-1 text-sm leading-relaxed text-[#66584D]">
                                            {{ $log->notes }}
                                        </p>
                                    </div>
                                @endif

                            </div>
                        </div>

                    {{-- Jika belum ada riwayat, tampilkan informasi kosong --}}
                    @empty

                        <div class="flex flex-col items-center py-8 text-center">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#F8F0E6] text-[#A96832]">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>

                            <p class="mt-4 font-serif text-lg font-semibold text-[#30251F]">
                                Belum Ada Riwayat
                            </p>

                            <p class="mt-1 text-sm text-[#9A8978]">
                                Riwayat perubahan status akan muncul di sini.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>

            <!-- Back Button: Kembali ke daftar seluruh reservasi -->
            <div class="pb-4">
                <a href="{{ route('admin.reservations.index') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-[#DCCBB8] bg-white px-5 py-3 text-sm font-semibold text-[#80614A] transition hover:bg-[#F8F0E6]">
                    <span>←</span>
                    Kembali ke Daftar Reservasi
                </a>
            </div>

            <!-- Footer: Identitas restoran ANTEA -->
            <footer class="mt-6 pb-4">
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

    <!-- SweetAlert Confirmation: Konfirmasi sebelum menyimpan perubahan status -->
    <script>
        // Menjalankan script setelah seluruh elemen HTML selesai dimuat
        document.addEventListener('DOMContentLoaded', function () {

            // Mengambil form pembaruan status berdasarkan ID
            const form = document.getElementById('update-reservation-status-form');

            // Memastikan form ditemukan sebelum memasang event listener
            if (form) {
                // Menangani proses pengiriman form
                form.addEventListener('submit', function (event) {
                    // Mencegah form langsung dikirim sebelum ada konfirmasi
                    event.preventDefault();

                    // Mengambil pilihan status yang dipilih admin
                    const selectedStatus = document.getElementById('status');

                    // Mengambil teks status yang akan ditampilkan pada dialog
                    const statusText = selectedStatus.options[selectedStatus.selectedIndex].text;

                    // Menampilkan dialog konfirmasi menggunakan SweetAlert2
                    Swal.fire({
                        title: 'Ubah Status Reservasi?',
                        text: 'Apakah Anda yakin ingin mengubah status menjadi ' + statusText + '?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#B77B45',
                        cancelButtonColor: '#80614A',
                        confirmButtonText: 'Ya, Simpan',
                        cancelButtonText: 'Kembali',
                        reverseButtons: true
                    }).then((result) => {
                        // Mengirim form apabila admin menyetujui perubahan
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            }

        });
    </script>
</x-app-layout>
