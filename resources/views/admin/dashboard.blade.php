<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | CV Erliny</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #FAF6F6; color: #4A3828; margin: 0; }
        .topbar { background-color: #7B5E45; color: #FFF; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
        .topbar a, .topbar button { color: #FFF; text-decoration: none; background: rgba(255,255,255,0.15); border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; font-size: 14px; }
        .topbar a:hover, .topbar button:hover { background: #D8A4B1; color: #4A3828; }
        .container { max-width: 960px; margin: 30px auto; padding: 0 20px; }
        .card { background: #FFF; padding: 24px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.06); margin-bottom: 24px; border-top: 4px solid #D8A4B1; }
        h2, h3 { margin-top: 0; color: #7B5E45; }
        .form-inline { display: flex; gap: 12px; flex-wrap: wrap; }
        .form-inline input, .form-inline select { padding: 10px; border: 1px solid #D8A4B1; border-radius: 8px; flex: 1; min-width: 200px; }
        .btn-primary { background: #7B5E45; color: #FFF; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .btn-edit { background: #D8A4B1; color: #4A3828; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: 600; }
        .btn-delete { background: #C62828; color: #FFF; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #EEE; text-align: left; }
        th { background-color: #F4E6E9; color: #4A3828; }
        .alert-success { background: #E8F5E9; color: #1B5E20; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="topbar">
        <strong>Admin Panel — CV Erliny Zahwa Pramudya</strong>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="{{ route('admin.pesan') }}">Kotak Masuk Pesan ({{ $jumlahPesan }})</a>
            <a href="{{ route('cv.index') }}" target="_blank">Lihat CV Publik</a>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <h3>Tambah Keahlian (Skill) Baru</h3>
            <form action="{{ route('admin.skill.store') }}" method="POST" class="form-inline">
                @csrf
                <input type="text" name="nama_skill" placeholder="Nama Keahlian (contoh: Laravel MVC)" required>
                <select name="tingkat" required>
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate" selected>Intermediate</option>
                    <option value="Advanced">Advanced</option>
                </select>
                <button type="submit" class="btn-primary">+ Tambah Skill</button>
            </form>
        </div>

        <div class="card">
            <h3>Daftar Keahlian (Tabel Database: skills)</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Keahlian</th>
                        <th>Tingkat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($skills as $index => $skill)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $skill->nama_skill }}</td>
                            <td>{{ $skill->tingkat }}</td>
                            <td style="display: flex; gap: 8px;">
                                <a href="{{ route('admin.skill.edit', $skill->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('admin.skill.destroy', $skill->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus skill ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>