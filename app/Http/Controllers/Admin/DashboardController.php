<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Item;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Alur status yang diperbolehkan
    const ALUR = [
        'pending' => ['dibayar' => 'Tandai dibayar', 'dibatalkan' => 'Batalkan'],
        'dibayar' => ['diambil' => 'Serahkan alat', 'dibatalkan' => 'Batalkan'],
        'diambil' => ['dikembalikan' => 'Terima kembali'],
    ];

    public function index(Request $request)
    {
        $hariIni = today()->toDateString();
        $q       = trim((string) $request->query('q'));
        $status  = $request->query('status');
        $periode = $request->query('periode');
        $dengan  = ['user', 'items.item'];

        // Tabel "Penyewaan terbaru" (dengan pencarian dan filter)
        $pesanan = Booking::with($dengan)
            ->when($q, fn ($b) => $b->where(function ($w) use ($q) {
                $w->where('kode', 'like', "%{$q}%")
                  ->orWhereHas('user', fn ($u) => $u->where('nama_lengkap', 'like', "%{$q}%"))
                  ->orWhereHas('items.item', fn ($i) => $i->where('nama', 'like', "%{$q}%"));
            }))
            ->when($status === 'terlambat', fn ($b) => $b->where('status', 'diambil')
                ->whereDate('tanggal_kembali', '<', $hariIni))
            ->when($status && $status !== 'terlambat', fn ($b) => $b->where('status', $status))
            ->when($periode && preg_match('/^\d{4}-\d{2}$/', $periode), fn ($b) => $b
                ->whereYear('tanggal_ambil', substr($periode, 0, 4))
                ->whereMonth('tanggal_ambil', substr($periode, 5, 2)))
            ->latest()->paginate(5)->withQueryString();

        $periodeOpsi = collect(range(0, 5))->mapWithKeys(function ($i) {
            $bulan = now()->startOfMonth()->subMonths($i);
            return [$bulan->format('Y-m') => $bulan->locale('id')->translatedFormat('F Y')];
        });

        // Kartu ringkasan
        $jadwalKembali = Booking::whereDate('tanggal_kembali', $hariIni)
            ->whereIn('status', ['diambil', 'dikembalikan']);
        $totalJadwal   = (clone $jadwalKembali)->count();
        $selesaiKembali = (clone $jadwalKembali)->where('status', 'dikembalikan')->count();

        $kartu = [
            'aktif'   => Booking::whereIn('status', ['dibayar', 'diambil'])->count(),
            'ambil'   => Booking::where('status', 'dibayar')->whereDate('tanggal_ambil', '<=', $hariIni)->count(),
            'kembali' => $totalJadwal,
            'pendapatan' => Booking::whereIn('status', ['dibayar', 'diambil', 'dikembalikan'])
                ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('total_sewa'),
            'rentang' => '1–' . now()->locale('id')->translatedFormat('j F Y'),
        ];

        // Notifikasi
        $notif = [
            'menunggu'  => Booking::where('status', 'pending')->count(),
            'terlambat' => Booking::where('status', 'diambil')->whereDate('tanggal_kembali', '<', $hariIni)->count(),
        ];

        // Pengembalian hari ini (termasuk yang terlambat)
        $kembali = Booking::with($dengan)->where('status', 'diambil')
            ->whereDate('tanggal_kembali', '<=', $hariIni)->orderBy('tanggal_kembali')->get();

        // Stok: unit terpakai = yang masih di luar + pesanan aktif untuk hari ini
        $terpakai = BookingItem::whereHas('booking', function ($q) use ($hariIni) {
                $q->where('status', 'diambil')
                  ->orWhere(fn ($w) => $w->whereIn('status', ['pending', 'dibayar'])
                      ->whereDate('tanggal_ambil', '<=', $hariIni)
                      ->whereDate('tanggal_kembali', '>=', $hariIni));
            })
            ->selectRaw('item_id, SUM(qty) as jumlah')
            ->groupBy('item_id')->pluck('jumlah', 'item_id');

        $stok = Item::where('aktif', true)->get()
            ->each(function ($i) use ($terpakai) {
                $i->sisa = max(0, $i->total_stok - $i->stok_perawatan - ($terpakai[$i->id] ?? 0));
            })
            ->filter(fn ($i) => $i->sisa <= 5)->sortBy('sisa')->take(5)->values();

        return view('admin.dashboard', compact(
            'pesanan', 'periodeOpsi', 'kartu', 'notif', 'kembali',
            'totalJadwal', 'selesaiKembali', 'stok', 'q', 'status', 'periode'
        ));
    }

    public function ubahStatus(Request $request, Booking $booking)
    {
        $baru = $request->input('status');
        abort_unless(isset(self::ALUR[$booking->status][$baru]), 422, 'Perubahan status tidak valid.');

        $booking->update(['status' => $baru]);

        return back()->with('sukses', "Pesanan {$booking->kode}: {$booking->status_label}.");
    }
}
