<?php

namespace App\Http\Controllers;

use App\Models\LaporanSerangan;
use App\Models\Kecamatan;
use App\Models\JenisHama;
use App\Models\MusimTanam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetaController extends Controller
{
    public function index()
    {
        $hamaList = JenisHama::orderBy('nama')->get();
        $kecamatanList = Kecamatan::orderBy('nama')->get();
        $musimList = MusimTanam::orderByDesc('tanggal_mulai')->get();
        return view('peta.index', compact('hamaList', 'kecamatanList', 'musimList'));
    }

    public function data(Request $request)
    {
        $query = LaporanSerangan::with(['desa.kecamatan', 'jenisHama'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->whereIn('status', ['diterima', 'ditangani', 'selesai', 'menunggu']);
        }

        if ($request->filled('jenis_hama_id')) {
            $query->where('jenis_hama_id', $request->jenis_hama_id);
        }
        if ($request->filled('musim_tanam_id')) {
            $query->where('musim_tanam_id', $request->musim_tanam_id);
        }

        $data = $query->get()->map(function ($laporan) {
            return [
                'id'                => $laporan->id,
                'lat'               => (float) $laporan->latitude,
                'lng'               => (float) $laporan->longitude,
                'hama'              => $laporan->jenisHama->nama,
                'luas'              => $laporan->luas_serangan,
                'keparahan'         => $laporan->tingkat_keparahan,
                'status'            => $laporan->status,
                'status_label'      => $laporan->status_label,
                'kecamatan'         => $laporan->desa->kecamatan->nama ?? '-',
                'desa'              => $laporan->desa->nama ?? '-',
                'tanggal'           => $laporan->tanggal_laporan->format('d/m/Y'),
                'url'               => route('laporan.show', $laporan->id),
            ];
        });

        return response()->json($data);
    }
}
