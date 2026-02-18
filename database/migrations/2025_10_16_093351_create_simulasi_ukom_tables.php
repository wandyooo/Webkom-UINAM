<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('soal_ujian', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('pertanyaan');
            $table->string('pilihan_a');
            $table->string('pilihan_b');
            $table->string('pilihan_c')->nullable();
            $table->string('pilihan_d')->nullable();
            $table->string('jawaban_benar');
            $table->timestamps();
        });

        Schema::create('hasil_ujian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('users')->onDelete('cascade');
            $table->integer('total_soal');
            $table->integer('jawaban_benar');
            $table->float('nilai_akhir'); // dalam persen
            $table->timestamp('waktu_selesai')->nullable();
            $table->timestamps();
        });

        Schema::create('jawaban_mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hasil_ujian_id')->constrained('hasil_ujian')->onDelete('cascade');
            $table->foreignId('soal_id')->constrained('soal_ujian')->onDelete('cascade');
            $table->string('jawaban_dipilih')->nullable(); // misalnya 'A', 'B', 'C'
            $table->boolean('is_benar')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_mahasiswa');
        Schema::dropIfExists('hasil_ujian');
        Schema::dropIfExists('soal_ujian');
    }
};
