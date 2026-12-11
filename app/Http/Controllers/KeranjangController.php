<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    public function index()
    {
        $keranjang = session('keranjang', []);
        $items = Item::with('category')
            ->whereIn('id', array_keys($keranjang))
            ->get();

        return view('customer.keranjang', compact('keranjang', 'items'));
    }

    public function tambah(Request $request, Item $item)
    {
        $request->validate(['qty' => ['required', 'integer', 'min:1']]);
        abort_unless($item->aktif && $item->total_stok > 0, 404);

        $keranjang = session('keranjang', []);
        $qty = ($keranjang[$item->id] ?? 0) + (int) $request->qty;
        $keranjang[$item->id] = min($qty, $item->total_stok); // tidak boleh melebihi stok

        session(['keranjang' => $keranjang]);

        return back()->with('sukses', $item->nama . ' ditambahkan ke keranjang.');
    }

    public function ubah(Request $request, Item $item)
    {
        $request->validate(['qty' => ['required', 'integer', 'min:1']]);

        $keranjang = session('keranjang', []);
        if (isset($keranjang[$item->id])) {
            $keranjang[$item->id] = min((int) $request->qty, $item->total_stok);
            session(['keranjang' => $keranjang]);
        }

        return back();
    }

    public function hapus(Item $item)
    {
        $keranjang = session('keranjang', []);
        unset($keranjang[$item->id]);
        session(['keranjang' => $keranjang]);

        return back();
    }
}