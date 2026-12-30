<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <!-- Mengatur karakter dan tampilan responsif halaman. -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Token keamanan untuk melindungi request dari CSRF. -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <!-- Menentukan judul halaman aplikasi. -->
        <title>ANTEA - Modern Casual Dining</title>

        <!-- Memuat font Figtree dari Bunny Fonts. -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Memuat file CSS dan JavaScript melalui Laravel Vite. -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans antialiased bg-gray-50 text-gray-800">

        <!-- Container utama dengan tinggi minimal satu layar. -->
        <div class="min-h-screen bg-gray-50">

            <!-- Memanggil komponen navigasi dari layouts/navigation.blade.php. -->
            @include('layouts.navigation')

            <!-- Menampilkan heading halaman jika variabel header tersedia. -->
            @isset($header)
                <header class="bg-white border-b border-gray-200">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Area utama untuk menampilkan konten setiap halaman. -->
            <main class="min-h-[calc(100vh-64px)]">
                {{ $slot }}
            </main>

        </div>

        <!-- ====================================== -->
        <!-- GLOBAL SWEETALERT2 NOTIFICATIONS       -->
        <!-- ====================================== -->

        <!-- Menjalankan notifikasi setelah halaman selesai dimuat. -->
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
