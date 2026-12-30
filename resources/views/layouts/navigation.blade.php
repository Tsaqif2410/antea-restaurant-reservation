<nav
    {{-- Menginisialisasi Alpine.js untuk mengatur menu mobile. --}}
    x-data="{ open: false }"
    class="bg-[#FAF7F2] border-b border-[#E9E0D5] relative z-50">

    <div class="max-w-7xl mx-auto px-6 lg:px-10">
        <div class="flex justify-between items-center h-24">

            {{-- ====================================== --}}
            {{-- LOGO ANTEA                            --}}
            {{-- ====================================== --}}

            {{-- Logo mengarahkan pengguna ke halaman utama. --}}
            <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0 group">

                {{-- Menampilkan logo monogram A ANTEA. --}}
                <div class="w-14 h-14 shrink-0 overflow-hidden rounded-full bg-[#161616]">
                    <img
                        src="{{ asset('images/antea-logo.webp') }}"
                        alt="Logo ANTEA"
                        class="w-full h-full object-cover scale-[1.45] transition duration-300 group-hover:scale-[1.55]"
                    >
                </div>

                {{-- Nama dan identitas restoran. --}}
                <div>
                    <h1 class="font-serif text-2xl tracking-[0.16em] text-[#710014]">
                        ANTEA
                    </h1>
                    <p class="text-[9px] tracking-[0.25em] text-[#B39171] uppercase">
                        Modern Casual Dining
                    </p>
                </div>

            </a>

            {{-- ====================================== --}}
            {{-- DESKTOP NAVIGATION                    --}}
            {{-- ====================================== --}}

            {{-- Menu navigasi desktop hanya tampil pada layar besar. --}}
            <div class="hidden lg:flex items-center gap-8">

                {{-- Navigasi halaman Home dengan penanda halaman aktif. --}}
                <a href="{{ route('home') }}"
                   class="relative py-2 text-sm tracking-wide transition
                   {{ request()->routeIs('home')
                        ? 'text-[#A87348] font-semibold'
                        : 'text-[#5C5148] hover:text-[#A87348]' }}">
                    Home

                    @if(request()->routeIs('home'))
                        <span class="absolute bottom-0 left-0 w-full h-[2px] bg-[#B77B45]"></span>
                    @endif
                </a>

                {{-- Navigasi halaman daftar menu. --}}
                <a href="{{ route('menus.index') }}"
                   class="relative py-2 text-sm tracking-wide transition
                   {{ request()->routeIs('menus.*')
                        ? 'text-[#A87348] font-semibold'
                        : 'text-[#5C5148] hover:text-[#A87348]' }}">
                    Our Menu

                    @if(request()->routeIs('menus.*'))
                        <span class="absolute bottom-0 left-0 w-full h-[2px] bg-[#B77B45]"></span>
                    @endif
                </a>

                {{-- Menampilkan menu tambahan jika pengguna sudah login. --}}
                @auth

                    {{-- Memeriksa apakah pengguna memiliki role administrator. --}}
                    @if (Auth::user()->role === 'admin')

                        {{-- Menu khusus administrator. --}}
                        <a href="{{ route('admin.dashboard') }}"
                           class="text-sm tracking-wide transition
                           {{ request()->routeIs('admin.dashboard')
                                ? 'text-[#A87348] font-semibold'
                                : 'text-[#5C5148] hover:text-[#A87348]' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('admin.menus.index') }}"
                           class="text-sm tracking-wide transition
                           {{ request()->routeIs('admin.menus.*')
                                ? 'text-[#A87348] font-semibold'
                                : 'text-[#5C5148] hover:text-[#A87348]' }}">
                            Kelola Menu
                        </a>

                        <a href="{{ route('admin.calendar') }}"
                           class="text-sm tracking-wide transition
                           {{ request()->routeIs('admin.calendar*')
                                ? 'text-[#A87348] font-semibold'
                                : 'text-[#5C5148] hover:text-[#A87348]' }}">
                            Kalender
                        </a>

                        <a href="{{ route('admin.reservations.index') }}"
                           class="text-sm tracking-wide transition
                           {{ request()->routeIs('admin.reservations.*')
                                ? 'text-[#A87348] font-semibold'
                                : 'text-[#5C5148] hover:text-[#A87348]' }}">
                            Reservasi
                        </a>

                    @else

                        {{-- Menu khusus pelanggan. --}}
                        {{-- Menampilkan dashboard pelanggan. --}}
                        <a href="{{ route('dashboard') }}"
                           class="relative py-2 text-sm tracking-wide transition
                           {{ request()->routeIs('dashboard')
                                ? 'text-[#A87348] font-semibold'
                                : 'text-[#5C5148] hover:text-[#A87348]' }}">
                            Dashboard

                            @if(request()->routeIs('dashboard'))
                                <span class="absolute bottom-0 left-0 w-full h-[2px] bg-[#B77B45]"></span>
                            @endif
                        </a>

                        {{-- Menampilkan riwayat reservasi pelanggan. --}}
                        <a href="{{ route('reservations.index') }}"
                           class="relative py-2 text-sm tracking-wide transition
                           {{ request()->routeIs('reservations.*')
                                ? 'text-[#A87348] font-semibold'
                                : 'text-[#5C5148] hover:text-[#A87348]' }}">
                            Reservasi Saya

                            @if(request()->routeIs('reservations.*'))
                                <span class="absolute bottom-0 left-0 w-full h-[2px] bg-[#B77B45]"></span>
                            @endif
                        </a>

                    @endif
                @endauth

            </div>

            {{-- ====================================== --}}
            {{-- DESKTOP ACCOUNT                       --}}
            {{-- ====================================== --}}

            {{-- Mengatur tombol login dan informasi akun pada desktop. --}}
            <div class="hidden lg:flex items-center gap-5">

                {{-- Menampilkan tombol Login dan Register untuk pengguna tamu. --}}
                @guest

                    <a href="{{ route('login') }}"
                       class="text-sm font-medium text-[#5C5148] hover:text-[#A87348] transition">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-[#30251F] hover:bg-[#604634] text-white px-6 py-3 text-xs tracking-widest font-semibold transition duration-300">
                        REGISTER
                    </a>

                @endguest

                {{-- Menampilkan informasi akun jika pengguna sudah login. --}}
                @auth

                    {{-- Tombol reservasi hanya ditampilkan untuk pelanggan. --}}
                    @if (Auth::user()->role !== 'admin')

                        <a href="{{ route('reservations.create') }}"
                           class="bg-[#B77B45] hover:bg-[#986237] text-white px-5 py-3 text-xs tracking-widest font-semibold transition duration-300">
                            RESERVE A TABLE
                        </a>

                    @endif

                    {{-- Dropdown untuk menampilkan informasi dan pengaturan akun. --}}
                    <x-dropdown align="right" width="56">

                        {{-- Bagian pemicu dropdown. --}}
                        <x-slot name="trigger">

                            <button class="flex items-center gap-3 pl-4 border-l border-[#E1D5C7] hover:opacity-75 transition">

                                {{-- Menampilkan inisial nama pengguna. --}}
                                <div class="w-10 h-10 rounded-full bg-[#E9DFD0] flex items-center justify-center">
                                    <span class="text-[#805B3D] font-semibold text-sm">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                </div>

                                {{-- Menampilkan nama dan peran pengguna. --}}
                                <div class="text-left">
                                    <p class="text-sm font-semibold text-[#30251F]">
                                        {{ Auth::user()->name }}
                                    </p>

                                    <p class="text-xs text-[#9A806B]">
                                        {{ Auth::user()->role === 'admin' ? 'Administrator' : 'Customer' }}
                                    </p>
                                </div>

                                {{-- Ikon panah dropdown. --}}
                                <svg class="w-4 h-4 text-[#9A806B] fill-current"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd"/>
                                </svg>

                            </button>

                        </x-slot>

                        {{-- Isi dropdown informasi akun. --}}
                        <x-slot name="content">

                            {{-- Menampilkan nama dan email pengguna. --}}
                            <div class="px-4 py-4 border-b border-[#E9E0D5] bg-[#FAF7F2]">
                                <p class="text-sm font-semibold text-[#30251F]">
                                    {{ Auth::user()->name }}
                                </p>

                                <p class="text-xs text-[#9A806B] mt-1">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>

                            {{-- Tautan menuju halaman profil. --}}
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            {{-- Form untuk melakukan logout menggunakan metode POST. --}}
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </x-dropdown-link>
                            </form>

                        </x-slot>

                    </x-dropdown>

                @endauth

            </div>

            {{-- ====================================== --}}
            {{-- MOBILE BUTTON                         --}}
            {{-- ====================================== --}}

            {{-- Tombol untuk membuka dan menutup navigasi mobile. --}}
            <div class="flex items-center lg:hidden">

                <button @click="open = !open"
                        class="p-2 text-[#30251F] hover:bg-[#E9DFD0] transition">

                    {{-- Ikon hamburger dan silang sesuai kondisi menu. --}}
                    <svg class="w-7 h-7"
                         stroke="currentColor"
                         fill="none"
                         viewBox="0 0 24 24">

                        <path :class="{ 'hidden': open, 'inline-flex': !open }"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.7"
                              d="M4 6h16M4 12h16M4 18h16"/>

                        <path :class="{ 'hidden': !open, 'inline-flex': open }"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.7"
                              d="M6 18L18 6M6 6l12 12"/>

                    </svg>

                </button>

            </div>

        </div>
    </div>

    {{-- ====================================== --}}
    {{-- MOBILE NAVIGATION                    --}}
    {{-- ====================================== --}}

    {{-- Menampilkan menu mobile ketika variabel open bernilai true. --}}
    <div x-show="open"
         x-cloak
         x-transition
         class="lg:hidden bg-[#FAF7F2] border-t border-[#E9E0D5]">

        <div class="px-6 py-5 space-y-2">

            {{-- Navigasi Home pada perangkat mobile. --}}
            <a href="{{ route('home') }}"
               class="block px-4 py-3 text-sm transition
               {{ request()->routeIs('home') ? 'bg-[#E9DFD0] text-[#805B3D] font-semibold' : 'text-[#5C5148] hover:bg-[#F0E9DF]' }}">
                Home
            </a>

            {{-- Navigasi daftar menu pada perangkat mobile. --}}
            <a href="{{ route('menus.index') }}"
               class="block px-4 py-3 text-sm transition
               {{ request()->routeIs('menus.*') ? 'bg-[#E9DFD0] text-[#805B3D] font-semibold' : 'text-[#5C5148] hover:bg-[#F0E9DF]' }}">
                Our Menu
            </a>

            {{-- Menampilkan menu berdasarkan status autentikasi pengguna. --}}
            @auth

                {{-- Menu administrator pada perangkat mobile. --}}
                @if (Auth::user()->role === 'admin')

                    <a href="{{ route('admin.dashboard') }}"
                       class="block px-4 py-3 text-sm text-[#5C5148] hover:bg-[#F0E9DF]">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.menus.index') }}"
                       class="block px-4 py-3 text-sm text-[#5C5148] hover:bg-[#F0E9DF]">
                        Kelola Menu
                    </a>

                    <a href="{{ route('admin.calendar') }}"
                       class="block px-4 py-3 text-sm text-[#5C5148] hover:bg-[#F0E9DF]">
                        Kalender
                    </a>

                    <a href="{{ route('admin.reservations.index') }}"
                       class="block px-4 py-3 text-sm text-[#5C5148] hover:bg-[#F0E9DF]">
                        Kelola Reservasi
                    </a>

                @else

                    {{-- Menu pelanggan pada perangkat mobile. --}}
                    <a href="{{ route('dashboard') }}"
                       class="block px-4 py-3 text-sm transition
                       {{ request()->routeIs('dashboard') ? 'bg-[#E9DFD0] text-[#805B3D] font-semibold' : 'text-[#5C5148] hover:bg-[#F0E9DF]' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('reservations.index') }}"
                       class="block px-4 py-3 text-sm transition
                       {{ request()->routeIs('reservations.*') ? 'bg-[#E9DFD0] text-[#805B3D] font-semibold' : 'text-[#5C5148] hover:bg-[#F0E9DF]' }}">
                        Reservasi Saya
                    </a>

                    {{-- Tombol membuat reservasi baru. --}}
                    <a href="{{ route('reservations.create') }}"
                       class="block px-4 py-3 text-sm text-white bg-[#B77B45] hover:bg-[#986237] text-center mt-3">
                        BUAT RESERVASI
                    </a>

                @endif

                {{-- Bagian informasi akun dan pengaturan profil mobile. --}}
                <div class="border-t border-[#E1D5C7] mt-4 pt-4">

                    {{-- Menampilkan nama dan email pengguna. --}}
                    <div class="px-4 mb-3">
                        <p class="text-sm font-semibold text-[#30251F]">
                            {{ Auth::user()->name }}
                        </p>

                        <p class="text-xs text-[#9A806B] mt-1">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                    {{-- Tautan halaman profil. --}}
                    <a href="{{ route('profile.edit') }}"
                       class="block px-4 py-3 text-sm text-[#5C5148] hover:bg-[#F0E9DF]">
                        Profile
                    </a>

                    {{-- Form logout untuk perangkat mobile. --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit"
                                class="w-full text-left px-4 py-3 text-sm text-red-700 hover:bg-red-50">
                            Logout
                        </button>
                    </form>

                </div>

            @else

                {{-- Menu login dan register untuk pengguna yang belum login. --}}
                <div class="border-t border-[#E1D5C7] mt-4 pt-4 space-y-2">

                    <a href="{{ route('login') }}"
                       class="block px-4 py-3 text-sm text-[#5C5148] hover:bg-[#F0E9DF]">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="block px-4 py-3 text-sm font-semibold text-white bg-[#30251F] text-center hover:bg-[#604634]">
                        REGISTER
                    </a>

                </div>

            @endauth

        </div>
    </div>

</nav>
