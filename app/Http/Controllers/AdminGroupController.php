<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;

class AdminGroupController extends Controller
{
    public function index()
    {
        $groups = Group::with(['game', 'creator'])
            ->withCount([
                'members as approved_members_count' => function ($query) {
                    $query->where('status', 'approved');
                }
            ])
            ->latest()
            ->get();

        $statistics = [
            'total' => Group::count(),
            'public' => Group::where('privacy', 'public')->count(),
            'private' => Group::where('privacy', 'private')->count(),
            'pending' => GroupMember::where('status', 'pending')->count(),
        ];

        return view('admin.groups', compact('groups', 'statistics'));
    }
}
