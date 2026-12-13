<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupPost;
use App\Models\PostComment;
use App\Models\PostLike;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\GroupMember;
class PostController extends Controller
{
    // Memeriksa akses pengguna ke postingan grup private
private function ensureCanAccessPost(GroupPost $post)
{
    $group = $post->group;

    if (!$group) {
        abort(404);
    }

    // Grup public tetap bisa diakses
    if ($group->privacy !== 'private') {
        return;
    }

    // Grup private hanya untuk anggota yang disetujui
    $isMember = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_users', Auth::id())
        ->where('status', 'approved')
        ->exists();

    if (!$isMember) {
        abort(403, 'Kamu bukan anggota grup ini.');
    }
}

// Mengedit postingan
public function update(Request $request, $id)
{
    $post = GroupPost::findOrFail($id);
    $this->ensureCanAccessPost($post);
    

    // Pastikan postingan milik pengguna yang login
    if ((int) $post->id_users !== (int) Auth::id()) {
        abort(403, 'Kamu tidak memiliki izin mengedit postingan ini.');
    }

    $validated = $request->validate([
        'content' => 'required|string|max:5000',
    ]);

    $post->update([
        'content' => $validated['content'],
    ]);

    return back()->with('success', 'Postingan berhasil diperbarui!');
}


// Menghapus postingan
public function destroy($id)
{
    $post = GroupPost::findOrFail($id);
    $this->ensureCanAccessPost($post);

    // Pastikan postingan milik pengguna yang login
    if ((int) $post->id_users !== (int) Auth::id()) {
        abort(403, 'Kamu tidak memiliki izin menghapus postingan ini.');
    }

    // Hapus komentar dan like terkait
    PostComment::where('id_group_posts', $post->id_group_posts)->delete();

    PostLike::where('id_group_posts', $post->id_group_posts)->delete();

    // Hapus gambar jika ada
    if ($post->image) {
        \Illuminate\Support\Facades\Storage::disk('public')->delete($post->image);
    }

    $post->delete();

    return back()->with('success', 'Postingan berhasil dihapus!');
}
    // Membuat postingan
   // Membuat postingan
public function store(Request $request, $id)
{
    $group = Group::findOrFail($id);

    // Periksa keanggotaan jika grup bersifat private
    if ($group->privacy === 'private') {
        $isMember = GroupMember::where('id_groups', $group->id_groups)
            ->where('id_users', Auth::id())
            ->where('status', 'approved')
            ->exists();

        if (!$isMember) {
            abort(403, 'Kamu harus menjadi anggota grup untuk membuat postingan.');
        }
    }

    $validated = $request->validate([
        'content' => 'required|string|max:5000',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $imagePath = null;

    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('posts', 'public');
    }

    GroupPost::create([
        'id_groups' => $group->id_groups,
        'id_users' => Auth::id(),
        'content' => $validated['content'],
        'image' => $imagePath,
        'status' => 'approved',
    ]);

    return back()->with('success', 'Postingan berhasil dibuat!');
}

    // Like dan unlike postingan
    
public function toggleLike($id)
{
    $post = GroupPost::findOrFail($id);
$this->ensureCanAccessPost($post);
    $like = PostLike::where('id_group_posts', $post->id_group_posts)
        ->where('id_users', Auth::id())
        ->first();

    if ($like) {
        $like->delete();
        $isLiked = false;
    } else {
        PostLike::create([
            'id_group_posts' => $post->id_group_posts,
            'id_users' => Auth::id(),
        ]);

        $isLiked = true;
    }

    $likesCount = $post->likes()->count();

    if (request()->expectsJson()) {
        return response()->json([
            'success' => true,
            'liked' => $isLiked,
            'likes_count' => $likesCount,
        ]);
    }

    return back()->with('success', $isLiked
        ? 'Postingan berhasil disukai.'
        : 'Like dibatalkan.'
    );
}


    // Menambahkan komentar
    public function comment(Request $request, $id)
    {
        $post = GroupPost::findOrFail($id);
$this->ensureCanAccessPost($post);
        $validated = $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        PostComment::create([
            'id_group_posts' => $post->id_group_posts,
            'id_users' => Auth::id(),
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    // Menghapus komentar milik sendiri
    public function destroyComment($id)
    {
        $comment = PostComment::findOrFail($id);
        $post = GroupPost::findOrFail($comment->id_group_posts);

$this->ensureCanAccessPost($post);

        if ((int) $comment->id_users !== (int) Auth::id()) {
            abort(403, 'Kamu tidak memiliki izin menghapus komentar ini.');
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus!');
    }
}
