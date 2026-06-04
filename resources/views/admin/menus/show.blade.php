@extends('layouts.app')

@section('title', 'Detail Menu')

@section('content')
<h2 class="mb-4">Detail Menu</h2>
<div class="card shadow-sm">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                @if($menu->gambar)
                    <img src="{{ asset('storage/' . $menu->gambar) }}" class="img-fluid rounded" alt="{{ $menu->nama_menu }}">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:200px">
                        <i class="bi bi-image display-4 text-muted"></i>
                    </div>
                @endif
            </div>
            <div class="col-md-8">
                <h4>{{ $menu->nama_menu }}</h4>
                <p class="text-muted">{{ $menu->category->nama_kategori }}</p>
                <p><strong>Harga:</strong> Rp {{ number_format($menu->harga, 0, ',', '.') }}</p>
                <p><strong>Stok:</strong> {{ $menu->stok }}</p>
                <p><strong>Deskripsi:</strong> {{ $menu->deskripsi ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
<a href="{{ route('admin.menus.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
