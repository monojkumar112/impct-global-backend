<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use App\Models\TeamPage;
use Illuminate\Database\Seeder;

class TeamPageSeeder extends Seeder
{
    public function run(): void
    {
        TeamPage::query()->updateOrCreate(
            ['id' => 1],
            [
                'hero_badge' => 'Team',
                'hero_title' => 'Our Team',
                'hero_subtitle' => 'Partner-led expertise across Sub-Saharan Africa.',
            ]
        );

        $members = [
            [
                'name' => 'Eleanor Sarpong',
                'designation' => 'Founder & Managing Partner',
                'initials' => 'ES',
                'image' => null,
                'linkedin_url' => 'https://www.linkedin.com/in/impactafriqueglobal-partners',
                'twitter_url' => null,
                'email' => 'info@impactafriqueglobal.com',
                'sort_order' => 1,
                'status' => true,
            ],
            [
                'name' => 'Amina Diallo',
                'designation' => 'Policy & Regulatory Advisor',
                'initials' => 'AD',
                'image' => null,
                'linkedin_url' => 'https://www.linkedin.com',
                'twitter_url' => 'https://twitter.com',
                'email' => 'info@impactafriqueglobal.com',
                'sort_order' => 2,
                'status' => true,
            ],
            [
                'name' => 'Kwame Mensah',
                'designation' => 'Market Entry Strategist',
                'initials' => 'KM',
                'image' => null,
                'linkedin_url' => 'https://www.linkedin.com',
                'twitter_url' => null,
                'email' => 'info@impactafriqueglobal.com',
                'sort_order' => 3,
                'status' => true,
            ],
            [
                'name' => 'Sofia Okonkwo',
                'designation' => 'Stakeholder Engagement Lead',
                'initials' => 'SO',
                'image' => null,
                'linkedin_url' => 'https://www.linkedin.com',
                'twitter_url' => 'https://twitter.com',
                'email' => 'info@impactafriqueglobal.com',
                'sort_order' => 4,
                'status' => true,
            ],
        ];

        foreach ($members as $member) {
            TeamMember::query()->updateOrCreate(
                ['name' => $member['name']],
                $member
            );
        }
    }
}
