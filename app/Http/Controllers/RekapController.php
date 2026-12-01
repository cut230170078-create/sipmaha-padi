<?php

namespace App\Http\Controllers;

use App\Models\LaporanSerangan;
use App\Models\Kecamatan;
use App\Models\JenisHama;
use App\Models\MusimTanam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $query = LaporanSerangan::with(['desa.kecamatan', 'jenisHama', 'musimTanam', 'user']);

        if ($request->filled('musim_tanam_id')) {
            $query->where('musim_tanam_id', $request->musim_tanam_id);
        }
        if ($request->filled('jenis_hama_id')) {
            $query->where('jenis_hama_id', $request->jenis_hama_id);
        }
        if ($request->filled('kecamatan_id')) {
            $query->whereHas('desa', fn($q) => $q->where('kecamatan_id', $request->kecamatan_id));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tanggal_laporan', [$request->dari, $request->sampai]);
        }

        $laporan = $query->orderBy('tanggal_laporan')->get();

        // Ringkasan
        $totalLaporan = $laporan->count();
        $totalLuas = $laporan->sum('luas_serangan');
        $perHama = $laporan->groupBy(fn($l) => $l->jenisHama->nama ?? 'Tidak diketahui')
            ->map(fn($g) => ['count' => $g->count(), 'luas' => $g->sum('luas_serangan')]);
        $perStatus = $laporan->groupBy('status')->map(fn($g) => $g->count());

        $musimList = MusimTanam::orderByDesc('tanggal_mulai')->get();
        $hamaList = JenisHama::orderBy('nama')->get();
        $kecamatanList = Kecamatan::orderBy('nama')->get();

        return view('rekap.index', compact(
            'laporan', 'totalLaporan', 'totalLuas', 'perHama', 'perStatus',
            'musimList', 'hamaList', 'kecamatanList'
        ));
    }

    public function exportPdf(Request $request)
    {
        $query = LaporanSerangan::with(['desa.kecamatan', 'jenisHama', 'musimTanam', 'user']);

        if ($request->filled('musim_tanam_id')) {
            $query->where('musim_tanam_id', $request->musim_tanam_id);
        }
        if ($request->filled('jenis_hama_id')) {
            $query->where('jenis_hama_id', $request->jenis_hama_id);
        }
        if ($request->filled('kecamatan_id')) {
            $query->whereHas('desa', fn($q) => $q->where('kecamatan_id', $request->kecamatan_id));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tanggal_laporan', [$request->dari, $request->sampai]);
        }

        $laporan = $query->orderBy('tanggal_laporan')->get();
        $totalLaporan = $laporan->count();
        $totalLuas = $laporan->sum('luas_serangan');
        $tanggalCetak = now()->format('d/m/Y H:i');

        $pdf = Pdf::loadView('rekap.pdf', compact('laporan', 'totalLaporan', 'totalLuas', 'tanggalCetak'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Rekap-Serangan-Hama-' . date('Ymd') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = LaporanSerangan::with(['desa.kecamatan', 'jenisHama', 'musimTanam', 'user']);

        if ($request->filled('musim_tanam_id')) {
            $query->where('musim_tanam_id', $request->musim_tanam_id);
        }
        if ($request->filled('jenis_hama_id')) {
            $query->where('jenis_hama_id', $request->jenis_hama_id);
        }
        if ($request->filled('kecamatan_id')) {
            $query->whereHas('desa', fn($q) => $q->where('kecamatan_id', $request->kecamatan_id));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tanggal_laporan', [$request->dari, $request->sampai]);
        }

        $laporan = $query->orderBy('tanggal_laporan')->get();

        // Export manual CSV (tanpa Excel library agar tidak bergantung pada phpoffice/phpexcel yang abandoned)
        $filename = 'Rekap-Serangan-Hama-' . date('Ymd') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($laporan) {
            $file = fopen('php://output', 'w');
            // BOM untuk Excel
            fputs($file, "\xEF\xBB\xBF");
            // Header
            fputcsv($file, [
                'No', 'Tanggal Laporan', 'Pelapor', 'Kecamatan', 'Desa',
                'Jenis Hama', 'Luas Serangan (Ha)', 'Tingkat Keparahan',
                'Fase Tanam', 'Status', 'Musim Tanam',
            ]);
            // Data
            foreach ($laporan as $i => $l) {
                fputcsv($file, [
                    $i + 1,
                    $l->tanggal_laporan->format('d/m/Y'),
                    $l->user->nama ?? '-',
                    $l->desa->kecamatan->nama ?? '-',
                    $l->desa->nama ?? '-',
                    $l->jenisHama->nama ?? '-',
                    number_format($l->luas_serangan, 2),
                    ucfirst($l->tingkat_keparahan),
                    $l->fase_tanam ?? '-',
                    $l->status_label,
                    $l->musimTanam->nama ?? '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
