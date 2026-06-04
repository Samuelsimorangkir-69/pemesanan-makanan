<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerMenuController extends Controller
{
    public function index(Request $request): View
    {
        $query = Menu::with('category')->where('stok', '>', 0);

        if ($request->filled('search')) {
            $query->where('nama_menu', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $menus = $query->latest()->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('customer.menus.index', compact('menus', 'categories'));
    }

    public function show(Menu $menu): View
    {
        $menu->load('category');

        return view('customer.menus.show', compact('menu'));
    }
}
