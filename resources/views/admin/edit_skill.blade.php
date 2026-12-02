<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Skill | Admin CV Erliny</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #FAF6F6; color: #4A3828; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .card { background: #FFF; padding: 30px; border-radius: 12px; box-shadow: 0 6px 20px rgba(0,0,0,0.08); width: 100%; max-width: 440px; border-top: 4px solid #D8A4B1; }
        h2 { margin-top: 0; color: #7B5E45; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 6px; font-weight: 600; }
        input, select { width: 100%; padding: 10px; border: 1px solid #D8A4B1; border-radius: 8px; box-sizing: border-box; }
        .btn-save { background: #7B5E45; color: #FFF; border: none; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .btn-cancel { background: #EEE; color: #4A3828; padding: 10px 18px; border-radius: 8px; text-decoration: none; margin-left: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Edit Keahlian</h2>
        <form action="{{ route('admin.skill.update', $skill->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Nama Keahlian</label>
                <input type="text" name="nama_skill" value="{{ $skill->nama_skill }}" required>
            </div>
            <div class="form-group">
                <label>Tingkat Penguasaan</label>
                <select name="tingkat" required>
                    <option value="Beginner" {{ $skill->tingkat == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="Intermediate" {{ $skill->tingkat == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="Advanced" {{ $skill->tingkat == 'Advanced' ? 'selected' : '' }}>Advanced</option>
                </select>
            </div>
            <button type="submit" class="btn-save">Simpan Perubahan</button>
            <a href="{{ route('admin.dashboard') }}" class="btn-cancel">Batal</a>
        </form>
    </div>
</body>
</html>