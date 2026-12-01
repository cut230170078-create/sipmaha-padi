<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Rekap Serangan Hama Padi — Kabupaten Aceh Utara</title>
<style>
    * { font-family: Arial, sans-serif; font-size: 9pt; margin: 0; padding: 0; }
    body { padding: 10px; }
    .header { text-align: center; margin-bottom: 12px; border-bottom: 2px solid #1a6b3a; padding-bottom: 8px; }
    .header h1 { font-size: 13pt; color: #1a6b3a; }
    .header h2 { font-size: 10pt; color: #333; font-weight: normal; }
    .header p { font-size: 8pt; color: #666; margin-top: 2px; }
    .summary { display: flex; gap: 10px; margin-bottom: 10px; }
    .summary-box { border: 1px solid #dce8e1; border-radius: 4px; padding: 5px 10px; background: #f4f7f5; flex: 1; }
    .summary-box .val { font-size: 16pt; font-weight: bold; color: #1a6b3a; }
    .summary-box .lbl { font-size: 7pt; color: #666; }
    table { width: 100%; border-collapse: collapse; margin-top: 6px; }
    th { background: #1a6b3a; color: #fff; padding: 4px 6px; text-align: left; font-size: 8pt; }
    td { padding: 3px 6px; border-bottom: 1px solid #e8e8e8; font-size: 8pt; }
    tr:nth-child(even) td { background: #f8fbf9; }
    .badge { padding: 1px 5px; border-radius: 3px; font-size: 7pt; display: inline-block; }
    .badge-ringan { background: #d4edda; color: #155724; }
    .badge-sedang { background: #fff3cd; color: #856404; }
    .badge-berat { background: #f8d7da; color: #721c24; }
    .badge-puso { background: #343a40; color: #fff; }
    .footer { text-align: right; margin-top: 10px; font-size: 7pt; color: #999; border-top: 1px solid #dce; padding-top: 4px; }
</style>
</head>
<body>
<div class="header">
    <h1>🌾 SIPMAHA Padi</h1>
    <h2>Rekap Laporan Serangan Hama Tanaman Padi</h2>
    <h2>Kabupaten Aceh Utara</h2>
    <p>Tanggal Cetak: {{ $tanggalCetak }}</p>
</div>

<div class="summary">
    <div class="summary-box">
        <div class="val">{{ $totalLaporan }}</div>
        <div class="lbl">Total Laporan</div>
    </div>
    <div class="summary-box">
        <div class="val">{{ number_format($totalLuas, 2) }}</div>
        <div class="lbl">Total Luas (Ha)</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th style="width:25px;">No</th>
            <th>Tanggal</th>
            <th>Kecamatan</th>
            <th>Desa</th>
            <th>Jenis Hama</th>
            <th>Luas (Ha)</th>
            <th>Keparahan</th>
            <th>Fase</th>
            <th>Status</th>
            <th>Musim</th>
        </tr>
    </thead>
    <tbody>
        @forelse($laporan as $i => $l)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $l->tanggal_laporan->format('d/m/Y') }}</td>
            <td>{{ $l->desa->kecamatan->nama ?? '-' }}</td>
            <td>{{ $l->desa->nama ?? '-' }}</td>
            <td><strong>{{ $l->jenisHama->nama ?? '-' }}</strong></td>
            <td>{{ number_format($l->luas_serangan,2) }}</td>
            <td><span class="badge badge-{{ $l->tingkat_keparahan }}">{{ ucfirst($l->tingkat_keparahan) }}</span></td>
            <td>{{ $l->fase_tanam ?? '-' }}</td>
            <td>{{ $l->status_label }}</td>
            <td>{{ $l->musimTanam->nama ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="10" style="text-align:center;padding:10px;color:#999;">Tidak ada data</td></tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    Dinas Pertanian dan Pangan Kabupaten Aceh Utara · SIPMAHA Padi · Universitas Malikussaleh
</div>
</body>
</html>
