<?php

namespace App\Http\Controllers;

use App\Imports\FamilyDatasImport;
use App\Models\FamilyData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class FamilyDataController extends Controller
{
    public function showKabupatenDetail($kabupaten)
    {
        $kabupaten = urldecode($kabupaten);

        $data = FamilyData::where('kabupaten', $kabupaten)
            ->with(['relasi_jika_ada'])
            ->paginate(50);

        // Optimized: Using the same logic as getDynamicStats
        $statsQuery = FamilyData::where('kabupaten', $kabupaten);

        $total_penduduk = (clone $statsQuery)->count();
        $total_keluarga = (clone $statsQuery)->distinct('nkk')->count('nkk');
        $penerima_pbi = (clone $statsQuery)->where('PBI_JK', true)->count();
        $penerima_pkh = (clone $statsQuery)->where('bansos_pkh', true)->count();
        $penerima_sembako = (clone $statsQuery)->where('bansos_sembako', true)->count();
        $total_disabilitas = (clone $statsQuery)
            ->where('disabilitas', '!=', 'Tidak Ada')
            ->whereNotNull('disabilitas')
            ->where('disabilitas', '!=', '')
            ->count();

        $genderStats = (clone $statsQuery)
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->pluck('total', 'jenis_kelamin');

        $statistics = (object) [
            'total_penduduk' => $total_penduduk,
            'total_keluarga' => $total_keluarga,
            'laki_laki' => $genderStats['Laki-laki'] ?? $genderStats['L'] ?? 0,
            'perempuan' => $genderStats['Perempuan'] ?? $genderStats['P'] ?? 0,
            'penerima_pbi' => $penerima_pbi,
            'penerima_pkh' => $penerima_pkh,
            'penerima_sembako' => $penerima_sembako,
            'total_disabilitas' => $total_disabilitas
        ];

        return view('kabupaten-detail', compact('kabupaten', 'data', 'statistics'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Optimized: Using cloned queries for accurate statistics
        $baseQuery = FamilyData::query();

        $totalPenduduk = (clone $baseQuery)->count();
        $totalKeluarga = (clone $baseQuery)->distinct('nkk')->count('nkk');
        $totalKabupaten = (clone $baseQuery)->distinct('kabupaten')->count('kabupaten');
        $dataTerupdate = (clone $baseQuery)
            ->whereDate('updated_at', DB::raw('CURDATE()'))
            ->count();
        return view('dashboard', compact(
            'totalPenduduk',
            'totalKeluarga',
            'totalKabupaten',
            'dataTerupdate',
        ));
    }

    /**
     * Store a newly created resource in storage.
     */


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $familyData = FamilyData::findOrFail($id);
        return response()->json($familyData);
    }

    public function getKabupatenDetail($kabupaten)
    {
        // Optimized: Using the same logic as getDynamicStats
        $statsQuery = FamilyData::where('kabupaten', $kabupaten);

        $total_penduduk = (clone $statsQuery)->count();
        $total_keluarga = (clone $statsQuery)->distinct('nkk')->count('nkk');
        $penerima_pbi = (clone $statsQuery)->where('PBI_JK', true)->count();
        $penerima_pkh = (clone $statsQuery)->where('bansos_pkh', true)->count();
        $penerima_sembako = (clone $statsQuery)->where('bansos_sembako', true)->count();
        $total_disabilitas = (clone $statsQuery)
            ->where('disabilitas', '!=', 'Tidak Ada')
            ->whereNotNull('disabilitas')
            ->where('disabilitas', '!=', '')
            ->count();

        $genderStats = (clone $statsQuery)
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->pluck('total', 'jenis_kelamin');

        $data = (object) [
            'total_penduduk' => $total_penduduk,
            'total_keluarga' => $total_keluarga,
            'laki_laki' => $genderStats['Laki-laki'] ?? $genderStats['L'] ?? 0,
            'perempuan' => $genderStats['Perempuan'] ?? $genderStats['P'] ?? 0,
            'penerima_pbi' => $penerima_pbi,
            'penerima_pkh' => $penerima_pkh,
            'penerima_sembako' => $penerima_sembako,
            'total_disabilitas' => $total_disabilitas
        ];

        return response()->json($data);
    }

    public function getByFamily($nkk)
    {
        $familyMembers = FamilyData::byNKK($nkk)->get();

        return response()->json([
            'nkk' => $nkk,
            'total_members' => $familyMembers->count(),
            'data' => $familyMembers
        ]);
    }

    /**
     * Get statistics
     */
    public function statistics()
    {
        // Optimized: Using cloned queries for accurate statistics
        $baseQuery = FamilyData::query();

        $total_records = (clone $baseQuery)->count();
        $total_families = (clone $baseQuery)->distinct('nkk')->count('nkk');
        $pbi_jk_recipients = (clone $baseQuery)->where('PBI_JK', true)->count();
        $pkh_recipients = (clone $baseQuery)->where('bansos_pkh', true)->count();
        $sembako_recipients = (clone $baseQuery)->where('bansos_sembako', true)->count();

        $genderStats = (clone $baseQuery)
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->pluck('total', 'jenis_kelamin');

        $stats = [
            'total_records' => $total_records,
            'total_families' => $total_families,
            'pbi_jk_recipients' => $pbi_jk_recipients,
            'pkh_recipients' => $pkh_recipients,
            'sembako_recipients' => $sembako_recipients,
            'gender_distribution' => [
                'male' => $genderStats['L'] ?? 0,
                'female' => $genderStats['P'] ?? 0,
            ],
        ];

        return response()->json($stats);
    }
}
