<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class PenyewaanController extends Controller
{
    const STATUS = [
        'pending' => 'Menunggu bayar', 'dibayar' => 'Siap diambil', 'diambil' => 'Disewa',
        'dikembalikan' => 'Selesai', 'dibatalkan' => 'Dibatalkan',
    ];

    // Periode bawaan: bulan ini. Nilai "semua" berarti tanpa filter periode.
    private function periode(Request $r): string
    {
        return (string) $r->query('periode', now()->format('Y-m'));
    }

    private function terapkanPeriode($query, string $periode)
    {
        if (preg_match('/^\d{4}-\d{2}$/', $periode)) {
            $query->whereYear('tanggal_ambil', substr($periode, 0, 4))
                  ->whereMonth('tanggal_ambil', substr($periode, 5, 2));
        }

        return $query;
    }

    private function daftar(Request $r)
    {
        $q       = trim((string) $r->query('q'));
        $status  = $r->query('status');
        $hariIni = today()->toDateString();

        return $this->terapkanPeriode(Booking::with(['user', 'items.item']), $this->periode($r))
            ->when($q, fn ($b) => $b->where(function ($w) use ($q) {
                $w->where('id', preg_match('/^(SGR-?)?0*(\d+)$/i', $q, $m) ? (int) $m[2] : 0)
                //where('kode', 'like', "%{$q}%")
                  ->orWhereHas('user', fn ($u) => $u->where('nama_lengkap', 'like', "%{$q}%"))
                  ->orWhereHas('items.item', fn ($i) => $i->where('nama', 'like', "%{$q}%"));
            }))
            ->when($status === 'terlambat', fn ($b) => $b->where('status', 'diambil')
                ->whereDate('tanggal_kembali', '<', $hariIni))
            ->when($status && $status !== 'terlambat', fn ($b) => $b->where('status', $status))
            ->orderBy('created_at', $r->query('urutan') === 'terlama' ? 'asc' : 'desc');
    }

    public function index(Request $request)
    {
        $periode = $this->periode($request);
        $hariIni = today()->toDateString();

        $periodeOpsi = collect(range(0, 11))->mapWithKeys(function ($i) {
            $bulan = now()->startOfMonth()->subMonths($i);
            return [$bulan->format('Y-m') => $bulan->locale('id')->translatedFormat('F Y')];
        });

        $hitung = $this->terapkanPeriode(Booking::query(), $periode)
            ->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status');

        $tab = [
            'Semua'          => ['status' => null,           'n' => $hitung->sum()],
            'Disewa'         => ['status' => 'diambil',      'n' => $hitung['diambil'] ?? 0],
            'Siap diambil'   => ['status' => 'dibayar',      'n' => $hitung['dibayar'] ?? 0],
            'Menunggu bayar' => ['status' => 'pending',      'n' => $hitung['pending'] ?? 0],
            'Selesai'        => ['status' => 'dikembalikan', 'n' => $hitung['dikembalikan'] ?? 0],
            'Lainnya'        => ['status' => 'dibatalkan',   'n' => $hitung['dibatalkan'] ?? 0],
        ];

        $terlambat = Booking::where('status', 'diambil')->whereDate('tanggal_kembali', '<', $hariIni)->count();

        $kartu = [
            'total'     => $hitung->sum(),
            'disewa'    => Booking::where('status', 'diambil')->count(),
            'siap'      => Booking::where('status', 'dibayar')->count(),
            'terlambat' => $terlambat,
            'label'     => $periodeOpsi[$periode] ?? null,
        ];

        return view('admin.penyewaan', [
            'pesanan'     => $this->daftar($request)->paginate(8)->withQueryString(),
            'tab'         => $tab,
            'kartu'       => $kartu,
            'periodeOpsi' => $periodeOpsi,
            'periode'     => $periode,
            'status'      => $request->query('status'),
            'q'           => trim((string) $request->query('q')),
            'urutan'      => $request->query('urutan') === 'terlama' ? 'terlama' : 'terbaru',
            'labelStatus' => self::STATUS,
        ]);
    }

    public function ekspor(Request $request)
    {
        $nama = 'penyewaan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($request) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar terbaca benar di Excel
            fputcsv($out, ['ID sewa', 'Pelanggan', 'Telepon', 'Peralatan', 'Tanggal ambil', 'Tanggal kembali', 'Status', 'Total bayar'], ',', '"', '');

            foreach ($this->daftar($request)->get() as $b) {
                $telat = $b->status === 'diambil' && $b->tanggal_kembali->lt(today());
                fputcsv($out, [
                    $b->kode,
                    $b->user?->nama_lengkap,
                    $b->user?->no_telepon,
                    $b->items->map(fn ($d) => ($d->item?->nama) . ' x' . $d->qty)->implode('; '),
                    $b->tanggal_ambil->format('Y-m-d'),
                    $b->tanggal_kembali->format('Y-m-d'),
                    $telat ? 'Terlambat' : (self::STATUS[$b->status] ?? $b->status),
                    $b->total_bayar,
                ], ',', '"', '');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
