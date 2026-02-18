<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilUjian extends Model
{
    use HasFactory;
    protected $table = 'hasil_ujian';
    protected $fillable = [
        'mahasiswa_id',
        'total_soal',
        'jawaban_benar',
        'nilai_akhir',
        'waktu_selesai'
    ];
    protected $appends = ['nilai_akhir'];

    public function getNilaiAkhirAttribute()
    {
        if ($this->total_soal > 0) {
            return round(($this->jawaban_benar / $this->total_soal) * 100, 2);
        }
        return 0;
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function jawabanMahasiswa()
    {
        return $this->hasMany(JawabanMahasiswa::class, 'hasil_ujian_id');
    }
}
