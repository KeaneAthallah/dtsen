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

        // Optimized: Single query for all statistics
        $statistics = DB::table('family_data')
            ->selectRaw('
                COUNT(*) as total_penduduk,
                COUNT(DISTINCT nkk) as total_keluarga,
                SUM(CASE WHEN jenis_kelamin = "Laki-laki" THEN 1 ELSE 0 END) as laki_laki,
                SUM(CASE WHEN jenis_kelamin = "Perempuan" THEN 1 ELSE 0 END) as perempuan,
                SUM(CASE WHEN PBI_JK = 1 THEN 1 ELSE 0 END) as penerima_pbi,
                SUM(CASE WHEN bansos_pkh = 1 THEN 1 ELSE 0 END) as penerima_pkh,
                SUM(CASE WHEN bansos_sembako = 1 THEN 1 ELSE 0 END) as penerima_sembako,
                SUM(CASE WHEN disabilitas IS NOT NULL AND disabilitas != "" THEN 1 ELSE 0 END) as total_disabilitas
            ')
            ->where('kabupaten', $kabupaten)
            ->first();

        return view('kabupaten-detail', compact('kabupaten', 'data', 'statistics'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Optimized: Single query for all card statistics
        $cardStats = DB::table('family_data')
            ->selectRaw('
                COUNT(*) as total_penduduk,
                COUNT(DISTINCT nkk) as total_keluarga,
                COUNT(DISTINCT kabupaten) as total_kabupaten,
                SUM(CASE WHEN DATE(updated_at) = CURDATE() THEN 1 ELSE 0 END) as data_terupdate
            ')
            ->first();

        $totalPenduduk = $cardStats->total_penduduk;
        $totalKeluarga = $cardStats->total_keluarga;
        $totalKabupaten = $cardStats->total_kabupaten;
        $dataTerupdate = $cardStats->data_terupdate;

        // Map data - Optimized with single union query
        $mapData = DB::query()
            ->fromSub(function ($query) {
                // Kabupaten level data
                $query->from('family_data')
                    ->select(
                        'kabupaten',
                        'kode_kabupaten',
                        DB::raw('NULL as kecamatan'),
                        DB::raw('NULL as kode_wilayah'),
                        DB::raw('COUNT(*) as total_penduduk'),
                        DB::raw('COUNT(DISTINCT nkk) as total_keluarga'),
                        DB::raw('SUM(CASE WHEN PBI_JK = 1 THEN 1 ELSE 0 END) as penerima_pbi'),
                        DB::raw('SUM(CASE WHEN bansos_pkh = 1 THEN 1 ELSE 0 END) as penerima_pkh'),
                        DB::raw('SUM(CASE WHEN bansos_sembako = 1 THEN 1 ELSE 0 END) as penerima_sembako'),
                        DB::raw('SUM(CASE WHEN disabilitas IS NOT NULL AND disabilitas != "" THEN 1 ELSE 0 END) as total_disabilitas')
                    )
                    ->groupBy('kabupaten', 'kode_kabupaten')

                    // Kecamatan level data
                    ->unionAll(
                        DB::table('family_data')
                            ->select(
                                'kabupaten',
                                'kode_kabupaten',
                                'kecamatan',
                                'kode_wilayah',
                                DB::raw('COUNT(*) as total_penduduk'),
                                DB::raw('COUNT(DISTINCT nkk) as total_keluarga'),
                                DB::raw('SUM(CASE WHEN PBI_JK = 1 THEN 1 ELSE 0 END) as penerima_pbi'),
                                DB::raw('SUM(CASE WHEN bansos_pkh = 1 THEN 1 ELSE 0 END) as penerima_pkh'),
                                DB::raw('SUM(CASE WHEN bansos_sembako = 1 THEN 1 ELSE 0 END) as penerima_sembako'),
                                DB::raw('SUM(CASE WHEN disabilitas IS NOT NULL AND disabilitas != "" THEN 1 ELSE 0 END) as total_disabilitas')
                            )
                            ->whereNotNull('kecamatan')
                            ->where('kecamatan', '!=', '')
                            ->groupBy('kabupaten', 'kode_kabupaten', 'kecamatan', 'kode_wilayah')
                    );
            }, 'combined')
            ->orderBy('kabupaten')
            ->get();

        // Optimized: Limit query before grouping
        $recentActivities = FamilyData::select('kabupaten', 'updated_at')
            ->latest('updated_at')
            ->limit(100)
            ->get()
            ->groupBy(function ($item) {
                return $item->updated_at->format('Y-m-d H:i');
            })
            ->take(4);

        return view('dashboard', compact(
            'totalPenduduk',
            'totalKeluarga',
            'totalKabupaten',
            'dataTerupdate',
            'mapData',
            'recentActivities'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kabupaten' => 'nullable|string|max:10',
            'kode_wilayah' => 'nullable|string|max:20',
            'provinsi' => 'nullable|string|max:100',
            'kabupaten' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'desa_kelurahan' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'dusun' => 'nullable|string|max:100',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'desil_nasional' => 'nullable|string|max:10',
            'nkk' => 'nullable|string|size:16',
            'nik' => 'nullable|string|size:16',
            'nama' => 'nullable|string|max:150',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:100',
            'status_perkawinan' => 'nullable|string|max:50',
            'hubungan_keluarga' => 'nullable|string|max:50',
            'keberadaan_anggota_keluarga' => 'nullable|string|max:50',
            'disabilitas' => 'nullable|string|max:50',
            'keterangan_disabilitas' => 'nullable|string',
            'PBI_JK' => 'boolean',
            'bansos_pkh' => 'boolean',
            'bansos_sembako' => 'boolean',
            'nama_ibu_kandung' => 'nullable|string|max:150',
        ]);

        $familyData = FamilyData::create($validated);

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $familyData
        ], 201);
    }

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
        // Optimized: Use DB::table for better performance
        $data = DB::table('family_data')
            ->selectRaw('
                COUNT(*) as total_penduduk,
                COUNT(DISTINCT nkk) as total_keluarga,
                SUM(CASE WHEN jenis_kelamin = "Laki-laki" THEN 1 ELSE 0 END) as laki_laki,
                SUM(CASE WHEN jenis_kelamin = "Perempuan" THEN 1 ELSE 0 END) as perempuan,
                SUM(CASE WHEN PBI_JK = 1 THEN 1 ELSE 0 END) as penerima_pbi,
                SUM(CASE WHEN bansos_pkh = 1 THEN 1 ELSE 0 END) as penerima_pkh,
                SUM(CASE WHEN bansos_sembako = 1 THEN 1 ELSE 0 END) as penerima_sembako,
                SUM(CASE WHEN disabilitas IS NOT NULL AND disabilitas != "" THEN 1 ELSE 0 END) as total_disabilitas
            ')
            ->where('kabupaten', $kabupaten)
            ->first();

        return response()->json($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $familyData = FamilyData::findOrFail($id);

        $validated = $request->validate([
            'kode_kabupaten' => 'nullable|string|max:10',
            'kode_wilayah' => 'nullable|string|max:20',
            'provinsi' => 'nullable|string|max:100',
            'kabupaten' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'desa_kelurahan' => 'nullable|string|max:100',
            'alamat' => 'nullable|string',
            'dusun' => 'nullable|string|max:100',
            'rt' => 'nullable|string|max:10',
            'rw' => 'nullable|string|max:10',
            'desil_nasional' => 'nullable|string|max:10',
            'nkk' => 'nullable|string|size:16',
            'nik' => 'nullable|string|size:16',
            'nama' => 'nullable|string|max:150',
            'jenis_kelamin' => 'nullable|in:L,P',
            'tanggal_lahir' => 'nullable|date',
            'tempat_lahir' => 'nullable|string|max:100',
            'status_perkawinan' => 'nullable|string|max:50',
            'hubungan_keluarga' => 'nullable|string|max:50',
            'keberadaan_anggota_keluarga' => 'nullable|string|max:50',
            'disabilitas' => 'nullable|string|max:50',
            'keterangan_disabilitas' => 'nullable|string',
            'PBI_JK' => 'boolean',
            'bansos_pkh' => 'boolean',
            'bansos_sembako' => 'boolean',
            'nama_ibu_kandung' => 'nullable|string|max:150',
        ]);

        $familyData->update($validated);

        return response()->json([
            'message' => 'Data berhasil diperbarui',
            'data' => $familyData
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $familyData = FamilyData::findOrFail($id);
        $familyData->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }

    /**
     * Get family members by NKK
     */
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
        // Optimized: Single query for all statistics
        $statsQuery = DB::table('family_data')
            ->selectRaw('
                COUNT(*) as total_records,
                COUNT(DISTINCT nkk) as total_families,
                SUM(CASE WHEN PBI_JK = 1 THEN 1 ELSE 0 END) as pbi_jk_recipients,
                SUM(CASE WHEN bansos_pkh = 1 THEN 1 ELSE 0 END) as pkh_recipients,
                SUM(CASE WHEN bansos_sembako = 1 THEN 1 ELSE 0 END) as sembako_recipients,
                SUM(CASE WHEN jenis_kelamin = "L" THEN 1 ELSE 0 END) as male,
                SUM(CASE WHEN jenis_kelamin = "P" THEN 1 ELSE 0 END) as female
            ')
            ->first();

        $stats = [
            'total_records' => $statsQuery->total_records,
            'total_families' => $statsQuery->total_families,
            'pbi_jk_recipients' => $statsQuery->pbi_jk_recipients,
            'pkh_recipients' => $statsQuery->pkh_recipients,
            'sembako_recipients' => $statsQuery->sembako_recipients,
            'gender_distribution' => [
                'male' => $statsQuery->male,
                'female' => $statsQuery->female,
            ],
        ];

        return response()->json($stats);
    }
}
