<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <!-- Pengaturan dasar halaman. -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ANTEA') }} - Welcome</title>

    <!-- Font utama ANTEA. -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,700,400i,500i,600i,700i|manrope:400,500,600,700,800&display=swap" rel="stylesheet">

    <!-- Memuat CSS dan JavaScript melalui Vite. -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-[#FAF7F2] text-[#30251F]">

    <!-- Container utama dengan layout dua kolom. -->
    <div class="min-h-screen flex bg-[#FAF7F2]">

        <!-- ====================================== -->
        <!-- SISI KIRI: VISUAL RESTORAN             -->
        <!-- ====================================== -->

        <div class="hidden lg:flex lg:w-1/2 relative min-h-screen overflow-hidden">

            <!-- Gambar latar restoran. -->
            <img
                src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=85"
                alt="ANTEA Restaurant Dining"
                class="absolute inset-0 w-full h-full object-cover"
            >

            <!-- Overlay untuk menjaga keterbacaan teks. -->
            <div class="absolute inset-0 bg-[#241B16]/65"></div>

            <!-- Identitas dan informasi restoran. -->
            <div class="relative z-10 flex flex-col justify-between w-full p-12 xl:p-16 text-white">

                <!-- Logo ANTEA. -->
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-[#D6A56D] flex items-center justify-center">
                        <span class="font-serif text-3xl text-[#30251F]">A</span>
                    </div>

                    <div>
                        <h1 class="font-serif text-2xl tracking-wide">
                            ANTEA
                        </h1>

                        <p class="text-[9px] tracking-[0.25em] text-[#D6A56D] uppercase">
                            Modern Casual Dining
                        </p>
                    </div>
                </a>

                <!-- Pesan utama restoran. -->
                <div class="max-w-lg">
                    <p class="text-[#D6A56D] text-xs tracking-[0.35em] uppercase mb-5">
                        Welcome to ANTEA
                    </p>

                    <h2 class="font-serif text-5xl xl:text-6xl leading-tight mb-6">
                        Good Food,<br>
                        <span class="italic text-[#D6A56D]">
                            Great Moments.
                        </span>
                    </h2>

                    <p class="text-gray-200 text-sm leading-7 max-w-md">
                        Nikmati pengalaman bersantap yang istimewa,
                        suasana hangat, dan momen berharga bersama
                        orang-orang terdekat.
                    </p>

                    <div class="w-20 h-px bg-[#D6A56D] mt-8"></div>
                </div>

                <!-- Footer sisi visual. -->
                <div class="flex justify-between items-center text-xs text-gray-300">
                    <p>© {{ date('Y') }} ANTEA Restaurant.</p>

                    <p class="tracking-widest uppercase">
                        A Place for Memorable Dining
                    </p>
                </div>

            </div>
        </div>

        <!-- ====================================== -->
        <!-- SISI KANAN: FORM AUTENTIKASI           -->
        <!-- ====================================== -->

        <div class="w-full lg:w-1/2 min-h-screen flex flex-col justify-center items-center px-6 py-10 sm:px-12 lg:px-16 xl:px-24">

            <!-- Logo untuk perangkat mobile. -->
            <div class="lg:hidden mb-10 text-center">
                <a href="{{ route('home') }}" class="inline-flex flex-col items-center">

                    <div class="w-12 h-12 bg-[#30251F] flex items-center justify-center mb-2">
                        <span class="font-serif text-3xl text-[#D6A56D]">A</span>
                    </div>

                    <h1 class="font-serif text-2xl text-[#30251F] tracking-widest">
                        ANTEA
                    </h1>

                    <p class="text-[9px] tracking-[0.25em] text-[#A27A52] uppercase">
                        Modern Casual Dining
                    </p>

                </a>
            </div>

            <!-- Area konten Login atau Register. -->
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>

            <!-- Tautan kembali ke halaman utama. -->
            <div class="mt-10 text-center">
                <a href="{{ route('home') }}"
                   class="text-xs text-[#806F62] hover:text-[#B77B45] transition duration-300 tracking-wide">
                    ← Back to ANTEA Homepage
                </a>
            </div>

            <!-- Footer perangkat mobile. -->
            <p class="lg:hidden text-[10px] text-[#A39487] mt-8 tracking-wider">
                © {{ date('Y') }} ANTEA Restaurant
            </p>

        </div>

    </div>

</body>
</html>