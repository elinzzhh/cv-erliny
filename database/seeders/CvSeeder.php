<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;
use App\Models\Experience;

class CvSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Memasukkan data Skills sesuai CV final
        $skills = [
            ['nama_skill' => 'Tata Kelola Surat-Menyurat & Pengarsipan', 'tingkat' => 'Intermediate'],
            ['nama_skill' => 'Penyusunan Notulensi & Laporan Kegiatan', 'tingkat' => 'Intermediate'],
            ['nama_skill' => 'Google Docs & Microsoft Word', 'tingkat' => 'Intermediate'],
            ['nama_skill' => 'Google Spreadsheet (Rumus & Validasi Data)', 'tingkat' => 'Intermediate'],
            ['nama_skill' => 'Microsoft Excel (Tabulasi & Olah Data)', 'tingkat' => 'Intermediate'],
        ];

        foreach ($skills as $skill) {
            Skill::create($skill);
        }

        // 2. Memasukkan data Pengalaman Organisasi sesuai CV final
        Experience::create([
            'organisasi' => 'Panitia PKKMB X Technogear PENS 2026',
            'posisi'     => 'Divisi Data',
            'periode'    => '2026',
            'deskripsi'  => "Mengelola dan memverifikasi data 1.800+ mahasiswa baru bersama 11 anggota tim, meliputi data akademik hingga riwayat kesehatan.\nMerancang tabel registrasi dan penilaian per kelompok menggunakan fitur checkbox, timestamp, serta rumus otomatis di Spreadsheet.\nMelakukan pemetaan mahasiswa baru ke dalam 52 kelompok secara proporsional.",
        ]);

        Experience::create([
            'organisasi' => 'Karang Taruna Setro Baru Utara XIV',
            'posisi'     => 'Sekretaris',
            'periode'    => '2025 - Sekarang',
            'deskripsi'  => "Menyusun notulensi pada 6+ rapat rutin untuk memastikan seluruh keputusan terdokumentasi akurat.\nMenyusun teknis pelaksanaan, jadwal, serta pemetaan rundown untuk 6-7 cabang perlombaan 17 Agustus.\nMengelola pemenuhan 20+ kebutuhan operasional serta logistik harian kegiatan.",
        ]);
    }
}