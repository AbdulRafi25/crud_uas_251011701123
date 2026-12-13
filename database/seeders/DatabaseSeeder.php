<?php

namespace Database\Seeders;

use App\Models\RekamMedis;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['username' => config('demo.admin_username', 'admin')],
            [
                'name' => 'Administrator',
                'email' => 'admin@medikahospital.test',
                'password' => Hash::make(config('demo.admin_password', 'DemoUas123!')),
            ],
        );

        $samples = [
            [
                'id_pasien' => 'PSN-001',
                'gambar' => 'images/pasien/psn-001.png',
                'nama_pasien' => 'Budi Santoso',
                'diagnosa' => 'Infeksi Saluran Pernapasan Akut (ISPA) ringan dengan keluhan batuk dan demam.',
                'dokter' => 'dr. Andi Pratama, Sp.PD',
                'tanggal_kunjungan' => '2026-12-11',
            ],
            [
                'id_pasien' => 'PSN-002',
                'gambar' => 'images/pasien/psn-002.png',
                'nama_pasien' => 'Siti Rahmawati',
                'diagnosa' => 'Hipertensi esensial derajat I, kontrol rutin tekanan darah dan edukasi pola makan.',
                'dokter' => 'dr. Hendra Kusuma, Sp.JP',
                'tanggal_kunjungan' => '2026-12-10',
            ],
            [
                'id_pasien' => 'PSN-003',
                'gambar' => 'images/pasien/psn-003.png',
                'nama_pasien' => 'Ahmad Fauzi',
                'diagnosa' => 'Gastritis akut disertai nyeri ulu hati, diberikan terapi antasida dan PPI.',
                'dokter' => 'dr. Rina Kartika',
                'tanggal_kunjungan' => '2026-12-08',
            ],
            [
                'id_pasien' => 'PSN-004',
                'gambar' => 'images/pasien/psn-004.png',
                'nama_pasien' => 'Dewi Lestari',
                'diagnosa' => 'Kontrol rutin Diabetes Melitus Tipe 2, evaluasi kadar gula darah puasa terkendali.',
                'dokter' => 'dr. Andi Pratama, Sp.PD',
                'tanggal_kunjungan' => '2026-12-05',
            ],
            [
                'id_pasien' => 'PSN-005',
                'gambar' => 'images/pasien/psn-005.png',
                'nama_pasien' => 'Rizky Pratama',
                'diagnosa' => 'Dermatitis kontak alergi pada lengan bawah, respons baik terhadap salep kortikosteroid.',
                'dokter' => 'dr. Maya Sari, Sp.KK',
                'tanggal_kunjungan' => '2026-12-02',
            ],
            [
                'id_pasien' => 'PSN-006',
                'gambar' => 'images/pasien/psn-006.png',
                'nama_pasien' => 'Nadia Putri',
                'diagnosa' => 'Migrain tanpa aura, dianjurkan istirahat cukup dan terapi analgesik sesuai dosis.',
                'dokter' => 'dr. Rina Kartika',
                'tanggal_kunjungan' => '2026-11-28',
            ],
            [
                'id_pasien' => 'PSN-007',
                'gambar' => 'images/pasien/psn-007.png',
                'nama_pasien' => 'Hendra Wijaya',
                'diagnosa' => 'Medical Check-Up (MCU) berkala, hasil pemeriksaan fisik dan laboratorium dalam batas normal.',
                'dokter' => 'dr. Hendra Kusuma, Sp.JP',
                'tanggal_kunjungan' => '2026-11-24',
            ],
            [
                'id_pasien' => 'PSN-008',
                'gambar' => 'images/pasien/psn-008.png',
                'nama_pasien' => 'Fitri Handayani',
                'diagnosa' => 'Observasi febris hari ke-3 susp. demam tifoid ringan, rawat jalan dengan pemantauan.',
                'dokter' => 'dr. Andi Pratama, Sp.PD',
                'tanggal_kunjungan' => '2026-11-19',
            ],
        ];

        foreach ($samples as $sample) {
            RekamMedis::firstOrCreate(
                ['id_pasien' => $sample['id_pasien']],
                $sample,
            );
        }
    }
}
