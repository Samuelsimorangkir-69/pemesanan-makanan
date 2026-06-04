<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Cart;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $carts = auth()->user()->carts()->with('menu')->get();
        $total = $carts->sum(fn ($cart) => $cart->menu->harga * $cart->quantity);

        return view('customer.cart.index', compact('carts', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $menu = Menu::findOrFail($request->menu_id);

        if ($menu->stok < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart = Cart::where('user_id', auth()->id())
            ->where('menu_id', $request->menu_id)
            ->first();

        if ($cart) {
            $newQty = $cart->quantity + $request->quantity;
            if ($menu->stok < $newQty) {
                return back()->with('error', 'Stok tidak mencukupi.');
            }
            $cart->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'menu_id' => $request->menu_id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Menu berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        if ($cart->menu->stok < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }

    public function checkoutForm(): View|RedirectResponse
    {
        $carts = auth()->user()->carts()->with('menu')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        $total = $carts->sum(fn ($cart) => $cart->menu->harga * $cart->quantity);

        return view('customer.cart.checkout', compact('carts', 'total'));
    }

    public function checkout(CheckoutRequest $request): RedirectResponse
    {
        $carts = auth()->user()->carts()->with('menu')->get();

        if ($carts->isEmpty()) {
            return redirect()->route('customer.cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            DB::beginTransaction();

            $total = 0;
            foreach ($carts as $cart) {
                if ($cart->menu->stok < $cart->quantity) {
                    throw new \Exception("Stok {$cart->menu->nama_menu} tidak mencukupi.");
                }
                $total += $cart->menu->harga * $cart->quantity;
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_harga' => $total,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status' => 'Menunggu Konfirmasi',
            ]);

            foreach ($carts as $cart) {
                OrderDetail::create([
                    'order_id' => $order->id,
                    'menu_id' => $cart->menu_id,
                    'quantity' => $cart->quantity,
                    'harga' => $cart->menu->harga,
                    'subtotal' => $cart->menu->harga * $cart->quantity,
                ]);

                $cart->menu->decrement('stok', $cart->quantity);
            }

            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', $e->getMessage());
        }
    }
}
