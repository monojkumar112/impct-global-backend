<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{
    public function __construct(
        protected ImageUploadService $imageUploadService
    ) {
    }

    public function index()
    {
        $members = TeamMember::orderBy('sort_order')->latest()->get();

        return view('admin.team_members.index', compact('members'));
    }

    public function create()
    {
        return view('admin.team_members.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateMember($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->imageUploadService->upload(
                $request->file('image'),
                'uploads/team'
            );
        }

        $validated['status'] = $validated['status'] ?? 1;
        $validated['initials'] = $validated['initials'] ?: $this->makeInitials($validated['name']);

        TeamMember::create($validated);

        return redirect()
            ->route('admin.team_members.index')
            ->with('success', 'Team member created successfully.');
    }

    public function edit(TeamMember $team_member)
    {
        return view('admin.team_members.edit', ['member' => $team_member]);
    }

    public function update(Request $request, TeamMember $team_member)
    {
        $validated = $this->validateMember($request);

        if ($request->hasFile('image')) {
            $newImage = $this->imageUploadService->upload(
                $request->file('image'),
                'uploads/team'
            );
            $this->imageUploadService->delete($team_member->image);
            $validated['image'] = $newImage;
        }

        $validated['status'] = $validated['status'] ?? $team_member->status;
        $validated['initials'] = $validated['initials'] ?: $this->makeInitials($validated['name']);
        $team_member->update($validated);

        return redirect()
            ->route('admin.team_members.index')
            ->with('success', 'Team member updated successfully.');
    }

    public function destroy(TeamMember $team_member)
    {
        $this->imageUploadService->delete($team_member->image);
        $team_member->delete();

        return redirect()
            ->route('admin.team_members.index')
            ->with('success', 'Team member deleted successfully.');
    }

    private function validateMember(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'initials' => 'nullable|string|max:10',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:' . ImageUploadService::MAX_UPLOAD_KB,
            'linkedin_url' => 'nullable|url|max:500',
            'twitter_url' => 'nullable|url|max:500',
            'facebook_url' => 'nullable|url|max:500',
            'instagram_url' => 'nullable|url|max:500',
            'email' => 'nullable|email|max:255',
            'sort_order' => 'required|integer|min:0',
            'status' => 'nullable|in:0,1',
        ]);
    }

    private function makeInitials(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials ?: 'TM';
    }
}
