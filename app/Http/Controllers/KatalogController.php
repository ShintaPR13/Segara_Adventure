<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Item;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Category::orderBy('nama')->get();

        $items = Item::with('category')
            ->where('aktif', true)
            ->when($request->kategori, function ($q, $slug) {
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug));
            })
            ->when($request->q, function ($q, $cari) {
                $q->where('nama', 'like', '%' . $cari . '%');
            })
            ->orderBy('nama')
            ->get();

        return view('customer.katalog', compact('kategori', 'items'));
    }

    public function show(Item $item)
    {
        abort_unless($item->aktif, 404);
        $item->load('category');

        return view('customer.detail', compact('item'));
    }

}
