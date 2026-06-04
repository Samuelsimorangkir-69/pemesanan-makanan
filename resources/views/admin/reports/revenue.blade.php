@extends('layouts.app')

@section('title', 'Laporan Pendapatan')

@section('content')
<h2 class="mb-4">Laporan Pendapatan</h2>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card card-stat primary shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Total Pendapatan</p>
                <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat success shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Bulan Ini</p>
                <h3>Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card card-stat warning shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-1">Hari Ini</p>
                <h3>Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header">Pendapatan 12 Bulan Terakhir</div>
    <div class="card-body">
        <table class="table">
            <thead><tr><th>Bulan</th><th>Total Pendapatan</th></tr></thead>
            <tbody>
                @forelse($laporanBulanan as $item)
                <tr>
                    <td>{{ $item->bulan }}/{{ $item->tahun }}</td>
                    <td>Rp {{ number_format($item->total, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="2" class="text-center text-muted">Belum ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<a href="{{ route('admin.reports.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
