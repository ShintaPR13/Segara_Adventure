<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        [$q, $status, $tanggal, $urut] = $this->filter($request);

        $tab = [
            ''          => ['Semua', $this->hasil($q, '', $tanggal)->count()],
            'hari-ini'  => ['Hari ini', $this->hasil($q, 'hari-ini', $tanggal)->count()],
            'terlambat' => ['Terlambat', $this->hasil($q, 'terlambat', $tanggal)->count()],
            'selesai'   => ['Selesai', $this->hasil($q, 'selesai', $tanggal)->count()],
        ];

        $pesanan = $this->hasil($q, $status, $tanggal)
            ->with(['user', 'items.item'])
            ->orderByRaw("CASE WHEN status = 'diambil' THEN 0 ELSE 1 END")
            ->orderBy('tanggal_kembali', $urut === 'terjauh' ? 'asc' : 'desc')
            ->orderBy('id')
            ->paginate(6)->withQueryString();

        $telat = Booking::where('status', 'diambil')
            ->whereDate('tanggal_kembali', '<', today())->get();

        $kartu = [
            'hariIni'   => Booking::where('status', 'diambil')->whereDate('tanggal_kembali', today())->count(),
            'terlambat' => $telat->count(),
            'selesai'   => $this->hasil('', 'selesai', '')->count(),
            'denda'     => $telat->sum(fn ($b) => $b->hariTerlambat() * Booking::dendaPerHari),
        ];

        $notif = [
            'menunggu'  => Booking::where('status', 'pending')->count(),
            'terlambat' => $telat->count(),
        ];

        return view('admin.pengembalian', compact(
            'pesanan', 'tab', 'kartu', 'notif', 'q', 'status', 'tanggal', 'urut'
        ));
    }

    public function ekspor(Request $request)
    {
        [$q, $status, $tanggal] = $this->filter($request);
        $data = $this->hasil($q, $status, $tanggal)->with(['user', 'items.item'])->get();

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            $aman = fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v;

            fputcsv($file, ['ID sewa', 'Pelanggan', 'Peralatan', 'Jadwal kembali', 'Status', 'Denda']);

            foreach ($data as $b) {
                $selesai = $b->status === 'dikembalikan';
                fputcsv($file, array_map($aman, [
                    $b->kode,
                    $b->user?->nama_lengkap,
                    $b->items->map(fn ($d) => $d->item?->nama . ' x ' . $d->qty)->join(', '),
                    $b->tanggal_kembali->format('Y-m-d'),
                    $selesai ? 'Selesai' : ($b->hariTerlambat() ? 'Terlambat' : 'Hari ini'),
                    $selesai ? $b->denda : $b->hariTerlambat() * Booking::DENDA_PER_HARI,
                ]));
            }

            fclose($file);
        }, 'pengembalian-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filter(Request $request): array
    {
        $tanggal = (string) $request->query('tanggal');

        return [
            trim((string) $request->query('q')),
            (string) $request->query('status'),
            preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) ? $tanggal : '',
            $request->query('urut') === 'terjauh' ? 'terjauh' : 'terdekat',
        ];
    }

    // Isi daftar: jadwal hari ini, terlambat, dan selesai bulan ini
    private function hasil(string $q, string $status, string $tanggal)
    {
        $hariIni = today()->toDateString();
        $selesai = fn ($b) => $b->where('status', 'dikembalikan')
            ->whereDate('tanggal_dikembalikan', '>=', now()->startOfMonth()->toDateString())
            ->whereDate('tanggal_dikembalikan', '<=', now()->endOfMonth()->toDateString());

        return Booking::query()
            ->where(function ($w) use ($status, $hariIni, $selesai) {
                if ($status === 'hari-ini') {
                    $w->where('status', 'diambil')->whereDate('tanggal_kembali', $hariIni);
                } elseif ($status === 'terlambat') {
                    $w->where('status', 'diambil')->whereDate('tanggal_kembali', '<', $hariIni);
                } elseif ($status === 'selesai') {
                    $selesai($w);
                } else {
                    $w->where(fn ($a) => $a->where('status', 'diambil')->whereDate('tanggal_kembali', '<=', $hariIni))
                      ->orWhere(fn ($s) => $selesai($s));
                }
            })
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->where('kode', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('nama_lengkap', 'like', "%{$q}%"))))
            ->when($tanggal !== '', fn ($b) => $b->whereDate('tanggal_kembali', $tanggal));
    }
}