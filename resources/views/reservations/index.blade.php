
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                ANTEA — Customer Area
            </p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                Riwayat Reservasi
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#FAF7F2] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Page Heading -->
            <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#B77B45]">
                        My Reservations
                    </p>

                    <h1 class="mt-2 font-serif text-3xl font-semibold text-[#30251F]">
                        Reservasi Saya
                    </h1>

                    <p class="mt-2 text-sm text-[#8B8179]">
                        Pantau jadwal dan status reservasi meja Anda di ANTEA.
                    </p>
                </div>

                <a href="{{ route('reservations.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#30251F] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#805B3D]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                    </svg>
                    Reservasi Baru
                </a>
            </div>

            <!-- Notifications -->
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                    </svg>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <!-- Reservation Card -->
            <div class="overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                <!-- Card Header -->
                <div class="flex flex-col gap-4 border-b border-[#E8DCCF] bg-[#30251F] px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6A56D] text-[#30251F]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#E9BD78]">
                                Reservation History
                            </p>

                            <h3 class="mt-1 font-serif text-xl font-semibold text-white">
                                Daftar Reservasi
                            </h3>

                            <p class="mt-1 text-xs text-[#E2D5C9]">
                                Riwayat pemesanan meja Anda.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-start rounded-full border border-[#80664E] bg-[#49382D] px-4 py-2 sm:self-center">
                        <span class="h-2 w-2 rounded-full bg-[#D6A56D]"></span>
                        <span class="text-xs font-medium text-[#F1E4D5]">
                            My Reservations
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-8">

                    @if ($reservations->isEmpty())

                        <!-- Empty State -->
                        <div class="flex flex-col items-center py-14 text-center">

                            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-[#F8F0E6] text-[#A96832]">
                                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <h3 class="mt-5 font-serif text-xl font-semibold text-[#30251F]">
                                Belum Ada Reservasi
                            </h3>

                            <p class="mt-2 max-w-sm text-sm leading-6 text-[#9A8978]">
                                Anda belum memiliki riwayat reservasi. Silakan buat reservasi untuk menikmati pengalaman bersantap bersama ANTEA.
                            </p>

                            <a href="{{ route('reservations.create') }}"
                               class="mt-6 inline-flex items-center gap-2 rounded-lg bg-[#D6A56D] px-6 py-3 text-sm font-bold text-[#30251F] transition hover:bg-[#C28E53]">
                                Buat Reservasi Sekarang
                                <span>→</span>
                            </a>

                        </div>

                    @else

                        <!-- Table Heading -->
                        <div class="mb-5">
                            <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                Seluruh Reservasi
                            </h4>

                            <p class="mt-1 text-xs text-[#9A8978]">
                                Informasi tanggal, waktu, meja, dan status pemesanan Anda.
                            </p>
                        </div>

                        <!-- Reservation Table -->
                        <div class="overflow-x-auto rounded-xl border border-[#E9DED2]">

                            <table class="min-w-full divide-y divide-[#E9DED2]">

                                <thead class="bg-[#30251F]">
                                    <tr>
                                        <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                            No.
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
                                            Jumlah Tamu
                                        </th>

                                        <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                            Status
                                        </th>

                                        <th class="whitespace-nowrap px-4 py-4 text-left text-xs font-bold uppercase tracking-wider text-[#E9BD78]">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-[#F0E8DF] bg-white">

                                    @foreach ($reservations as $reservation)
                                        <tr class="transition hover:bg-[#FFFBF5]">

                                            <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-[#80614A]">
                                                {{ $loop->iteration }}
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4 text-sm font-semibold text-[#30251F]">
                                                {{ \Carbon\Carbon::parse($reservation->reservation_date)->format('d M Y') }}
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-[#66584D]">
                                                <span class="rounded-md bg-[#F8F0E6] px-2 py-1 text-xs font-semibold text-[#80614A]">
                                                    {{ substr($reservation->start_time, 0, 5) }}
                                                    -
                                                    {{ substr($reservation->end_time, 0, 5) }}
                                                </span>
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4 text-sm font-semibold text-[#514236]">
                                                {{ $reservation->restaurantTable->table_number }}
                                            </td>

                                            <td class="whitespace-nowrap px-4 py-4 text-sm text-[#66584D]">
                                                <span class="font-semibold">
                                                    {{ $reservation->guest_count }}
                                                </span>
                                                <span class="text-xs text-[#9A8978]">
                                                    orang
                                                </span>
                                            </td>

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

                                                @elseif ($reservation->status === 'cancelled')
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F0EFED] px-3 py-1.5 text-[11px] font-bold text-[#746F69]">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-[#99918A]"></span>
                                                        Cancelled
                                                    </span>

                                                @elseif ($reservation->status === 'rejected')
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#FCE8E6] px-3 py-1.5 text-[11px] font-bold text-[#B5473F]">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-[#D45A50]"></span>
                                                        Rejected
                                                    </span>

                                                @elseif ($reservation->status === 'completed')
                                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-[#E8F0FA] px-3 py-1.5 text-[11px] font-bold text-[#356A9C]">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-[#4B83B8]"></span>
                                                        Completed
                                                    </span>

                                                @else
                                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1.5 text-[11px] font-bold text-gray-700">
                                                        {{ ucfirst($reservation->status) }}
                                                    </span>
                                                @endif

                                            </td>

                                            <td class="px-4 py-4 text-sm">
                                                <div class="flex min-w-[120px] flex-col items-start gap-3">

                                                    <!-- View Ticket -->
                                                    <a href="{{ route('reservations.ticket', $reservation->id) }}"
                                                       class="inline-flex items-center gap-2 font-semibold text-[#A96832] transition hover:text-[#75451F]">

                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4h16v16H4zM8 8h8M8 12h8M8 16h4"/>
                                                        </svg>

                                                        View Ticket
                                                    </a>

                                                    <!-- Cancel Reservation -->
                                                    @if (in_array($reservation->status, ['pending', 'confirmed']))

                                                        <form action="{{ route('reservations.cancel', $reservation->id) }}"
                                                              method="POST"
                                                              class="cancel-reservation-form">
                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit"
                                                                    class="inline-flex items-center gap-2 font-semibold text-[#B5473F] transition hover:text-[#8F2923]">

                                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
                                                                </svg>

                                                                Batalkan
                                                            </button>
                                                        </form>

                                                    @else

                                                        <span class="text-xs italic text-[#B5AAA0]">
                                                            Tidak ada aksi
                                                        </span>

                                                    @endif

                                                </div>
                                            </td>

                                        </tr>
                                    @endforeach

                                </tbody>
                            </table>
                        </div>

                    @endif

                    <!-- Back to Home -->
                    <div class="mt-7 border-t border-[#E9DED2] pt-5">
                        <a href="{{ route('home') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-[#80614A] transition hover:text-[#B77B45]">
                            <span>←</span>
                            Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </div>

            <!-- Footer -->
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

    <!-- Konfirmasi Pembatalan Reservasi -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('.cancel-reservation-form').forEach(function (form) {

                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    Swal.fire({
                        title: 'Batalkan Reservasi?',
                        text: 'Apakah Anda yakin ingin membatalkan reservasi ini?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#B5473F',
                        cancelButtonColor: '#80614A',
                        confirmButtonText: 'Ya, Batalkan',
                        cancelButtonText: 'Kembali',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });

            });

        });
    </script>
</x-app-layout>
