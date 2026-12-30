
<x-app-layout>

    <!-- HERO HEADER -->
    <section class="relative min-h-[350px] overflow-hidden bg-[#30251F] md:min-h-[400px]">

        <!-- Background Image -->
        <div
            class="absolute inset-0 scale-105 bg-cover bg-center"
            style="background-image: url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1800&q=85');"
        ></div>

        <!-- Overlay -->
        <div
            class="absolute inset-0"
            style="background: linear-gradient(90deg, rgba(25,18,14,0.82), rgba(25,18,14,0.42), rgba(25,18,14,0.82));"
        ></div>

        <!-- Hero Content -->
        <div class="relative z-10 flex min-h-[350px] items-center justify-center px-5 py-12 md:min-h-[400px]">

            <div
                class="w-full max-w-3xl border-y-2 border-[#C99A62] px-6 py-10 text-center shadow-2xl md:px-14 md:py-12"
                style="background: rgba(39, 29, 24, 0.90);"
            >

                <div class="mb-6 flex items-center justify-center gap-4">
                    <span class="h-px w-9 bg-[#C99A62]"></span>
                    <p class="text-[10px] font-semibold uppercase tracking-[0.4em] text-[#D6A56D] md:text-xs">
                        Your Table Awaits
                    </p>
                    <span class="h-px w-9 bg-[#C99A62]"></span>
                </div>

                <h1 class="font-serif text-4xl leading-tight text-white md:text-6xl">
                    Make a
                    <span class="italic text-[#D6A56D]">Reservation.</span>
                </h1>

                <p class="mx-auto mt-6 max-w-xl text-sm leading-7 text-[#F3EDE5] md:text-base">
                    Rencanakan pengalaman bersantap Anda bersama ANTEA.
                    Pilih waktu dan meja untuk momen istimewa.
                </p>

                <div class="mt-7 flex items-center justify-center gap-3">
                    <span class="h-px w-10 bg-[#8D6848]"></span>
                    <span class="h-2 w-2 rotate-45 bg-[#D6A56D]"></span>
                    <span class="h-px w-10 bg-[#8D6848]"></span>
                </div>

                <p class="mt-5 text-[9px] uppercase tracking-[0.35em] text-[#C5A783]">
                    ANTEA — Modern Casual Dining
                </p>

            </div>
        </div>
    </section>


    <!-- RESERVATION FORM -->
    <section class="bg-[#FAF7F2] px-4 py-12 md:py-16">

        <div class="mx-auto max-w-4xl">

            <div class="overflow-hidden rounded-2xl border border-[#E9E0D6] bg-white shadow-[0_12px_35px_rgba(48,37,31,0.07)]">

                <!-- FORM HEADER -->
                <div class="border-b border-[#EAE1D7] px-6 py-8 text-center md:py-10">

                    <p class="mb-3 text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                        Reservation Details
                    </p>

                    <h2 class="font-serif text-3xl text-[#30251F] md:text-4xl">
                        Book Your Table
                    </h2>

                    <p class="mt-3 text-sm leading-6 text-[#8B8179]">
                        Lengkapi informasi berikut untuk membuat reservasi Anda.
                    </p>

                    <div class="mx-auto mt-5 h-[2px] w-12 bg-[#B77B45]"></div>

                </div>


                <!-- FORM CONTENT -->
                <form action="{{ route('reservations.store') }}"
                      method="POST"
                      class="p-6 md:p-10">

                    @csrf

                    <!-- ERROR MESSAGE -->
                    @if ($errors->any())
                        <div class="mb-8 rounded-xl border border-red-200 bg-red-50 p-5">

                            <div class="flex items-center gap-2">
                                <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                                </svg>

                                <p class="text-sm font-semibold text-red-700">
                                    Periksa kembali formulir Anda.
                                </p>
                            </div>

                            <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-red-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>
                    @endif


                    <!-- DATE & TIME -->
                    <div class="mb-8">

                        <div class="mb-5 flex items-center gap-3">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F5EFE7] text-[#A87348]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-semibold text-[#30251F]">
                                    Date & Time
                                </h3>
                                <p class="mt-1 text-xs text-[#9A8978]">
                                    Kapan Anda ingin berkunjung?
                                </p>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="reservation_date" class="mb-2 block text-sm font-semibold text-[#40352D]">
                                    Tanggal Reservasi
                                </label>

                                <input
                                    type="date"
                                    name="reservation_date"
                                    id="reservation_date"
                                    min="{{ date('Y-m-d') }}"
                                    value="{{ old('reservation_date') }}"
                                    required
                                    class="w-full rounded-lg border border-[#DED5CA] bg-[#FAF7F2] px-4 py-3 text-sm text-[#30251F] transition focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"
                                >
                            </div>

                            <div>
                                <label for="start_time" class="mb-2 block text-sm font-semibold text-[#40352D]">
                                    Waktu Reservasi
                                </label>

                                <input
                                    type="time"
                                    name="start_time"
                                    id="start_time"
                                    value="{{ old('start_time') }}"
                                    required
                                    class="w-full rounded-lg border border-[#DED5CA] bg-[#FAF7F2] px-4 py-3 text-sm text-[#30251F] transition focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"
                                >
                            </div>

                        </div>
                    </div>


                    <div class="my-8 border-t border-[#EAE1D7]"></div>


                    <!-- GUEST & TABLE -->
                    <div class="mb-8">

                        <div class="mb-5 flex items-center gap-3">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F5EFE7] text-[#A87348]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M17 20H7m10 0v-2a3 3 0 00-3-3h-4a3 3 0 00-3 3v2m10-13a3 3 0 11-6 0 3 3 0 016 0zm-9 3a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0zm12 0a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-semibold text-[#30251F]">
                                    Guests & Table
                                </h3>
                                <p class="mt-1 text-xs text-[#9A8978]">
                                    Berapa orang yang akan datang?
                                </p>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label for="guest_count" class="mb-2 block text-sm font-semibold text-[#40352D]">
                                    Jumlah Tamu
                                </label>

                                <input
                                    type="number"
                                    name="guest_count"
                                    id="guest_count"
                                    min="1"
                                    max="20"
                                    value="{{ old('guest_count', 2) }}"
                                    required
                                    class="w-full rounded-lg border border-[#DED5CA] bg-[#FAF7F2] px-4 py-3 text-sm text-[#30251F] transition focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"
                                >

                                <p class="mt-2 text-xs text-[#A69A8E]">
                                    Maksimal input 20 tamu. Kapasitas meja tetap berlaku.
                                </p>
                            </div>

                            <div>
                                <label for="table_id" class="mb-2 block text-sm font-semibold text-[#40352D]">
                                    Pilih Meja
                                </label>

                                <select
                                    name="table_id"
                                    id="table_id"
                                    required
                                    class="w-full rounded-lg border border-[#DED5CA] bg-[#FAF7F2] px-4 py-3 text-sm text-[#30251F] transition focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"
                                >

                                    <option value="">-- Pilih Meja --</option>

                                    @foreach ($tables as $table)
                                        <option
                                            value="{{ $table->id }}"
                                            {{ old('table_id') == $table->id ? 'selected' : '' }}
                                        >
                                            {{ $table->table_number }}
                                            — Kapasitas {{ $table->capacity }} orang
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                        </div>
                    </div>


                    <div class="my-8 border-t border-[#EAE1D7]"></div>


                    <!-- ADDITIONAL NOTES -->
                    <div class="mb-8">

                        <div class="mb-5 flex items-center gap-3">

                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F5EFE7] text-[#A87348]">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 10h8M8 14h5m-8 7l3-3h10a3 3 0 003-3V6a3 3 0 00-3-3H6a3 3 0 00-3 3v12z"/>
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-sm font-semibold text-[#30251F]">
                                    Additional Notes
                                </h3>
                                <p class="mt-1 text-xs text-[#9A8978]">
                                    Ada permintaan khusus?
                                </p>
                            </div>

                        </div>

                        <label for="notes" class="mb-2 block text-sm font-semibold text-[#40352D]">
                            Catatan Tambahan
                            <span class="font-normal text-[#A69A8E]">(Opsional)</span>
                        </label>

                        <textarea
                            name="notes"
                            id="notes"
                            rows="3"
                            placeholder="Contoh: Permintaan tempat dekat jendela..."
                            class="w-full resize-y rounded-lg border border-[#DED5CA] bg-[#FAF7F2] px-4 py-3 text-sm text-[#30251F] placeholder:text-[#B6A99B] transition focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"
                        >{{ old('notes') }}</textarea>

                    </div>


                    <!-- RESERVATION INFORMATION -->
                    <div class="mb-8 rounded-xl border border-[#E9DFD2] bg-[#F8F4EE] p-5 md:p-6">

                        <div class="mb-5">
                            <p class="mb-1 text-[9px] font-semibold uppercase tracking-[0.2em] text-[#B77B45]">
                                ANTEA Information
                            </p>

                            <h3 class="font-serif text-xl text-[#30251F]">
                                Before You Reserve
                            </h3>
                        </div>

                        <div class="grid grid-cols-2 gap-5">

                            <div>
                                <p class="mb-1 text-xs text-[#9A8978]">
                                    Durasi Reservasi
                                </p>
                                <p class="text-sm font-semibold text-[#30251F]">
                                    120 Menit
                                </p>
                            </div>

                            <div>
                                <p class="mb-1 text-xs text-[#9A8978]">
                                    Status Awal
                                </p>
                                <p class="text-sm font-semibold text-[#A87348]">
                                    Pending Confirmation
                                </p>
                            </div>

                        </div>

                        <p class="mt-5 border-t border-[#E9DFD2] pt-4 text-xs leading-6 text-[#80614A]">
                            Reservasi akan menunggu konfirmasi admin.
                            Pastikan informasi yang Anda masukkan sudah benar.
                        </p>

                    </div>


                    <!-- BUTTONS -->
                    <div class="flex flex-col-reverse items-center justify-between gap-4 sm:flex-row">

                        <a
                            href="{{ route('home') }}"
                            class="inline-flex w-full items-center justify-center gap-3 rounded-lg border border-[#DED5CA] px-6 py-4 text-xs font-semibold tracking-wider text-[#6F5A48] transition duration-300 hover:border-[#B77B45] hover:bg-[#F8F4EE] sm:w-auto"
                        >
                            <span class="text-lg text-[#B77B45]">←</span>
                            <span>BACK TO HOME</span>
                        </a>

                        <button
                            type="submit"
                            class="w-full min-w-[220px] rounded-lg bg-[#30251F] px-8 py-4 text-xs font-semibold tracking-[0.15em] text-white shadow-sm transition duration-300 hover:bg-[#805B3D] hover:shadow-md sm:w-auto"
                        >
                            CONFIRM RESERVATION
                            <span class="ml-2 text-[#D6A56D]">→</span>
                        </button>

                    </div>

                </form>
            </div>


            <!-- FOOTER -->
            <div class="mt-9 text-center">

                <h3 class="font-serif text-2xl tracking-[0.15em] text-[#30251F]">
                    ANTEA
                </h3>

                <p class="mt-2 text-[9px] uppercase tracking-[0.35em] text-[#A87348]">
                    Modern Casual Dining
                </p>

            </div>

        </div>
    </section>

</x-app-layout>
