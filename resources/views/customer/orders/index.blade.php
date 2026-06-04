@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
<h2 class="mb-4">Riwayat Pesanan</h2>

@if($orders->count())
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr><th>ID</th><th>Total</th><th>Metode Bayar</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                    <td>{{ $order->metode_pembayaran }}</td>
                    <td>
                        @php
                            $badge = match($order->status) {
                                'Selesai' => 'success',
                                'Dibatalkan' => 'danger',
                                'Menunggu Konfirmasi' => 'warning',
                                default => 'info'
                            };
                        @endphp
                        <span class="badge bg-{{ $badge }}">{{ $order->status }}</span>
                    </td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-primary">Detail</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="text-center py-5">
    <i class="bi bi-receipt display-1 text-muted"></i>
    <p class="mt-3 text-muted">Belum ada pesanan</p>
    <a href="{{ route('customer.menus.index') }}" class="btn btn-primary">Pesan Sekarang</a>
</div>
@endif
@endsection
