<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@klinik.test'],
            [
                'name' => 'Admin Klinik',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@klinik.test'],
            [
                'name' => 'Staff Medis',
                'password' => Hash::make('password'),
                'role' => 'staff',
            ]
        );

        $dokters = [
            [
                'nama_dokter' => 'dr. Dimas, Sp.PD',
                'nomor_sip' => 'SIP-440/1021/DPMPTSP/2026',
                'spesialisasi' => 'Penyakit Dalam',
                'kontak' => '0812-3456-7890',
                'status' => 'Cuti',
            ],
            [
                'nama_dokter' => 'dr. Elsa, Sp.A',
                'nomor_sip' => 'SIP-440/1084/DPMPTSP/2026',
                'spesialisasi' => 'Spesialis Anak',
                'kontak' => '0813-9876-5432',
                'status' => 'Praktik',
            ],
            [
                'nama_dokter' => 'drg. Deryl, Sp.KG',
                'nomor_sip' => 'SIP-440/1109/DPMPTSP/2026',
                'spesialisasi' => 'Konservasi Gigi',
                'kontak' => '0857-2341-8890',
                'status' => 'Praktik',
            ],
            [
                'nama_dokter' => 'dr. Irgi, Sp.KK',
                'nomor_sip' => 'SIP-440/1152/DPMPTSP/2026',
                'spesialisasi' => 'Kulit & Kelamin',
                'kontak' => '0821-6655-4433',
                'status' => 'Cuti',
            ],
        ];

        foreach ($dokters as $data) {
            Dokter::updateOrCreate(['nomor_sip' => $data['nomor_sip']], $data);
        }
    }
}
