<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Group;
use App\Models\GroupPost;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // STATISTIK DASHBOARD
        $statistics = [
            'users' => User::count(),
            'groups' => Group::count(),
            'posts' => GroupPost::count(),
            'news' => 128,
        ];

        // KOMUNITAS TERBARU
        $communities = Group::with(['game', 'creator'])
            ->withCount([
                'members as approved_members_count' => function ($query) {
                    $query->where('status', 'approved');
                }
            ])
            ->latest()
            ->take(3)
            ->get()
            ->map(function ($group) {
                return [
                    'name' => $group->name,
                    'game' => $group->game?->name ?? 'Game tidak diketahui',
                    'members' => number_format(
                        $group->approved_members_count,
                        0,
                        ',',
                        '.'
                    ) . ' anggota',
                    'growth' => 'Pemilik: ' . ($group->creator?->username ?? 'Tidak diketahui'),
                ];
            });

        // AKTIVITAS PENGGUNA BARU
        $userActivities = User::latest()
            ->take(5)
            ->get()
            ->map(function ($user) {
                return [
                    'initials' => strtoupper(substr($user->username, 0, 2)),
                    'title' => 'Pengguna baru bergabung',
                    'detail' => $user->username . ' membuat akun baru',
                    'created_at' => $user->created_at,
                ];
            });

        // AKTIVITAS KOMUNITAS BARU
        $groupActivities = Group::latest()
            ->take(5)
            ->get()
            ->map(function ($group) {
                return [
                    'initials' => strtoupper(substr($group->name, 0, 2)),
                    'title' => 'Komunitas baru dibuat',
                    'detail' => $group->name . ' membuat komunitas baru',
                    'created_at' => $group->created_at,
                ];
            });

        // AKTIVITAS POSTINGAN BARU
        $postActivities = GroupPost::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($post) {
                $username = $post->user?->username ?? 'Pengguna';

                return [
                    'initials' => strtoupper(substr($username, 0, 2)),
                    'title' => 'Postingan baru dibuat',
                    'detail' => $username . ' membuat postingan baru',
                    'created_at' => $post->created_at,
                ];
            });

        // GABUNGKAN SEMUA AKTIVITAS
        $activities = $userActivities
            ->concat($groupActivities)
            ->concat($postActivities)
            ->sortByDesc('created_at')
            ->take(5)
            ->map(function ($activity) {
                $activity['time'] = $activity['created_at']
                    ? $activity['created_at']->diffForHumans()
                    : '-';

                unset($activity['created_at']);

                return $activity;
            })
            ->values();

        return view('admin.index', compact(
            'statistics',
            'communities',
            'activities'
        ));
    }
}
