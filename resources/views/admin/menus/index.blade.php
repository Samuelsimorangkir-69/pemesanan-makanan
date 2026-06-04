@extends('layouts.app')

@section('title', 'Menu')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Manajemen Menu</h2>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Menu</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Menu</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($menus as $i => $menu)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if($menu->gambar)
                            <img src="{{ asset('storage/' . $menu->gambar) }}" alt="" width="50" height="50" class="rounded object-fit-cover">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->category->nama_kategori }}</td>
                    <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                    <td>{{ $menu->stok }}</td>
                    <td>
                        <a href="{{ route('admin.menus.show', $menu) }}" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this)">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
