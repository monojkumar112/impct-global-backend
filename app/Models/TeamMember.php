<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'designation',
        'initials',
        'image',
        'linkedin_url',
        'twitter_url',
        'facebook_url',
        'instagram_url',
        'email',
        'sort_order',
        'status',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'status' => 'boolean',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset($this->image) : null;
    }

    public function getSocialsAttribute(): array
    {
        $socials = [];

        if ($this->linkedin_url) {
            $socials[] = [
                'type' => 'linkedin',
                'href' => $this->linkedin_url,
            ];
        }

        if ($this->twitter_url) {
            $socials[] = [
                'type' => 'twitter',
                'href' => $this->twitter_url,
            ];
        }

        if ($this->facebook_url) {
            $socials[] = [
                'type' => 'facebook',
                'href' => $this->facebook_url,
            ];
        }

        if ($this->instagram_url) {
            $socials[] = [
                'type' => 'instagram',
                'href' => $this->instagram_url,
            ];
        }

        if ($this->email) {
            $socials[] = [
                'type' => 'email',
                'href' => 'mailto:' . $this->email,
            ];
        }

        return $socials;
    }

    public function toApiArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'designation' => $this->designation,
            'initials' => $this->initials,
            'image' => $this->image_url,
            'socials' => $this->socials,
            'sort_order' => $this->sort_order,
        ];
    }
}
