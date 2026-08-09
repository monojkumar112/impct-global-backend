<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_badge',
        'hero_title',
        'hero_subtitle',
    ];

    public function toApiArray(): array
    {
        return [
            'badge' => $this->hero_badge,
            'title' => $this->hero_title,
            'subtitle' => $this->hero_subtitle,
        ];
    }
}
