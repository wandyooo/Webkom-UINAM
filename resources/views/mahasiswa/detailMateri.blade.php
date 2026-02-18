<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Materi Mahasiswa - Webkom UINAM</title>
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
                        <a class="nav-link active" href="#">Materi Ukom</a>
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
    <section class="hero-section2 mt-5">
        <div class="hero-content container">
            <h1 class="fw-bold">Materi Pembelajaran Webkom UINAM</h1>
        </div>
    </section>
    <div class="container mt-5 pt-3">
        <h4 class="fw-bold text-success mb-3 text-center text-md-start">
            Materi Pembelajaran
        </h4>
        <div class="row g-3">
            @foreach($detailMateri as $materi)
            <div class="col-md-4 col-sm-12">
                <div class="card p-3">
                    <h6 class="text-success fw-bold">{{ $materi->judul }}</h6>
                    <p>{{ Str::limit($materi->deskripsi, 100) }}</p>
                    @if($materi->file_path)
                    <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" class="btn btn-outline-success btn-sm w-100">
                        Lihat Materi
                    </a>
                    @else
                    <span class="text-muted">Tidak ada materi</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-4 d-flex justify-content-center">
            {{ $detailMateri->links('pagination::bootstrap-5') }}
        </div>
    </div>

    <footer>
        <p>© 2025 Webkom UINAM | Dashboard Mahasiswa</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>