<x-app-layout>
    {{-- Header halaman pada layout utama ANTEA --}}
    <x-slot name="header">
        <div>
            <p class="text-[10px] font-semibold uppercase tracking-[0.3em] text-[#B77B45]">
                ANTEA Management
            </p>
            <h2 class="mt-1 font-serif text-2xl font-semibold text-[#30251F]">
                Tambah Menu
            </h2>
        </div>
    </x-slot>

    {{-- Kontainer utama halaman tambah menu --}}
    <div class="min-h-screen bg-[#FAF7F2] py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            <!-- Page Heading: Judul dan deskripsi halaman -->
            <div class="mb-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#B77B45]">
                    Menu Management
                </p>

                <h1 class="mt-2 font-serif text-3xl font-semibold text-[#30251F]">
                    Tambahkan Menu Baru
                </h1>

                <p class="mt-2 text-sm text-[#8B8179]">
                    Lengkapi informasi makanan atau minuman yang akan ditampilkan pada restoran ANTEA.
                </p>
            </div>

            <!-- Form Card: Wadah utama formulir tambah menu -->
            <div class="overflow-hidden rounded-2xl border border-[#E7D8C8] bg-white shadow-sm">

                <!-- Card Header: Bagian judul formulir -->
                <div class="flex items-center gap-4 border-b border-[#E8DCCF] bg-[#30251F] px-6 py-6 text-white sm:px-8">

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D6A56D] text-[#30251F]">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#E9BD78]">
                            New Menu
                        </p>
                        <h3 class="mt-1 font-serif text-xl font-semibold">
                            Form Tambah Menu
                        </h3>
                        <p class="mt-1 text-xs text-[#E2D5C9]">
                            Masukkan informasi menu baru ANTEA.
                        </p>
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    <!-- Validation Errors: Menampilkan pesan jika validasi input gagal -->
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-[#F0C5C0] bg-[#FFF1EF] p-4 text-sm text-[#963F36]">
                            <div class="flex items-center gap-2 font-semibold">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                                </svg>
                                Periksa kembali data yang dimasukkan.
                            </div>

                            {{-- Mengulang seluruh pesan kesalahan validasi --}}
                            <ul class="mt-2 list-inside list-disc space-y-1 pl-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form mengirim data menu ke route admin.menus.store menggunakan POST --}}
                    <form action="{{ route('admin.menus.store') }}"
                          method="POST"
                          enctype="multipart/form-data">

                        {{-- Token keamanan CSRF untuk mencegah pengiriman formulir tidak sah --}}
                        @csrf

                        <!-- Basic Information: Bagian informasi dasar menu -->
                        <div class="mb-7">
                            <div class="mb-5 border-b border-[#E9DED2] pb-3">
                                <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                    Informasi Menu
                                </h4>
                                <p class="mt-1 text-xs text-[#9A8978]">
                                    Informasi dasar makanan atau minuman.
                                </p>
                            </div>

                            <!-- Menu Name: Input nama makanan atau minuman -->
                            <div class="mb-5">
                                <label for="name" class="mb-2 block text-sm font-semibold text-[#514236]">
                                    Nama Menu <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="Contoh: Grilled Chicken"
                                    class="w-full rounded-lg border border-[#DCCBB8] bg-[#FFFDFA] px-4 py-3 text-sm text-[#30251F] placeholder:text-[#B6A99B] focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"
                                    required
                                >
                            </div>

                            <!-- Category and Price: Input kategori dan harga menu -->
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                                {{-- Dropdown kategori yang datanya dikirim dari controller --}}
                                <div>
                                    <label for="category_id" class="mb-2 block text-sm font-semibold text-[#514236]">
                                        Kategori <span class="text-red-500">*</span>
                                    </label>

                                    <select
                                        id="category_id"
                                        name="category_id"
                                        class="w-full rounded-lg border border-[#DCCBB8] bg-[#FFFDFA] px-4 py-3 text-sm text-[#30251F] focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"
                                        required
                                    >
                                        <option value="">-- Pilih Kategori --</option>

                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Input harga menu dengan tipe angka --}}
                                <div>
                                    <label for="price" class="mb-2 block text-sm font-semibold text-[#514236]">
                                        Harga (Rp) <span class="text-red-500">*</span>
                                    </label>

                                    <div class="flex overflow-hidden rounded-lg border border-[#DCCBB8] bg-[#FFFDFA] focus-within:border-[#B77B45] focus-within:ring-2 focus-within:ring-[#D6A56D]/20">
                                        <span class="flex items-center border-r border-[#E7D8C8] bg-[#F8F0E6] px-4 text-sm font-semibold text-[#8D603A]">
                                            Rp
                                        </span>

                                        <input
                                            type="number"
                                            id="price"
                                            name="price"
                                            min="0"
                                            value="{{ old('price') }}"
                                            placeholder="Contoh: 45000"
                                            class="w-full border-0 bg-transparent px-4 py-3 text-sm text-[#30251F] placeholder:text-[#B6A99B] focus:ring-0"
                                            required
                                        >
                                    </div>
                                </div>

                            </div>

                            <!-- Description: Input deskripsi menu yang bersifat opsional -->
                            <div class="mt-5">
                                <label for="description" class="mb-2 block text-sm font-semibold text-[#514236]">
                                    Deskripsi Menu
                                </label>

                                <textarea
                                    id="description"
                                    name="description"
                                    rows="4"
                                    placeholder="Tuliskan deskripsi singkat mengenai menu..."
                                    class="w-full rounded-lg border border-[#DCCBB8] bg-[#FFFDFA] px-4 py-3 text-sm text-[#30251F] placeholder:text-[#B6A99B] focus:border-[#B77B45] focus:ring-2 focus:ring-[#D6A56D]/20"
                                >{{ old('description') }}</textarea>

                                <p class="mt-2 text-xs text-[#A69A8E]">
                                    Berikan deskripsi yang menarik agar pelanggan mengenal menu ini.
                                </p>
                            </div>
                        </div>

                        <!-- Image Upload: Bagian untuk mengunggah foto menu -->
                        <div class="mb-7">
                            <div class="mb-5 border-b border-[#E9DED2] pb-3">
                                <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                    Gambar Menu
                                </h4>
                                <p class="mt-1 text-xs text-[#9A8978]">
                                    Tambahkan foto untuk memperkenalkan menu kepada pelanggan.
                                </p>
                            </div>

                            {{-- Label digunakan sebagai area klik untuk memilih file gambar --}}
                            <label for="image" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-[#D6BFA7] bg-[#FFFBF5] px-5 py-9 text-center transition hover:border-[#B77B45] hover:bg-[#FCF4E9]">

                                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-[#F4E4D0] text-[#A96832]">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4-4a2 2 0 012.8 0l2.2 2.2 2.2-2.2a2 2 0 012.8 0L20 16M4 6h16a1 1 0 011 1v14H3V7a1 1 0 011-1zM12 10V3m-3 3l3-3 3 3"/>
                                    </svg>
                                </div>

                                <p class="mt-4 text-sm font-semibold text-[#514236]">
                                    Klik untuk memilih gambar menu
                                </p>

                                <p class="mt-1 text-xs text-[#9A8978]">
                                    Pilih gambar dari perangkat kamu.
                                </p>

                                <span class="mt-4 rounded-lg bg-[#F1E5D6] px-4 py-2 text-xs font-semibold text-[#8D603A]">
                                    Pilih File
                                </span>

                                {{-- Input file hanya menerima file gambar --}}
                                {{-- JavaScript menampilkan nama file yang dipilih --}}
                                <input
                                    type="file"
                                    id="image"
                                    name="image"
                                    accept="image/*"
                                    class="hidden"
                                    onchange="document.getElementById('image-name').textContent = this.files.length ? this.files[0].name : 'Belum ada gambar dipilih';"
                                >

                                {{-- Elemen untuk menampilkan nama file yang dipilih --}}
                                <p id="image-name" class="mt-3 text-xs text-[#A96832]">
                                    Belum ada gambar dipilih
                                </p>
                            </label>
                        </div>

                        <!-- Availability: Pengaturan ketersediaan menu -->
                        <div class="mb-8">
                            <div class="mb-5 border-b border-[#E9DED2] pb-3">
                                <h4 class="font-serif text-lg font-semibold text-[#30251F]">
                                    Status Menu
                                </h4>
                                <p class="mt-1 text-xs text-[#9A8978]">
                                    Atur apakah menu dapat dipesan pelanggan.
                                </p>
                            </div>

                            {{-- Checkbox menentukan apakah menu tersedia untuk pelanggan --}}
                            <label class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-[#B9D9BD] bg-[#F1F8F1] p-4">

                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#D6EED8] text-[#236638]">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>

                                    <div>
                                        <p class="text-sm font-semibold text-[#285B36]">
                                            Menu tersedia
                                        </p>
                                        <p class="mt-1 text-xs text-[#66836A]">
                                            Menu dapat ditampilkan dan dipilih pelanggan.
                                        </p>
                                    </div>
                                </div>

                                <input
                                    type="checkbox"
                                    name="is_available"
                                    value="1"
                                    {{ old('is_available', '1') ? 'checked' : '' }}
                                    class="h-5 w-5 rounded border-[#9BBE9F] text-[#397A47] focus:ring-[#397A47]"
                                >
                            </label>
                        </div>

                        <!-- Form Actions: Tombol kembali dan menyimpan menu -->
                        <div class="flex flex-col-reverse gap-3 border-t border-[#E9DED2] pt-6 sm:flex-row sm:items-center sm:justify-between">

                            {{-- Kembali ke halaman daftar menu admin --}}
                            <a href="{{ route('admin.menus.index') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#DCCBB8] bg-white px-5 py-3 text-sm font-semibold text-[#80614A] transition hover:bg-[#F8F0E6]">
                                <span>←</span>
                                Kembali
                            </a>

                            {{-- Mengirim formulir untuk menyimpan menu baru --}}
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-lg border border-[#D6A56D] bg-[#D6A56D] px-6 py-3 text-sm font-bold text-[#30251F] shadow-sm transition hover:bg-[#C28E53] hover:shadow-md"
                            >
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Menu
                            </button>

                        </div>

                    </form>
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
</x-app-layout>
