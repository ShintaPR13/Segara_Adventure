<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingItem;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PeralatanController extends Controller
{
    const BATAS_MENIPIS = 5; // tersedia <= 5 unit dianggap menipis

    // Ambil semua alat aktif, lalu hitung kode, disewa, dirawat, dan tersedia
    private function semuaAlat()
    {
        $disewa = BookingItem::whereHas('booking', fn ($q) => $q->where('status', 'diambil'))
            ->selectRaw('item_id, SUM(qty) as jumlah')
            ->groupBy('item_id')->pluck('jumlah', 'item_id');

        return Item::with('category')->where('aktif', true)->get()->each(function ($i) use ($disewa) {
            $i->kode     = 'ALT-' . str_pad($i->id, 3, '0', STR_PAD_LEFT);
            $i->disewa   = (int) ($disewa[$i->id] ?? 0);
            $i->dirawat  = (int) $i->stok_perawatan;
            $i->tersedia = max(0, $i->total_stok - $i->disewa - $i->dirawat);
            $i->menipis  = $i->tersedia <= self::BATAS_MENIPIS;
        });
    }

    // Terapkan pencarian, filter, dan urutan pada daftar alat
    private function saring(Request $r, $semua)
    {
        $cari     = trim((string) $r->query('q'));
        $kategori = $r->query('kategori');
        $stok     = $r->query('stok');
        $turun    = $r->query('urutan') === 'tertinggi';

        return $semua
            ->when($cari !== '', fn ($c) => $c->filter(fn ($i) =>
                stripos($i->nama, $cari) !== false || stripos($i->kode, $cari) !== false))
            ->when($kategori, fn ($c) => $c->where('category_id', (int) $kategori))
            ->when($stok === 'cukup', fn ($c) => $c->where('menipis', false))
            ->when($stok === 'menipis', fn ($c) => $c->where('menipis', true))
            ->when($stok === 'dirawat', fn ($c) => $c->where('dirawat', '>', 0))
            ->sortBy([['tersedia', $turun ? 'desc' : 'asc'], ['nama', 'asc']])
            ->values();
    }

    public function index(Request $request)
    {
        $semua = $this->semuaAlat();

        $kartu = [
            'total'    => $semua->sum('total_stok'),
            'jenis'    => $semua->count(),
            'tersedia' => $semua->sum('tersedia'),
            'disewa'   => $semua->sum('disewa'),
            'dirawat'  => $semua->sum('dirawat'),
        ];

        $tab = [
            'Semua peralatan' => ['nilai' => null,      'n' => $semua->count()],
            'Stok cukup'      => ['nilai' => 'cukup',   'n' => $semua->where('menipis', false)->count()],
            'Stok menipis'    => ['nilai' => 'menipis', 'n' => $semua->where('menipis', true)->count()],
            'Dalam perawatan' => ['nilai' => 'dirawat', 'n' => $semua->where('dirawat', '>', 0)->count()],
        ];

        return view('admin.peralatan', [
            'alat'       => $this->saring($request, $semua),
            'kartu'      => $kartu,
            'tab'        => $tab,
            'menipisN'   => $tab['Stok menipis']['n'],
            'kategori'   => Category::orderBy('nama')->get(),
            'kategoriId' => $request->query('kategori'),
            'stok'       => $request->query('stok'),
            'cari'       => trim((string) $request->query('q')),
            'urutan'     => $request->query('urutan') === 'tertinggi' ? 'tertinggi' : 'terendah',
            'batas'      => self::BATAS_MENIPIS,
        ]);
    }

    public function ekspor(Request $request)
    {
        $nama = 'peralatan-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($request) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // agar terbaca benar di Excel
            fputcsv($out, ['Kode', 'Nama peralatan', 'Kategori', 'Tarif per hari', 'Total', 'Tersedia', 'Disewa', 'Dirawat'], ',', '"', '');

            foreach ($this->saring($request, $this->semuaAlat()) as $i) {
                fputcsv($out, [
                    $i->kode, $i->nama, $i->category?->nama, $i->harga_per_hari,
                    $i->total_stok, $i->tersedia, $i->disewa, $i->dirawat,
                ], ',', '"', '');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

        public function create()
    {
        return view('admin.peralatan_tambah', [
            'kategori' => Category::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'    => ['required', 'exists:categories,id'],
            'nama'           => ['required', 'string', 'max:150', 'unique:items,nama'],
            'deskripsi'      => ['nullable', 'string', 'max:2000'],
            'harga_per_hari' => ['required', 'integer', 'min:0', 'max:99999999'],
            'deposit'        => ['required', 'integer', 'min:0', 'max:99999999'],
            'total_stok'     => ['required', 'integer', 'min:0', 'max:9999'],
            'stok_perawatan' => ['required', 'integer', 'min:0', 'lte:total_stok'],
            'foto'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Pilih kategori peralatan.',
            'category_id.exists'   => 'Kategori tidak valid.',
            'nama.required'        => 'Nama peralatan wajib diisi.',
            'nama.unique'          => 'Nama peralatan ini sudah ada.',
            'stok_perawatan.lte'   => 'Jumlah dalam perawatan tidak boleh melebihi total stok.',
            'foto.image'           => 'File foto harus berupa gambar.',
            'foto.mimes'           => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max'             => 'Ukuran foto maksimal 2 MB.',
            '*.required'           => 'Kolom ini wajib diisi.',
            '*.integer'            => 'Isi dengan angka bulat.',
        ]);

        // Simpan foto (jika ada) ke folder yang dipakai katalog customer
        unset($data['foto']);
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFoto = Str::slug($data['nama']) . '-' . time() . '.' . $file->extension();
            $file->move(public_path('assets/images/produk'), $namaFoto);
            $data['foto'] = $namaFoto;
        }

        $data['aktif'] = true;
        $item = Item::create($data);

        return redirect()
            ->route('admin.peralatan', ['q' => $item->nama])
            ->with('sukses', "{$item->nama} berhasil ditambahkan.");
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'total_stok'     => ['required', 'integer', 'min:0', 'max:9999'],
            'stok_perawatan' => ['required', 'integer', 'min:0', 'lte:total_stok'],
            'harga_per_hari' => ['required', 'integer', 'min:0', 'max:99999999'],
        ], [
            'stok_perawatan.lte' => 'Jumlah dalam perawatan tidak boleh melebihi total stok.',
            '*.required'         => 'Semua kolom wajib diisi.',
            '*.integer'          => 'Isi dengan angka bulat.',
        ]);

        $item->update($data);

        return back()->with('sukses', "{$item->nama} berhasil diperbarui.");
    }
}