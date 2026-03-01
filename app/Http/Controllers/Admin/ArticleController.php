<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Announcement;
use App\Models\Potential;
use App\Models\GovernmentStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'articles_count' => Article::count(),
            'announcements_count' => Announcement::count(),
            'potentials_count' => Potential::count(),
            'government_count' => GovernmentStructure::count(),
        ]);
    }

    public function index()
    {
        return view('admin.articles.index', [
            'articles' => Article::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('admin.articles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'slug' => 'required|string|unique:articles',
            'is_published' => 'nullable|in:0,1',
        ], [
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp',
            'image.max' => 'Ukuran gambar maksimal 5MB',
            'slug.unique' => 'Slug sudah digunakan, gunakan yang lain',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();

            $file->move(public_path('storage/articles'), $filename);

            $validated['image_url'] = 'storage/articles/' . $filename;
        }

        $validated['is_published'] = (bool) ($validated['is_published'] ?? false);
        Article::create($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', [
            'article' => $article,
        ]);
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'slug' => 'required|string|unique:articles,slug,' . $article->id,
            'is_published' => 'nullable|in:0,1',
        ], [
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp',
            'image.max' => 'Ukuran gambar maksimal 5MB',
            'slug.unique' => 'Slug sudah digunakan, gunakan yang lain',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            // Hapus file lama
            if ($article->image_url && Storage::disk('public')->exists($article->image_url)) {
                Storage::disk('public')->delete($article->image_url);
            }
            $path = $request->file('image')->store('articles', 'public');
            $validated['image_url'] = $path;
        }

        $validated['is_published'] = (bool) ($validated['is_published'] ?? false);
        $article->update($validated);

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil diperbarui');
    }

    public function destroy(Article $article)
    {
        // Hapus file gambar
        if ($article->image_url && Storage::disk('public')->exists($article->image_url)) {
            Storage::disk('public')->delete($article->image_url);
        }
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil dihapus');
    }
}
