
<x-app-layout>

    {{-- BREADCRUMB --}}
    <section class="bg-[#30251F] py-7">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">
            <div class="flex flex-wrap items-center gap-3 text-sm text-gray-300">
                <a href="{{ route('home') }}" class="hover:text-[#D6A56D] transition">
                    Home
                </a>

                <span class="text-gray-500">/</span>

                <a href="{{ route('menus.index') }}" class="hover:text-[#D6A56D] transition">
                    Our Menu
                </a>

                <span class="text-gray-500">/</span>

                <span class="text-[#D6A56D]">
                    {{ $menu->name }}
                </span>
            </div>
        </div>
    </section>


    {{-- MENU DETAIL --}}
    <section class="bg-[#FAF7F2] py-14 md:py-20">

        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-10 lg:gap-16 items-center">

                {{-- MENU IMAGE --}}
                <div class="relative">

                    <div class="overflow-hidden bg-[#E9DFD0] shadow-lg aspect-[4/5] max-h-[540px]">

                        @if ($menu->image)

                            <img
                                src="{{ asset('storage/' . $menu->image) }}"
                                alt="{{ $menu->name }}"
                                class="w-full h-full object-cover"
                            >

                        @else

                            <div class="w-full h-full flex flex-col items-center justify-center text-[#9A806B]">
                                <span class="font-serif text-5xl">ANTEA</span>

                                <span class="text-xs tracking-[0.35em] mt-4">
                                    MODERN CASUAL DINING
                                </span>
                            </div>

                        @endif

                    </div>

                    {{-- IMAGE LABEL --}}
                    <div class="absolute -bottom-4 right-4 md:-right-4 bg-[#30251F] text-white px-5 py-4 shadow-lg">
                        <p class="text-[9px] tracking-[0.3em] text-[#D6A56D]">
                            ANTEA SIGNATURE
                        </p>

                        <p class="font-serif text-lg mt-1">
                            Quality Dining
                        </p>
                    </div>

                </div>


                {{-- MENU INFORMATION --}}
                <div class="pt-6 md:pt-0 md:pl-2">

                    <p class="text-[#B77B45] uppercase tracking-[0.3em] text-xs font-semibold mb-5">
                        Discover Our Taste
                    </p>

                    {{-- CATEGORY --}}
                    <div class="inline-block bg-[#E9DFD0] text-[#805B3D] px-4 py-2 text-[11px] tracking-widest uppercase mb-5">
                        {{ $menu->category->name }}
                    </div>

                    {{-- MENU NAME --}}
                    <h1 class="font-serif text-4xl lg:text-5xl text-[#30251F] leading-tight mb-6">
                        {{ $menu->name }}
                    </h1>

                    <div class="w-16 h-[2px] bg-[#B77B45] mb-7"></div>

                    {{-- DESCRIPTION --}}
                    <p class="text-gray-600 text-sm md:text-base leading-7 md:leading-8">
                        {{ $menu->description }}
                    </p>


                    {{-- PRICE --}}
                    <div class="mt-8 py-6 border-y border-[#E1D5C7]">

                        <p class="text-[10px] uppercase tracking-[0.25em] text-gray-400 mb-3">
                            Menu Price
                        </p>

                        <p class="font-serif text-3xl lg:text-4xl text-[#A87348]">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </p>

                    </div>


                    {{-- AVAILABILITY --}}
                    <div class="mt-6 flex items-center gap-3">

                        @if ($menu->is_available)

                            <span class="w-2.5 h-2.5 rounded-full bg-green-600"></span>

                            <p class="text-sm font-medium text-green-700">
                                Available — Siap dipesan
                            </p>

                        @else

                            <span class="w-2.5 h-2.5 rounded-full bg-red-600"></span>

                            <p class="text-sm font-medium text-red-700">
                                Currently Unavailable — Tidak tersedia
                            </p>

                        @endif

                    </div>


                    {{-- ACTION BUTTONS --}}
                    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-3">

                        @if ($menu->is_available)

                            @auth

                                <a
                                    href="{{ route('reservations.create') }}"
                                    class="flex items-center justify-center text-center bg-[#30251F] hover:bg-[#805B3D] text-white px-4 py-4 text-[10px] lg:text-xs font-semibold tracking-wider transition duration-300"
                                >
                                    RESERVE YOUR TABLE
                                </a>

                            @else

                                <a
                                    href="{{ route('login') }}"
                                    class="flex items-center justify-center text-center bg-[#30251F] hover:bg-[#805B3D] text-white px-4 py-4 text-[10px] lg:text-xs font-semibold tracking-wider transition duration-300"
                                >
                                    LOGIN TO RESERVE
                                </a>

                            @endauth

                        @else

                            <button
                                type="button"
                                disabled
                                class="flex items-center justify-center bg-gray-300 text-gray-500 px-4 py-4 text-[10px] lg:text-xs font-semibold tracking-wider cursor-not-allowed"
                            >
                                MENU UNAVAILABLE
                            </button>

                        @endif


                        <a
                            href="{{ route('menus.index') }}"
                            class="flex items-center justify-center text-center border border-[#30251F] text-[#30251F] hover:bg-[#E9DFD0] px-4 py-4 text-[10px] lg:text-xs font-semibold tracking-wider transition duration-300"
                        >
                            BACK TO MENU
                        </a>

                    </div>


                    {{-- BRAND MESSAGE --}}
                    <p class="text-xs text-gray-400 mt-7 leading-6">
                        ANTEA — Modern Casual Dining.
                        Good food, warm atmosphere, and meaningful moments.
                    </p>

                </div>

            </div>

        </div>

    </section>



    {{-- BOTTOM CTA --}}
    <section class="bg-white py-20 md:py-24">

        <div class="max-w-4xl mx-auto px-6 text-center">

            <p class="text-[#B77B45] uppercase tracking-[0.3em] text-xs font-semibold mb-5">
                Explore More
            </p>

            <h2 class="font-serif text-3xl md:text-4xl text-[#30251F] mb-5">
                Find Your Next Favorite.
            </h2>

            <p class="text-gray-500 text-sm leading-7 mb-9 max-w-2xl mx-auto">
                Masih banyak pilihan hidangan menarik yang menunggu
                untuk Anda nikmati bersama ANTEA.
            </p>

            <div class="flex justify-center">
                <a
                    href="{{ route('menus.index') }}"
                    class="inline-flex items-center justify-center min-w-[220px] h-14 px-8 bg-[#30251F] hover:bg-[#805B3D] text-white text-xs font-semibold tracking-[0.15em] whitespace-nowrap shadow-sm hover:shadow-md transition-all duration-300"
                >
                    EXPLORE ALL MENU
                    <span class="ml-3 text-[#D6A56D] text-base">→</span>
                </a>
            </div>

        </div>

    </section>


</x-app-layout>
