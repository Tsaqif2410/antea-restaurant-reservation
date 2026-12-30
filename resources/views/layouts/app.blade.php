<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- Mengatur karakter dan tampilan responsif halaman. -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Token keamanan untuk melindungi request dari CSRF. -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Judul aplikasi. -->
        <title>ANTEA - Modern Casual Dining</title>

        <!-- Memuat font utama ANTEA. -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,500,600,700,400i,500i,600i,700i|manrope:400,500,600,700,800&display=swap" rel="stylesheet">

        <!-- Memuat aset CSS dan JavaScript melalui Vite. -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="antialiased bg-[#FAF7F2] text-[#30251F]">

        <!-- Container utama aplikasi. -->
        <div class="min-h-screen bg-[#FAF7F2]">

            <!-- Navigasi utama aplikasi. -->
            @include('layouts.navigation')

            <!-- Heading halaman jika tersedia. -->
            @isset($header)
                <header class="bg-white border-b border-[#E9E0D5]">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Area konten setiap halaman. -->
            <main class="min-h-[calc(100vh-64px)]">
                {{ $slot }}
            </main>

        </div>

        <!-- ====================================== -->
        <!-- GLOBAL SWEETALERT2 NOTIFICATIONS       -->
        <!-- ====================================== -->

        <script>
            document.addEventListener('DOMContentLoaded', function () {

                // Memastikan SweetAlert2 sudah tersedia.
                if (typeof window.Swal === 'undefined') {
                    console.error('SweetAlert2 belum berhasil dimuat.');
                    return;
                }

                // Notifikasi berhasil.
                @if (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: @json(session('success')),
                        confirmButtonColor: '#d97706'
                    });
                @endif

                // Notifikasi gagal.
                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan!',
                        text: @json(session('error')),
                        confirmButtonColor: '#d97706'
                    });
                @endif

                // Notifikasi peringatan.
                @if (session('warning'))
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: @json(session('warning')),
                        confirmButtonColor: '#d97706'
                    });
                @endif

                // Notifikasi informasi.
                @if (session('info'))
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: @json(session('info')),
                        confirmButtonColor: '#d97706'
                    });
                @endif

                // Notifikasi kesalahan validasi form.
                @if ($errors->any())
                    Swal.fire({
                        icon: 'error',
                        title: 'Periksa Kembali Data!',
                        text: @json($errors->all()).join('\n'),
                        confirmButtonColor: '#d97706'
                    });
                @endif

            });
        </script>

    </body>
</html>