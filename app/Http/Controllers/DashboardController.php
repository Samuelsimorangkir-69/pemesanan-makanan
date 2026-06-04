<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $totalMenu = Menu::count();
        $totalPesanan = Order::count();
        $totalPendapatan = Order::where('status', 'Selesai')->sum('total_harga');

        $pesananTerbaru = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPelanggan',
            'totalMenu',
            'totalPesanan',
            'totalPendapatan',
            'pesananTerbaru'
        ));
    }
}
