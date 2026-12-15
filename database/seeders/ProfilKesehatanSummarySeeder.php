<?php

namespace Database\Seeders;

use App\Models\ProfilKesehatanSummary;
use Illuminate\Database\Seeder;

class ProfilKesehatanSummarySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'tahun' => '2024',
                'kategori' => 'Identitas & Geografi',
                'slug' => 'identitas-geografi-2024',
                'urutan' => 1,
                'poin_ringkasan' => [
                    'Luas wilayah 118,31 km² terbagi atas 6 kecamatan dan 29 kelurahan.',
                    'Batas wilayah: Kec. Siantan (Kab. Mempawah) di utara; Kec. Sungai Raya dan Sungai Kakap (Kab. Kubu Raya) di selatan, barat, dan timur.',
                    'Iklim tropis khatulistiwa: suhu rata-rata 23,0°C–36,7°C, kelembaban rata-rata 83%, dan curah hujan tertinggi pada Januari (528 mm/bulan).',
                ],
            ],
            [
                'tahun' => '2024',
                'kategori' => 'Kependudukan & IPM',
                'slug' => 'kependudukan-ipm-2024',
                'urutan' => 2,
                'poin_ringkasan' => [
                    'Jumlah penduduk tahun 2024 sebanyak 680.852 jiwa (340.426 laki-laki dan 340.426 perempuan; sex ratio 100,00; kepadatan 5.755 jiwa/km²).',
                    'Penduduk terbanyak berada di Pontianak Utara (151.871 jiwa) dan kepadatan tertinggi di Pontianak Timur (9.384 jiwa/km²).',
                    'Angka Harapan Hidup (AHH) sebesar 75,46 tahun dan nilai IPM sebesar 82,22.',
                ],
            ],
            [
                'tahun' => '2024',
                'kategori' => 'Derajat & Upaya Kesehatan Utama',
                'slug' => 'derajat-upaya-kesehatan-2024',
                'urutan' => 3,
                'poin_ringkasan' => [
                    'Kematian ibu 13 kasus (dilaporkan 120,34 per 100.000 kelahiran hidup), kematian bayi 85 kasus (7,87 per 1.000 kelahiran hidup), dan kematian balita 86 kasus.',
                    'TB Paru mencatat Incident Rate 349 per 100.000 penduduk dan Treatment Success Rate 90%; DBD mencatat 26 kasus (IR 3,82 per 100.000 penduduk; CFR 0%); Hipertensi menjadi penyakit degeneratif terbanyak (82.453 kasus).',
                    'Terdapat 23 UPT Puskesmas (seluruhnya terakreditasi dan memiliki inovasi), 2 RSUD milik kota (RSUD Sultan Syarif Mohamad Alkadrie dan RSUD Pontianak Utara), serta kepesertaan BPJS Kesehatan mencapai 524.485 jiwa (77,0%).',
                ],
            ],
            [
                'tahun' => '2024',
                'kategori' => 'Sumber Daya & Anggaran',
                'slug' => 'sumber-daya-anggaran-2024',
                'urutan' => 4,
                'poin_ringkasan' => [
                    'Pegawai ASN di lingkungan Dinas Kesehatan Kota Pontianak (per 31 Desember 2024) berjumlah 1.281 orang dengan total 27 UPT.',
                    'Alokasi APBD bidang kesehatan tahun 2024 sebesar Rp419.715.241.735,00 (19,8% dari APBD Kota) dengan realisasi Rp358.002.778.970,77 (91,61%).',
                ],
            ],
        ];

        foreach ($items as $item) {
            ProfilKesehatanSummary::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}