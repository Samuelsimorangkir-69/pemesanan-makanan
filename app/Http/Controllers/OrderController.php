<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Http\Requests\OrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function adminIndex(): View
    {
        $orders = Order::with('user')->latest()->get();

        return view('admin.orders.index', compact('orders'));
    }

    public function adminShow(Order $order): View
    {
        $order->load(['user', 'orderDetails.menu']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(OrderStatusRequest $request, Order $order): RedirectResponse
    {
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function customerIndex(): View
    {
        $orders = auth()->user()->orders()->latest()->get();

        return view('customer.orders.index', compact('orders'));
    }

    public function customerShow(Order $order): View
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['orderDetails.menu']);

        return view('customer.orders.show', compact('order'));
    }
}
