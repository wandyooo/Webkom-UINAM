<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Materi;

class Controller extends BaseController
{
    public function __construct()
    {
        $this->middleware(['auth', 'mahasiswa'])->only(['simulasi', 'riwayat']);
    }

    public function index()
    {
        $materiList = Materi::latest()->paginate(6);
        $mahasiswaId = auth()->id();

        $hasilTerakhir = \App\Models\HasilUjian::where('mahasiswa_id', $mahasiswaId)
            ->latest()
            ->first();

        return view('mahasiswa.dashboard', compact('materiList', 'hasilTerakhir'));
    }
    public function detailMateri()
    {
        $detailMateri = Materi::latest()->paginate(9);
        return view('mahasiswa.detailMateri', compact('detailMateri'));
    }
}
