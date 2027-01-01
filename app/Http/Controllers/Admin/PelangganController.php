<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        [$q, $status, $periode, $urut] = $this->filter($request);

        $tab = [
            ''              => ['Semua', $this->hasil($q, '', $periode)->count()],
            'terverifikasi' => ['Terverifikasi', $this->hasil($q, 'terverifikasi', $periode)->count()],
            'belum'         => ['Belum verifikasi', $this->hasil($q, 'belum', $periode)->count()],
            'menyewa'       => ['Sedang menyewa', $this->hasil($q, 'menyewa', $periode)->count()],
        ];

        $sah = fn ($b) => $b->where('status', '!=', 'dibatalkan');

        $pelanggan = $this->hasil($q, $status, $periode)
            ->withCount(['bookings' => $sah])
            ->withMax(['bookings' => $sah], 'tanggal_ambil')
            ->with(['bookings' => fn ($b) => $b->latest()])
            ->orderBy('id_user', $urut === 'terlama' ? 'asc' : 'desc')
            ->paginate(8)->withQueryString();

        $kartu = [
            'total'   => $this->hasil('', '', '')->count(),
            'baru'    => $this->hasil('', '', '')->where('created_at', '>=', now()->startOfMonth())->count(),
            'menyewa' => $this->hasil('', 'menyewa', '')->count(),
            'belum'   => $this->hasil('', 'belum', '')->count(),
        ];

        $notif = [
            'menunggu'  => Booking::where('status', 'pending')->count(),
            'terlambat' => Booking::where('status', 'diambil')->whereDate('tanggal_kembali', '<', today())->count(),
        ];

        $periodeOpsi = collect(range(0, 5))->mapWithKeys(function ($i) {
            $bulan = now()->startOfMonth()->subMonths($i);
            return [$bulan->format('Y-m') => $bulan->locale('id')->translatedFormat('F Y')];
        });

        return view('admin.pelanggan', compact(
            'pelanggan', 'tab', 'kartu', 'notif', 'periodeOpsi', 'q', 'status', 'periode', 'urut'
        ));
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'unique:users,email'],
            'no_telepon'   => ['required', 'regex:/^[0-9+\- ]{8,20}$/'],
        ]);

        // Kata sandi acak; pelanggan belum bisa login sampai kata sandinya diatur ulang
        (new User)->forceFill($data + [
            'password' => Hash::make(Str::random(32)),
            'role'     => 'pelanggan',
        ])->save();

        return redirect()->route('admin.pelanggan')->with('sukses', 'Pelanggan berhasil ditambahkan.');
    }

    public function verifikasi(User $user)
    {
        abort_if($user->role === 'admin', 404);
        $user->forceFill(['terverifikasi_pada' => now()])->save();

        return back()->with('sukses', "{$user->nama_lengkap} sudah terverifikasi.");
    }

    public function ekspor(Request $request)
    {
        [$q, $status, $periode] = $this->filter($request);
        $data = $this->hasil($q, $status, $periode)->orderBy('id_user')->get();

        return response()->streamDownload(function () use ($data) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            $aman = fn ($v) => preg_match('/^[=+\-@]/', (string) $v) ? "'" . $v : $v;

            fputcsv($file, ['ID pelanggan', 'Nama', 'Email', 'Nomor telepon', 'Verifikasi']);

            foreach ($data as $p) {
                fputcsv($file, array_map($aman, [
                    'PL-' . str_pad($p->id_user, 4, '0', STR_PAD_LEFT),
                    $p->nama_lengkap,
                    $p->email,
                    $p->no_telepon,
                    $p->terverifikasi_pada ? 'Terverifikasi' : 'Belum verifikasi',
                ]));
            }

            fclose($file);
        }, 'pelanggan-' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filter(Request $request): array
    {
        $periode = (string) $request->query('periode');

        return [
            trim((string) $request->query('q')),
            (string) $request->query('status'),
            preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $periode) ? $periode : '',
            $request->query('urut') === 'terlama' ? 'terlama' : 'terbaru',
        ];
    }

    private function hasil(string $q, string $status, string $periode)
    {
        return User::query()
            ->where('role', '!=', 'admin')
            ->when($q !== '', fn ($u) => $u->where(function ($w) use ($q) {
                $w->where('nama_lengkap', 'like', "%{$q}%")
                  ->orWhere('no_telepon', 'like', "%{$q}%");
                if (preg_match('/^PL-?0*(\d+)$/i', $q, $m)) {
                    $w->orWhere('id_user', $m[1]);
                }
            }))
            ->when($status === 'terverifikasi', fn ($u) => $u->whereNotNull('terverifikasi_pada'))
            ->when($status === 'belum', fn ($u) => $u->whereNull('terverifikasi_pada'))
            ->when($status === 'menyewa', fn ($u) => $u->whereHas('bookings', fn ($b) => $b->where('status', 'diambil')))
            ->when($periode !== '', fn ($u) => $u->whereHas('bookings', fn ($b) => $b
                ->whereYear('tanggal_ambil', substr($periode, 0, 4))
                ->whereMonth('tanggal_ambil', substr($periode, 5, 2))));
    }
}