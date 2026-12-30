
<x-app-layout>
    <div class="min-h-screen bg-[#FAF7F2] px-4 py-10 sm:py-12">
        <div class="mx-auto max-w-3xl">

            <!-- Navigation -->
            <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between print:hidden">
                <a href="{{ route('reservations.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-[#80614A] transition hover:text-[#30251F]">
                    <span>←</span>
                    Kembali ke Riwayat Reservasi
                </a>

                <button onclick="window.print()"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#30251F] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#49382D]">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 9V3h12v6M6 18H4a1 1 0 01-1-1v-7a1 1 0 011-1h16a1 1 0 011 1v7a1 1 0 01-1 1h-2M6 14h12v7H6z"/>
                    </svg>
                    Print Ticket
                </button>
            </div>

            <!-- Ticket -->
            <div id="reservation-ticket"
                 class="overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-xl">

                <!-- Ticket Header -->
                <div class="relative overflow-hidden bg-[#30251F] px-8 py-10 text-center text-white sm:py-12">

                    <div class="pointer-events-none absolute -right-12 -top-16 h-48 w-48 rounded-full border border-[#D6A56D]/20"></div>
                    <div class="pointer-events-none absolute -bottom-24 -left-12 h-48 w-48 rounded-full border border-[#D6A56D]/20"></div>

                    <div class="relative">
                        <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.4em] text-[#D6A56D]">
                            Your Dining Experience
                        </p>

                        <h1 class="font-serif text-5xl font-semibold tracking-[0.2em]">
                            ANTEA
                        </h1>

                        <div class="mx-auto my-5 h-px w-16 bg-[#D6A56D]"></div>

                        <h2 class="text-lg font-semibold tracking-wider sm:text-xl">
                            Reservation Ticket
                        </h2>

                        <p class="mt-2 text-sm text-[#D8CFC7]">
                            Thank you for choosing ANTEA.
                        </p>
                    </div>
                </div>

                <!-- Reservation Code -->
                <div class="border-b border-dashed border-[#D8C9B8] px-6 py-8 text-center sm:px-8">

                    <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#9A8978]">
                        Reservation Code
                    </p>

                    <p class="mt-3 font-serif text-3xl font-bold tracking-wider text-[#30251F] sm:text-4xl">
                        ANT-{{ str_pad($reservation->id, 6, '0', STR_PAD_LEFT) }}
                    </p>

                    <div class="mt-5">
                        @if ($reservation->status === 'confirmed')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#E8F5E9] px-4 py-2 text-xs font-bold text-[#397A47]">
                                <span class="h-2 w-2 rounded-full bg-[#4D9B5D]"></span>
                                Confirmed
                            </span>

                        @elseif ($reservation->status === 'pending')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#FFF3D9] px-4 py-2 text-xs font-bold text-[#94600D]">
                                <span class="h-2 w-2 rounded-full bg-[#D99A2B]"></span>
                                Pending
                            </span>

                        @elseif ($reservation->status === 'cancelled')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#F0EFED] px-4 py-2 text-xs font-bold text-[#625D57]">
                                <span class="h-2 w-2 rounded-full bg-[#99918A]"></span>
                                Cancelled
                            </span>

                        @elseif ($reservation->status === 'rejected')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#FCE8E6] px-4 py-2 text-xs font-bold text-[#A33A32]">
                                <span class="h-2 w-2 rounded-full bg-[#D45A50]"></span>
                                Rejected
                            </span>

                        @elseif ($reservation->status === 'completed')
                            <span class="inline-flex items-center gap-2 rounded-full bg-[#E8F0FA] px-4 py-2 text-xs font-bold text-[#315F8A]">
                                <span class="h-2 w-2 rounded-full bg-[#4B83B8]"></span>
                                Completed
                            </span>

                        @else
                            <span class="inline-flex rounded-full bg-gray-100 px-4 py-2 text-xs font-bold text-gray-700">
                                {{ ucfirst($reservation->status) }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Reservation Details -->
                <div class="px-6 py-8 sm:px-9">

                    <div class="mb-7 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F8F0E6] text-[#A96832]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-serif text-xl font-bold text-[#30251F]">
                                Reservation Details
                            </h3>
                            <p class="mt-1 text-xs text-[#9A8978]">
                                Informasi lengkap pemesanan meja Anda.
                            </p>
                        </div>
                    </div>

                    <!-- Customer Information -->
                    <div class="mb-7 rounded-xl border border-[#E9DED2] bg-[#FFFCF8] p-5">
                        <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.25em] text-[#B77B45]">
                            Customer Information
                        </p>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div>
                                <p class="mb-1 text-xs text-[#9A8978]">Customer Name</p>
                                <p class="break-words text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->user->name }}
                                </p>
                            </div>

                            <div>
                                <p class="mb-1 text-xs text-[#9A8978]">Email Address</p>
                                <p class="break-all text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->user->email }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Reservation Information -->
                    <div>
                        <p class="mb-4 text-[10px] font-bold uppercase tracking-[0.25em] text-[#B77B45]">
                            Booking Information
                        </p>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                            <div class="border-b border-[#F0E8DF] pb-4">
                                <p class="mb-1 text-xs text-[#9A8978]">
                                    Reservation Date
                                </p>
                                <p class="text-sm font-semibold text-[#30251F]">
                                    {{ \Carbon\Carbon::parse($reservation->reservation_date)->translatedFormat('l, d F Y') }}
                                </p>
                            </div>

                            <div class="border-b border-[#F0E8DF] pb-4">
                                <p class="mb-1 text-xs text-[#9A8978]">
                                    Reservation Time
                                </p>
                                <p class="text-sm font-semibold text-[#30251F]">
                                    {{ substr($reservation->start_time, 0, 5) }}
                                    -
                                    {{ substr($reservation->end_time, 0, 5) }}
                                </p>
                            </div>

                            <div class="border-b border-[#F0E8DF] pb-4">
                                <p class="mb-1 text-xs text-[#9A8978]">
                                    Table Number
                                </p>
                                <p class="text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->restaurantTable->table_number }}
                                </p>
                            </div>

                            <div class="border-b border-[#F0E8DF] pb-4">
                                <p class="mb-1 text-xs text-[#9A8978]">
                                    Number of Guests
                                </p>
                                <p class="text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->guest_count }} People
                                </p>
                            </div>

                            <div class="border-b border-[#F0E8DF] pb-4">
                                <p class="mb-1 text-xs text-[#9A8978]">
                                    Reservation Duration
                                </p>
                                <p class="text-sm font-semibold text-[#30251F]">
                                    {{ $reservation->duration_minutes }} Minutes
                                </p>
                            </div>

                            <div class="border-b border-[#F0E8DF] pb-4">
                                <p class="mb-1 text-xs text-[#9A8978]">
                                    Booking Status
                                </p>
                                <p class="text-sm font-semibold text-[#30251F]">
                                    {{ ucfirst($reservation->status) }}
                                </p>
                            </div>

                        </div>
                    </div>

                    <!-- Special Notes -->
                    @if ($reservation->notes)
                        <div class="mt-7 rounded-xl border border-[#E9DED2] bg-[#FFFCF8] p-5">
                            <p class="mb-2 text-[10px] font-bold uppercase tracking-[0.25em] text-[#B77B45]">
                                Special Notes
                            </p>

                            <p class="whitespace-pre-line text-sm leading-6 text-[#514236]">
                                {{ $reservation->notes }}
                            </p>
                        </div>
                    @endif

                </div>

                <!-- Important Information -->
                <div class="border-t border-[#E9DED2] bg-[#F8F4EE] px-6 py-7 sm:px-9">

                    <div class="mb-4 flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#EDE1D2] text-[#A96832]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v3m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                            </svg>
                        </div>

                        <h3 class="font-serif text-lg font-bold text-[#30251F]">
                            Important Information
                        </h3>
                    </div>

                    <ul class="space-y-3 text-sm leading-5 text-[#6B5545]">
                        <li class="flex gap-3">
                            <span class="font-bold text-[#B77B45]">01.</span>
                            <span>Harap datang sesuai jadwal reservasi.</span>
                        </li>

                        <li class="flex gap-3">
                            <span class="font-bold text-[#B77B45]">02.</span>
                            <span>Tunjukkan tiket ini kepada staf ANTEA saat kedatangan.</span>
                        </li>

                        <li class="flex gap-3">
                            <span class="font-bold text-[#B77B45]">03.</span>
                            <span>Reservasi berstatus Pending masih menunggu konfirmasi admin.</span>
                        </li>

                        <li class="flex gap-3">
                            <span class="font-bold text-[#B77B45]">04.</span>
                            <span>Tiket ini merupakan bukti pemesanan meja, bukan bukti pembayaran.</span>
                        </li>
                    </ul>
                </div>

                <!-- Ticket Footer -->
                <div class="bg-[#30251F] px-6 py-7 text-center text-white sm:px-8">

                    <p class="font-serif text-2xl font-semibold tracking-[0.25em] text-[#D6A56D]">
                        ANTEA
                    </p>

                    <p class="mt-2 text-xs tracking-wide text-[#D8CFC7]">
                        A Place for Memorable Dining Experiences
                    </p>

                    <div class="mx-auto mt-5 h-px w-12 bg-[#D6A56D]"></div>

                    <p class="mt-4 text-[9px] uppercase tracking-[0.25em] text-[#BDAE9F]">
                        Thank You For Your Reservation
                    </p>
                </div>

            </div>

            <p class="mt-6 text-center text-xs text-[#9A8978] print:hidden">
                Simpan atau cetak tiket ini sebagai bukti reservasi Anda.
            </p>

        </div>
    </div>

    <!-- Print Settings -->
    <style>
        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            html,
            body {
                background: white !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            body * {
                visibility: hidden;
            }

            #reservation-ticket,
            #reservation-ticket * {
                visibility: visible;
            }

            #reservation-ticket {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                border: 1px solid #E7D8C8 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }

            .print\:hidden {
                display: none !important;
            }

            .shadow-xl {
                box-shadow: none !important;
            }

            a {
                text-decoration: none !important;
            }
        }
    </style>
</x-app-layout>
