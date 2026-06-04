<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('admin.reports.index');
    }

    public function daily(Request $request): View
    {
        $date = $request->get('date', now()->format('Y-m-d'));

        $orders = Order::with('user')
            ->whereDate('created_at', $date)
            ->where('status', '!=', 'Dibatalkan')
            ->latest()
            ->get();

        $totalPendapatan = $orders->where('status', 'Selesai')->sum('total_harga');

        return view('admin.reports.daily', compact('orders', 'totalPendapatan', 'date'));
    }

    public function monthly(Request $request): View
    {
        $month = $request->get('month', now()->format('Y-m'));

        $orders = Order::with('user')
            ->whereYear('created_at', substr($month, 0, 4))
            ->whereMonth('created_at', substr($month, 5, 2))
            ->where('status', '!=', 'Dibatalkan')
            ->latest()
            ->get();

        $totalPendapatan = $orders->where('status', 'Selesai')->sum('total_harga');

        return view('admin.reports.monthly', compact('orders', 'totalPendapatan', 'month'));
    }

    public function revenue(): View
    {
        $totalPendapatan = Order::where('status', 'Selesai')->sum('total_harga');
        $pendapatanBulanIni = Order::where('status', 'Selesai')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_harga');
        $pendapatanHariIni = Order::where('status', 'Selesai')
            ->whereDate('created_at', today())
            ->sum('total_harga');

        $laporanBulanan = Order::where('status', 'Selesai')
            ->orderByDesc('created_at')
            ->get()
            ->groupBy(fn ($order) => $order->created_at->format('Y-m'))
            ->map(function ($orders, $key) {
                [$tahun, $bulan] = explode('-', $key);

                return (object) [
                    'tahun' => $tahun,
                    'bulan' => (int) $bulan,
                    'total' => $orders->sum('total_harga'),
                ];
            })
            ->take(12)
            ->values();

        return view('admin.reports.revenue', compact(
            'totalPendapatan',
            'pendapatanBulanIni',
            'pendapatanHariIni',
            'laporanBulanan'
        ));
    }
}
