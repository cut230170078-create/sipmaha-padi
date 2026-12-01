@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Monitoring')

@push('styles')
<style>
.chart-container { position: relative; height: 280px; }
.peringatan-badge { animation: pulse 2s infinite; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.6} }
.laporan-row:hover { background: #f0f9f4 !important; cursor: pointer; }
</style>
@endpush

@section('content')

{{-- Peringatan Dini --}}
@if($peringatan->count())
<div class="alert alert-warning d-flex align-items-start gap-2 mb-3 border-start border-warning border-4">
    <i class="bi bi-exclamation-triangle-fill fs-5 mt-1 peringatan-badge"></i>
    <div>
        <strong>⚠ Peringatan Dini Ambang Batas Serangan!</strong>
        <div class="mt-1">
            @foreach($peringatan as $p)
                <span class="badge bg-warning text-dark me-1 mb-1" style="font-size:.77rem;">
                    {{ $p->kecamatan }} — {{ $p->hama }}: {{ number_format($p->total_luas,2) }} ha
                    (ambang: {{ number_format($p->ambang_batas,2) }} ha)
                </span>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-green">
            <div class="stat-number">{{ $totalLaporan }}</div>
            <div class="stat-label">Total Laporan</div>
            <i class="bi bi-clipboard-data stat-icon"></i>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-orange">
            <div class="stat-number">{{ $menungguVerif }}</div>
            <div class="stat-label">Menunggu Verifikasi</div>
            <i class="bi bi-hourglass-split stat-icon"></i>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-teal">
            <div class="stat-number">{{ $diterimaCount }}</div>
            <div class="stat-label">Laporan Diterima/Ditangani</div>
            <i class="bi bi-check-circle stat-icon"></i>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-card-red">
            <div class="stat-number">{{ number_format($totalLuasHa, 2) }}</div>
            <div class="stat-label">Total Luas Serangan (Ha)</div>
            <i class="bi bi-bounding-box stat-icon"></i>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    {{-- Tren Bulanan --}}
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-graph-up me-2 text-success"></i>Tren Laporan 6 Bulan Terakhir</span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Per Hama --}}
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2 text-warning"></i>Sebaran per Jenis Hama
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div class="chart-container" style="height:240px;width:100%;">
                    <canvas id="hamaChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Kecamatan Chart + Terbaru --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-bar-chart me-2 text-primary"></i>Luas Serangan per Kecamatan (Top 10)
            </div>
            <div class="card-body">
                <div class="chart-container" style="height:260px;">
                    <canvas id="kecamatanChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <span><i class="bi bi-clock-history me-2"></i>Laporan Terbaru</span>
                <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @forelse($laporanTerbaru as $l)
                <div class="laporan-row d-flex align-items-start gap-2 p-3 border-bottom"
                     onclick="window.location='{{ route('laporan.show', $l) }}'">
                    <div>
                        @php
                            $hamaIcon = match($l->jenisHama->nama ?? '') {
                                'Wereng Coklat' => '🦗', 'Penggerek Batang' => '🐛',
                                'Walang Sangit' => '🪲', 'Tikus Sawah' => '🐀',
                                'Keong Mas' => '🐌', 'Ulat Grayak' => '🐝',
                                default => '🌿'
                            };
                        @endphp
                        <span style="font-size:1.4rem;">{{ $hamaIcon }}</span>
                    </div>
                    <div class="flex-grow-1" style="min-width:0;">
                        <div class="fw-600" style="font-size:.84rem;font-weight:600;">
                            {{ $l->jenisHama->nama ?? '-' }}
                        </div>
                        <div class="text-muted" style="font-size:.75rem;">
                            {{ $l->desa->kecamatan->nama ?? '-' }} · {{ $l->tanggal_laporan->format('d/m/Y') }}
                        </div>
                        <div style="font-size:.75rem;">{{ number_format($l->luas_serangan,2) }} ha</div>
                    </div>
                    <div>
                        <span class="badge bg-{{ $l->status_badge }}" style="font-size:.68rem;">
                            {{ $l->status_label }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-4" style="font-size:.85rem;">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>Belum ada laporan
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = 'Inter';
Chart.defaults.color = '#5a7262';

// Warna palet
const colors = ['#1a6b3a','#2e8b57','#3aaf6f','#17a2b8','#0d6e6e','#e07b39','#c0392b','#8b1a1a','#6f42c1','#e91e63'];

// === Trend Chart ===
const trendData = @json($seranganPerBulan);
const trendLabels = trendData.map(d => {
    const [y, m] = d.bulan.split('-');
    return new Date(y, m-1).toLocaleDateString('id-ID', {month:'short', year:'2-digit'});
});
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trendLabels.length ? trendLabels : ['Tidak ada data'],
        datasets: [{
            label: 'Jumlah Laporan',
            data: trendData.map(d => d.total),
            borderColor: '#1a6b3a', backgroundColor: 'rgba(26,107,58,.12)',
            tension: .4, fill: true, pointRadius: 5, pointBackgroundColor: '#1a6b3a',
            yAxisID: 'y',
        }, {
            label: 'Luas (Ha)',
            data: trendData.map(d => parseFloat(d.total_luas)),
            borderColor: '#e07b39', backgroundColor: 'rgba(224,123,57,.08)',
            tension: .4, fill: true, pointRadius: 5, pointBackgroundColor: '#e07b39',
            yAxisID: 'y1',
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        scales: {
            y:  { position: 'left',  title: { display: true, text: 'Jumlah' } },
            y1: { position: 'right', title: { display: true, text: 'Ha' }, grid: { drawOnChartArea: false } },
        },
        plugins: { legend: { position: 'top' } }
    }
});

// === Hama Pie ===
const hamaData = @json($seranganPerHama);
new Chart(document.getElementById('hamaChart'), {
    type: 'doughnut',
    data: {
        labels: hamaData.map(d => d.nama),
        datasets: [{ data: hamaData.map(d => d.total), backgroundColor: colors, borderWidth: 2, borderColor: '#fff' }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 11 }, padding: 8 } },
            tooltip: {
                callbacks: {
                    label: ctx => ` ${ctx.label}: ${ctx.parsed} laporan (${hamaData[ctx.dataIndex].total_luas} ha)`
                }
            }
        }
    }
});

// === Kecamatan Bar ===
const kecData = @json($seranganPerKecamatan);
new Chart(document.getElementById('kecamatanChart'), {
    type: 'bar',
    data: {
        labels: kecData.map(d => d.nama),
        datasets: [{
            label: 'Luas Serangan (Ha)',
            data: kecData.map(d => parseFloat(d.total_luas)),
            backgroundColor: colors.map(c => c + 'cc'),
            borderColor: colors,
            borderWidth: 1.5, borderRadius: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: { x: { beginAtZero: true, title: { display: true, text: 'Luas (Ha)' } } }
    }
});
</script>
@endpush
