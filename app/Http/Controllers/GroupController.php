<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Group;
use App\Models\GroupMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GroupController extends Controller
{
    // Menampilkan semua komunitas
public function index()
{
    $groups = Group::with('game')
        ->withCount([
            'members as approved_members_count' => function ($query) {
                $query->where('status', 'approved');
            }
        ])
        ->latest()
        ->get();

    return view('communities.index', compact('groups'));
}
    // Menampilkan halaman buat grup
    public function create()
    {
        $games = Game::orderBy('name')->get();

        return view('communities.create', compact('games'));
    }

    // Menyimpan grup baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'id_games' => 'required|exists:games,id_games',
            'description' => 'required|string',
            'privacy' => 'required|in:public,private',
            'cover_images' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama komunitas wajib diisi.',
            'id_games.required' => 'Silakan pilih game.',
            'id_games.exists' => 'Game yang dipilih tidak ditemukan.',
            'description.required' => 'Deskripsi komunitas wajib diisi.',
            'privacy.required' => 'Silakan pilih privasi komunitas.',
            'cover_images.image' => 'File cover harus berupa gambar.',
            'cover_images.max' => 'Ukuran cover maksimal 2 MB.',
        ]);

        DB::transaction(function () use ($request, $validated) {

            $coverPath = null;

            if ($request->hasFile('cover_images')) {
                $coverPath = $request->file('cover_images')
                    ->store('groups', 'public');
            }

            $group = Group::create([
                'id_games' => $validated['id_games'],
                'id_creator' => Auth::id(),
                'name' => $validated['name'],
                'description' => $validated['description'],
                'cover_images' => $coverPath,
                'privacy' => $validated['privacy'],
            ]);

            GroupMember::create([
                'id_groups' => $group->id_groups,
                'id_users' => Auth::id(),
                'role' => 'owner',
                'status' => 'approved',
            ]);
        });

        return redirect('/komunitas')
            ->with('success', 'Komunitas berhasil dibuat!');
    }
    // Menampilkan komunitas yang diikuti pengguna
// Menampilkan komunitas yang diikuti pengguna
public function myGroups()
{
    $groups = Group::with('game')
        ->with([
            'members' => function ($query) {
                $query->where('id_users', Auth::id())
                      ->where('status', 'approved');
            }
        ])
        ->withCount([
            'members as approved_members_count' => function ($query) {
                $query->where('status', 'approved');
            }
        ])
        ->whereHas('members', function ($query) {
            $query->where('id_users', Auth::id())
                  ->where('status', 'approved');
        })
        ->latest()
        ->get();

    return view('communities.my-group', compact('groups'));
}

// Menampilkan detail komunitas

// Menampilkan detail komunitas



public function show($id)
{
    $group = Group::with('game')
        ->withCount([
            'members as approved_members_count' => function ($query) {
                $query->where('status', 'approved');
            },
        ])
        ->findOrFail($id);

    $membership = null;

    if (Auth::check()) {
        $membership = GroupMember::where('id_groups', $group->id_groups)
            ->where('id_users', Auth::id())
            ->first();
    }
    $pendingMembers = collect();

if (
    $membership &&
    $membership->status === 'approved' &&
    in_array($membership->role, ['owner', 'admin'])
) {
    $pendingMembers = GroupMember::where('id_groups', $group->id_groups)
        ->where('status', 'pending')
        ->with('user')
        ->latest()
        ->get();
}

    // Komunitas public bisa dilihat semua orang.
    // Komunitas private hanya bisa dilihat anggota approved.
    $canViewContent = $group->privacy === 'public'
        || ($membership && $membership->status === 'approved');

    if ($canViewContent) {
        $group->load([
            'posts' => function ($query) {
                $query->where('status', 'approved')
                    ->with(['user', 'comments.user'])
                    ->withCount(['likes', 'comments'])
                    ->latest();
            },
            'members' => function ($query) {
                $query->where('status', 'approved')
                    ->with('user');
            },
        ]);
    } else {
        // Jangan kirim data postingan dan anggota ke pengunjung.
        $group->setRelation('posts', collect());
        $group->setRelation('members', collect());
    }

   return view('communities.show', compact(
    'group',
    'membership',
    'canViewContent',
    'pendingMembers'
    ));
    
}




// Bergabung dengan komunitas
public function join($id)
{
    $group = Group::findOrFail($id);

    $existingMember = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_users', Auth::id())
        ->first();

    if ($existingMember) {
        return back()->with('info', 'Kamu sudah terdaftar di komunitas ini.');
    }

    GroupMember::create([
        'id_groups' => $group->id_groups,
        'id_users' => Auth::id(),
        'role' => 'member',
        'status' => $group->privacy === 'private' ? 'pending' : 'approved',
    ]);

    return back()->with(
        'success',
        $group->privacy === 'private'
            ? 'Permintaan bergabung berhasil dikirim!'
            : 'Berhasil bergabung dengan komunitas!'
    );
}

// Mengubah role anggota komunitas
public function updateRole(Request $request, $id, $memberId)
{
    $group = Group::findOrFail($id);

    // Pastikan pengguna yang melakukan aksi adalah owner
    $currentMember = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_users', Auth::id())
        ->where('status', 'approved')
        ->first();

    if (!$currentMember || $currentMember->role !== 'owner') {
        abort(403, 'Hanya owner yang dapat mengubah role anggota.');
    }

    $request->validate([
        'role' => 'required|in:admin,member',
    ]);

    $member = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_group_members', $memberId)
        ->where('status', 'approved')
        ->firstOrFail();

    // Owner tidak boleh diubah role-nya
    if ($member->role === 'owner') {
        return back()->with('info', 'Role owner tidak dapat diubah.');
    }

    $member->update([
        'role' => $request->role,
    ]);

    return back()->with('success', 'Role anggota berhasil diperbarui.');
}

// Mengeluarkan anggota dari komunitas
public function removeMember($id, $memberId)
{
    $group = Group::findOrFail($id);

    // Pastikan pengguna yang melakukan aksi adalah owner
    $currentMember = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_users', Auth::id())
        ->where('status', 'approved')
        ->first();

    if (!$currentMember || $currentMember->role !== 'owner') {
        abort(403, 'Hanya owner yang dapat mengeluarkan anggota.');
    }

    // Cari anggota yang akan dikeluarkan
    $member = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_group_members', $memberId)
        ->where('status', 'approved')
        ->firstOrFail();

    // Owner tidak boleh mengeluarkan dirinya sendiri
    if ($member->role === 'owner') {
        return back()->with('info', 'Owner tidak dapat dikeluarkan.');
    }

    $member->delete();

    return back()->with('success', 'Anggota berhasil dikeluarkan dari komunitas.');
}

// Mengeluarkan anggota dari komunitas

// Menyetujui permintaan bergabung
public function approveMember($id, $memberId)
{
    $group = Group::findOrFail($id);

    $currentMember = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_users', Auth::id())
        ->where('status', 'approved')
        ->first();

    if (!$currentMember || !in_array($currentMember->role, ['owner', 'admin'])) {
        abort(403, 'Hanya Owner atau Admin yang dapat menyetujui anggota.');
    }

    $member = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_group_members', $memberId)
        ->where('status', 'pending')
        ->firstOrFail();

    $member->update([
        'status' => 'approved',
    ]);

    return back()->with('success', 'Permintaan anggota berhasil disetujui.');
}


// Menolak permintaan bergabung
public function rejectMember($id, $memberId)
{
    $group = Group::findOrFail($id);

    $currentMember = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_users', Auth::id())
        ->where('status', 'approved')
        ->first();

    if (!$currentMember || !in_array($currentMember->role, ['owner', 'admin'])) {
        abort(403, 'Hanya Owner atau Admin yang dapat menolak anggota.');
    }

    $member = GroupMember::where('id_groups', $group->id_groups)
        ->where('id_group_members', $memberId)
        ->where('status', 'pending')
        ->firstOrFail();

    $member->update([
        'status' => 'rejected',
    ]);

    return back()->with('success', 'Permintaan anggota berhasil ditolak.');
}

}
