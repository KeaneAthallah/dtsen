<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FamilyData extends Model
{
    use HasFactory;

    protected $table = 'family_data';

    // Only mass-assignable fields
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

    // Type casting
    protected $casts = [
        'tanggal_lahir' => 'date',
        'PBI_JK' => 'boolean',
        'bansos_pkh' => 'boolean',
        'bansos_sembako' => 'boolean',
    ];

    // Disable timestamps if not used (remove if you use created_at/updated_at)
    // public $timestamps = false;

    // ===== SCOPES FOR FILTERING =====

    public function scopeByProvinsi($query, $provinsi)
    {
        return $query->where('provinsi', $provinsi);
    }

    public function scopeByKabupaten($query, $kabupaten)
    {
        return $query->where('kabupaten', $kabupaten);
    }

    public function scopeByKecamatan($query, $kecamatan)
    {
        return $query->where('kecamatan', $kecamatan);
    }

    public function scopeByNIK($query, $nik)
    {
        return $query->where('nik', $nik);
    }

    public function scopeByNKK($query, $nkk)
    {
        return $query->where('nkk', $nkk);
    }

    // Filter for any social assistance
    public function scopeWithBansos($query)
    {
        return $query->where(function ($q) {
            $q->where('PBI_JK', true)
                ->orWhere('bansos_pkh', true)
                ->orWhere('bansos_sembako', true);
        });
    }

    // Filter for specific bansos type
    public function scopeWithBansosType($query, $type)
    {
        return $query->where($type, true);
    }

    // Filter people with disabilities
    public function scopeWithDisabilitas($query)
    {
        return $query->where('disabilitas', '!=', 'Tidak Ada')
            ->whereNotNull('disabilitas')
            ->where('disabilitas', '!=', '');
    }

    // Filter by gender
    public function scopeByGender($query, $gender)
    {
        return $query->where('jenis_kelamin', $gender);
    }

    // Filter by age range (requires tanggal_lahir)
    public function scopeByAgeRange($query, $minAge = null, $maxAge = null)
    {
        if ($minAge !== null) {
            $maxDate = now()->subYears($minAge)->format('Y-m-d');
            $query->where('tanggal_lahir', '<=', $maxDate);
        }

        if ($maxAge !== null) {
            $minDate = now()->subYears($maxAge + 1)->format('Y-m-d');
            $query->where('tanggal_lahir', '>', $minDate);
        }

        return $query;
    }

    // Recent updates
    public function scopeRecentlyUpdated($query, $days = 7)
    {
        return $query->where('updated_at', '>=', now()->subDays($days));
    }

    // Updated today
    public function scopeUpdatedToday($query)
    {
        return $query->whereDate('updated_at', now()->toDateString());
    }

    // ===== ACCESSOR ATTRIBUTES =====

    // Get age from birth date
    public function getAgeAttribute()
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->age : null;
    }

    // Check if person has any bansos
    public function getHasBansosAttribute()
    {
        return $this->PBI_JK || $this->bansos_pkh || $this->bansos_sembako;
    }

    // Check if person has disability
    public function getHasDisabilitasAttribute()
    {
        return !empty($this->disabilitas)
            && $this->disabilitas !== 'Tidak Ada';
    }

    // Get full address
    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->alamat,
            $this->dusun ? "Dusun {$this->dusun}" : null,
            $this->rt ? "RT {$this->rt}" : null,
            $this->rw ? "RW {$this->rw}" : null,
            $this->desa_kelurahan,
            $this->kecamatan,
            $this->kabupaten,
            $this->provinsi,
        ]);

        return implode(', ', $parts);
    }

    // ===== HELPER METHODS =====

    // Get all family members by NKK
    public function getFamilyMembers()
    {
        return static::where('nkk', $this->nkk)
            ->where('id', '!=', $this->id)
            ->get();
    }

    // Check if this is family head
    public function isFamilyHead()
    {
        return strtolower($this->hubungan_keluarga) === 'kepala keluarga';
    }

    // Get bansos types as array
    public function getBansosTypes()
    {
        $types = [];

        if ($this->PBI_JK) $types[] = 'PBI JK';
        if ($this->bansos_pkh) $types[] = 'PKH';
        if ($this->bansos_sembako) $types[] = 'Sembako';

        return $types;
    }
}
