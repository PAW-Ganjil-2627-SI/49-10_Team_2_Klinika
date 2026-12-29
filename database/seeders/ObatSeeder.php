<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obat = [
            [
                'nama_obat' => 'Paracetamol 500mg',
                'kategori_obat' => 'Analgesik & Antipiretik',
                'sediaan' => 'Tablet',
                'pabrikan' => 'Kimia Farma',
                'stok' => 120,
                'harga' => 5000.00,
                'satuan' => 'Strip',
                'lokasi_rak' => 'RAK-A1',
                'batas_min' => 25,
                'kedaluwarsa' => '2027-12-31',
            ],
            [
                'nama_obat' => 'Amoxicillin 500mg',
                'kategori_obat' => 'Antibiotik',
                'sediaan' => 'Kapsul',
                'pabrikan' => 'Dexa Medica',
                'stok' => 80,
                'harga' => 12000.00,
                'satuan' => 'Strip',
                'lokasi_rak' => 'RAK-A2',
                'batas_min' => 20,
                'kedaluwarsa' => '2027-09-30',
            ],
            [
                'nama_obat' => 'Ibuprofen 400mg',
                'kategori_obat' => 'Antiinflamasi',
                'sediaan' => 'Tablet',
                'pabrikan' => 'Kalbe Farma',
                'stok' => 65,
                'harga' => 8500.00,
                'satuan' => 'Strip',
                'lokasi_rak' => 'RAK-B1',
                'batas_min' => 15,
                'kedaluwarsa' => '2028-03-15',
            ],
            [
                'nama_obat' => 'Cetirizine 10mg',
                'kategori_obat' => 'Antihistamin',
                'sediaan' => 'Kaplet',
                'pabrikan' => 'Sanbe Farma',
                'stok' => 95,
                'harga' => 7000.00,
                'satuan' => 'Strip',
                'lokasi_rak' => 'RAK-B2',
                'batas_min' => 20,
                'kedaluwarsa' => '2027-11-20',
            ],
        ];

        foreach ($obat as $item) {
            DB::table('obat')->updateOrInsert(
                [
                    'nama_obat' => $item['nama_obat'],
                    'pabrikan' => $item['pabrikan'],
                ],
                $item
            );
        }
    }
}