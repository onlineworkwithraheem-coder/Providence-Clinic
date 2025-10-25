<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ScientificApparatusSeeder extends Seeder
{
    public function run(): void
    {
        $apparatus = [
            [
                'name' => 'Digital Microscope',
                'category' => 'Laboratory Equipment',
                'description' => 'High-resolution digital microscope with 1000x magnification and built-in camera for detailed analysis.',
                'specifications' => '1000x magnification, 5MP camera, LED illumination, USB connectivity',
                'price' => 2500.00,
                'stock_quantity' => 15,
                'image' => 'microscope.jpg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ECG Machine',
                'category' => 'Cardiology',
                'description' => '12-lead ECG machine with digital display and printing capabilities for cardiac monitoring.',
                'specifications' => '12-lead, thermal printer, LCD display, battery backup',
                'price' => 4500.00,
                'stock_quantity' => 8,
                'image' => 'ecg-machine.jpg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Blood Pressure Monitor',
                'category' => 'Vital Signs',
                'description' => 'Digital blood pressure monitor with automatic inflation and memory function.',
                'specifications' => 'Automatic inflation, 90 memory slots, irregular heartbeat detection',
                'price' => 150.00,
                'stock_quantity' => 25,
                'image' => 'bp-monitor.jpg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pulse Oximeter',
                'category' => 'Vital Signs',
                'description' => 'Finger pulse oximeter for measuring oxygen saturation and heart rate.',
                'specifications' => 'SpO2 and PR measurement, OLED display, portable design',
                'price' => 80.00,
                'stock_quantity' => 30,
                'image' => 'pulse-oximeter.jpg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Medical Exam Table',
                'category' => 'Examination Equipment',
                'description' => 'Adjustable medical examination table with comfortable padding and storage.',
                'specifications' => 'Electric height adjustment, storage drawers, comfortable padding',
                'price' => 1200.00,
                'stock_quantity' => 12,
                'image' => 'exam-table.jpg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Cardiac Event Monitor',
                'category' => 'Cardiology',
                'description' => 'Portable cardiac event monitor for long-term heart rhythm monitoring.',
                'specifications' => '30-day monitoring, wireless data transmission, event recording',
                'price' => 3200.00,
                'stock_quantity' => 6,
                'image' => 'cardiac-monitor.jpg',
                'is_available' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ];

        DB::table('scientific_apparatuses')->insert($apparatus);
    }
}