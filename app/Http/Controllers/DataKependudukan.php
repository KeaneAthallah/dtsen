<?php

namespace App\Http\Controllers;

use App\Exports\FamilyDataExport;
use App\Models\FamilyData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class DataKependudukan extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = FamilyData::query();

        // Apply all filters
        $query = $this->applyFilters($query, $request);

        // Sorting
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSorts = [
            'nik',
            'nkk',
            'nama',
            'tanggal_lahir',
            'jenis_kelamin',
            'kabupaten',
            'kecamatan',
            'created_at',
            'updated_at'
        ];

        if (in_array($sortField, $allowedSorts)) {
            $query->orderBy($sortField, $sortDirection);
        }

        // Get dynamic stats based on current filters
        $stats = $this->getDynamicStats($request);

        // Pagination with optimization
        $perPage = $request->get('per_page', 25);
        $data = $query->select([
            'id',
            'nik',
            'nkk',
            'nama',
            'jenis_kelamin',
            'tanggal_lahir',
            'provinsi',
            'kabupaten',
            'kecamatan',
            'desa_kelurahan',
            'alamat',
            'rt',
            'rw',
            'status_perkawinan',
            'hubungan_keluarga',
            'PBI_JK',
            'bansos_pkh',
            'bansos_sembako',
            'disabilitas'
        ])->paginate($perPage);

        // Append query parameters to pagination links
        $data->appends($request->all());

        // Get filter options for dropdowns (cached for 1 hour)
        $filterOptions = $this->getFilterOptions();

        return view('kependudukan', compact('data', 'filterOptions', 'stats'));
    }

    /**
     * Show statistics page with comprehensive charts
     */
    public function statistics(Request $request)
    {
        // Get filter options
        $filterOptions = $this->getFilterOptions();

        // Get initial statistics data
        $stats = $this->getStatisticsData($request);

        return view('statistic', compact('stats', 'filterOptions'));
    }

    /**
     * API endpoint for statistics (AJAX)
     */
    public function statisticsApi(Request $request)
    {
        $stats = $this->getStatisticsData($request);
        return response()->json($stats);
    }

    /**
     * Get comprehensive statistics data
     */
    private function getStatisticsData(Request $request)
    {
        $query = FamilyData::query();
        $query = $this->applyFilters($query, $request);

        // Basic counts
        $totalPenduduk = (clone $query)->count();
        $totalKeluarga = (clone $query)->distinct('nkk')->count('nkk');

        // Gender distribution
        $genderStats = (clone $query)
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->pluck('total', 'jenis_kelamin');

        // Age distribution (by groups)
        $ageGroups = (clone $query)
            ->select(DB::raw('
                CASE
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) < 5 THEN "0-4"
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 5 AND 14 THEN "5-14"
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 15 AND 24 THEN "15-24"
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 25 AND 34 THEN "25-34"
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 35 AND 44 THEN "35-44"
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 45 AND 54 THEN "45-54"
                    WHEN TIMESTAMPDIFF(YEAR, tanggal_lahir, CURDATE()) BETWEEN 55 AND 64 THEN "55-64"
                    ELSE "65+"
                END as age_group
            '), DB::raw('count(*) as total'))
            ->whereNotNull('tanggal_lahir')
            ->groupBy('age_group')
            ->orderByRaw('FIELD(age_group, "0-4", "5-14", "15-24", "25-34", "35-44", "45-54", "55-64", "65+")')
            ->get();

        // Marital status distribution
        $maritalStatus = (clone $query)
            ->select('status_perkawinan', DB::raw('count(*) as total'))
            ->whereNotNull('status_perkawinan')
            ->groupBy('status_perkawinan')
            ->get();

        // Bansos distribution
        $bansosStats = [
            'pbi' => (clone $query)->where('PBI_JK', true)->count(),
            'pkh' => (clone $query)->where('bansos_pkh', true)->count(),
            'sembako' => (clone $query)->where('bansos_sembako', true)->count(),
            'none' => (clone $query)
                ->where('PBI_JK', false)
                ->where('bansos_pkh', false)
                ->where('bansos_sembako', false)
                ->count(),
        ];

        // Disability distribution
        $disabilityStats = (clone $query)
            ->select('disabilitas', DB::raw('count(*) as total'))
            ->whereNotNull('disabilitas')
            ->where('disabilitas', '!=', '')
            ->groupBy('disabilitas')
            ->get();

        // Distribution by Kabupaten (top 10)
        $kabupatenStats = (clone $query)
            ->select('kabupaten', DB::raw('count(*) as total'))
            ->whereNotNull('kabupaten')
            ->groupBy('kabupaten')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Distribution by Kecamatan (top 10)
        $kecamatanStats = (clone $query)
            ->select('kecamatan', DB::raw('count(*) as total'))
            ->whereNotNull('kecamatan')
            ->groupBy('kecamatan')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Desil distribution
        $desilStats = (clone $query)
            ->select('desil_nasional', DB::raw('count(*) as total'))
            ->whereNotNull('desil_nasional')
            ->groupBy('desil_nasional')
            ->orderBy('desil_nasional')
            ->get();

        // Family size distribution
        $familySize = DB::table('family_data')
            ->select(DB::raw('nkk, count(*) as anggota'))
            ->groupBy('nkk')
            ->get()
            ->groupBy(function ($item) {
                if ($item->anggota <= 2) return '1-2';
                if ($item->anggota <= 4) return '3-4';
                if ($item->anggota <= 6) return '5-6';
                return '7+';
            })
            ->map(function ($group) {
                return $group->count();
            });

        return [
            'summary' => [
                'total_penduduk' => $totalPenduduk,
                'total_keluarga' => $totalKeluarga,
                'laki_laki' => $genderStats['L'] ?? 0,
                'perempuan' => $genderStats['P'] ?? 0,
            ],
            'gender' => $genderStats,
            'age_groups' => $ageGroups,
            'marital_status' => $maritalStatus,
            'bansos' => $bansosStats,
            'disability' => $disabilityStats,
            'kabupaten' => $kabupatenStats,
            'kecamatan' => $kecamatanStats,
            'desil' => $desilStats,
            'family_size' => $familySize,
        ];
    }

    /**
     * Apply filters to query
     */
    private function applyFilters($query, Request $request)
    {
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('nkk', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Filter by region
        if ($request->filled('provinsi')) {
            $query->byProvinsi($request->provinsi);
        }
        if ($request->filled('kabupaten')) {
            $query->byKabupaten($request->kabupaten);
        }
        if ($request->filled('kecamatan')) {
            $query->where('kecamatan', $request->kecamatan);
        }
        if ($request->filled('desa_kelurahan')) {
            $query->where('desa_kelurahan', $request->desa_kelurahan);
        }

        // Filter by gender
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Filter by status perkawinan
        if ($request->filled('status_perkawinan')) {
            $query->where('status_perkawinan', $request->status_perkawinan);
        }

        // Filter by desil
        if ($request->filled('desil_nasional')) {
            $query->where('desil_nasional', $request->desil_nasional);
        }

        // Filter by bansos
        if ($request->filled('with_bansos')) {
            $query->withBansos();
        }

        // Legacy bansos_type filter
        if ($request->filled('bansos_type')) {
            switch ($request->bansos_type) {
                case 'pbi':
                    $query->where('PBI_JK', true);
                    break;
                case 'pkh':
                    $query->where('bansos_pkh', true);
                    break;
                case 'sembako':
                    $query->where('bansos_sembako', true);
                    break;
                case 'any':
                    $query->withBansos();
                    break;
            }
        }

        // Filter by disability
        if ($request->filled('disabilitas') && $request->disabilitas !== 'all') {
            $query->where('disabilitas', $request->disabilitas);
        }

        return $query;
    }

    /**
     * Get dynamic stats based on current filters
     */
    private function getDynamicStats(Request $request)
    {
        $statsQuery = FamilyData::query();
        $statsQuery = $this->applyFilters($statsQuery, $request);

        $totalPenduduk = (clone $statsQuery)->count();
        $totalKeluarga = (clone $statsQuery)->distinct('nkk')->count('nkk');
        $penerimaPbi = (clone $statsQuery)->where('PBI_JK', true)->count();
        $penerimaPkh = (clone $statsQuery)->where('bansos_pkh', true)->count();
        $penerimaSembako = (clone $statsQuery)->where('bansos_sembako', true)->count();
        $penyandangDisabilitas = (clone $statsQuery)
            ->where('disabilitas', '!=', 'Tidak Ada')
            ->whereNotNull('disabilitas')
            ->count();

        $genderStats = (clone $statsQuery)
            ->select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->pluck('total', 'jenis_kelamin');

        return [
            'total_penduduk' => $totalPenduduk,
            'total_keluarga' => $totalKeluarga,
            'penerima_pbi' => $penerimaPbi,
            'penerima_pkh' => $penerimaPkh,
            'penerima_sembako' => $penerimaSembako,
            'penyandang_disabilitas' => $penyandangDisabilitas,
            'L' => $genderStats['L'] ?? 0,
            'P' => $genderStats['P'] ?? 0,
        ];
    }

    public function show($id)
    {
        $data = FamilyData::findOrFail($id);
        return view('kependudukan-show', compact('data'));
    }

    public function export(Request $request)
    {
        // Export functionality
    }

    private function getFilterOptions()
    {
        return Cache::remember('filter_options', 3600, function () {
            return [
                'provinsi' => FamilyData::select('provinsi')
                    ->distinct()
                    ->whereNotNull('provinsi')
                    ->orderBy('provinsi')
                    ->pluck('provinsi'),
                'kabupaten' => FamilyData::select('kabupaten')
                    ->distinct()
                    ->whereNotNull('kabupaten')
                    ->orderBy('kabupaten')
                    ->pluck('kabupaten'),
                'kecamatan' => FamilyData::select('kecamatan')
                    ->distinct()
                    ->whereNotNull('kecamatan')
                    ->orderBy('kecamatan')
                    ->pluck('kecamatan'),
            ];
        });
    }

    public function getStats()
    {
        return Cache::remember('kependudukan_stats', 600, function () {
            $genderStats = FamilyData::select('jenis_kelamin', DB::raw('count(*) as total'))
                ->groupBy('jenis_kelamin')
                ->get()
                ->pluck('total', 'jenis_kelamin');

            return [
                'total_penduduk' => FamilyData::count(),
                'total_keluarga' => FamilyData::distinct('nkk')->count('nkk'),
                'penerima_pbi' => FamilyData::where('PBI_JK', true)->count(),
                'penerima_pkh' => FamilyData::where('bansos_pkh', true)->count(),
                'penerima_sembako' => FamilyData::where('bansos_sembako', true)->count(),
                'penyandang_disabilitas' => FamilyData::where('disabilitas', '!=', 'Tidak Ada')
                    ->whereNotNull('disabilitas')
                    ->count(),
                'L' => $genderStats['L'] ?? 0,
                'P' => $genderStats['P'] ?? 0,
            ];
        });
    }

    public function statsApi(Request $request)
    {
        $stats = $this->getDynamicStats($request);
        return response()->json($stats);
    }

    public function clearCache()
    {
        Cache::forget('filter_options');
        Cache::forget('kependudukan_stats');
        return redirect()->back()->with('success', 'Cache berhasil dibersihkan');
    }
    public function exportFamilyData()
    {
        return Excel::download(new FamilyDataExport, 'family_data.csv', \Maatwebsite\Excel\Excel::CSV);
    }
    public function create() {}
    public function store(Request $request) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
