<x-app-layout>
    {{-- Header halaman pada layout utama ANTEA --}}
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                ANTEA Management
            </p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                Kelola Reservasi
            </h2>
        </div>
    </x-slot>

    {{-- Kontainer utama halaman pengelolaan reservasi --}}
    <div class="min-h-screen bg-[#FAF7F2] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Page Heading: Judul dan deskripsi halaman -->
            <div class="mb-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#B77B45]">
                    Reservation Management
                </p>

                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#30251F]">
                    Reservasi Pelanggan
                </h1>

                <p class="mt-2 text-sm text-[#8B8179]">
                    Kelola, tinjau, dan tentukan status reservasi pelanggan ANTEA.
                </p>
            </div>

            <!-- Reservation Table Card: Wadah tabel data reservasi -->
            <div class="overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                <!-- Card Header: Identitas dan judul daftar reservasi -->
                <div class="flex flex-col gap-3 border-b border-[#E8DCCF] bg-[#30251F] px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6A56D] text-[#30251F]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#E9BD78]">
                                Reservation List
                            </p>
                            <h3 class="mt-1 font-serif text-xl font-semibold text-white">
                                Daftar Reservasi
                            </h3>
                            <p class="mt-1 text-xs text-[#E2D5C9]">
                                Informasi dan status reservasi pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-start rounded-full border border-[#80664E] bg-[#49382D] px-4 py-2 sm:self-center">
                        <span class="h-2 w-2 rounded-full bg-[#D6A56D]"></span>
                        <span class="text-xs font-medium text-[#F1E4D5]">
                            Data Reservasi
                        </span>
                    </div>
                </div>

                <!-- Table Content: Bagian yang menampilkan data reservasi -->
                <div class="p-4 sm:p-6">

                    <div class="mb-5 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Seluruh Reservasi
                            </h4>
                            <p class="mt-1 text-xs text-[#9A8978]">
                                Gunakan pencarian untuk menemukan reservasi pelanggan.
                            </p>
                        </div>
                    </div>

                    {{-- ID reservation-table digunakan JavaScript untuk mengaktifkan DataTables --}}
                    <div class="overflow-x-auto rounded-xl border border-[#E9DED2]">
                        <table id="reservation-table" class="min-w-full divide-y divide-[#E9DED2]">

                            {{-- Kepala tabel berisi nama setiap kolom informasi reservasi --}}
                            <thead class="bg-[#30251F]">
                                <tr>
                                    <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                        No.
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                        Pelanggan
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                        Tanggal
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                        Waktu
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                        Meja
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                        Tamu
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                        Status
                                    </th>
                                    <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            {{-- Isi tabel menampilkan seluruh data reservasi dari controller --}}
                            <tbody class="divide-y divide-[#F0E8DF] bg-white">

                                {{-- Memeriksa apakah data reservasi tersedia --}}
                                @forelse ($reservations as $reservation)
                                    <tr class="transition hover:bg-[#FFFBF5]">

                                        {{-- Nomor urut data reservasi --}}
                                        <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-[#80614A]">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- Menampilkan identitas pelanggan yang melakukan reservasi --}}
                                        <td class="px-4 py-4">
                                            <div class="flex items-center gap-3">
                                                {{-- Menampilkan huruf pertama nama pelanggan sebagai avatar --}}
                                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#F1E5D6] text-sm font-bold text-[#95643B]">
                                                    {{ strtoupper(substr($reservation->user->name, 0, 1)) }}
                                                </div>

                                                <div>
                                                    <p class="whitespace-nowrap text-sm font-semibold text-[#30251F]">
                                                        {{ $reservation->user->name }}
                                                    </p>
                                                    <p class="text-[10px] text-[#A69A8E]">
                                                        Customer
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Mengubah format tanggal reservasi agar mudah dibaca --}}
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-[#66584D]">
                                            {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}
                                        </td>

                                        {{-- Menampilkan waktu mulai dan selesai reservasi --}}
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-[#66584D]">
                                            <span class="rounded-md bg-[#F8F0E6] px-2 py-1 text-xs font-semibold text-[#80614A]">
                                                {{ substr($reservation->start_time, 0, 5) }}
                                                - {{ substr($reservation->end_time, 0, 5) }}
                                            </span>
                                        </td>

                                        {{-- Menampilkan nomor meja yang digunakan pelanggan --}}
                                        <td class="whitespace-nowrap px-4 py-4 text-sm font-semibold text-[#514236]">
                                            {{ $reservation->restaurantTable->table_number }}
                                        </td>

                                        {{-- Menampilkan jumlah tamu dalam reservasi --}}
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-[#66584D]">
                                            <span class="font-semibold">
                                                {{ $reservation->guest_count }}
                                            </span>
                                            <span class="text-xs text-[#9A8978]">
                                                orang
                                            </span>
                                        </td>

                                        {{-- Menampilkan label status berdasarkan kondisi reservasi --}}
                                        <td class="whitespace-nowrap px-4 py-4 text-sm">
                                            @if ($reservation->status === 'pending')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FFF3D9] px-3 py-1.5 text-[11px] font-bold text-[#A36B16]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#D99A2B]"></span>
                                                    Pending
                                                </span>
                                            @elseif ($reservation->status === 'confirmed')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F5E9] px-3 py-1.5 text-[11px] font-bold text-[#397A47]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#4D9B5D]"></span>
                                                    Confirmed
                                                </span>
                                            @elseif ($reservation->status === 'rejected')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FCE8E6] px-3 py-1.5 text-[11px] font-bold text-[#B5473F]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#D45A50]"></span>
                                                    Rejected
                                                </span>
                                            @elseif ($reservation->status === 'cancelled')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F0EFED] px-3 py-1.5 text-[11px] font-bold text-[#746F69]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#99918A]"></span>
                                                    Cancelled
                                                </span>
                                            @elseif ($reservation->status === 'completed')
                                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F0FA] px-3 py-1.5 text-[11px] font-bold text-[#356A9C]">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-[#4B83B8]"></span>
                                                    Completed
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Kolom aksi untuk melihat detail dan mengubah status reservasi --}}
                                        <td class="px-4 py-4 text-sm">
                                            <div class="flex min-w-[110px] flex-col items-start gap-2">

                                                {{-- Link menuju halaman detail reservasi --}}
                                                <a href="{{ route('admin.reservations.show', $reservation->id) }}"
                                                   class="inline-flex items-center gap-1.5 font-semibold text-[#A96832] transition hover:text-[#75451F]">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z"/>
                                                    </svg>
                                                    Detail
                                                </a>

                                                {{-- Tombol konfirmasi dan penolakan hanya muncul untuk reservasi pending --}}
                                                @if ($reservation->status === 'pending')

                                                    {{-- Form untuk mengubah status reservasi menjadi confirmed --}}
                                                    <form action="{{ route('admin.reservations.updateStatus', $reservation->id) }}"
                                                          method="POST"
                                                          class="status-confirm-form"
                                                          data-status="confirmed">
                                                        @csrf
                                                        @method('PATCH')

                                                        {{-- Status baru yang dikirim ke controller --}}
                                                        <input type="hidden" name="status" value="confirmed">

                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1.5 font-semibold text-[#397A47] transition hover:text-[#205C30]">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            Konfirmasi
                                                        </button>
                                                    </form>

                                                    {{-- Form untuk mengubah status reservasi menjadi rejected --}}
                                                    <form action="{{ route('admin.reservations.updateStatus', $reservation->id) }}"
                                                          method="POST"
                                                          class="status-confirm-form"
                                                          data-status="rejected">
                                                        @csrf
                                                        @method('PATCH')

                                                        {{-- Status baru yang dikirim ke controller --}}
                                                        <input type="hidden" name="status" value="rejected">

                                                        <button type="submit"
                                                                class="inline-flex items-center gap-1.5 font-semibold text-[#B5473F] transition hover:text-[#8F2923]">
                                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                            </svg>
                                                            Tolak
                                                        </button>
                                                    </form>

                                                @else
                                                    {{-- Informasi ketika status reservasi tidak menyediakan aksi langsung --}}
                                                    <span class="text-xs italic text-[#B5AAA0]">
                                                        Tidak ada aksi
                                                    </span>
                                                @endif

                                            </div>
                                        </td>

                                    </tr>

                                {{-- Jika belum ada reservasi, tampilkan informasi kosong --}}
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-4 py-12 text-center">
                                            <div class="flex flex-col items-center">
                                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#F8F0E6] text-[#A96832]">
                                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                                    </svg>
                                                </div>

                                                <p class="mt-4 font-serif text-lg font-semibold text-[#30251F]">
                                                    Belum Ada Reservasi
                                                </p>

                                                <p class="mt-1 text-sm text-[#9A8978]">
                                                    Reservasi pelanggan akan muncul di halaman ini.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>

                    <!-- Back Button: Tombol kembali ke dashboard admin -->
                    <div class="mt-7 border-t border-[#E9DED2] pt-5">
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-[#80614A] transition hover:text-[#B77B45]">
                            <span>←</span>
                            Kembali ke Dashboard
                        </a>
                    </div>

                </div>
            </div>

            <!-- Footer: Identitas restoran ANTEA -->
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

    <!-- SweetAlert Confirmation: Konfirmasi sebelum mengubah status reservasi -->
    <script>
        // Menjalankan script setelah seluruh elemen HTML selesai dimuat
        document.addEventListener('DOMContentLoaded', function () {

            // Mengambil seluruh form yang memiliki class status-confirm-form
            document.querySelectorAll('.status-confirm-form').forEach(function (form) {

                // Menangani proses submit pada setiap form perubahan status
                form.addEventListener('submit', function (event) {
                    // Mencegah form langsung dikirim sebelum pengguna memberikan konfirmasi
                    event.preventDefault();

                    // Mengambil status tujuan dari atribut data-status pada form
                    const status = this.dataset.status;

                    // Memeriksa apakah status tujuan adalah confirmed
                    const isConfirmed = status === 'confirmed';

                    // Menampilkan dialog konfirmasi menggunakan SweetAlert2
                    Swal.fire({
                        icon: 'question',
                        title: isConfirmed
                            ? 'Konfirmasi Reservasi?'
                            : 'Tolak Reservasi?',
                        text: isConfirmed
                            ? 'Apakah Anda yakin ingin mengonfirmasi reservasi ini?'
                            : 'Apakah Anda yakin ingin menolak reservasi ini?',
                        showCancelButton: true,
                        confirmButtonText: isConfirmed
                            ? 'Ya, Konfirmasi'
                            : 'Ya, Tolak',
                        cancelButtonText: 'Kembali',
                        confirmButtonColor: isConfirmed ? '#397A47' : '#B5473F',
                        cancelButtonColor: '#80614A'
                    }).then((result) => {
                        // Mengirim form hanya jika admin menekan tombol konfirmasi
                        if (result.isConfirmed) {
                            this.submit();
                        }
                    });
                });

            });

        });
    </script>
</x-app-layout>
