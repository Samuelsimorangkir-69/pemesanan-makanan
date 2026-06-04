@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<h2 class="mb-4">Detail Pesanan #{{ $order->id }}</h2>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Item Pesanan</div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr><th>Menu</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->orderDetails as $detail)
                        <tr>
                            <td>{{ $detail->menu->nama_menu }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><th colspan="3">Total</th><th>Rp {{ number_format($order->total_harga, 0, ',', '.') }}</th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Info Pesanan</div>
            <div class="card-body">
                <p><strong>Pelanggan:</strong> {{ $order->user->name }}</p>
                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                <p><strong>Alamat:</strong> {{ $order->alamat_pengiriman }}</p>
                <p><strong>Metode Bayar:</strong> {{ $order->metode_pembayaran }}</p>
                <p><strong>Status:</strong> <span class="badge bg-secondary">{{ $order->status }}</span></p>
                <p><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
        <div class="card shadow-sm">
            <div class="card-header">Ubah Status</div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-3">
                        @foreach(\App\Models\Order::STATUSES as $status)
                            <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>{{ $status }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>
</div>
<a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Kembali</a>
@endsection
