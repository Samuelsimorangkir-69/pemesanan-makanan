@extends('layouts.app')

@section('title', 'Laporan Harian')

@section('content')
<h2 class="mb-4">Laporan Penjualan Harian</h2>

<form method="GET" class="row g-3 mb-4">
    <div class="col-auto">
        <input type="date" name="date" class="form-control" value="{{ $date }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filter</button>
    </div>
</form>

<div class="alert alert-info">
    Total Pendapatan (Selesai): <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover datatable">
            <thead>
                <tr><th>ID</th><th>Pelanggan</th><th>Total</th><th>Status</th><th>Waktu</th></tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $order->status }}</td>
                    <td>{{ $order->created_at->format('H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<a href="{{ route('admin.reports.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
