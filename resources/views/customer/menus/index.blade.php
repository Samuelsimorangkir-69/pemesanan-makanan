@extends('layouts.app')

@section('title', 'Menu Makanan')

@section('content')
<h2 class="mb-4">Menu Makanan</h2>

<form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" placeholder="Cari menu..." value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="category_id" class="form-select">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
    </div>
</form>

<div class="row g-4">
    @forelse($menus as $menu)
    <div class="col-md-4 col-lg-3">
        <div class="card menu-card shadow-sm h-100">
            @if($menu->gambar)
                <img src="{{ asset('storage/' . $menu->gambar) }}" class="card-img-top" alt="{{ $menu->nama_menu }}">
            @else
                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height:180px">
                    <i class="bi bi-image display-4 text-muted"></i>
                </div>
            @endif
            <div class="card-body d-flex flex-column">
                <span class="badge bg-secondary mb-2 align-self-start">{{ $menu->category->nama_kategori }}</span>
                <h6 class="card-title">{{ $menu->nama_menu }}</h6>
                <p class="card-text text-muted small flex-grow-1">{{ Str::limit($menu->deskripsi, 60) }}</p>
                <p class="fw-bold text-primary mb-2">Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                <div class="d-flex gap-2">
                    <a href="{{ route('customer.menus.show', $menu) }}" class="btn btn-outline-primary btn-sm flex-grow-1">Detail</a>
                    <form action="{{ route('customer.cart.store') }}" method="POST" class="flex-grow-1">
                        @csrf
                        <input type="hidden" name="menu_id" value="{{ $menu->id }}">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-cart-plus"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">
        <i class="bi bi-inbox display-4"></i>
        <p class="mt-2">Menu tidak ditemukan</p>
    </div>
    @endforelse
</div>
@endsection
