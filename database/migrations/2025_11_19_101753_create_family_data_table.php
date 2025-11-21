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
        Schema::create('family_data', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kabupaten', 10)->nullable();
            $table->string('kode_wilayah', 20)->nullable();
            $table->string('provinsi', 100)->nullable();
            $table->string('kabupaten', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('desa_kelurahan', 100)->nullable();
            $table->text('alamat')->nullable();
            $table->string('dusun', 100)->nullable();
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10)->nullable();
            $table->string('desil_nasional', 10)->nullable();
            $table->string('nkk', 16)->nullable()->comment('Nomor Kartu Keluarga');
            $table->string('nik', 16)->nullable()->comment('Nomor Induk Kependudukan');
            $table->string('nama', 150)->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable()->comment('L: Laki-laki, P: Perempuan');
            $table->date('tanggal_lahir')->nullable();
            $table->string('tempat_lahir', 100)->nullable();
            $table->string('status_perkawinan', 50)->nullable();
            $table->string('hubungan_keluarga', 50)->nullable();
            $table->string('keberadaan_anggota_keluarga', 50)->nullable();
            $table->string('disabilitas', 50)->nullable();
            $table->text('keterangan_disabilitas')->nullable();
            $table->integer('PBI_JK')->comment('Penerima Bantuan Iuran Jaminan Kesehatan');
            $table->integer('bansos_pkh')->comment('Bantuan Sosial Program Keluarga Harapan');
            $table->integer('bansos_sembako')->comment('Bantuan Sosial Sembako');
            $table->string('nama_ibu_kandung', 150)->nullable();
            $table->timestamps();

            $table->index('nik');
            $table->index('nkk');
            $table->index('kode_kabupaten');
            $table->index('provinsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_data');
    }
};
