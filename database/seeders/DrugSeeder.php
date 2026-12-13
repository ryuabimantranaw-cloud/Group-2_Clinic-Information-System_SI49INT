<?php

// ==== MODUL C: OBAT (Rifky) ====

namespace Database\Seeders;

use App\Models\Drug;
use Illuminate\Database\Seeder;

class DrugSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['drug_code' => 'DRG-001', 'drug_name' => 'Paracetamol', 'dosage' => '500mg', 'category' => 'Analgesic',
             'preparation_form' => 'Tablet', 'manufacturer' => 'PT. Kimia Farma', 'bpom_number' => 'DBL1234567890A1',
             'stock' => 120, 'unit' => 'Tablet', 'price' => 1500, 'expiry_date' => '2028-06-30'],
            ['drug_code' => 'DRG-002', 'drug_name' => 'Amoxicillin', 'dosage' => '250mg/5ml', 'category' => 'Antibiotic',
             'preparation_form' => 'Syrup', 'manufacturer' => 'PT. Kalbe Farma', 'bpom_number' => null,
             'stock' => 40, 'unit' => 'Bottle', 'price' => 25000, 'expiry_date' => '2027-12-31'],
        ];

        foreach ($data as $row) {
            Drug::updateOrCreate(['drug_code' => $row['drug_code']], $row);
        }
    }
}
