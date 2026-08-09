@php
    $member = $member ?? null;
@endphp

<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $member->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Designation</label>
    <input type="text" name="designation" class="form-control" value="{{ old('designation', $member->designation ?? '') }}" required>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Initials (optional)</label>
            <input type="text" name="initials" class="form-control" maxlength="10" value="{{ old('initials', $member->initials ?? '') }}" placeholder="Auto from name">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Display Order</label>
            <input type="number" name="sort_order" min="0" class="form-control" value="{{ old('sort_order', $member->sort_order ?? 0) }}" required>
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="1" @selected(old('status', $member->status ?? 1) == 1)>Active</option>
                <option value="0" @selected(old('status', $member->status ?? 1) == 0)>Inactive</option>
            </select>
        </div>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Photo (700×850px, max 5MB — JPG / PNG / WebP)</label>
    @if (!empty($member?->image))
        <div class="mb-2">
            <img src="{{ asset($member->image) }}" alt="{{ $member->name }}" style="height: 100px; width: 100px; object-fit: cover; border-radius: 12px;">
        </div>
    @endif
    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
    <small class="text-muted">Max size: 5MB. Uploaded images are compressed and saved as WebP.</small>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">LinkedIn URL</label>
            <input type="url" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $member->linkedin_url ?? '') }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Twitter URL</label>
            <input type="url" name="twitter_url" class="form-control" value="{{ old('twitter_url', $member->twitter_url ?? '') }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Facebook URL</label>
            <input type="url" name="facebook_url" class="form-control" value="{{ old('facebook_url', $member->facebook_url ?? '') }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Instagram URL</label>
            <input type="url" name="instagram_url" class="form-control" value="{{ old('instagram_url', $member->instagram_url ?? '') }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $member->email ?? '') }}">
        </div>
    </div>
</div>
