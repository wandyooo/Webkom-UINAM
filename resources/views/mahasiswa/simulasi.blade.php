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
                        <a class="nav-link" href="#">Materi Ukom</a>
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
    <div class="container py-4 mt-5">
        <h3 class="mb-4 text-success fw-bold ">🧠 Simulasi Uji Kompetensi</h3>
        {{-- TIMER --}}
        <div class="alert alert-warning text-center fw-bold fs-5" id="timer">
            ⏳ Waktu tersisa: <span id="countdown">180:00</span> menit
        </div>
        <form action="{{ route('mahasiswa.simulasi.submit') }}" method="POST" id="simulasiForm">
            @csrf
            @foreach($soal as $index => $s)
            <input type="hidden" name="soal_ids[]" value="{{ $s->id }}">
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5>{{ $index + 1 }}. {{ $s->pertanyaan }}</h5>
                    @foreach(['A','B','C','D'] as $opsi)
                    <div class="form-check">
                        <input class="form-check-input" type="radio"
                            name="jawaban[{{ $s->id }}]"
                            value="{{ $opsi }}"
                            id="soal_{{ $s->id }}_{{ $opsi }}">
                        <label class="form-check-label" for="soal_{{ $s->id }}_{{ $opsi }}">
                            <strong>{{ $opsi }}.</strong> {{ $s->{'pilihan_' . strtolower($opsi)} }}
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
            <button type="submit" class="btn btn-success w-100">Kirim Jawaban</button>
        </form>
    </div>
    <footer>
        <p>© 2025 Webkom UINAM | Dashboard Mahasiswa</p>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let waktu = 180 * 60; 
        const timer = setInterval(() => {
            let menit = Math.floor(waktu / 60);
            let detik = waktu % 60;
            document.getElementById('timer').innerText = `${menit}:${detik < 10 ? '0' : ''}${detik}`;

            waktu--;
            if (waktu < 0) {
                clearInterval(timer);
                alert('⏰ Waktu habis! Jawaban Anda akan dikirim otomatis.');

                const jawaban = {};
                document.querySelectorAll('input[type=radio]').forEach(el => {
                    const soalId = el.name.replace('jawaban[', '').replace(']', '');
                    if (!(soalId in jawaban)) {
                        const checked = document.querySelector(`input[name="jawaban[${soalId}]"]:checked`);
                        jawaban[soalId] = checked ? checked.value : null;
                    }
                });

                const soalIds = Array.from(document.querySelectorAll('input[name="soal_ids[]"]')).map(el => el.value);

                fetch('{{ route("mahasiswa.autoSubmit") }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            jawaban,
                            soal_ids: soalIds
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            window.location.href = data.redirect;
                        } else {
                            alert('Gagal mengirim jawaban otomatis.');
                        }
                    })
                    .catch(err => console.error(err));
            }
        }, 1000);
    </script>
</body>

</html>