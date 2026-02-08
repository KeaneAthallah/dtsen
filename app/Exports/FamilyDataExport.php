<?php

namespace App\Exports;

use App\Models\FamilyData;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class FamilyDataExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading, ShouldAutoSize
{
    public function query()
    {
        return FamilyData::query(); // no ->get() or ->all()
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kode Kabupaten',
            'Kode Wilayah',
            'Provinsi',
            'Kabupaten',
            'Kecamatan',
            'Desa/Kelurahan',
            'Alamat',
            'Dusun',
            'RT',
            'RW',
            'Desil Nasional',
            'NKK',
            'NIK',
            'Nama',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'Tempat Lahir',
            'Status Perkawinan',
            'Hubungan Keluarga',
            'Keberadaan Anggota',
            'Disabilitas',
            'Keterangan Disabilitas',
            'PBI JK',
            'Bansos PKH',
            'Bansos Sembako',
            'Nama Ibu Kandung',
            'Age',
            'Has Bansos',
            'Has Disabilitas',
            'Full Address',
            'Created At',
            'Updated At'
        ];
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->kode_kabupaten,
            $row->kode_wilayah,
            $row->provinsi,
            $row->kabupaten,
            $row->kecamatan,
            $row->desa_kelurahan,
            $row->alamat,
            $row->dusun,
            $row->rt,
            $row->rw,
            $row->desil_nasional,
            $row->nkk,
            $row->nik,
            $row->nama,
            $row->jenis_kelamin,
            optional($row->tanggal_lahir)->format('Y-m-d'),
            $row->tempat_lahir,
            $row->status_perkawinan,
            $row->hubungan_keluarga,
            $row->keberadaan_anggota_keluarga,
            $row->disabilitas,
            $row->keterangan_disabilitas,
            $row->PBI_JK ? 'Ya' : 'Tidak',
            $row->bansos_pkh ? 'Ya' : 'Tidak',
            $row->bansos_sembako ? 'Ya' : 'Tidak',
            $row->nama_ibu_kandung,
            $row->age,
            $row->has_bansos ? 'Ya' : 'Tidak',
            $row->has_disabilitas ? 'Ya' : 'Tidak',
            $row->full_address,
            $row->created_at,
            $row->updated_at,
        ];
    }

    public function chunkSize(): int
    {
        return 3000; // process 2000 rows at a time
    }
}
