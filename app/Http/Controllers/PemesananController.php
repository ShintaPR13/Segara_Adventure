<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal_ambil'   => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_ambil'],
        ], [
            'tanggal_ambil.required'         => 'Tanggal ambil wajib dipilih.',
            'tanggal_ambil.after_or_equal'   => 'Tanggal ambil tidak boleh sebelum hari ini.',
            'tanggal_kembali.required'       => 'Tanggal kembali wajib dipilih.',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali tidak boleh sebelum tanggal ambil.',
        ]);

        $keranjang = session('keranjang', []);
        if (empty($keranjang)) {
            return redirect()->route('keranjang')
                ->withErrors(['keranjang' => 'Keranjang masih kosong.']);
        }

        $hari = max(1, (int) Carbon::parse($data['tanggal_ambil'])
            ->diffInDays(Carbon::parse($data['tanggal_kembali'])));

        $booking = DB::transaction(function () use ($keranjang, $data, $hari) {
            // Kunci baris alat agar dua pelanggan tidak bisa mengambil stok terakhir bersamaan
            $items = Item::whereIn('id', array_keys($keranjang))
                ->where('aktif', true)
                ->lockForUpdate()
                ->get();

            if ($items->count() !== count($keranjang)) {
                throw ValidationException::withMessages([
                    'stok' => 'Ada alat di keranjang yang sudah tidak tersedia.',
                ]);
            }

            $kurang = [];
            foreach ($items as $item) {
                $qty      = $keranjang[$item->id];
                $tersedia = $item->stokTersedia($data['tanggal_ambil'], $data['tanggal_kembali']);
                if ($qty > $tersedia) {
                    $kurang[] = "{$item->nama}: pada tanggal tersebut tersisa {$tersedia} unit (kamu memesan {$qty}).";
                }
            }
            if ($kurang) {
                throw ValidationException::withMessages(['stok' => $kurang]);
            }

            $perHari = 0;
            $deposit = 0;
            foreach ($items as $item) {
                $perHari += $item->harga_per_hari * $keranjang[$item->id];
                $deposit += $item->deposit * $keranjang[$item->id];
            }

            $booking = Booking::create([
                'user_id'         => auth()->id(),
                'tanggal_ambil'   => $data['tanggal_ambil'],
                'tanggal_kembali' => $data['tanggal_kembali'],
                'lama_hari'       => $hari,
                'total_sewa'      => $perHari * $hari,
                'total_deposit'   => $deposit,
                'status'          => 'pending',
            ]);

            foreach ($items as $item) {
                $booking->items()->create([
                    'item_id'        => $item->id,
                    'qty'            => $keranjang[$item->id],
                    'harga_satuan'   => $item->harga_per_hari,
                    'deposit_satuan' => $item->deposit,
                ]);
            }

            return $booking;
        });

        session()->forget('keranjang');

        return redirect()->route('pesanan.detail', $booking)
            ->with('sukses', 'Pesanan berhasil dibuat. Silakan konfirmasi lewat WhatsApp.');
    }

    public function index()
    {
        $pesanan = Booking::where('user_id', auth()->id())->latest()->get();

        return view('customer.pesanan', compact('pesanan'));
    }

    public function show(Booking $booking)
    {
        abort_unless((int) $booking->user_id === (int) auth()->id(), 403);
        $booking->load('items.item');

        return view('customer.pesanan_detail', compact('booking'));
    }

    public function batal(Booking $booking)
    {
        abort_unless((int) $booking->user_id === (int) auth()->id(), 403);

        if ($booking->status === 'pending') {
            $booking->update(['status' => 'dibatalkan']);
        }

        return back()->with('sukses', 'Pesanan dibatalkan.');
    }
}