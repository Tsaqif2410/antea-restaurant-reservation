
<x-app-layout>

    {{-- PAGE HEADER --}}
    <section class="bg-[#30251F] py-20">
        <div class="max-w-7xl mx-auto px-6 lg:px-10 text-center">

            <p class="text-[#D6A56D] uppercase tracking-[0.35em] text-xs mb-5">
                Discover Our Taste
            </p>

            <h1 class="font-serif text-5xl md:text-6xl text-white mb-6">
                Our <span class="italic text-[#D6A56D]">Menu.</span>
            </h1>

            <p class="text-gray-300 max-w-2xl mx-auto leading-relaxed">
                Temukan berbagai pilihan hidangan istimewa yang disiapkan
                untuk menghadirkan pengalaman bersantap terbaik bersama ANTEA.
            </p>

            <div class="w-16 h-[2px] bg-[#B77B45] mx-auto mt-8"></div>

        </div>
    </section>


    {{-- MENU CONTENT --}}
    <section class="py-20 bg-[#FAF7F2]">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            {{-- SECTION TITLE --}}
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">

                <div>
                    <p class="text-[#B77B45] uppercase tracking-[0.3em] text-xs font-semibold mb-3">
                        Made With Quality
                    </p>

                    <h2 class="font-serif text-3xl md:text-4xl text-[#30251F]">
                        Explore Our Selection
                    </h2>
                </div>

                <p class="text-sm text-gray-500">
                    {{ $menus->count() }} pilihan menu tersedia
                </p>

            </div>


            {{-- MENU GRID --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse ($menus as $menu)

                    <article class="group bg-white border border-[#EAE1D7] overflow-hidden hover:shadow-xl hover:-translate-y-1 transition duration-500">

                        {{-- MENU IMAGE --}}
                        <div class="relative h-72 overflow-hidden bg-[#E9DFD0]">

                            @if ($menu->image)

                                <img
                                    src="{{ asset('storage/' . $menu->image) }}"
                                    alt="{{ $menu->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                >

                            @else

                                <div class="w-full h-full flex flex-col items-center justify-center text-[#9A806B]">
                                    <span class="font-serif text-4xl">ANTEА</span>
                                    <span class="text-[10px] tracking-[0.35em] mt-3">
                                        MODERN CASUAL DINING
                                    </span>
                                </div>

                            @endif

                            {{-- CATEGORY LABEL --}}
                            <div class="absolute top-5 left-5 bg-[#30251F] text-[#E9C18F] text-xs tracking-wide px-4 py-2">
                                {{ $menu->category->name }}
                            </div>

                            {{-- AVAILABILITY --}}
                            @if (!$menu->is_available)
                                <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                                    <span class="bg-white text-[#30251F] px-5 py-3 text-xs font-semibold tracking-widest">
                                        CURRENTLY UNAVAILABLE
                                    </span>
                                </div>
                            @endif

                        </div>


                        {{-- MENU INFORMATION --}}
                        <div class="p-7">

                            <div class="min-h-[100px]">

                                <h3 class="font-serif text-2xl text-[#30251F] mb-3 group-hover:text-[#A87348] transition">
                                    {{ $menu->name }}
                                </h3>

                                <p class="text-gray-500 text-sm leading-7 line-clamp-3">
                                    {{ $menu->description }}
                                </p>

                            </div>


                            {{-- PRICE AND DETAIL --}}
                            <div class="flex items-center justify-between border-t border-[#EAE1D7] pt-6 mt-5">

                                <div>
                                    <p class="text-[10px] text-gray-400 uppercase tracking-widest mb-1">
                                        Price
                                    </p>

                                    <p class="text-[#A87348] font-semibold text-lg">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <a
                                    href="{{ route('menus.show', $menu->id) }}"
                                    class="inline-flex items-center gap-2 bg-[#30251F] hover:bg-[#805B3D] text-white px-5 py-3 text-xs font-semibold tracking-wide transition duration-300"
                                >
                                    VIEW DETAIL

                                    <span>→</span>
                                </a>

                            </div>

                        </div>

                    </article>

                @empty

                    <div class="col-span-full text-center py-20 bg-white border border-[#EAE1D7]">

                        <p class="font-serif text-2xl text-[#30251F] mb-3">
                            No Menu Available
                        </p>

                        <p class="text-gray-500 text-sm">
                            Belum ada pilihan menu yang tersedia saat ini.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>


    {{-- RESERVATION CTA --}}
    <section class="bg-[#E9DFD0] py-20">

        <div class="max-w-4xl mx-auto px-6 text-center">

            <p class="text-[#A87348] uppercase tracking-[0.3em] text-xs font-semibold mb-5">
                Complete Your Experience
            </p>

            <h2 class="font-serif text-4xl md:text-5xl text-[#30251F] mb-6">
                A Table Is Waiting For You.
            </h2>

            <p class="text-gray-600 leading-relaxed max-w-xl mx-auto mb-9">
                Sudah menemukan hidangan favorit Anda?
                Rencanakan kunjungan dan pesan meja Anda bersama ANTEA.
            </p>

            @auth

                <a href="{{ route('reservations.create') }}"
                   class="inline-block bg-[#30251F] hover:bg-[#805B3D] text-white px-9 py-4 text-xs tracking-widest font-semibold transition duration-300">
                    RESERVE YOUR TABLE
                </a>

            @else

                <a href="{{ route('login') }}"
                   class="inline-block bg-[#30251F] hover:bg-[#805B3D] text-white px-9 py-4 text-xs tracking-widest font-semibold transition duration-300">
                    LOGIN TO RESERVE
                </a>

            @endauth

        </div>

    </section>

</x-app-layout>
