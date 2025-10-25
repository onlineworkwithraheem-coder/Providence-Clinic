<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EducationalActivity;
use Illuminate\Support\Facades\DB;

class EducationalActivitySeeder extends Seeder
{
    public function run(): void
    {
        $activities = [
            [
                'title' => 'Advanced Cardiac Life Support',
                'type' => 'Seminar',
                'description' => 'Comprehensive training on advanced cardiac life support techniques and protocols.',
                'date_time' => '2024-11-15 09:00:00',
                'duration' => '8 hours',
                'instructor' => 'Dr. Sarah Johnson',
                'location' => 'Main Conference Hall',
                'max_participants' => 30,
                'is_active' => true,
            ],
            [
                'title' => 'Medical Equipment Operation',
                'type' => 'Practical',
                'description' => 'Hands-on training for operating advanced medical equipment and troubleshooting.',
                'date_time' => '2024-11-20 10:00:00',
                'duration' => '6 hours',
                'instructor' => 'Prof. Michael Chen',
                'location' => 'Training Lab B',
                'max_participants' => 15,
                'is_active' => true,
            ],
            [
                'title' => 'Pharmaceutical Updates 2024',
                'type' => 'Lecture',
                'description' => 'Latest updates on pharmaceutical developments and new drug approvals.',
                'date_time' => '2024-12-05 14:00:00',
                'duration' => '3 hours',
                'instructor' => 'Dr. Emily Rodriguez',
                'location' => 'Auditorium A',
                'max_participants' => 100,
                'is_active' => true,
            ],
            [
                'title' => 'Emergency Response Training',
                'type' => 'Workshop',
                'description' => 'Practical workshop on emergency medical response and crisis management.',
                'date_time' => '2024-11-25 08:30:00',
                'duration' => '7 hours',
                'instructor' => 'Capt. David Wilson',
                'location' => 'Emergency Training Center',
                'max_participants' => 20,
                'is_active' => true,
            ]
        ];

        foreach ($activities as $activity) {
            EducationalActivity::create($activity);
        }
    }
}