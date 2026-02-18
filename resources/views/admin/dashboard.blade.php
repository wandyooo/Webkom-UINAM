<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard | Webkom UINAM</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet" />
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet" />

</head>

<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img
                    src="{{ asset('storage/images/Logo_UIN_Alauddin.png') }}"
                    alt="UINAM Logo" />
                Webkom Admin
            </a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.simulasi') }}">Hasil & Analitik</a>
                    </li>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
                        @csrf
                        <button type="submit" class="logout-button" style="margin: 0; display: inline;"><i class="fas fa-sign-in-alt"></i> Log out</button>
                    </form>
                </ul>
            </div>
        </div>
    </nav>
    <section class="hero-section mt-5">
        <div class="hero-content container">
            <h1 class="fw-bold">Selamat Datang di Webkom UINAM</h1>
            <p class="lead">
                Dashboard Admin untuk mengelola data, materi, dan hasil Uji Kompetensi
                Mahasiswa
            </p>
        </div>
    </section>

    <div class="container mt-5">
        <h3 class="fw-semibold text-success mb-4">Ringkasan Statistik</h3>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card dashboard-card text-center p-3">
                    <i class="bi bi-people card-icon"></i>
                    <h6 class="mt-2 text-muted">Total User</h6>
                    <h2 class="fw-bold text-success">{{ $totalUser }}</h2>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card dashboard-card text-center p-3">
                    <i class="bi bi-journal-text card-icon"></i>
                    <h6 class="mt-2 text-muted">Total Materi UKOM</h6>
                    <h2 class="fw-bold text-success">{{ $totalMateri }}</h2>
                </div>
            </div>
        </div>

        <div class="card dashboard-card mt-5 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold text-success mb-0">Daftar Materi UKOM</h5>
                <button
                    class="btn btn-success"
                    data-bs-toggle="modal"
                    data-bs-target="#addMateriModal">
                    <i class="bi bi-plus-circle"></i>+ Tambah Materi
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Judul Materi</th>
                            <th>Deskripsi Singkat</th>
                            <th>Tanggal Upload</th>
                            <th>File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materi as $index => $m)
                        <tr>
                            <td>{{ $materi->firstItem() + $index }}</td>
                            <td>{{ $m->judul }}</td>
                            <td>{{ Str::limit($m->deskripsi, 60) }}</td>
                            <td>{{ $m->created_at->format('d M Y') }}</td>
                            <td>
                                @if($m->file_path)
                                <a
                                    href="{{ asset('storage/' . $m->file_path) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-outline-success">Lihat File</a>
                                @else
                                <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>
                                <button
                                    class="btn btn-success"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editMateriModal{{ $m->id }}">
                                    ✏️ Edit
                                </button>
                                <form
                                    action="{{ route('admin.materi.destroy', $m->id) }}"
                                    method="POST"
                                    style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus materi ini?')"
                                        class="btn-delete">
                                        <i class="bi bi-trash"></i>Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                Belum ada materi yang ditambahkan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4 d-flex justify-content-center">
                    {{ $materi->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>

    <div
        class="modal fade"
        id="addMateriModal"
        tabindex="-1"
        aria-labelledby="addMateriLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addMateriLabel">Tambah Materi UKOM</h5>
                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form
                        action="{{ route('admin.materi.store') }}"
                        method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Materi</label>
                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                placeholder="Masukkan judul materi"
                                required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="3"
                                placeholder="Tuliskan deskripsi singkat"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Upload File Materi (opsional)</label>
                            <input
                                type="file"
                                name="file_materi"
                                class="form-control"
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" />
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Simpan Materi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

     @foreach($materi as $m)
    <div
        class="modal fade"
        id="editMateriModal{{ $m->id }}"
        tabindex="-1"
        aria-labelledby="editMateriLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="editMateriLabel">Edit Materi UKOM</h5>
                    <button
                        type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form
                        action="{{ route('admin.materi.update', $m->id) }}"
                        method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Materi</label>
                            <input
                                type="text"
                                name="judul"
                                class="form-control"
                                placeholder="Masukkan judul materi"
                                value="{{ old('judul', $m->judul) }}"
                                required />
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi</label>
                            <textarea
                                name="deskripsi"
                                class="form-control"
                                rows="3"
                                placeholder="Tuliskan deskripsi singkat">{{ old('deskripsi', $m->deskripsi) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Upload File Materi (opsional)</label>
                            <input
                                type="file"
                                name="file_materi"
                                class="form-control"
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.zip" />
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            Simpan Materi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    <footer>
        <p>© 2025  Webkom UINAM | Dashboard Admin</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>