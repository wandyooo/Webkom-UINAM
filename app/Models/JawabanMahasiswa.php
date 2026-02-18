<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JawabanMahasiswa extends Model
{
    use HasFactory;
    protected $table = 'jawaban_mahasiswa';
    protected $fillable = [
        'hasil_ujian_id',
        'soal_id',
        'jawaban_dipilih',
        'is_benar'
    ];

    public function hasilUjian()
    {
        return $this->belongsTo(HasilUjian::class, 'hasil_ujian_id');
    }

    public function soal()
    {
        return $this->belongsTo(SoalUjian::class, 'soal_id');
    }
}
