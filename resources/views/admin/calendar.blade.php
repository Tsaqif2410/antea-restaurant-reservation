<x-app-layout>
    {{-- Header halaman pada layout utama ANTEA --}}
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                ANTEA Management
            </p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                Kalender Reservasi
            </h2>
        </div>
    </x-slot>

    {{-- Kontainer utama halaman kalender reservasi --}}
    <div class="min-h-screen bg-[#FAF7F2] py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <!-- Page Heading: Judul dan deskripsi halaman -->
            <div class="mb-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#B77B45]">
                    Reservation Schedule
                </p>

                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#30251F]">
                    Kalender Reservasi
                </h1>

                <p class="mt-2 text-sm text-[#8B8179]">
                    Pantau dan kelola jadwal reservasi pelanggan ANTEA berdasarkan tanggal.
                </p>
            </div>

            <!-- Calendar Card: Wadah utama kalender reservasi -->
            <div class="overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                <!-- Card Header: Identitas dan judul kalender -->
                <div class="flex flex-col gap-4 border-b border-[#E8DCCF] bg-[#30251F] px-6 py-6 sm:flex-row sm:items-center sm:justify-between sm:px-8">

                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6A56D] text-[#30251F]">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#E9BD78]">
                                Reservation Overview
                            </p>
                            <h3 class="mt-1 font-serif text-xl font-semibold text-white">
                                Jadwal Reservasi
                            </h3>
                            <p class="mt-1 text-xs text-[#E2D5C9]">
                                Kalender aktivitas reservasi pelanggan.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 self-start rounded-full border border-[#80664E] bg-[#49382D] px-4 py-2 sm:self-center">
                        <span class="h-2 w-2 rounded-full bg-[#D6A56D]"></span>
                        <span class="text-xs font-medium text-[#F1E4D5]">
                            Reservation Calendar
                        </span>
                    </div>
                </div>

                <div class="p-5 sm:p-8">

                    <!-- Status Legend: Keterangan warna setiap status reservasi -->
                    <div class="mb-7 rounded-xl border border-[#E9DED2] bg-[#FFFBF5] p-5">

                        <div class="mb-4">
                            <h4 class="font-serif text-base font-semibold text-[#30251F]">
                                Keterangan Status
                            </h4>
                            <p class="mt-1 text-xs text-[#9A8978]">
                                Warna digunakan untuk membedakan status reservasi.
                            </p>
                        </div>

                        {{-- Legenda warna untuk memudahkan admin membaca kalender --}}
                        <div class="flex flex-wrap gap-x-6 gap-y-4">

                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-[#D99A2B]"></span>
                                <span class="text-xs font-medium text-[#66584D]">Pending</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-[#4D9B5D]"></span>
                                <span class="text-xs font-medium text-[#66584D]">Confirmed</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-[#99918A]"></span>
                                <span class="text-xs font-medium text-[#66584D]">Cancelled</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="h-3 w-3 rounded-full bg-[#D45A50]"></span>
                                <span class="text-xs font-medium text-[#66584D]">Rejected</span>
                            </div>

                        </div>
                    </div>

                    <!-- Calendar: Elemen tempat FullCalendar ditampilkan -->
                    <div class="rounded-xl border border-[#E9DED2] bg-white p-3 sm:p-5">
                        {{-- ID ini digunakan JavaScript pada app.js untuk menginisialisasi kalender --}}
                        <div id="reservation-calendar"></div>
                    </div>

                    <!-- Calendar Note: Petunjuk penggunaan kalender -->
                    <div class="mt-5 flex items-start gap-3 rounded-xl border border-[#E7D8C8] bg-[#F8F0E6] p-4">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-[#A96832]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                        </svg>

                        <p class="text-xs leading-relaxed text-[#80614A]">
                            Klik salah satu jadwal reservasi pada kalender untuk melihat informasi lebih lanjut dan membuka halaman detail reservasi.
                        </p>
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

    <!-- FullCalendar Styling: Pengaturan tampilan kalender menggunakan CSS -->
    <style>
        /* Mengatur warna teks dan jenis font kalender */
        #reservation-calendar {
            color: #30251F;
            font-family: inherit;
        }

        /* Mengatur tata letak toolbar kalender */
        #reservation-calendar .fc-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-bottom: 24px;
        }

        /* Mengatur tampilan judul bulan atau periode kalender */
        #reservation-calendar .fc-toolbar-title {
            color: #30251F;
            font-family: Georgia, serif;
            font-size: 1.35rem;
            font-weight: 600;
        }

        /* Mengatur tampilan tombol navigasi kalender */
        #reservation-calendar .fc-button {
            border: 1px solid #DCCBB8;
            border-radius: 7px;
            background: #F8F0E6;
            color: #80614A;
            font-size: 12px;
            font-weight: 600;
            padding: 8px 12px;
            box-shadow: none;
            text-transform: capitalize;
        }

        /* Efek tombol ketika kursor diarahkan */
        #reservation-calendar .fc-button:hover {
            border-color: #B77B45;
            background: #F1E5D6;
            color: #30251F;
        }

        /* Mengatur tampilan tombol kalender yang sedang aktif */
        #reservation-calendar .fc-button-primary:not(:disabled).fc-button-active,
        #reservation-calendar .fc-button-primary:not(:disabled):active {
            border-color: #30251F;
            background: #30251F;
            color: #F9E9D1;
            box-shadow: none;
        }

        /* Memberikan efek fokus pada tombol kalender */
        #reservation-calendar .fc-button:focus {
            box-shadow: 0 0 0 2px rgba(214, 165, 109, 0.25);
        }

        /* Mengatur tampilan bagian nama hari */
        #reservation-calendar .fc-col-header-cell {
            border-color: #E9DED2;
            background: #F8F0E6;
            padding: 11px 4px;
        }

        /* Mengatur teks nama hari */
        #reservation-calendar .fc-col-header-cell-cushion {
            color: #80614A;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        /* Mengatur garis pembatas setiap tanggal */
        #reservation-calendar .fc-daygrid-day {
            border-color: #E9DED2;
        }

        /* Mengatur tampilan angka tanggal */
        #reservation-calendar .fc-daygrid-day-number {
            padding: 9px;
            color: #66584D;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        /* Memberikan warna khusus pada tanggal hari ini */
        #reservation-calendar .fc-day-today {
            background: #FFF8EC !important;
        }

        /* Memberikan penekanan pada angka tanggal hari ini */
        #reservation-calendar .fc-day-today .fc-daygrid-day-number {
            color: #A96832;
            font-weight: 800;
        }

        /* Mengatur tampilan dasar event reservasi */
        #reservation-calendar .fc-daygrid-event {
            margin: 2px 4px;
            border: none;
            border-radius: 5px;
            padding: 3px 5px;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        /* Memberikan efek ketika kursor diarahkan ke event */
        #reservation-calendar .fc-event:hover {
            filter: brightness(0.95);
        }

        /* Mengatur ketebalan teks waktu dan judul event */
        #reservation-calendar .fc-event-title,
        #reservation-calendar .fc-event-time {
            font-weight: 600;
        }

        /* Mengatur tampilan batas kalender pada mode daftar */
        #reservation-calendar .fc-list {
            border-color: #E9DED2;
        }

        /* Mengatur latar belakang judul tanggal pada mode daftar */
        #reservation-calendar .fc-list-day-cushion {
            background: #F8F0E6;
        }

        /* Mengatur teks tanggal pada mode daftar */
        #reservation-calendar .fc-list-day-text,
        #reservation-calendar .fc-list-day-side-text {
            color: #80614A;
            text-decoration: none;
            font-weight: 700;
        }

        /* Memberikan efek latar ketika baris daftar diarahkan kursor */
        #reservation-calendar .fc-list-event:hover td {
            background: #FFFBF5;
        }

        /* Mengatur tampilan garis dan sudut kalender */
        #reservation-calendar .fc-scrollgrid {
            border-color: #E9DED2;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Mengatur tampilan tautan untuk event tambahan */
        #reservation-calendar .fc-more-link {
            color: #A96832;
            font-size: 11px;
            font-weight: 700;
        }

        /* Responsive Styling: Penyesuaian kalender pada layar kecil */
        @media (max-width: 640px) {
            /* Mengubah toolbar menjadi susunan vertikal */
            #reservation-calendar .fc-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            /* Menempatkan bagian toolbar di tengah */
            #reservation-calendar .fc-toolbar-chunk {
                display: flex;
                justify-content: center;
            }

            /* Menyesuaikan ukuran judul kalender */
            #reservation-calendar .fc-toolbar-title {
                font-size: 1.15rem;
                text-align: center;
            }

            /* Menyesuaikan ukuran tombol kalender */
            #reservation-calendar .fc-button {
                padding: 7px 9px;
                font-size: 11px;
            }

            /* Menyesuaikan ukuran angka tanggal */
            #reservation-calendar .fc-daygrid-day-number {
                padding: 5px;
                font-size: 11px;
            }
        }


        /* ANTEA - Reservation Event Cards */

        /* Mengatur bentuk kartu event reservasi */
        #reservation-calendar .fc-daygrid-event {
            display: block;
            margin: 3px 4px;
            padding: 0;
            border: none;
            border-radius: 6px;
            overflow: hidden;
            white-space: normal;
        }

        /* Mengatur susunan konten di dalam kartu event */
        #reservation-calendar .antea-event-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
            padding: 5px 7px;
            line-height: 1.3;
            min-width: 0;
        }

        /* Mengatur tampilan waktu reservasi pada kartu event */
        #reservation-calendar .antea-event-time {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        /* Mengatur tampilan nama pelanggan pada kartu event */
        #reservation-calendar .antea-event-customer {
            display: block;
            overflow: hidden;
            font-size: 10px;
            font-weight: 600;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Pending: Warna event untuk reservasi yang menunggu konfirmasi */
        #reservation-calendar .antea-event-pending {
            background: #FFF3D9 !important;
            border-left: 3px solid #D99A2B !important;
            color: #94600D !important;
        }

        /* Confirmed: Warna event untuk reservasi yang disetujui */
        #reservation-calendar .antea-event-confirmed {
            background: #E8F5E9 !important;
            border-left: 3px solid #4D9B5D !important;
            color: #28663A !important;
        }

        /* Cancelled: Warna event untuk reservasi yang dibatalkan */
        #reservation-calendar .antea-event-cancelled {
            background: #F0EFED !important;
            border-left: 3px solid #99918A !important;
            color: #625D57 !important;
        }

        /* Rejected: Warna event untuk reservasi yang ditolak */
        #reservation-calendar .antea-event-rejected {
            background: #FCE8E6 !important;
            border-left: 3px solid #D45A50 !important;
            color: #A33A32 !important;
        }

        /* Hover: Efek visual ketika event diarahkan kursor */
        #reservation-calendar .antea-event:hover {
            filter: brightness(0.96);
            box-shadow: 0 2px 5px rgba(48, 37, 31, 0.12);
        }

        /* More events indicator: Mengatur tautan untuk melihat event tambahan */
        #reservation-calendar .fc-daygrid-more-link {
            display: block;
            margin: 3px 5px;
            color: #A96832;
            font-size: 10px;
            font-weight: 700;
        }

        /* SweetAlert detail: Mengatur tampilan informasi detail pada dialog */
        .antea-swal-details {
            margin-top: 12px;
            text-align: left;
            line-height: 1.9;
            color: #66584D;
            font-size: 14px;
        }

        /* Memberikan garis pembatas pada setiap informasi dialog */
        .antea-swal-details p {
            padding: 5px 0;
            border-bottom: 1px solid #E9DED2;
        }

        /* Menegaskan teks label pada informasi dialog */
        .antea-swal-details strong {
            color: #30251F;
        }

    </style>
</x-app-layout>
