<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamPage;
use Illuminate\Http\Request;

class TeamPageController extends Controller
{
    public function edit()
    {
        $teamPage = TeamPage::query()->firstOrCreate(['id' => 1]);

        return view('admin.team_page.edit', compact('teamPage'));
    }

    public function update(Request $request)
    {
        $teamPage = TeamPage::query()->firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'hero_badge' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
        ]);

        $teamPage->update($validated);

        return redirect()
            ->route('admin.team_page.edit')
            ->with('success', 'Team page updated successfully.');
    }
}
