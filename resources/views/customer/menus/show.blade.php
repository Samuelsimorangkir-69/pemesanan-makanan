@extends('layouts.app')

@section('title', $menu->nama_menu)

@section('content')
<div class="row">
    <div class="col-md-5">
        @if($menu->gambar)
            <img src="{{ asset('storage/' . $menu->gambar) }}" class="img-fluid rounded shadow" alt="{{ $menu->nama_menu }}">
        @else
            <div class="bg-light rounded d-flex align-items-center justify-content-center shadow" style="height:300px">
                <i class="bi bi-image display-1 text-muted"></i>
            </div>
        @endif
    </div>
    <div class="col-md-7">
        <span class="badge bg-secondary">{{ $menu->category->nama_kategori }}</span>
        <h2 class="mt-2">{{ $menu->nama_menu }}</h2>
        <h3 class="text-primary">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h3>
        <p class="text-muted">Stok tersedia: {{ $menu->stok }}</p>
        <p>{{ $menu->deskripsi }}</p>

        @if($menu->stok > 0)
        <form action="{{ route('customer.cart.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf
            <input type="hidden" name="menu_id" value="{{ $menu->id }}">
            <div class="col-auto">
                <label class="form-label">Jumlah</label>
                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $menu->stok }}" style="width:100px">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-cart-plus"></i> Tambah ke Keranjang</button>
            </div>
        </form>
        @else
        <div class="alert alert-warning">Stok habis</div>
        @endif

        <a href="{{ route('customer.menus.index') }}" class="btn btn-outline-secondary mt-3">Kembali ke Menu</a>
    </div>
</div>
@endsection
