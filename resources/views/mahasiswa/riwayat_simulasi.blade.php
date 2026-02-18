<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Riwayat Simulasi - Webkom UINAM</title>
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
                        <a class="nav-link active" href="#">Hasil & Analitik</a>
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
    <div class="container py-4 mt-5">
        <h3 class="text-success fw-bold mb-4 text-center">📜 Riwayat Simulasi Anda</h3>

        @if($riwayat->isEmpty())
        <div class="text-center text-muted mt-4">
            <p>Belum ada riwayat simulasi yang tersimpan.</p>
            <a href="{{ route('mahasiswa.simulasi') }}" class="btn btn-success mt-2">Mulai Simulasi Sekarang</a>
        </div>
        @else
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead class="table-success text-center">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Total Soal</th>
                        <th>Benar</th>
                        <th>Nilai (%)</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach($riwayat as $index => $r)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $r->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $r->total_soal }}</td>
                        <td>{{ $r->jawaban_benar }}</td>
                        <td><strong class="text-success">{{ $r->nilai_akhir }}%</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
    <footer>
        <p>© 2025 Webkom UINAM | Dashboard Mahasiswa</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>