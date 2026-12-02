<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesan Kontak | Admin CV Erliny</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #FAF6F6; color: #4A3828; margin: 0; }
        .topbar { background-color: #7B5E45; color: #FFF; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .topbar a { color: #FFF; text-decoration: none; background: rgba(255,255,255,0.15); padding: 8px 14px; border-radius: 6px; }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .msg-card { background: #FFF; padding: 20px; border-radius: 10px; box-shadow: 0 3px 12px rgba(0,0,0,0.05); margin-bottom: 16px; border-left: 5px solid #D8A4B1; }
        .msg-meta { font-size: 13px; color: #7B5E45; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="topbar">
        <strong>Kotak Masuk Pesan Kontak</strong>
        <a href="{{ route('admin.dashboard') }}">← Kembali ke Dashboard</a>
    </div>

    <div class="container">
        @forelse ($messages as $msg)
            <div class="msg-card">
                <div class="msg-meta">
                    <strong>{{ $msg->nama }}</strong> ({{ $msg->email }}) — <em>{{ $msg->created_at->format('d M Y, H:i') }}</em>
                </div>
                <div style="font-weight: 600; margin-bottom: 6px;">Subjek: {{ $msg->subjek }}</div>
                <p style="margin: 0; line-height: 1.5;">{{ $msg->pesan }}</p>
            </div>
        @empty
            <div class="msg-card">Belum ada pesan masuk dari pengunjung.</div>
        @endforelse
    </div>
</body>
</html>