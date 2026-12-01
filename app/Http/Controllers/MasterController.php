<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Desa;
use App\Models\JenisHama;
use App\Models\MusimTanam;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    // ===================== KECAMATAN =====================
    public function kecamatan()
    {
        $data = Kecamatan::withCount('desa')->orderBy('nama')->paginate(30);
        return view('master.kecamatan', compact('data'));
    }

    // ===================== DESA =====================
    public function desa(Request $request)
    {
        $query = Desa::with('kecamatan');
        if ($request->filled('kecamatan_id')) {
            $query->where('kecamatan_id', $request->kecamatan_id);
        }
        $data = $query->orderBy('nama')->paginate(30)->withQueryString();
        $kecamatanList = Kecamatan::orderBy('nama')->get();
        return view('master.desa', compact('data', 'kecamatanList'));
    }

    public function storeDesa(Request $request)
    {
        $validated = $request->validate([
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'nama'         => 'required|string|max:100',
        ]);
        Desa::create($validated);
        return back()->with('success', 'Desa berhasil ditambahkan.');
    }

    public function updateDesa(Request $request, Desa $desa)
    {
        $validated = $request->validate([
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'nama'         => 'required|string|max:100',
        ]);
        $desa->update($validated);
        return back()->with('success', 'Desa berhasil diperbarui.');
    }

    public function destroyDesa(Desa $desa)
    {
        $desa->delete();
        return back()->with('success', 'Desa berhasil dihapus.');
    }

    // ===================== JENIS HAMA =====================
    public function hama()
    {
        $data = JenisHama::orderBy('nama')->paginate(15);
        return view('master.hama', compact('data'));
    }

    public function storeHama(Request $request)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:100|unique:jenis_hama,nama',
            'deskripsi'     => 'nullable|string',
            'rekomendasi'   => 'nullable|string',
            'ambang_batas'  => 'nullable|numeric|min:0',
        ]);
        JenisHama::create($validated);
        return back()->with('success', 'Jenis hama berhasil ditambahkan.');
    }

    public function updateHama(Request $request, JenisHama $jenisHama)
    {
        $validated = $request->validate([
            'nama'          => 'required|string|max:100|unique:jenis_hama,nama,' . $jenisHama->id,
            'deskripsi'     => 'nullable|string',
            'rekomendasi'   => 'nullable|string',
            'ambang_batas'  => 'nullable|numeric|min:0',
        ]);
        $jenisHama->update($validated);
        return back()->with('success', 'Jenis hama berhasil diperbarui.');
    }

    public function destroyHama(JenisHama $jenisHama)
    {
        $jenisHama->delete();
        return back()->with('success', 'Jenis hama berhasil dihapus.');
    }

    // ===================== MUSIM TANAM =====================
    public function musimTanam()
    {
        $data = MusimTanam::orderByDesc('tanggal_mulai')->paginate(15);
        return view('master.musim-tanam', compact('data'));
    }

    public function storeMusimTanam(Request $request)
    {
        $validated = $request->validate([
            'nama'             => 'required|string|max:50',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'required|date|after_or_equal:tanggal_mulai',
        ]);
        MusimTanam::create($validated);
        return back()->with('success', 'Musim tanam berhasil ditambahkan.');
    }

    public function updateMusimTanam(Request $request, MusimTanam $musimTanam)
    {
        $validated = $request->validate([
            'nama'             => 'required|string|max:50',
            'tanggal_mulai'    => 'required|date',
            'tanggal_selesai'  => 'required|date|after_or_equal:tanggal_mulai',
        ]);
        $musimTanam->update($validated);
        return back()->with('success', 'Musim tanam berhasil diperbarui.');
    }

    public function destroyMusimTanam(MusimTanam $musimTanam)
    {
        $musimTanam->delete();
        return back()->with('success', 'Musim tanam berhasil dihapus.');
    }

    // API: desa berdasarkan kecamatan (untuk form laporan)
    public function desaByKecamatan(Kecamatan $kecamatan)
    {
        return response()->json($kecamatan->desa()->orderBy('nama')->get(['id', 'nama']));
    }
}
