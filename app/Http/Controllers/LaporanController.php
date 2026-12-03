<?php

namespace App\Http\Controllers;

use App\Models\LaporanSerangan;
use App\Models\Desa;
use App\Models\JenisHama;
use App\Models\MusimTanam;
use App\Models\Pengendalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $query = LaporanSerangan::with(['desa.kecamatan', 'jenisHama', 'user', 'musimTanam']);

        // Filter berdasarkan role
        if ($user->isPetani()) {
            $query->where('user_id', $user->id);
        } elseif ($user->isPetugas() && $user->kecamatan_id) {
            $query->whereHas('desa', fn($q) => $q->where('kecamatan_id', $user->kecamatan_id));
        }

        // Filter tambahan
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jenis_hama_id')) {
            $query->where('jenis_hama_id', $request->jenis_hama_id);
        }
        if ($request->filled('kecamatan_id')) {
            $query->whereHas('desa', fn($q) => $q->where('kecamatan_id', $request->kecamatan_id));
        }
        if ($request->filled('musim_tanam_id')) {
            $query->where('musim_tanam_id', $request->musim_tanam_id);
        }
        if ($request->filled('dari') && $request->filled('sampai')) {
            $query->whereBetween('tanggal_laporan', [$request->dari, $request->sampai]);
        }

        $laporan = $query->latest()->paginate(15)->withQueryString();
        $hamaList = JenisHama::orderBy('nama')->get();
        $kecamatanList = \App\Models\Kecamatan::orderBy('nama')->get();
        $musimList = MusimTanam::orderByDesc('tanggal_mulai')->get();

        return view('laporan.index', compact('laporan', 'hamaList', 'kecamatanList', 'musimList'));
    }

    public function create()
    {
        $kecamatanList = \App\Models\Kecamatan::orderBy('nama')->get();
        $desaList = Desa::with('kecamatan')->orderBy('nama')->get();
        $hamaList = JenisHama::orderBy('nama')->get();
        $musimList = MusimTanam::orderByDesc('tanggal_mulai')->get();
        return view('laporan.create', compact('kecamatanList', 'desaList', 'hamaList', 'musimList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'desa_id'          => 'required|exists:desa,id',
            'jenis_hama_id'    => 'required|exists:jenis_hama,id',
            'musim_tanam_id'   => 'required|exists:musim_tanam,id',
            'tanggal_laporan'  => 'required|date',
            'luas_serangan'    => 'required|numeric|min:0.01',
            'tingkat_keparahan'=> 'required|in:ringan,sedang,berat,puso',
            'fase_tanam'       => 'required|string|max:50',
            'latitude'         => 'nullable|numeric|between:-90,90',
            'longitude'        => 'nullable|numeric|between:-180,180',
            'catatan'          => 'nullable|string|max:2000',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'desa_id.required'           => 'Desa/gampong wajib dipilih.',
            'jenis_hama_id.required'     => 'Jenis hama wajib dipilih.',
            'musim_tanam_id.required'    => 'Musim tanam wajib dipilih.',
            'tanggal_laporan.required'   => 'Tanggal laporan wajib diisi.',
            'luas_serangan.required'     => 'Luas serangan wajib diisi.',
            'tingkat_keparahan.required' => 'Tingkat keparahan wajib dipilih.',
            'fase_tanam.required'        => 'Fase tanam wajib dipilih.',
            'foto.image'                 => 'File harus berupa gambar.',
            'foto.max'                   => 'Ukuran foto maksimal 5 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('laporan-foto', 'public');
        }

        LaporanSerangan::create([
            ...$validated,
            'user_id' => auth()->id(),
            'foto'    => $fotoPath,
            'status'  => 'menunggu',
        ]);

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi.');
    }

    public function show(LaporanSerangan $laporan)
    {
        $laporan->load(['desa.kecamatan', 'jenisHama', 'user', 'musimTanam', 'verifikator', 'pengendalian.user']);
        return view('laporan.show', compact('laporan'));
    }

    public function edit(LaporanSerangan $laporan)
    {
        $this->authorizeEdit($laporan);

        $desaList = Desa::with('kecamatan')->orderBy('nama')->get();
        $hamaList = JenisHama::orderBy('nama')->get();
        $musimList = MusimTanam::orderByDesc('tanggal_mulai')->get();
        return view('laporan.edit', compact('laporan', 'desaList', 'hamaList', 'musimList'));
    }

    public function update(Request $request, LaporanSerangan $laporan)
    {
        $this->authorizeEdit($laporan);

        $validated = $request->validate([
            'desa_id'          => 'required|exists:desa,id',
            'jenis_hama_id'    => 'required|exists:jenis_hama,id',
            'musim_tanam_id'   => 'required|exists:musim_tanam,id',
            'tanggal_laporan'  => 'required|date',
            'luas_serangan'    => 'required|numeric|min:0.01',
            'tingkat_keparahan'=> 'required|in:ringan,sedang,berat,puso',
            'fase_tanam'       => 'required|string|max:50',
            'latitude'         => 'nullable|numeric|between:-90,90',
            'longitude'        => 'nullable|numeric|between:-180,180',
            'catatan'          => 'nullable|string|max:2000',
            'foto'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        if ($request->hasFile('foto')) {
            if ($laporan->foto) Storage::disk('public')->delete($laporan->foto);
            $validated['foto'] = $request->file('foto')->store('laporan-foto', 'public');
        }

        $laporan->update([
            ...$validated,
            'status' => 'menunggu', // kembali ke menunggu setelah revisi
        ]);

        return redirect()->route('laporan.show', $laporan)
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(LaporanSerangan $laporan)
    {
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }
        if ($laporan->foto) Storage::disk('public')->delete($laporan->foto);
        $laporan->delete();
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }

    public function verifikasi(Request $request, LaporanSerangan $laporan)
    {
        if (!auth()->user()->canVerify()) {
            abort(403);
        }

        $validated = $request->validate([
            'status'             => 'required|in:diterima,ditolak,revisi,ditangani,selesai',
            'catatan_verifikasi' => 'nullable|string|max:1000',
        ]);

        $laporan->update([
            'status'             => $validated['status'],
            'catatan_verifikasi' => $validated['catatan_verifikasi'],
            'verifikator_id'     => auth()->id(),
        ]);

        $labelStatus = match($validated['status']) {
            'diterima' => 'diterima',
            'ditolak'  => 'ditolak',
            'revisi'   => 'diminta revisi',
            default    => $validated['status'],
        };

        return redirect()->route('laporan.show', $laporan)
            ->with('success', "Laporan berhasil {$labelStatus}.");
    }

    public function storePengendalian(Request $request, LaporanSerangan $laporan)
    {
        if (!auth()->user()->canVerify()) {
            abort(403);
        }

        $validated = $request->validate([
            'tanggal'        => 'required|date',
            'tindakan'       => 'required|string|max:255',
            'luas_ditangani' => 'nullable|numeric|min:0',
            'keterangan'     => 'nullable|string|max:1000',
        ]);

        Pengendalian::create([
            ...$validated,
            'laporan_id' => $laporan->id,
            'user_id'    => auth()->id(),
        ]);

        // Update status jika belum
        if ($laporan->status === 'diterima') {
            $laporan->update(['status' => 'ditangani']);
        }

        return redirect()->route('laporan.show', $laporan)
            ->with('success', 'Catatan pengendalian berhasil ditambahkan.');
    }

    private function authorizeEdit(LaporanSerangan $laporan): void
    {
        $user = auth()->user();
        if (!$user->isAdmin() && $laporan->user_id !== $user->id) {
            abort(403);
        }
        if (!in_array($laporan->status, ['menunggu', 'revisi'])) {
            abort(403, 'Laporan yang sudah diverifikasi tidak bisa diubah.');
        }
    }
}
