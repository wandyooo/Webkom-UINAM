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
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.simulasi') }}">Hasil & Analitik</a>
                    </li>
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0; display: inline;">
                        @csrf
                        <button type="submit" class="logout-button" style="margin: 0; display: inline;"><i class="fas fa-sign-in-alt"></i> Log out</button>
                    </form>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container py-4 mt-5">
        <h3 class="mb-4 text-success fw-bold">🎓 Kelola Simulasi UKOM</h3>
        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalTambahSoal">
            ➕ Tambah Soal
        </button>

        <div class="table-responsive mb-5">
            <table class="table table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Pertanyaan</th>
                        <th>Pilihan A</th>
                        <th>Pilihan B</th>
                        <th>Pilihan C</th>
                        <th>Pilihan D</th>
                        <th>Kunci</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($soal as $index => $s)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $s->pertanyaan }}</td>
                        <td>{{ $s->pilihan_a }}</td>
                        <td>{{ $s->pilihan_b }}</td>
                        <td>{{ $s->pilihan_c }}</td>
                        <td>{{ $s->pilihan_d }}</td>
                        <td><span class="fw-bold text-success">{{ strtoupper($s->jawaban_benar) }}</span></td>
                        <td>
                            <form action="{{ route('admin.soal.destroy', $s->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus soal ini?')"
                                    class="btn btn-danger btn-sm">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <h4 class="fw-bold text-success mb-3">📊 Hasil Simulasi Mahasiswa</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Mahasiswa</th>
                        <th>Tanggal</th>
                        <th>Jumlah Soal</th>
                        <th>Benar</th>
                        <th>Nilai (%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hasil as $index => $h)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $h->mahasiswa->name ?? 'Tidak diketahui' }}</td>
                        <td>{{ $h->created_at->format('d M Y H:i') }}</td>
                        <td>{{ $h->total_soal }}</td>
                        <td>{{ $h->jawaban_benar }}</td>
                        <td><span class="fw-bold text-success">{{ $h->nilai_akhir }}%</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada hasil simulasi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="modal fade" id="modalTambahSoal" tabindex="-1" aria-labelledby="modalTambahSoalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.soal.store') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="modalTambahSoalLabel">Tambah Soal Ujian</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Pertanyaan</label>
                            <textarea name="pertanyaan" class="form-control" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilihan A</label>
                            <input type="text" name="pilihan_a" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilihan B</label>
                            <input type="text" name="pilihan_b" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilihan C</label>
                            <input type="text" name="pilihan_c" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Pilihan D</label>
                            <input type="text" name="pilihan_d" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jawaban Benar</label>
                            <select name="jawaban_benar" class="form-select" required>
                                <option value="">-- Pilih Jawaban Benar --</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    </div>
    <footer>
        <p>© 2025 Webkom UINAM | Dashboard Admin</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>