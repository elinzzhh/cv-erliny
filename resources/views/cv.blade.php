<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV | Erliny Zahwa Pramudya</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Montserrat:wght@600&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="logo">EZP.</div>
        <nav>
            <ul id="navLinks" class="nav-links">
                <li><a href="#profil">Profil</a></li>
                <li><a href="#pendidikan">Pendidikan</a></li>
                <li><a href="#pengalaman">Pengalaman</a></li>
                <li><a href="#keahlian">Keahlian</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#kontak">Kontak</a></li>
                <li><a href="{{ route('login') }}">Admin</a></li>
            </ul>
        </nav>
        <div class="nav-actions">
            <button id="darkModeToggle" class="btn outline mode-btn">🌙 Dark Mode</button>
            <button id="menuToggle" class="hamburger" aria-label="Buka Menu Navigasi">☰</button>
        </div>
    </header>

    <main>
        <section id="profil" class="hero section-padding">
            <div class="hero-text">
                <h1>Erliny Zahwa Pramudya</h1>
                <h2 class="sub-judul">Mahasiswa D4 Teknologi Rekayasa Multimedia</h2>
                <div class="ringkasan">
                    <p>Mahasiswa Sarjana Terapan Teknologi Rekayasa Multimedia di Politeknik Elektronika Negeri Surabaya (PENS) yang memiliki keahlian berpikir analitis, manajemen data dan administrasi, serta koordinasi lapangan. Berpengalaman mengelola dan memvalidasi data 1.800+ mahasiswa baru secara tanggap menggunakan rumus otomatis di Google Spreadsheet. Mampu mengolah data dengan ketelitian tinggi berkat minat mendalam pada matematika dan partisipasi aktif dalam olimpiade sains tingkat nasional.</p>
                </div>
            </div>
            <div class="hero-img">
                <div class="img-wrapper">
                    <img src="{{ asset('foto_cvweb_erliny.jpeg') }}" alt="Foto Erliny">
                    <div class="accent-box"></div>
                </div>
            </div>
        </section>

        <section id="pendidikan" class="section-padding bg-pink">
            <h1 class="section-title">Riwayat Pendidikan</h1>
            <div class="card-container">
                @foreach ($educations as $edu)
                    <div class="card">
                        <div class="card-header accordion-header">
                            <h3 class="sub-judul">{{ $edu['institusi'] }}</h3>
                            <span class="icon-toggle">▼</span>
                        </div>
                        <div class="accordion-content">
                            <p>{{ $edu['jurusan'] }} | {{ $edu['periode'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="pengalaman" class="section-padding">
            <h1 class="section-title">Pengalaman Organisasi</h1>
            <div class="timeline">
                @foreach ($experiences as $exp)
                    @php
                        $poinList = explode("\n", str_replace("\r", "", $exp->deskripsi));
                    @endphp
                    <div class="timeline-item">
                        <div class="accordion-header">
                            <h3 class="sub-judul">{{ $exp->organisasi }} <span class="icon-toggle">▼</span></h3>
                        </div>
                        <div class="accordion-content">
                            <p class="role">{{ $exp->posisi }} | {{ $exp->periode }}</p>
                            <ul>
                                @foreach ($poinList as $poin)
                                    @if (trim($poin) !== '')
                                        <li>{{ trim($poin) }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section id="keahlian" class="section-padding bg-pink">
            <h1 class="section-title">Keahlian (Skills)</h1>
            <p class="section-subtitle">*Klik kotak skill di bawah untuk melihat detail keahlian</p>
            <div class="grid-skills">
                <div class="skill-box">
                    <h3 class="sub-judul">
                        Kesekretariatan & Olah Data
                        <span class="icon-toggle">▼</span>
                    </h3>
                    <ul>
                        @foreach ($skills as $skill)
                            <li><strong>{{ $skill->nama_skill }}</strong> - ({{ $skill->tingkat }})</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        <section id="projects" class="section-padding">
            <h1 class="section-title">Project</h1>

            <form action="{{ route('cv.index') }}#projects" method="GET" class="project-filter-form">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul project..."
                >
                <select name="kategori">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" {{ request('kategori') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-filter">Cari / Filter</button>
                @if (request('search') || request('kategori'))
                    <a href="{{ route('cv.index') }}#projects" class="btn outline">Reset</a>
                @endif
            </form>

            <div class="grid-projects">
                @forelse ($projects as $project)
                    <div class="project-card">
                        <div class="project-meta">
                            <span class="project-badge">{{ $project->kategori }}</span>
                            <span class="project-year">{{ $project->tahun }}</span>
                        </div>
                        <h3 class="sub-judul">{{ $project->judul }}</h3>
                        <p>{{ $project->deskripsi }}</p>
                    </div>
                @empty
                    <div class="empty-msg">
                        Data project tidak ditemukan untuk pencarian atau kategori tersebut.
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <footer id="kontak" class="footer">
        <h1 class="section-title">Hubungi Saya</h1>

        @if (session('success_pesan'))
            <div class="alert-db-success">{{ session('success_pesan') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-db-error">{{ $errors->first() }}</div>
        @endif

        <form id="contactForm" action="{{ route('pesan.kirim') }}" method="POST" data-mode="php" class="contact-form" novalidate>
            @csrf
            <input type="text" id="name" name="nama" value="{{ old('nama') }}" placeholder="Nama Lengkap">
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Email (misal: nama@email.com)">
            <input type="text" id="subjek" name="subjek" value="{{ old('subjek') }}" placeholder="Subjek Pesan">
            <textarea id="message" name="pesan" rows="4" placeholder="Tulis pesan Anda di sini...">{{ old('pesan') }}</textarea>
            <button type="submit" class="btn btn-submit">Kirim Pesan</button>
            <p id="formStatus" class="form-status"></p>
        </form>

        <p class="copyright">© 2026 Erliny Zahwa Pramudya. Dibuat menggunakan Laravel, HTML, CSS, & JavaScript.</p>
    </footer>

    <script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>

