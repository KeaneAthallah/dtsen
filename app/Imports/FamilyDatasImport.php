<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FamilyDatasImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    protected $progress;

    public function __construct($progress)
    {
        $this->progress = $progress;
    }

    public function collection(Collection $rows)
    {
        $batch = [];

        foreach ($rows as $row) {
            $batch[] = [
                'kode_kabupaten' => $row['kode_kabupaten'] ?? null,
                'kode_wilayah' => $row['kode_wilayah'] ?? null,
                'provinsi' => $row['provinsi'] ?? null,
                'kabupaten' => $row['kabupaten'] ?? null,
                'kecamatan' => $row['kecamatan'] ?? null,
                'desa_kelurahan' => $row['desa_kelurahan'] ?? null,
                'alamat' => $row['alamat'] ?? null,
                'dusun' => $row['dusun'] ?? null,
                'rt' => $row['rt'] ?? null,
                'rw' => $row['rw'] ?? null,
                'desil_nasional' => $row['desil_nasional'] ?? null,
                'nkk' => $row['nkk'] ?? null,
                'nik' => $row['nik'] ?? null,
                'nama' => $row['nama'] ?? null,
                'jenis_kelamin' => $row['jenis_kelamin'] ?? null,
                'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
                'tempat_lahir' => $row['tempat_lahir'] ?? null,
                'status_perkawinan' => $row['status_perkawinan'] ?? null,
                'hubungan_keluarga' => $row['hubungan_keluarga'] ?? null,
                'keberadaan_anggota_keluarga' => $row['keberadaan_anggota_keluarga'] ?? null,
                'disabilitas' => $row['disabilitas'] ?? null,
                'keterangan_disabilitas' => $row['keterangan_disabilitas'] ?? null,
                'PBI_JK' => $row['pbi_jk'] ?? 0,
                'bansos_pkh' => $row['bansos_pkh'] ?? 0,
                'bansos_sembako' => $row['bansos_sembako'] ?? 0,
                'nama_ibu_kandung' => $row['nama_ibu_kandung'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // update progress bar for each row
            $this->progress->advance();
        }

        DB::table('family_data')->insert($batch);
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
