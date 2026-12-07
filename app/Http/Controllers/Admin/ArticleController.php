<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::latest()->get();

        return view('admin.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'ringkasan' => 'required|string',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Draft,Terbit',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);

        if ($request->hasFile('gambar')) {
            $folder = public_path('uploads/articles');

            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaFile = Str::uuid() . '.' .
                $request->file('gambar')->extension();

            $request->file('gambar')->move($folder, $namaFile);

            $validated['gambar'] = 'uploads/articles/' . $namaFile;
        }

        Article::create($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function show(Article $article)
    {
        return view('admin.articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'ringkasan' => 'required|string',
            'konten' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Draft,Terbit',
        ]);

        $validated['slug'] = Str::slug($validated['judul']);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($article->gambar);

            $folder = public_path('uploads/articles');

            if (!file_exists($folder)) {
                mkdir($folder, 0755, true);
            }

            $namaFile = Str::uuid() . '.' .
                $request->file('gambar')->extension();

            $request->file('gambar')->move($folder, $namaFile);

            $validated['gambar'] = 'uploads/articles/' . $namaFile;
        }

        $article->update($validated);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $this->hapusGambar($article->gambar);

        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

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
        } elseif (str_starts_with($gambar, 'articles/')) {
            Storage::disk('public')->delete($gambar);
        }
    }
}
