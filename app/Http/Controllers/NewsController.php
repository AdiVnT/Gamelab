<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    // Menampilkan daftar berita milik Newstator
    public function index()
    {
        abort_unless(Auth::user()->role === 'newstator', 403);

        $authorId = Auth::user()->id_users;

        $news = DB::table('news')
            ->leftJoin('games', 'news.id_games', '=', 'games.id_games')
            ->where('news.id_author', $authorId)
            ->select('news.*', 'games.name as game_name')
            ->latest('news.created_at')
            ->get();

        $statistics = [
            'total' => $news->count(),
            'published' => $news->where('status', 'published')->count(),
            'draft' => $news->where('status', 'draft')->count(),
        ];

        return view('newstator.index', compact('news', 'statistics'));
    }

    // Menampilkan halaman buat berita
    public function create()
    {
        abort_unless(Auth::user()->role === 'newstator', 403);

        $games = DB::table('games')
            ->orderBy('name')
            ->get();

        return view('newstator.create', compact('games'));
    }

    // Menyimpan berita baru
    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'newstator', 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'id_games' => 'required|exists:games,id_games',
            'content' => 'required|string',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Membuat slug dari judul berita
        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $number = 1;

        while (DB::table('news')->where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $number;
            $number++;
        }

        // Menyimpan thumbnail jika ada
        $thumbnailPath = null;

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('news/thumbnails', 'public');
        }

        // Memasukkan berita ke database
        DB::table('news')->insert([
            'id_games' => $validated['id_games'],
            'id_author' => Auth::user()->id_users,
            'title' => $validated['title'],
            'slug' => $slug,
            'thumbnail' => $thumbnailPath,
            'content' => $validated['content'],
            'status' => $validated['status'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('newstator.index')
            ->with('success', 'Berita berhasil disimpan.');
    }

    // Menampilkan halaman edit berita
public function edit($id)
{
    abort_unless(Auth::user()->role === 'newstator', 403);

    // Ambil berita milik Newstator yang sedang login
    $news = DB::table('news')
        ->where('id_news', $id)
        ->where('id_author', Auth::user()->id_users)
        ->first();

    abort_if(!$news, 404);

    // Ambil daftar game
    $games = DB::table('games')
        ->orderBy('name')
        ->get();

    return view('newstator.edit', compact('news', 'games'));
}

// Memperbarui berita
public function update(Request $request, $id)
{
    abort_unless(Auth::user()->role === 'newstator', 403);

    // Pastikan berita milik Newstator yang sedang login
    $news = DB::table('news')
        ->where('id_news', $id)
        ->where('id_author', Auth::user()->id_users)
        ->first();

    abort_if(!$news, 404);

    // Validasi data
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'id_games' => 'required|exists:games,id_games',
        'content' => 'required|string',
        'status' => 'required|in:draft,published',
        'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    // Buat slug baru dari judul
    $slug = Str::slug($validated['title']);
    $originalSlug = $slug;
    $number = 1;

    while (
        DB::table('news')
            ->where('slug', $slug)
            ->where('id_news', '!=', $id)
            ->exists()
    ) {
        $slug = $originalSlug . '-' . $number;
        $number++;
    }

    // Siapkan data yang akan diperbarui
    $thumbnailPath = $news->thumbnail;

    // Jika ada thumbnail baru
    if ($request->hasFile('thumbnail')) {
        $thumbnailPath = $request->file('thumbnail')
            ->store('news/thumbnails', 'public');
    }

    DB::table('news')
        ->where('id_news', $id)
        ->update([
            'id_games' => $validated['id_games'],
            'title' => $validated['title'],
            'slug' => $slug,
            'thumbnail' => $thumbnailPath,
            'content' => $validated['content'],
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);

    // Hapus thumbnail lama jika diganti
    if ($request->hasFile('thumbnail') && $news->thumbnail) {
        Storage::disk('public')->delete($news->thumbnail);
    }

    return redirect()
        ->route('newstator.index')
        ->with('success', 'Berita berhasil diperbarui.');
}
// Menampilkan detail berita
public function show($id)
{
    $news = DB::table('news')
        ->leftJoin('games', 'news.id_games', '=', 'games.id_games')
        ->leftJoin('users', 'news.id_author', '=', 'users.id_users')
        ->where('news.id_news', $id)
        ->select(
            'news.*',
            'games.name as game_name',
            'users.username as author_name'
        )
        ->first();

    abort_if(!$news, 404);

    // Draft hanya boleh dilihat oleh pembuatnya
    if ($news->status === 'draft') {
        abort_unless(
            Auth::check()
            && Auth::user()->role === 'newstator'
            && Auth::user()->id_users == $news->id_author,
            404
        );
    }

    $relatedNews = DB::table('news')
    ->leftJoin('games', 'news.id_games', '=', 'games.id_games')
    ->where('news.status', 'published')
    ->where('news.id_news', '!=', $news->id_news)
    ->where('news.id_games', $news->id_games)
    ->select('news.*', 'games.name as game_name')
    ->latest('news.created_at')
    ->take(3)
    ->get();

return view('news.show', compact('news', 'relatedNews'));
}

// Menampilkan berita publik
public function publicIndex()
{
    $news = DB::table('news')
        ->leftJoin('games', 'news.id_games', '=', 'games.id_games')
        ->leftJoin('users', 'news.id_author', '=', 'users.id_users')
        ->where('news.status', 'published')
        ->select(
            'news.*',
            'games.name as game_name',
            'users.username as author_name'
        )
        ->latest('news.created_at')
        ->get();

    // Ambil kategori game yang memiliki berita Published
    $games = DB::table('news')
        ->join('games', 'news.id_games', '=', 'games.id_games')
        ->where('news.status', 'published')
        ->select('games.id_games', 'games.name')
        ->distinct()
        ->orderBy('games.name')
        ->get();

    return view('news.index', compact('news', 'games'));
}

// Menghapus berita
public function destroy($id)
{
    abort_unless(Auth::user()->role === 'newstator', 403);

    // Pastikan berita milik Newstator yang sedang login
    $news = DB::table('news')
        ->where('id_news', $id)
        ->where('id_author', Auth::user()->id_users)
        ->first();

    abort_if(!$news, 404);

    // Hapus thumbnail dari storage jika ada
    if ($news->thumbnail) {
        Storage::disk('public')->delete($news->thumbnail);
    }

    // Hapus data berita dari database
    DB::table('news')
        ->where('id_news', $id)
        ->delete();

    return redirect()
        ->route('newstator.index')
        ->with('success', 'Berita berhasil dihapus.');
}
}