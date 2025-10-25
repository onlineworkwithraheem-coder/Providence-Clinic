<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Medicine;
use Illuminate\Support\Facades\DB;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            [
                'code' => 'MED001',
                'name' => 'Amoxicillin 500mg',
                'type' => 'Capsule',
                'category' => 'Antibiotic',
                'description' => 'Broad-spectrum antibiotic for bacterial infections.',
                'price' => 15.50,
                'stock_quantity' => 100,
                'expiry_date' => '2025-12-31',
                'manufacturer' => 'PharmaCorp',
                'image' => 'amoxicillin.jpg',
                'requires_prescription' => true,
            ],
            [
                'code' => 'MED002',
                'name' => 'Ibuprofen 400mg',
                'type' => 'Tablet',
                'category' => 'Pain Relief',
                'description' => 'Non-steroidal anti-inflammatory drug for pain and inflammation.',
                'price' => 8.75,
                'stock_quantity' => 200,
                'expiry_date' => '2026-03-15',
                'manufacturer' => 'MediCare Ltd',
                'image' => 'ibuprofen.jpg',
                'requires_prescription' => false,
            ],
            [
                'code' => 'MED003',
                'name' => 'Insulin Glargine',
                'type' => 'Injection',
                'category' => 'Diabetes',
                'description' => 'Long-acting insulin for diabetes management.',
                'price' => 45.00,
                'stock_quantity' => 50,
                'expiry_date' => '2025-11-30',
                'manufacturer' => 'Diabeto Pharma',
                'image' => 'insulin.jpg',
                'requires_prescription' => true,
            ],
            [
                'code' => 'MED004',
                'name' => 'Atorvastatin 20mg',
                'type' => 'Tablet',
                'category' => 'Cholesterol',
                'description' => 'Statin medication for cholesterol management.',
                'price' => 22.30,
                'stock_quantity' => 80,
                'expiry_date' => '2026-06-20',
                'manufacturer' => 'CardioMed',
                'image' => 'atorvastatin.jpg',
                'requires_prescription' => true,
            ],
            [
                'code' => 'MED005',
                'name' => 'Vitamin C 1000mg',
                'type' => 'Tablet',
                'category' => 'Supplement',
                'description' => 'High-dose vitamin C supplement for immune support.',
                'price' => 12.00,
                'stock_quantity' => 150,
                'expiry_date' => '2026-08-15',
                'manufacturer' => 'NatureWell',
                'image' => 'vitamin-c.jpg',
                'requires_prescription' => false,
            ]
        ];

        foreach ($medicines as $medicine) {
            Medicine::create($medicine);
        }
    }
}