@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<h2 class="mb-4">Detail Kategori: {{ $category->nama_kategori }}</h2>
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $category->nama_kategori }}</p>
        <p><strong>Total Menu:</strong> {{ $category->menus->count() }}</p>
    </div>
</div>
@if($category->menus->count())
<div class="card shadow-sm">
    <div class="card-header">Menu dalam Kategori</div>
    <div class="card-body">
        <table class="table">
            <thead><tr><th>Nama Menu</th><th>Harga</th><th>Stok</th></tr></thead>
            <tbody>
                @foreach($category->menus as $menu)
                <tr>
                    <td>{{ $menu->nama_menu }}</td>
                    <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td>{{ $menu->stok }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
<a href="{{ route('admin.categories.index') }}" class="btn btn-secondary mt-3">Kembali</a>
@endsection
