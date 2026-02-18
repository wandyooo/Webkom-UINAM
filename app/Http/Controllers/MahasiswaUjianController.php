<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SoalUjian;
use App\Models\HasilUjian;
use App\Models\JawabanMahasiswa;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MahasiswaUjianController extends Controller
{
    public function index()
    {
        $soal = SoalUjian::inRandomOrder()->get();
        return view('mahasiswa.simulasi', compact('soal'));
    }

    public function submit(Request $request)
    {
        $user = Auth::user();
        $jawaban = $request->input('jawaban', []); 
        $soalIds = $request->input('soal_ids', []); 

        $soalList = SoalUjian::whereIn('id', $soalIds)->get();

        $benar = 0;
        $jawabanRecords = [];

        foreach ($soalList as $soal) {
            $dipilih = $jawaban[$soal->id] ?? null;
            $isBenar = $dipilih === $soal->jawaban_benar;
            if ($isBenar) $benar++;

            $jawabanRecords[] = [
                'hasil_ujian_id' => 0, 
                'soal_id' => $soal->id,
                'jawaban_dipilih' => $dipilih,
                'is_benar' => $isBenar,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $total = $soalList->count();
        $nilai = $total > 0 ? round(($benar / $total) * 100, 2) : 0;

        $hasil = HasilUjian::create([
            'mahasiswa_id' => $user->id,
            'total_soal' => $total,
            'jawaban_benar' => $benar,
            'nilai_akhir' => $nilai,
            'waktu_selesai' => now(),
        ]);

        foreach ($jawabanRecords as &$record) {
            $record['hasil_ujian_id'] = $hasil->id;
        }

        \App\Models\JawabanMahasiswa::insert($jawabanRecords);

        return redirect()->route('mahasiswa.hasil', $hasil->id);
    }

    public function autoSubmit(Request $request)
    {
        $user = Auth::user();
        $jawaban = $request->input('jawaban', []);
        $soalIds = array_keys($jawaban);

        if (empty($soalIds)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada jawaban dikirim.']);
        }

        $soalList = SoalUjian::whereIn('id', $soalIds)->get();
        $benar = 0;

        foreach ($soalList as $soal) {
            $dipilih = $jawaban[$soal->id] ?? null;
            if ($dipilih === $soal->jawaban_benar) {
                $benar++;
            }
        }

        $total = count($jawaban);
        $nilai = $total > 0 ? round(($benar / $total) * 100, 2) : 0;

        $hasil = HasilUjian::create([
            'mahasiswa_id' => $user->id,
            'total_soal' => $total,
            'jawaban_benar' => $benar,
            'nilai_akhir' => $nilai,
            'waktu_selesai' => now(),
        ]);

        foreach ($soalList as $soal) {
            $dipilih = $jawaban[$soal->id] ?? null;
            JawabanMahasiswa::create([
                'hasil_ujian_id' => $hasil->id,
                'soal_id' => $soal->id,
                'jawaban_dipilih' => $dipilih,
                'is_benar' => $dipilih === $soal->jawaban_benar,
            ]);
        }

        return response()->json([
            'success' => true,
            'redirect' => route('mahasiswa.hasil', $hasil->id)
        ]);
    }


    public function hasil(Request $request)
    {

        $hasil = HasilUjian::where('mahasiswa_id', Auth::id())
            ->latest()
            ->first();

        if (!$hasil) {
            return redirect()->route('mahasiswa.simulasi')->with('error', 'Belum ada hasil simulasi.');
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => route('mahasiswa.hasil')
            ]);
        }

        return view('mahasiswa.hasil_simulasi', compact('hasil'));
    }

    public function riwayat()
    {
        $riwayat = \App\Models\HasilUjian::where('mahasiswa_id', auth()->id())
            ->latest()
            ->get();

        return view('mahasiswa.riwayat_simulasi', compact('riwayat'));
    }
}
