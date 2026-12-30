<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Item;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $data = $this->susun($request);

        // Utilisasi: kondisi stok saat ini
        $totalUnit = (int) Item::where('aktif', true)->sum('total_stok');
        $disewa = (int) BookingItem::whereHas('booking', fn ($b) => $b->where('status', 'diambil'))
            ->whereHas('item', fn ($i) => $i->where('aktif', true))
            ->sum('qty');

        $notif = [
            'menunggu'  => Booking::where('status', 'pending')->count(),
            'terlambat' => Booking::where('status', 'diambil')->whereDate('tanggal_kembali', '<', today())->count(),
        ];

        $periodeOpsi = collect(range(0, 5))->mapWithKeys(function ($i) {
            $bulan = now()->startOfMonth()->subMonths($i);
            return [$bulan->format('Y-m') => $bulan->locale('id')->translatedFormat('F Y')];
        });

        return view('admin.laporan', $data + [
            'totalUnit'   => $totalUnit,
            'disewa'      => $disewa,
            'utilisasi'   => $totalUnit ? round($disewa / $totalUnit * 100) : 0,
            'notif'       => $notif,
            'periodeOpsi' => $periodeOpsi,
        ]);
    }

    public function ekspor(Request $request)
    {
        $data = $this->susun($request);

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['Periode', 'Pesanan', 'Pembayaran terverifikasi', 'Pendapatan diterima']);

            foreach ($data['minggu'] as $m) {
                fputcsv($file, [$m['label'], $m['pesanan'], $m['bayar'], $m['pendapatan']]);
            }

            fclose($file);
        }, 'laporan-' . $data['periode'] . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function susun(Request $request): array
    {
        $periode = (string) $request->query('periode');
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode) || $periode > now()->format('Y-m')) {
            $periode = now()->format('Y-m');
        }

        $jenis = (string) $request->query('jenis');
        $jenis = in_array($jenis, ['pendapatan', 'penyewaan']) ? $jenis : 'semua';

        // Bulan berjalan hanya dihitung sampai hari ini
        $awal  = Carbon::createFromFormat('!Y-m', $periode);
        $akhir = $awal->copy()->endOfMonth();
        if ($akhir->isFuture()) {
            $akhir = now()->endOfDay();
        }

        $pesanan = Booking::whereBetween('created_at', [$awal, $akhir])->get();
        $bayar   = Pembayaran::whereBetween('terverifikasi_pada', [$awal, $akhir])->get();

        $minggu = [];
        for ($mulai = $awal->copy(); $mulai->lte($akhir); $mulai->addDays(7)) {
            $selesai = $mulai->copy()->addDays(6)->endOfDay()->min($akhir);
            $b = $bayar->filter(fn ($p) => $p->terverifikasi_pada->between($mulai, $selesai));

            $label = $mulai->day === $selesai->day ? $mulai->day : $mulai->day . '–' . $selesai->day;

            $minggu[] = [
                'label'      => $label . ' ' . $mulai->copy()->locale('id')->translatedFormat('M Y'),
                'pesanan'    => $pesanan->filter(fn ($x) => $x->created_at->between($mulai, $selesai))->count(),
                'bayar'      => $b->count(),
                'pendapatan' => (int) $b->sum('nominal'),
            ];
        }

        $telat = fn ($x) => $x->status === 'diambil' && Carbon::parse($x->tanggal_kembali)->lt(today());

        $statusList = [
            'Disewa'         => $pesanan->filter(fn ($x) => $x->status === 'diambil' && ! $telat($x))->count(),
            'Siap diambil'   => $pesanan->where('status', 'dibayar')->count(),
            'Menunggu bayar' => $pesanan->where('status', 'pending')->count(),
            'Selesai'        => $pesanan->where('status', 'dikembalikan')->count(),
            'Terlambat'      => $pesanan->filter($telat)->count(),
            'Dibatalkan'     => $pesanan->where('status', 'dibatalkan')->count(),
        ];

        return [
            'periode'    => $periode,
            'jenis'      => $jenis,
            'rentang'    => $awal->day . '–' . $akhir->copy()->locale('id')->translatedFormat('j F Y'),
            'minggu'     => $minggu,
            'statusList' => $statusList,
            'total'      => $pesanan->count(),
            'selesai'    => $statusList['Selesai'],
            'pendapatan' => (int) $bayar->sum('nominal'),
            'jumlahBayar'=> $bayar->count(),
        ];
    }
}