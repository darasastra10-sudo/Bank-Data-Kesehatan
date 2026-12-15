<?php

namespace Database\Seeders;

use App\Models\Bidang;
use App\Models\User;
use Illuminate\Database\Seeder;

class YankesSeeder extends Seeder
{
    public function run(): void
    {
        $bidang1 = Bidang::firstOrCreate(
            ['kode' => 'BDG-01'],
            ['nama_bidang' => 'Bidang Contoh 1']
        );

        $bidang2 = Bidang::firstOrCreate(
            ['kode' => 'BDG-02'],
            ['nama_bidang' => 'Bidang Contoh 2']
        );

        $bidangBinkesmas = Bidang::firstOrCreate(
            ['kode' => 'BINKESMAS'],
            ['nama_bidang' => 'Bidang Bina Kesehatan Masyarakat']
        );

        $bidangYankesfar = Bidang::firstOrCreate(
            ['kode' => 'YANKESFAR'],
            ['nama_bidang' => 'Bidang Pelayanan Kesehatan dan Kefarmasian']
        );

        $bidangP3pl = Bidang::firstOrCreate(
            ['kode' => 'P3PL'],
            ['nama_bidang' => 'Bidang P3PL']
        );

        $bidangSekretariat = Bidang::firstOrCreate(
            ['kode' => 'SEKRETARIAT'],
            ['nama_bidang' => 'Sekretariat (Perencanaan & Keuangan)']
        );

        $bidangSekretariatUmum = Bidang::firstOrCreate(
            ['kode' => 'SEKRETARIAT_UMUM'],
            ['nama_bidang' => 'Sekretariat (Umum Aparatur)']
        );

        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin Yankes',
                'email' => 'admin@yankes.local',
                'password' => 'password123',
                'role' => 'admin',
                'bidang_id' => null,
                'password_changed_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['username' => 'operator_1'],
            [
                'name' => 'Operator Bidang 1',
                'email' => 'operator1@yankes.local',
                'password' => 'password123',
                'role' => 'operator',
                'bidang_id' => $bidang1->id,
                'password_changed_at' => now()->subMonths(3),
            ]
        );

        User::updateOrCreate(
            ['username' => 'operator_binkesmas'],
            [
                'name' => 'Rekan Binkesmas',
                'email' => 'operator.binkesmas@pontianak.go.id',
                'password' => 'PasswordBaru123!',
                'role' => 'operator',
                'bidang_id' => $bidangBinkesmas->id,
                'password_changed_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['username' => 'operator_yankesfar'],
            [
                'name' => 'Operator Yankesfar',
                'email' => 'yankesfar@dinkespontianak.go.id',
                'password' => 'Yankesfar@2026',
                'role' => 'operator',
                'bidang_id' => $bidangYankesfar->id,
                'password_changed_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['username' => 'operator_p3pl'],
            [
                'name' => 'Operator P3PL',
                'email' => 'operator.p3pl@dinkes-pontianak.go.id',
                'password' => 'password123',
                'role' => 'operator',
                'bidang_id' => $bidangP3pl->id,
                'password_changed_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['username' => 'operator_sekretariat'],
            [
                'name' => 'Rekan Perencanaan & Keuangan',
                'email' => 'sekretariat@dinkes-pontianak.go.id',
                'password' => 'password123',
                'role' => 'operator',
                'bidang_id' => $bidangSekretariat->id,
                'password_changed_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['username' => 'operator_sekretariat_umum'],
            [
                'name' => 'Operator Sekretariat Umum Aparatur',
                'email' => 'sekretariat.umum@dinkes-pontianak.go.id',
                'password' => 'password123',
                'role' => 'operator',
                'bidang_id' => $bidangSekretariatUmum->id,
                'password_changed_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['username' => 'viewer_1'],
            [
                'name' => 'Viewer Grafik',
                'email' => 'viewer1@yankes.local',
                'password' => 'password123',
                'role' => 'viewer',
                'bidang_id' => null,
                'password_changed_at' => now(),
            ]
        );
    }
}