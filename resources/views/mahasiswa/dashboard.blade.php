<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Mahasiswa - Webkom UINAM</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <link href="{{ asset('css/mahasiswa.css') }}" rel="stylesheet" />
</head>

<body>
  <!-- Navbar -->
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
            <a class="nav-link active" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('mahasiswa.detailMateri') }}">Materi Ukom</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('mahasiswa.riwayat') }}">Hasil & Analitik</a>
          </li>

          @guest
          {{-- Jika belum login --}}
          <li class="nav-item">
            <a class="login-button" href="{{ route('login') }}" style="margin: 0; display: flex;">
              <i class="#" style="margin: 0; display: inline;"></i> Log in
            </a>
          </li>
          @else
          {{-- Jika sudah login --}}
          <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
              @csrf
              <button type="submit" class="login-button" style="margin: 0; display: inline;">
                <i class="#" style="margin: 0; display: inline;"></i>Log out
              </button>
            </form>
          </li>
          @endguest
        </ul>
      </div>

    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section mt-5">
    <div class="hero-content container">
      <h1 class="fw-bold">Selamat Datang di Webkom UINAM</h1>
      <p class="lead">
        Lihat progres, hasil, dan materi
        pembelajaran UKOM anda
      </p>
    </div>
  </section>

  <!-- Main Content -->
  <div class="container mt-5 pt-3">
    <h3 class="mb-4 text-success fw-bold text-center text-md-start">
      Dashboard Mahasiswa
    </h3>

    <div class="row g-4">
      <div class="col-md-6 col-sm-12">
        <div class="card p-3 h-100">
          <h5 class="fw-bold text-success">Simulasi Ukom</h5>
          <small class="text-muted">Kerjakan simulasi ujian untuk menguji sejauh mana pemahaman Anda.</small>
          <a href="{{ route('mahasiswa.simulasi') }}" class="btn btn-success w-100 mt-auto">Mulai Simulasi</a>
        </div>
      </div>

      <div class="col-md-6 col-sm-12">
        <div class="card p-3 h-100">
          <h5 class="fw-bold text-success">Hasil Ujian Terakhir</h5>

          @if($hasilTerakhir)
          <p><strong>Nilai:</strong> {{ $hasilTerakhir->nilai_akhir }}%</p>
          <p><strong>Jumlah Benar:</strong> {{ $hasilTerakhir->jawaban_benar }} / {{ $hasilTerakhir->total_soal }}</p>
          <p><strong>Tanggal:</strong> {{ $hasilTerakhir->created_at->format('d M Y H:i') }}</p>
          <a href="{{ route('mahasiswa.riwayat') }}" class="btn btn-success w-100 mt-auto">
            Lihat Detail Analitik
          </a>
          @else
          <p><strong>Nilai:</strong> - </p>
          <p><strong>Jumlah Benar:</strong> - </p>
          <p><strong>Tanggal:</strong> - </p>
          <button class="btn btn-secondary w-100 mt-auto" disabled>Belum Ada Data</button>
          @endif
        </div>
      </div>

      <div class="mt-5">
        <h4 class="fw-bold text-success mb-3 text-center text-md-start">
          Materi Pembelajaran
        </h4>
        <div class="row g-3">
          @foreach($materiList as $materi)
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
          {{ $materiList->links('pagination::bootstrap-5') }}
        </div>
      </div>

      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
<footer>
  <p>© 2025 Webkom UINAM | Dashboard Mahasiswa</p>
</footer>

</html>