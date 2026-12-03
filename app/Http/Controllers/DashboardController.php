<?php

namespace App\Http\Controllers;

use App\Models\LaporanSerangan;
use App\Models\JenisHama;
use App\Models\Kecamatan;
use App\Models\MusimTanam;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Query dasar
        $query = LaporanSerangan::query();

        // Filter berdasarkan role
        if ($user->isPetani()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isPetugas() && $user->kecamatan_id) {
            $query->whereHas('desa', function ($q) use ($user) {
                $q->where('kecamatan_id', $user->kecamatan_id);
            });
        }

        $totalLaporan     = (clone $query)->count();
        $menungguVerif    = (clone $query)->where('status', 'menunggu')->count();
        $diterimaCount    = (clone $query)->whereIn('status', ['diterima', 'ditangani', 'selesai'])->count();
        $totalLuasHa      = (clone $query)->whereIn('status', ['diterima', 'ditangani', 'selesai'])->sum('luas_serangan');

        // Serangan per hama (pie chart)
        $seranganPerHama = (clone $query)
            ->whereIn('status', ['diterima', 'ditangani', 'selesai'])
            ->join('jenis_hama', 'laporan_serangan.jenis_hama_id', '=', 'jenis_hama.id')
            ->select('jenis_hama.nama', DB::raw('COUNT(*) as total'), DB::raw('SUM(luas_serangan) as total_luas'))
            ->groupBy('jenis_hama.nama')
            ->get();

        // Serangan per bulan (line chart, 6 bulan terakhir)
        $seranganPerBulan = (clone $query)
            ->whereIn('status', ['diterima', 'ditangani', 'selesai'])
            ->where('tanggal_laporan', '>=', now()->subMonths(6))
            ->select(
                DB::raw("DATE_FORMAT(tanggal_laporan, '%Y-%m') as bulan"),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(luas_serangan) as total_luas')
            )
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Sebaran per kecamatan (bar chart)
        $seranganPerKecamatan = LaporanSerangan::query()
            ->whereIn('status', ['diterima', 'ditangani', 'selesai'])
            ->join('desa', 'laporan_serangan.desa_id', '=', 'desa.id')
            ->join('kecamatan', 'desa.kecamatan_id', '=', 'kecamatan.id')
            ->select('kecamatan.nama', DB::raw('SUM(luas_serangan) as total_luas'), DB::raw('COUNT(*) as total'))
            ->groupBy('kecamatan.nama')
            ->orderByDesc('total_luas')
            ->limit(10)
            ->get();

        // Peringatan dini: kecamatan yang melewati ambang batas
        $peringatan = LaporanSerangan::query()
            ->whereIn('status', ['diterima', 'ditangani'])
            ->join('desa', 'laporan_serangan.desa_id', '=', 'desa.id')
            ->join('kecamatan', 'desa.kecamatan_id', '=', 'kecamatan.id')
            ->join('jenis_hama', 'laporan_serangan.jenis_hama_id', '=', 'jenis_hama.id')
            ->select(
                'kecamatan.nama as kecamatan',
                'jenis_hama.nama as hama',
                'jenis_hama.ambang_batas',
                DB::raw('SUM(luas_serangan) as total_luas')
            )
            ->groupBy('kecamatan.nama', 'jenis_hama.nama', 'jenis_hama.ambang_batas')
            ->havingRaw('SUM(luas_serangan) >= jenis_hama.ambang_batas')
            ->orderByDesc('total_luas')
            ->get();

        // 5 laporan terbaru
        $laporanTerbaru = LaporanSerangan::with(['desa.kecamatan', 'jenisHama', 'user'])
            ->when($user->isPetani(), fn($q) => $q->where('user_id', $user->id))
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalLaporan', 'menungguVerif', 'diterimaCount', 'totalLuasHa',
            'seranganPerHama', 'seranganPerBulan', 'seranganPerKecamatan',
            'peringatan', 'laporanTerbaru'
        ));
    }
}
