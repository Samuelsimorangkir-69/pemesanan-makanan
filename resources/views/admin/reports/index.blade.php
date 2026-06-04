@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<h2 class="mb-4">Laporan</h2>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-day display-4 text-primary"></i>
                <h5 class="mt-3">Laporan Harian</h5>
                <p class="text-muted">Penjualan per hari</p>
                <a href="{{ route('admin.reports.daily') }}" class="btn btn-primary">Lihat</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar-month display-4 text-success"></i>
                <h5 class="mt-3">Laporan Bulanan</h5>
                <p class="text-muted">Penjualan per bulan</p>
                <a href="{{ route('admin.reports.monthly') }}" class="btn btn-success">Lihat</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-body text-center">
                <i class="bi bi-graph-up display-4 text-danger"></i>
                <h5 class="mt-3">Laporan Pendapatan</h5>
                <p class="text-muted">Ringkasan pendapatan</p>
                <a href="{{ route('admin.reports.revenue') }}" class="btn btn-danger">Lihat</a>
            </div>
        </div>
    </div>
</div>
@endsection
