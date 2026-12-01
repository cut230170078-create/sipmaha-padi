@extends('layouts.app')
@section('title', 'Data Kecamatan')
@section('page-title', 'Data Master — Kecamatan')

@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-geo-alt me-2 text-primary"></i>27 Kecamatan Kabupaten Aceh Utara</span>
        <span class="badge bg-primary">Sumber: BPS 2024</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-sm mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Kecamatan</th>
                    <th>Ibukota</th>
                    <th>Luas (km²)</th>
                    <th>Jml Desa</th>
                    <th>Penduduk 2023</th>
                    <th>Kepadatan (/km²)</th>
                    <th>Tinggi (mdpl)</th>
                    <th>Jarak ke Ibukota Kab. (km)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $i => $k)
                <tr>
                    <td class="text-muted">{{ $data->firstItem() + $i }}</td>
                    <td style="font-weight:600;font-size:.85rem;">{{ $k->nama }}</td>
                    <td style="font-size:.83rem;">{{ $k->ibukota_kecamatan }}</td>
                    <td style="font-size:.83rem;">{{ number_format($k->luas_km2, 2) }}</td>
                    <td><span class="badge bg-primary">{{ $k->jumlah_desa }}</span></td>
                    <td style="font-size:.83rem;">{{ number_format($k->penduduk_2023) }}</td>
                    <td style="font-size:.83rem;">{{ number_format($k->kepadatan_per_km2) }}</td>
                    <td style="font-size:.83rem;">{{ $k->tinggi_mdpl }}</td>
                    <td style="font-size:.83rem;">{{ $k->jarak_ke_ibukota_kab_km }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <td colspan="3" class="fw-bold">Total Aceh Utara</td>
                    <td class="fw-bold">3.296,86</td>
                    <td class="fw-bold">852</td>
                    <td class="fw-bold">624.582</td>
                    <td class="fw-bold">189</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
    @if($data->hasPages())
    <div class="card-footer bg-white d-flex justify-content-center py-2">{{ $data->links() }}</div>
    @endif
</div>
@endsection
