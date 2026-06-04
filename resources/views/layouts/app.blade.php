<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pemesanan Makanan Online') - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        body { min-height: 100vh; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #1e3a5f 0%, #0d2137 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.8);
            border-radius: .375rem;
            margin-bottom: .25rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.1);
        }
        .card-stat { border-left: 4px solid; }
        .card-stat.primary { border-left-color: #0d6efd; }
        .card-stat.success { border-left-color: #198754; }
        .card-stat.warning { border-left-color: #ffc107; }
        .card-stat.danger { border-left-color: #dc3545; }
        .menu-card img { height: 180px; object-fit: cover; }
        .navbar-custom { background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,.08); }
    </style>
</head>
<body>
    @auth
        @if(auth()->user()->isAdmin())
            @include('layouts.partials.admin-sidebar')
        @else
            @include('layouts.partials.customer-navbar')
        @endif
    @endauth

    <main class="@auth @if(auth()->user()->isAdmin()) ms-0 @endif @endauth">
        @auth
            @if(auth()->user()->isAdmin())
                <div class="d-flex">
                    <div class="sidebar d-none d-lg-block" style="width:250px; position:fixed; top:0; left:0; z-index:1000;">
                        @include('layouts.partials.admin-nav')
                    </div>
                    <div class="flex-grow-1" style="margin-left:250px;">
                        <div class="p-4">
                            @yield('content')
                        </div>
                    </div>
                </div>
            @else
                <div class="container py-4">
                    @yield('content')
                </div>
            @endif
        @else
            @yield('content')
        @endauth
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: @json(session('success')), timer: 3000, showConfirmButton: false });
        @endif
        @if(session('error'))
            Swal.fire({ icon: 'error', title: 'Gagal!', text: @json(session('error')) });
        @endif

        function confirmDelete(form) {
            event.preventDefault();
            Swal.fire({
                title: 'Yakin hapus?',
                text: 'Data yang dihapus tidak dapat dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
            return false;
        }

        $(document).ready(function() {
            $('.datatable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
