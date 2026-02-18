<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SoalUjian;
use App\Models\HasilUjian;

class AdminUjianController extends Controller
{
    public function index()
    {
        $soal = SoalUjian::latest()->get();
        $hasil = HasilUjian::with('mahasiswa')->latest()->get();
        return view('admin.simulasi', compact('soal', 'hasil'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string',
            'pilihan_a' => 'required|string',
            'pilihan_b' => 'required|string',
            'pilihan_c' => 'required|string',
            'pilihan_d' => 'required|string',
            'jawaban_benar' => 'required|string',
        ]);

        SoalUjian::create($validated);

        return back()->with('success', 'Soal berhasil ditambahkan.');
    }


    public function destroy($id)
    {
        SoalUjian::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Soal berhasil dihapus!');
    }
}
