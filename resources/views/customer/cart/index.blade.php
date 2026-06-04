@extends('layouts.app')

@section('title', 'Keranjang')

@section('content')
<h2 class="mb-4">Keranjang Belanja</h2>

@if($carts->count())
<div class="card shadow-sm">
    <div class="card-body">
        <table class="table">
            <thead>
                <tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($carts as $cart)
                <tr>
                    <td>{{ $cart->menu->nama_menu }}</td>
                    <td>Rp {{ number_format($cart->menu->harga, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('customer.cart.update', $cart) }}" method="POST" class="d-flex gap-2">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->menu->stok }}" class="form-control form-control-sm" style="width:70px">
                            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-arrow-repeat"></i></button>
                        </form>
                    </td>
                    <td>Rp {{ number_format($cart->menu->harga * $cart->quantity, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('customer.cart.destroy', $cart) }}" method="POST" onsubmit="return confirmDelete(this)">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><th colspan="3">Total</th><th colspan="2">Rp {{ number_format($total, 0, ',', '.') }}</th></tr>
            </tfoot>
        </table>
    </div>
</div>
<div class="mt-3">
    <a href="{{ route('customer.menus.index') }}" class="btn btn-outline-secondary">Lanjut Belanja</a>
    <a href="{{ route('customer.cart.checkout') }}" class="btn btn-primary">Checkout <i class="bi bi-arrow-right"></i></a>
</div>
@else
<div class="text-center py-5">
    <i class="bi bi-cart-x display-1 text-muted"></i>
    <p class="mt-3 text-muted">Keranjang masih kosong</p>
    <a href="{{ route('customer.menus.index') }}" class="btn btn-primary">Lihat Menu</a>
</div>
@endif
@endsection
