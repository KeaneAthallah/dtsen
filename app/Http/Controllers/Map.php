<?php

namespace App\Http\Controllers;

use App\Models\FamilyData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Map extends Controller
{
    public function index()
    {
        // Map data - Kabupaten level
        $kabupatenData = FamilyData::select(
            'kabupaten',
            'kode_kabupaten',
            DB::raw('NULL as kecamatan'),
            DB::raw('NULL as kode_wilayah')
        )
            ->groupBy('kabupaten', 'kode_kabupaten')
            ->get()
            ->map(function ($item) {
                $kabupatenQuery = FamilyData::where('kabupaten', $item->kabupaten);

                return (object) [
                    'kabupaten' => $item->kabupaten,
                    'kode_kabupaten' => $item->kode_kabupaten,
                    'kecamatan' => null,
                    'kode_wilayah' => null,
                    'total_penduduk' => (clone $kabupatenQuery)->count(),
                    'total_keluarga' => (clone $kabupatenQuery)->distinct('nkk')->count('nkk'),
                    'penerima_pbi' => (clone $kabupatenQuery)->where('PBI_JK', true)->count(),
                    'penerima_pkh' => (clone $kabupatenQuery)->where('bansos_pkh', true)->count(),
                    'penerima_sembako' => (clone $kabupatenQuery)->where('bansos_sembako', true)->count(),
                    'total_disabilitas' => (clone $kabupatenQuery)
                        ->where('disabilitas', '!=', 'Tidak Ada')
                        ->whereNotNull('disabilitas')
                        ->where('disabilitas', '!=', '')
                        ->count()
                ];
            });

        // Map data - Kecamatan level
        $kecamatanData = FamilyData::select(
            'kabupaten',
            'kode_kabupaten',
            'kecamatan',
            'kode_wilayah'
        )
            ->whereNotNull('kecamatan')
            ->where('kecamatan', '!=', '')
            ->groupBy('kabupaten', 'kode_kabupaten', 'kecamatan', 'kode_wilayah')
            ->get()
            ->map(function ($item) {
                $kecamatanQuery = FamilyData::where('kabupaten', $item->kabupaten)
                    ->where('kecamatan', $item->kecamatan);

                return (object) [
                    'kabupaten' => $item->kabupaten,
                    'kode_kabupaten' => $item->kode_kabupaten,
                    'kecamatan' => $item->kecamatan,
                    'kode_wilayah' => $item->kode_wilayah,
                    'total_penduduk' => (clone $kecamatanQuery)->count(),
                    'total_keluarga' => (clone $kecamatanQuery)->distinct('nkk')->count('nkk'),
                    'penerima_pbi' => (clone $kecamatanQuery)->where('PBI_JK', true)->count(),
                    'penerima_pkh' => (clone $kecamatanQuery)->where('bansos_pkh', true)->count(),
                    'penerima_sembako' => (clone $kecamatanQuery)->where('bansos_sembako', true)->count(),
                    'total_disabilitas' => (clone $kecamatanQuery)
                        ->where('disabilitas', '!=', 'Tidak Ada')
                        ->whereNotNull('disabilitas')
                        ->where('disabilitas', '!=', '')
                        ->count()
                ];
            });

        // Merge kabupaten and kecamatan data
        $mapData = $kabupatenData->merge($kecamatanData)->sortBy('kabupaten')->values();

        return view('map', compact(
            'mapData',
        ));
    }
}
