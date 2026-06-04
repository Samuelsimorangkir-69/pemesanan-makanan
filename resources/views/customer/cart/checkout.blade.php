@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h2 class="mb-4">Checkout</h2>

<div class="row">
    <div class="col-md-7">
        <div class="card shadow-sm mb-4">
            <div class="card-header">Ringkasan Pesanan</div>
            <div class="card-body">
                <table class="table table-sm">
                    @foreach($carts as $cart)
                    <tr>
                        <td>{{ $cart->menu->nama_menu }} x {{ $cart->quantity }}</td>
                        <td class="text-end">Rp {{ number_format($cart->menu->harga * $cart->quantity, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                    <tr class="fw-bold">
                        <td>Total</td>
                        <td class="text-end">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header">Data Pengiriman & Pembayaran</div>
            <div class="card-body">
                <form action="{{ route('customer.cart.checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Alamat Pengiriman</label>
                        <textarea name="alamat_pengiriman" class="form-control @error('alamat_pengiriman') is-invalid @enderror" rows="3" required>{{ old('alamat_pengiriman') }}</textarea>
                        @error('alamat_pengiriman')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select @error('metode_pembayaran') is-invalid @enderror" required>
                            <option value="">Pilih Metode</option>
                            <option value="Transfer Bank" {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="COD" {{ old('metode_pembayaran') == 'COD' ? 'selected' : '' }}>COD (Bayar di Tempat)</option>
                            <option value="E-Wallet" {{ old('metode_pembayaran') == 'E-Wallet' ? 'selected' : '' }}>E-Wallet</option>
                        </select>
                        @error('metode_pembayaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Konfirmasi Pesanan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<a href="{{ route('customer.cart.index') }}" class="btn btn-secondary mt-3">Kembali ke Keranjang</a>
@endsection
