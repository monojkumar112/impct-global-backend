<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Models\TeamPage;

class TeamPageController extends Controller
{
    public function show()
    {
        $page = TeamPage::query()->first();
        $members = TeamMember::query()
            ->where('status', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (TeamMember $member) => $member->toApiArray())
            ->values();

        return response()->json([
            'hero' => $page ? $page->toApiArray() : [],
            'members' => $members,
        ]);
    }
}
