<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\Message;

class AdminController extends Controller
{
    // Read: Menampilkan seluruh data skill di dashboard admin
    public function dashboard()
    {
        $skills = Skill::all();
        $jumlahPesan = Message::count();
        return view('admin.dashboard', compact('skills', 'jumlahPesan'));
    }

    // Create: Menyimpan data skill baru ke database
    public function storeSkill(Request $request)
    {
        $request->validate([
            'nama_skill' => 'required|string|max:255',
            'tingkat'    => 'required|string|max:100',
        ]);

        Skill::create([
            'nama_skill' => $request->nama_skill,
            'tingkat'    => $request->tingkat,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Keahlian baru berhasil ditambahkan!');
    }

    // Menampilkan form edit berdasarkan ID
    public function editSkill($id)
    {
        $skill = Skill::findOrFail($id);
        return view('admin.edit_skill', compact('skill'));
    }

    // Update: Memperbarui data skill berdasarkan ID
    public function updateSkill(Request $request, $id)
    {
        $request->validate([
            'nama_skill' => 'required|string|max:255',
            'tingkat'    => 'required|string|max:100',
        ]);

        $skill = Skill::findOrFail($id);
        $skill->update([
            'nama_skill' => $request->nama_skill,
            'tingkat'    => $request->tingkat,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Data keahlian berhasil diperbarui!');
    }

    // Delete: Menghapus data skill berdasarkan ID
    public function destroySkill($id)
    {
        $skill = Skill::findOrFail($id);
        $skill->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Data keahlian berhasil dihapus!');
    }

    // Read: Menampilkan daftar pesan kontak masuk (terproteksi login)
    public function pesan()
    {
        $messages = Message::latest()->get();
        return view('admin.pesan', compact('messages'));
    }
}