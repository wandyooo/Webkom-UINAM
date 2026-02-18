<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Hasil Simulasi - Webkom UINAM</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet" />
    <link href="{{ asset('css/mahasiswa.css') }}" rel="stylesheet" />
</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="{{ asset('storage/images/Logo_UIN_Alauddin.png') }}" alt="UINAM Logo" />
                Webkom UINAM</a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto text-center">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('mahasiswa.dashboard') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('mahasiswa.detailMateri') }}">Materi Ukom</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('mahasiswa.riwayat') }}">Hasil & Analitik</a>
                    </li>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
                        @csrf
                        <button type="submit" class="login-button" style="margin: 0; display: inline;"><i class="fas fa-sign-in-alt"></i> Log out</button>
                    </form>
                </ul>
            </div>
        </div>
    </nav>

    </div>

    <div class="hero-section2 mt-5">
        <h3 class="text-success text-white fw-bold mb-4">📊 Hasil Simulasi Uji Kompetensi</h3>

        @if(isset($hasil))
        <div class="card shadow-sm mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <h5>Nama: {{ Auth::user()->name }}</h5>
                <p>Tanggal: {{ $hasil->created_at->format('d M Y H:i') }}</p>
                <hr>
                <h4 class="fw-bold text-success">Nilai: {{ $hasil->nilai_akhir }}%</h4>
                <p>Benar: {{ $hasil->jawaban_benar }} / {{ $hasil->total_soal }}</p>

                <a href="{{ route('mahasiswa.riwayat') }}" class="btn btn-outline-success mt-3">
                    📜 Lihat Riwayat Simulasi
                </a>
                <a href="{{ route('mahasiswa.simulasi') }}" class="btn btn-success mt-3">🔁 Ulangi Simulasi</a>
            </div>
        </div>
        @else
        <p class="text-muted mt-4">Belum ada hasil simulasi yang bisa ditampilkan.</p>
        @endif
    </div>
    <footer>
        <p>© 2025 Webkom UINAM | Dashboard Mahasiswa</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>