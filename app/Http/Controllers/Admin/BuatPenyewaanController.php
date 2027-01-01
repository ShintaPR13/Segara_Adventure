<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Item;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class BuatPenyewaanController extends Controller
{
    public function form()
    {
        return view('admin.penyewaan_buat', [
            'pelanggan' => User::where('role', '!=', 'admin')->orderBy('nama_lengkap')->get(),
            'alat'      => Item::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

        public function simpan(Request $request)
    {
        // Abaikan baris alat yang dikosongkan
        $request->merge(['items' => collect($request->input('items'))
            ->filter(fn ($i) => ! empty($i['item_id']))->values()->all()]);

        $data = $request->validate([
            'user_id'         => ['required', 'exists:users,' . (new User)->getKeyName()],
            'tanggal_ambil'   => ['required', 'date', 'after_or_equal:today'],
            'tanggal_kembali' => ['required', 'date', 'after_or_equal:tanggal_ambil'],
            'total_deposit'   => ['required', 'integer', 'min:0'],
            'items'           => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'distinct', 'exists:items,id'],
            'items.*.qty'     => ['required', 'integer', 'min:1'],
            'items.*.harga'   => ['required', 'integer', 'min:0'],
        ]);

        $lama = (int) \Illuminate\Support\Carbon::parse($data['tanggal_ambil'])
            ->diffInDays(\Illuminate\Support\Carbon::parse($data['tanggal_kembali'])) + 1;

        $totalSewa = collect($data['items'])->sum(fn ($i) => $i['harga'] * $i['qty'] * $lama);

        $kode = DB::transaction(function () use ($data, $lama, $totalSewa) {
            foreach ($data['items'] as $baris) {
                $alat = Item::lockForUpdate()->findOrFail($baris['item_id']);

                $terpakai = BookingItem::where('item_id', $alat->id)
                    ->whereHas('booking', fn ($b) => $b
                        ->where(fn ($w) => $w->whereIn('status', ['pending', 'dibayar', 'diambil'])
                            ->whereDate('tanggal_ambil', '<=', $data['tanggal_kembali'])
                            ->whereDate('tanggal_kembali', '>=', $data['tanggal_ambil']))
                        ->orWhere(fn ($w) => $w->where('status', 'diambil')
                            ->whereDate('tanggal_kembali', '<', today())))
                    ->sum('qty');

                $sisa = max(0, $alat->total_stok - $terpakai);

                if ($baris['qty'] > $sisa) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$alat->nama} hanya tersisa {$sisa} unit pada tanggal tersebut.",
                    ]);
                }
            }

            $booking = $this->simpanSesuaiKolom(new Booking, [
                'user_id'         => $data['user_id'],
                'tanggal_ambil'   => $data['tanggal_ambil'],
                'tanggal_kembali' => $data['tanggal_kembali'],
                'lama_hari'       => $lama,
                'status'          => 'pending',
                'total_sewa'      => $totalSewa,
                'total_deposit'   => $data['total_deposit'],
                'total_bayar'     => $totalSewa + $data['total_deposit'],
            ]);

            foreach ($data['items'] as $baris) {
                $this->simpanSesuaiKolom(new BookingItem, [
                    'booking_id'   => $booking->getKey(),
                    'item_id'      => $baris['item_id'],
                    'qty'          => $baris['qty'],
                    'harga_satuan' => $baris['harga'],
                    'subtotal'     => $baris['harga'] * $baris['qty'] * $lama,
                ]);
            }

            return $booking->kode;
        });

        return redirect()->route('admin.penyewaan', ['periode' => 'semua'])
            ->with('sukses', "Penyewaan {$kode} berhasil dibuat.");
    }

    // Hanya mengisi kolom yang memang ada di tabel
    private function simpanSesuaiKolom($model, array $isi)
    {
        $kolom = Schema::getColumnListing($model->getTable());
        $model->forceFill(array_intersect_key($isi, array_flip($kolom)))->save();

        return $model;
    }
}