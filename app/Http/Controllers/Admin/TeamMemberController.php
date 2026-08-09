<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TeamMemberController extends Controller
{
    /** Max photo size in kilobytes (5MB). */
    public const MAX_IMAGE_KB = 5120;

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
            $validated['image'] = $this->uploadAndConvertToWebp($request->file('image'));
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
            $newImage = $this->uploadAndConvertToWebp($request->file('image'));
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

    /**
     * Convert JPG/PNG/WebP upload to WebP (JPEG fallback if WebP unavailable).
     */
    private function uploadAndConvertToWebp($image): string
    {
        try {
            return $this->imageUploadService->upload(
                $image,
                'uploads/team',
                1200,
                82
            );
        } catch (\Throwable $e) {
            \Log::error('Team member image upload failed', [
                'message' => $e->getMessage(),
            ]);

            throw ValidationException::withMessages([
                'image' => $e->getMessage(),
            ]);
        }
    }

    private function validateMember(Request $request): array
    {
        return $request->validate(
            [
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'initials' => 'nullable|string|max:10',
                'image' => [
                    'nullable',
                    'file',
                    'image',
                    'mimes:jpeg,jpg,png,webp',
                    'max:' . self::MAX_IMAGE_KB,
                ],
                'linkedin_url' => 'nullable|url|max:500',
                'twitter_url' => 'nullable|url|max:500',
                'facebook_url' => 'nullable|url|max:500',
                'instagram_url' => 'nullable|url|max:500',
                'email' => 'nullable|email|max:255',
                'sort_order' => 'required|integer|min:0',
                'status' => 'nullable|in:0,1',
            ],
            [
                'image.image' => 'The file must be an image.',
                'image.mimes' => 'Only JPG, PNG, and WebP images are allowed.',
                'image.max' => 'The image may not be greater than 5MB.',
            ]
        );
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
