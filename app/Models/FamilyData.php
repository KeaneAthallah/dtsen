<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyData extends Model
{
    use HasFactory;

    protected $table = 'family_data';

    protected $fillable = [
        'kode_kabupaten',
        'kode_wilayah',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'desa_kelurahan',
        'alamat',
        'dusun',
        'rt',
        'rw',
        'desil_nasional',
        'nkk',
        'nik',
        'nama',
        'jenis_kelamin',
        'tanggal_lahir',
        'tempat_lahir',
        'status_perkawinan',
        'hubungan_keluarga',
        'keberadaan_anggota_keluarga',
        'disabilitas',
        'keterangan_disabilitas',
        'PBI_JK',
        'bansos_pkh',
        'bansos_sembako',
        'nama_ibu_kandung',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'PBI_JK' => 'boolean',
        'bansos_pkh' => 'boolean',
        'bansos_sembako' => 'boolean',
    ];

    // Scopes for filtering
    public function scopeByProvinsi($query, $provinsi)
    {
        return $query->where('provinsi', $provinsi);
    }

    public function scopeByKabupaten($query, $kabupaten)
    {
        return $query->where('kabupaten', $kabupaten);
    }

    public function scopeByNIK($query, $nik)
    {
        return $query->where('nik', $nik);
    }

    public function scopeByNKK($query, $nkk)
    {
        return $query->where('nkk', $nkk);
    }

    public function scopeWithBansos($query)
    {
        return $query->where(function ($q) {
            $q->where('PBI_JK', true)
                ->orWhere('bansos_pkh', true)
                ->orWhere('bansos_sembako', true);
        });
    }
}
