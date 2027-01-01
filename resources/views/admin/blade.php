@php
  $rentang = function ($a, $k) {
      $a = $a->copy()->locale('id'); $k = $k->copy()->locale('id');
      if ($a->isSameDay($k)) return $a->translatedFormat('j M Y');
      if ($a->format('Ym') === $k->format('Ym')) return $a->format('j') . '–' . $k->translatedFormat('j M Y');
      return $a->translatedFormat('j M') . ' – ' . $k->translatedFormat('j M Y');
  };
  $admin = auth()->user();
  $ketPeriode = $periode === 'semua' ? 'semua periode'
      : \Illuminate\Support\Carbon::createFromFormat('!Y-m', $periode)->locale('id')->translatedFormat('F Y');
  $param = ['q' => $q, 'status' => $status, 'periode' => $periode, 'urut' => $urut];
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Penyewaan | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=2">
</head>
<body>
<div class="app">

  @include('admin.partials.sidebar')

  <div class="isi">
    <header class="topbar">
      <strong>Panel administrasi</strong>
      <form action="{{ route('admin.penyewaan') }}" method="GET" class="cari-atas">
        <input type="hidden" name="periode" value="semua">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari pesanan atau pelanggan...">
      </form>
      <details class="dd">
        <summary>Notifikasi ({{ $notif['menunggu'] + $notif['terlambat'] }})</summary>
        <div class="dd-isi">
          <a href="{{ route('admin.penyewaan', ['status' => 'pending', 'periode' => 'semua']) }}">{{ $notif['menunggu'] }} pesanan menunggu pembayaran</a>
          <a href="{{ route('admin.penyewaan', ['status' => 'terlambat', 'periode' => 'semua']) }}">{{ $notif['terlambat'] }} pengembalian terlambat</a>
        </div>
      </details>
      <details class="dd">
        <summary>{{ $admin->nama_lengkap }} ▾</summary>
        <div class="dd-isi">
          <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Keluar</button></form>
        </div>
      </details>
    </header>

    <main class="konten">
      <div class="judul">
        <div>
          <h1>Penyewaan</h1>
          <p>Kelola pesanan sewa, jadwal pengambilan, dan status peralatan.</p>
          <small>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</small>
        </div>
        <span class="btn-utama mati-btn" title="Fitur belum tersedia" aria-disabled="true">+ Buat penyewaan</span>
      </div>

      @if (session('sukses'))
        <div class="sukses" role="status">{{ session('sukses') }}</div>
      @endif

      <div class="kartu-grid">
        <div class="kartu"><span>Total penyewaan</span><b>{{ $tab[''][1] }}</b><small>Pesanan {{ $ketPeriode }}</small></div>
        <div class="kartu"><span>Sedang disewa</span><b>{{ $tab['diambil'][1] }}</b><small>Pesanan sedang berjalan</small></div>
        <div class="kartu"><span>Siap diambil</span><b>{{ $tab['dibayar'][1] }}</b><small>Peralatan siap diserahkan</small></div>
        <div class="kartu"><span>Terlambat kembali</span><b>{{ $terlambat }}</b><small>Perlu tindak lanjut</small></div>
      </div>

      <section class="panel">
        <div class="panel-kepala">
          <h2>Daftar penyewaan</h2>
          <a class="btn-garis btn-link" href="{{ route('admin.penyewaan.ekspor', $param) }}">Ekspor data ↓</a>
        </div>

        <nav class="tab">
          @foreach ($tab as $nilai => [$nama, $jumlah])
            <a class="{{ $status === $nilai ? 'ini' : '' }}"
               href="{{ route('admin.penyewaan', array_merge($param, ['status' => $nilai])) }}">{{ $nama }} ({{ $jumlah }})</a>
          @endforeach
        </nav>

        <form class="filter filter-sewa" method="GET" action="{{ route('admin.penyewaan') }}">
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari ID sewa, pelanggan, atau peralatan...">
          <select name="status">
            <option value="">Semua status</option>
            @foreach ($labelStatus + ['terlambat' => 'Terlambat'] as $nilai => $label)
              <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
            @endforeach
          </select>
          <select name="periode">
            <option value="semua" @selected($periode === 'semua')>Semua periode</option>
            @foreach ($periodeOpsi as $nilai => $label)
              <option value="{{ $nilai }}" @selected($periode === $nilai)>{{ $label }}</option>
            @endforeach
          </select>
          <input type="hidden" name="urut" value="{{ $urut }}">
          <button type="submit" class="btn-sm">Terapkan</button>
        </form>

        <div class="info-hasil">
          <span>{{ $pesanan->total() }} penyewaan ditemukan</span>
          <a href="{{ route('admin.penyewaan', array_merge($param, ['urut' => $urut === 'terbaru' ? 'terlama' : 'terbaru'])) }}">
            Urutkan: {{ $urut === 'terbaru' ? 'Terbaru ↓' : 'Terlama ↑' }}</a>
        </div>

        <div class="tabel">
          <table>
            <thead>
              <tr><th>ID sewa</th><th>Pelanggan</th><th>Peralatan</th><th>Periode sewa</th><th>Status</th><th>Total</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              @forelse ($pesanan as $b)
                @php
                  $telat = $b->status === 'diambil' && $b->tanggal_kembali->lt(today());
                  $awal  = $b->items->first();
                @endphp
                <tr>
                  <td><b>{{ $b->kode }}</b></td>
                  <td>{{ $b->user?->nama_lengkap }}</td>
                  <td>{{ $awal?->item?->nama }} · {{ $awal?->qty }} unit
                    @if ($b->items->count() > 1) <small class="redup">+{{ $b->items->count() - 1 }} lainnya</small> @endif</td>
                  <td>{{ $rentang($b->tanggal_ambil, $b->tanggal_kembali) }}</td>
                  <td><span class="st st-{{ $telat ? 'terlambat' : $b->status }}">{{ $telat ? 'Terlambat' : ($labelStatus[$b->status] ?? $b->status) }}</span></td>
                  <td>Rp{{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                  <td><button type="button" class="btn-teks" data-detail="d{{ $b->id }}">Detail →</button></td>
                </tr>
                <tr class="detail" id="d{{ $b->id }}" hidden>
                  <td colspan="7">
                    <div class="detail-isi">
                      <div><b>Alat disewa</b>
                        @foreach ($b->items as $d) <div>{{ $d->item?->nama }} × {{ $d->qty }}</div> @endforeach
                      </div>
                      <div><b>Kontak</b><div>{{ $b->user?->no_telepon }}</div><div>{{ $b->user?->email }}</div></div>
                      <div><b>Deposit</b><div>Rp{{ number_format($b->total_deposit, 0, ',', '.') }}</div></div>
                      <div>@include('admin.aksi', ['b' => $b])</div>
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="kosong">Tidak ada penyewaan yang cocok.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="panel-kaki">
          <span>Menampilkan {{ $pesanan->firstItem() ?? 0 }}–{{ $pesanan->lastItem() ?? 0 }} dari {{ $pesanan->total() }} penyewaan</span>
          @if ($pesanan->lastPage() > 1)
            @php
              $kini = $pesanan->currentPage(); $akhir = $pesanan->lastPage(); $lalu = 0;
              $nomor = collect([1, $kini - 1, $kini, $kini + 1, $akhir])
                  ->filter(fn ($n) => $n >= 1 && $n <= $akhir)->unique()->sort();
            @endphp
            <div class="halaman">
              @if ($pesanan->previousPageUrl()) <a href="{{ $pesanan->previousPageUrl() }}">‹</a> @endif
              @foreach ($nomor as $n)
                @if ($n - $lalu > 1) <span>…</span> @endif
                <a href="{{ $pesanan->url($n) }}" class="{{ $n === $kini ? 'ini' : '' }}">{{ $n }}</a>
                @php $lalu = $n; @endphp
              @endforeach
              @if ($pesanan->nextPageUrl()) <a href="{{ $pesanan->nextPageUrl() }}">›</a> @endif
            </div>
          @endif
        </div>
      </section>

      @if ($terlambat > 0)
        <p class="kaki">
          <a href="{{ route('admin.penyewaan', ['status' => 'terlambat', 'periode' => 'semua']) }}">{{ $terlambat }} penyewaan terlambat</a>
          — tindak lanjuti pelanggan melalui detail penyewaan.</p>
      @endif
      <footer class="kaki">Segara Adventure · Panel admin penyewaan outdoor dan camping</footer>
    </main>
  </div>
</div>

<script>
  document.querySelectorAll('[data-detail]').forEach(function (b) {
    b.addEventListener('click', function () {
      var baris = document.getElementById(b.dataset.detail);
      baris.hidden = !baris.hidden;
      b.textContent = baris.hidden ? 'Detail →' : 'Tutup ↑';
    });
  });
</script>
</body>
</html>