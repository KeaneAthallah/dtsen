<?php

namespace App\Http\Controllers;

use App\Models\FamilyData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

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
     * Apply filters to query - UPDATED TO MATCH FamilyDataController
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

        // Filter by region - SAME AS FamilyDataController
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

        // Filter by gender - SAME AS FamilyDataController
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Filter by status perkawinan - ADDED TO MATCH FamilyDataController
        if ($request->filled('status_perkawinan')) {
            $query->where('status_perkawinan', $request->status_perkawinan);
        }

        // Filter by desil - ADDED TO MATCH FamilyDataController
        if ($request->filled('desil_nasional')) {
            $query->where('desil_nasional', $request->desil_nasional);
        }

        // Filter by bansos - UPDATED TO MATCH FamilyDataController
        if ($request->filled('with_bansos')) {
            $query->withBansos();
        }

        // Keep legacy bansos_type filter for backward compatibility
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

        // Filter by disability - UPDATED TO MATCH FamilyDataController
        if ($request->filled('disabilitas') && $request->disabilitas !== 'all') {
            $query->where('disabilitas', $request->disabilitas);
        }

        return $query;
    }

    /**
     * Get dynamic stats based on current filters - UPDATED TO MATCH FamilyDataController
     */
    private function getDynamicStats(Request $request)
    {
        // Create a fresh query with the same filters
        $statsQuery = FamilyData::query();
        $statsQuery = $this->applyFilters($statsQuery, $request);

        // Calculate stats - SAME AS FamilyDataController
        $totalPenduduk = (clone $statsQuery)->count();
        $totalKeluarga = (clone $statsQuery)->distinct('nkk')->count('nkk');
        $penerimaPbi = (clone $statsQuery)->where('PBI_JK', true)->count();
        $penerimaPkh = (clone $statsQuery)->where('bansos_pkh', true)->count();
        $penerimaSembako = (clone $statsQuery)->where('bansos_sembako', true)->count();
        $penyandangDisabilitas = (clone $statsQuery)
            ->where('disabilitas', '!=', 'Tidak Ada')
            ->whereNotNull('disabilitas')
            ->count();

        // Gender distribution - SAME AS FamilyDataController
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
        // Export functionality can be added here
        // Using Laravel Excel or similar package
    }

    private function getFilterOptions()
    {
        // Cache filter options for 1 hour to improve performance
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
        // Cache overall stats for 10 minutes (without filters)
        return Cache::remember('kependudukan_stats', 600, function () {
            // Gender distribution - SAME AS FamilyDataController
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

    /**
     * API endpoint for stats (if using AJAX)
     */
    public function statsApi(Request $request)
    {
        $stats = $this->getDynamicStats($request);
        return response()->json($stats);
    }

    /**
     * Clear cache (for admin purposes)
     */
    public function clearCache()
    {
        Cache::forget('filter_options');
        Cache::forget('kependudukan_stats');

        return redirect()->back()->with('success', 'Cache berhasil dibersihkan');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
