<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    // Menampilkan seluruh menu
    public function index()
    {
        $menus = Menu::latest()->get();

        return view('admin.menus.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create()
    {
        return view('admin.menus.create');
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'ukuran' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['gambar'] = $this->simpanGambar($request);

        Menu::create($validated);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Menampilkan form edit menu
    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    // Memperbarui menu
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'nama_menu' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'required|string',
            'ukuran' => 'required|string|max:255',
            'status' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($menu->gambar);
            $validated['gambar'] = $this->simpanGambar($request);
        }

        $menu->update($validated);

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // Menghapus menu
    public function destroy(Menu $menu)
    {
        $this->hapusGambar($menu->gambar);

        $menu->delete();

        return redirect()
            ->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    // Menyimpan gambar ke folder public/uploads/menus
    private function simpanGambar(Request $request)
    {
        $folder = public_path('uploads/menus');

        if (!file_exists($folder)) {
            mkdir($folder, 0755, true);
        }

        $namaFile = Str::uuid() . '.' .
            $request->file('gambar')->extension();

        $request->file('gambar')->move($folder, $namaFile);

        return 'uploads/menus/' . $namaFile;
    }

    // Menghapus gambar baru maupun gambar lama
    private function hapusGambar($gambar)
    {
        if (!$gambar) {
            return;
        }

        if (str_starts_with($gambar, 'uploads/')) {
            $path = public_path($gambar);

            if (is_file($path)) {
                unlink($path);
            }
        } elseif (str_starts_with($gambar, 'menus/')) {
            Storage::disk('public')->delete($gambar);
        }
    }
}
