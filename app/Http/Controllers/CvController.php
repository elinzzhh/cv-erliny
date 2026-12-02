<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Message;

class CvController extends Controller
{
    public function index(Request $request)
    {
        // Data Pendidikan (Dinamis via Array/Collection untuk @foreach)
        $educations = [
            [
                'institusi' => 'Politeknik Elektronika Negeri Surabaya (PENS)',
                'jurusan'   => 'Sarjana Terapan Teknologi Rekayasa Multimedia',
                'periode'   => '2025 - Sekarang',
            ],
            [
                'institusi' => 'SMA Negeri 3 Surabaya',
                'jurusan'   => 'Jurusan Ilmu Pengetahuan Alam',
                'periode'   => '2022 - 2025',
            ],
        ];

        $experiences = Experience::all();
        $skills = Skill::all();

        // Query Projects: Filter Kategori (GET), Pencarian Judul (GET), & Sorting Tahun Terbaru
        $query = Project::query();

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        $projects = $query->orderBy('tahun', 'desc')->get();
        $categories = Project::select('kategori')->distinct()->pluck('kategori');

        return view('cv', compact(
            'educations',
            'experiences',
            'skills',
            'projects',
            'categories'
        ));
    }

    public function kirimPesan(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'required|email|max:255',
            'subjek' => 'required|string|max:255',
            'pesan'  => 'required|string',
        ], [
            'nama.required'   => 'Nama lengkap wajib diisi.',
            'email.required'  => 'Email wajib diisi.',
            'email.email'     => 'Format email tidak valid.',
            'subjek.required' => 'Subjek pesan wajib diisi.',
            'pesan.required'  => 'Isi pesan wajib diisi.',
        ]);

        Message::create($validated);

        return redirect(url('/#kontak'))
            ->with('success_pesan', 'Berhasil: Pesan Anda telah dikirim dan tersimpan di database!');
    }
}