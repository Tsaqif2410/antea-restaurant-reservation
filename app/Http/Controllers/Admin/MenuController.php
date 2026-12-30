<?php

namespace App\Http\Controllers\Admin;

// Import Controller utama dan Model yang digunakan.
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;

// Import fasilitas Laravel.
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Admin Menu Controller
|--------------------------------------------------------------------------
| Controller ini menangani pengelolaan data menu restoran oleh admin,
| meliputi menampilkan, menambahkan, mengedit, memperbarui,
| mengunggah gambar, dan menghapus menu.
*/

class MenuController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menu Index
    |--------------------------------------------------------------------------
    | Mengambil seluruh data menu beserta kategori masing-masing.
    */

    public function index()
    {
        // Mengambil data menu beserta relasi kategori.
        $menus = Menu::with('category')->latest()->get();

        // Mengirim data menu ke halaman daftar menu admin.
        return view('admin.menus.index', compact('menus'));
    }

    /*
    |--------------------------------------------------------------------------
    | Create Menu
    |--------------------------------------------------------------------------
    | Menampilkan formulir penambahan menu baru.
    */

    public function create()
    {
        // Mengambil seluruh kategori dan mengurutkannya berdasarkan nama.
        $categories = Category::orderBy('name')->get();

        // Mengirim data kategori ke formulir tambah menu.
        return view('admin.menus.create', compact('categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | Store Menu
    |--------------------------------------------------------------------------
    | Memvalidasi dan menyimpan data menu baru ke database.
    | Jika terdapat gambar, file akan disimpan pada storage public.
    */

    public function store(Request $request)
    {
        // Memvalidasi data yang dikirim melalui formulir tambah menu.
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'required|boolean',
        ]);

        // Memeriksa apakah admin mengunggah gambar menu.
        if ($request->hasFile('image')) {

            // Menyimpan gambar ke folder menus pada disk public.
            // Path gambar disimpan ke dalam data menu.
            $validated['image'] = $request->file('image')
                ->store('menus', 'public');
        }

        // Membuat dan menyimpan data menu baru ke database.
        Menu::create($validated);

        // Kembali ke daftar menu dengan pesan keberhasilan.
        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    /*
    |--------------------------------------------------------------------------
    | Edit Menu
    |--------------------------------------------------------------------------
    | Menampilkan formulir untuk mengubah data menu yang dipilih.
    */

    public function edit(Menu $menu)
    {
        // Mengambil daftar kategori untuk pilihan pada formulir edit.
        $categories = Category::orderBy('name')->get();

        // Mengirim data menu dan kategori ke halaman edit.
        return view('admin.menus.edit', compact('menu', 'categories'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Menu
    |--------------------------------------------------------------------------
    | Memvalidasi dan memperbarui data menu.
    | Jika gambar diganti, gambar lama akan dihapus
    | sebelum gambar baru disimpan.
    */

    public function update(Request $request, Menu $menu)
    {
        // Memvalidasi data yang dikirim melalui formulir edit.
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'is_available' => 'required|boolean',
        ]);

        // Memeriksa apakah admin mengunggah gambar pengganti.
        if ($request->hasFile('image')) {

            // Menghapus gambar lama jika sebelumnya sudah tersedia.
            if ($menu->image) {
                Storage::disk('public')->delete($menu->image);
            }

            // Menyimpan gambar baru ke folder menus pada disk public.
            $validated['image'] = $request->file('image')
                ->store('menus', 'public');
        }

        // Memperbarui data menu berdasarkan input yang sudah divalidasi.
        $menu->update($validated);

        // Kembali ke daftar menu dengan pesan keberhasilan.
        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    /*
    |--------------------------------------------------------------------------
    | Delete Menu
    |--------------------------------------------------------------------------
    | Menghapus data menu dari database beserta file gambarnya
    | apabila menu tersebut memiliki gambar.
    */

    public function destroy(Menu $menu)
    {
        // Memeriksa apakah menu memiliki gambar.
        if ($menu->image) {

            // Menghapus file gambar dari penyimpanan public.
            Storage::disk('public')->delete($menu->image);
        }

        // Menghapus data menu dari database.
        $menu->delete();

        // Kembali ke daftar menu dengan pesan keberhasilan.
        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
