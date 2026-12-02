<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Project;

class TambahanSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat akun Admin untuk login dashboard
        User::updateOrCreate(
            ['email' => 'admin@cverliny.com'],
            [
                'name'     => 'Erliny Admin',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Mengisi minimal 3 data Project (Praktikum 5)
        if (Project::count() === 0) {
            Project::create([
                'judul'     => 'Wise Up — Aplikasi Financial Wellness',
                'kategori'  => 'UI/UX Design',
                'tahun'     => 2026,
                'deskripsi' => 'Perancangan riset pengguna, wireframe, dan prototipe interaktif aplikasi pengelolaan keuangan mahasiswa menggunakan Figma.',
            ]);

            Project::create([
                'judul'     => 'Legenda Watu Ulo — Sisik yang Mengeras',
                'kategori'  => 'Interactive Media',
                'tahun'     => 2026,
                'deskripsi' => 'Pengembangan visual novel adaptasi cerita rakyat Jawa Timur menggunakan Ren\'Py lengkap dengan evaluasi usability pada 30 responden.',
            ]);

            Project::create([
                'judul'     => 'Pindah Tangan — Platform Thrift-Shop Kampus',
                'kategori'  => 'Web Development',
                'tahun'     => 2026,
                'deskripsi' => 'Pengembangan sistem web jual-beli barang bekas mahasiswa berbasis PHP dan MySQL dengan fitur manajemen katalog.',
            ]);
        }
    }
}
