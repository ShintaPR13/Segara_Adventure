<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    const METODE = ['Transfer BCA', 'Transfer BRI', 'QRIS', 'Tunai'];
    const LUNAS  = ['dibayar', 'diambil', 'dikembalikan'];

    public function index(Request $request)
    {
        [$q, $status, $metode, $periode, $urut] = $this->filter($request);

        $tab = [];
        foreach (['' => 'Semua', 'verifikasi' => 'Perlu verifikasi',
                  'menunggu' => 'Menunggu bayar', 'lunas' => 'Terverifikasi'] as $k => $nama) {
            $tab[$k] = [$nama, $this->hasil($q, $k, $metode, $periode)->count()];
        }

        $pesanan = $this->hasil($q, $status, $metode, $periode)
            ->with(['user', 'pembayaran'])
            ->orderBy('created_at', $urut === 'terlama' ? 'asc' : 'desc')
            ->paginate(8)->withQueryString();

        $tertunda = Booking::where('status', 'pending');

        $kartu = [
            'diterima'   => Pembayaran::where('terverifikasi_pada', '>=', now()->startOfMonth())->sum('nominal'),
            'verifikasi' => $this->hasil('', 'verifikasi', '', '')->count(),
            'menunggu'   => $this->hasil('', 'menunggu', '', '')->count(),
           'tagihan'    => (clone $tertunda)->get()->sum('total_bayar'),
            'jumlah'     => (clone $tertunda)->count(),
        ];

        // Pilihan di form "Catat pembayaran"
        $belumBayar = $this->hasil('', 'menunggu', '', '')->with('user')->get();

        $notif = [
            'menunggu'  => (clone $tertunda)->count(),
            'terlambat' => Booking::where('status', 'diambil')->whereDate('tanggal_kembali', '<', today())->count(),
        ];

        $periodeOpsi = collect(range(0, 5))->mapWithKeys(function ($i) {
            $bulan = now()->startOfMonth()->subMonths($i);
            return [$bulan->format('Y-m') => $bulan->locale('id')->translatedFormat('F Y')];
        });

        $metodeOpsi = self::METODE;

        return view('admin.pembayaran', compact('pesanan', 'tab', 'kartu', 'belumBayar', 'notif',
            'periodeOpsi', 'metodeOpsi', 'q', 'status', 'metode', 'periode', 'urut'));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'booking_id' => ['required', 'integer', 'unique:pembayaran,booking_id'],
            'metode'     => ['required', Rule::in(self::METODE)],
            'tanggal'    => ['required', 'date', 'before_or_equal:today'],
            'bukti'      => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $booking = Booking::where('status', 'pending')->findOrFail($data['booking_id']);

        // Bukti disimpan di folder privat, tidak bisa dibuka publik
        $data['bukti']   = $request->file('bukti')?->store('bukti', 'local');
        $data['nominal'] = $booking->total_bayar;

        Pembayaran::create($data);

        return back()->with('sukses', "Pembayaran {$booking->kode} dicatat, silakan verifikasi.");
    }

    public function verifikasi(Pembayaran $pembayaran)
    {
        $booking = $pembayaran->booking;
        abort_unless($booking && $booking->status === 'pending', 422, 'Pesanan tidak bisa diverifikasi.');

        DB::transaction(function () use ($pembayaran, $booking) {
            $pembayaran->update(['terverifikasi_pada' => now()]);
            $booking->forceFill(['status' => 'dibayar'])->save();
        });

        return back()->with('sukses', "Pembayaran {$booking->kode} terverifikasi.");
    }

    public function tolak(Pembayaran $pembayaran)
    {
        abort_if($pembayaran->terverifikasi_pada, 422, 'Pembayaran sudah diverifikasi.');

        if ($pembayaran->bukti) {
            Storage::disk('local')->delete($pembayaran->bukti);
        }
        $pembayaran->delete();

        return back()->with('sukses', 'Bukti ditolak. Pesanan kembali menunggu pembayaran.');
    }

    public function bukti(Pembayaran $pembayaran)
    {
        abort_unless($pembayaran->bukti, 404);

        return Storage::disk('local')->response($pembayaran->bukti);
    }

    public function kuitansi(Booking $booking)
    {
        abort_unless(in_array($booking->status, self::LUNAS), 404);

        return view('admin.kuitansi', ['b' => $booking->load(['user', 'pembayaran'])]);
    }

    public function ekspor(Request $request)
    {
        [$q, $status, $metode, $periode] = $this->filter($request);
        $data = $this->hasil($q, $status, $metode, $periode)->with(['user', 'pembayaran'])->get();

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            $aman = fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v;

            fputcsv($file, ['ID sewa', 'Pelanggan', 'Tanggal', 'Metode', 'Nominal', 'Status']);

            foreach ($data as $b) {
                $p = $b->pembayaran;
                fputcsv($file, array_map($aman, [
                    $b->kode,
                    $b->user?->nama_lengkap,
                    ($p?->tanggal ?? $b->created_at)?->format('Y-m-d'),
                    $p?->metode,
                    $p?->nominal ?? $b->total_bayar,
                    in_array($b->status, self::LUNAS) ? 'Terverifikasi' : ($p ? 'Perlu verifikasi' : 'Menunggu bayar'),
                ]));
            }

            fclose($file);
        }, 'pembayaran-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filter(Request $request): array
    {
        $periode = (string) $request->query('periode');

        return [
            trim((string) $request->query('q')),
            (string) $request->query('status'),
            (string) $request->query('metode'),
            preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode) ? $periode : '',
            $request->query('urut') === 'terlama' ? 'terlama' : 'terbaru',
        ];
    }

    private function hasil(string $q, string $status, string $metode, string $periode)
    {
        $tahun = substr($periode, 0, 4);
        $bulan = substr($periode, 5, 2);

        return Booking::query()
            ->where('status', '!=', 'dibatalkan')
            ->when($status === 'verifikasi', fn ($b) => $b->where('status', 'pending')->has('pembayaran'))
            ->when($status === 'menunggu', fn ($b) => $b->where('status', 'pending')->doesntHave('pembayaran'))
            ->when($status === 'lunas', fn ($b) => $b->whereIn('status', self::LUNAS))
            ->when($metode !== '', fn ($b) => $b->whereHas('pembayaran', fn ($p) => $p->where('metode', $metode)))
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w
                ->where('kode', 'like', "%{$q}%")
                ->orWhereHas('user', fn ($u) => $u->where('nama_lengkap', 'like', "%{$q}%"))))
            ->when($periode !== '', fn ($b) => $b->where(fn ($w) => $w
                ->whereHas('pembayaran', fn ($p) => $p->whereYear('tanggal', $tahun)->whereMonth('tanggal', $bulan))
                ->orWhere(fn ($x) => $x->doesntHave('pembayaran')
                    ->whereYear('created_at', $tahun)->whereMonth('created_at', $bulan))));
    }
}