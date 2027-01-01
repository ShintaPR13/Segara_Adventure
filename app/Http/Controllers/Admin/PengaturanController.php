<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    const PILIHAN = [
        'deposit'         => ['Tidak wajib', 'Wajib'],
        'batas_bayar'     => ['1', '6', '12', '24', '48'],
        'identitas'       => ['KTP / kartu identitas', 'SIM', 'Kartu pelajar'],
        'hari_buka'       => ['Senin–Minggu', 'Senin–Sabtu', 'Senin–Jumat'],
        'keluar_otomatis' => ['15', '30', '60', '120'],
    ];

    public function index()
    {
        return view('admin.pengaturan', [
            'p'       => Pengaturan::semua(),
            'pilihan' => self::PILIHAN,
            'notif'   => [
                'menunggu'  => Booking::where('status', 'pending')->count(),
                'terlambat' => Booking::where('status', 'diambil')->whereDate('tanggal_kembali', '<', today())->count(),
            ],
        ]);
    }

    public function simpan(Request $request)
    {
        $aturan = [
            'nama_usaha'     => ['required', 'string', 'max:100'],
            'jenis_usaha'    => ['required', 'string', 'max:100'],
            'whatsapp'       => ['nullable', 'regex:/^[0-9+\- ]{8,20}$/'],
            'email'          => ['nullable', 'email'],
            'alamat'         => ['nullable', 'string', 'max:500'],
            'durasi_minimum' => ['required', 'integer', 'min:1', 'max:30'],
            'batas_kembali'  => ['required', 'date_format:H:i'],
            'denda'          => ['required', 'integer', 'min:0', 'max:10000000'],
            'jam_buka'       => ['required', 'date_format:H:i'],
            'jam_tutup'      => ['required', 'date_format:H:i', 'after:jam_buka'],
        ];

        foreach (self::PILIHAN as $kunci => $opsi) {
            $aturan[$kunci] = ['required', Rule::in($opsi)];
        }

        $data = $request->validate($aturan);

        foreach (['notif_pesanan', 'notif_kembali', 'notif_stok'] as $k) {
            $data[$k] = $request->boolean($k) ? '1' : '0';
        }

        foreach ($data as $kunci => $nilai) {
            Pengaturan::updateOrCreate(['kunci' => $kunci], ['nilai' => $nilai]);
        }

        return back()->with('sukses', 'Pengaturan disimpan.');
    }

    public function sandi(Request $request)
    {
        $data = $request->validate([
            'sandi_lama' => ['required', 'current_password'],
            'sandi_baru' => ['required', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        $user->forceFill([$user->getAuthPasswordName() => Hash::make($data['sandi_baru'])])->save();

        return back()->with('sukses', 'Kata sandi diubah.');
    }
}