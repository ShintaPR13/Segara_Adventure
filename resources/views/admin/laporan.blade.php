@php
  $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
  $maks = max(1, collect($minggu)->max('pendapatan'));
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan {{ $rentang }} | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=6">
  <style>
    .saring { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; }
    .saring select { flex: 1; min-width: 180px; min-height: 40px; padding: 8px 12px; border: 1px solid #CFC7B5; border-radius: 8px; font: inherit; }
    .grafik-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
    .grafik { display: flex; align-items: flex-end; gap: 16px; height: 220px; margin-top: 16px; }
    .kolom { flex: 1; height: 100%; display: flex; flex-direction: column; justify-content: flex-end; text-align: center; }
    .kolom i { display: block; background: #1F4D3A; border-radius: 6px 6px 0 0; }
    .kolom b { font-size: 12px; }
    .status-baris { display: grid; grid-template-columns: 120px 1fr 30px; gap: 8px; align-items: center; padding: 7px 0; font-size: 14px; }
    .status-baris div { background: #EEE9DD; height: 8px; border-radius: 4px; }
    .status-baris i { display: block; height: 100%; background: #1F4D3A; border-radius: 4px; }
    .total td { font-weight: 700; background: #F4EFE6; }
    @media (max-width: 980px) { .grafik-grid { grid-template-columns: 1fr; } }
    @media print {
      * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
      .sidebar, .topbar, .tanpa-cetak { display: none !important; }
      .app { display: block; }
      .konten { padding: 0; max-width: none; }
      .panel { break-inside: avoid; }
    }
  </style>
</head>
<body>
<div class="app">
  @include('admin.partials.sidebar')

  <div class="isi">
    <header class="topbar">
      <strong>Panel administrasi</strong>
      <form action="{{ route('admin.penyewaan') }}" method="GET" class="cari-atas">
        <input type="hidden" name="periode" value="semua">
        <input type="search" name="q" placeholder="Cari pesanan atau pelanggan...">
      </form>
      <details class="dd">
        <summary>Notifikasi ({{ $notif['menunggu'] + $notif['terlambat'] }})</summary>
        <div class="dd-isi">
          <a href="{{ route('admin.pembayaran', ['status' => 'menunggu']) }}">{{ $notif['menunggu'] }} pesanan menunggu pembayaran</a>
          <a href="{{ route('admin.penyewaan', ['status' => 'terlambat', 'periode' => 'semua']) }}">{{ $notif['terlambat'] }} pengembalian terlambat</a>
        </div>
      </details>
      <details class="dd">
        <summary>{{ auth()->user()->nama_lengkap }} ▾</summary>
        <div class="dd-isi">
          <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Keluar</button></form>
        </div>
      </details>
    </header>

    <main class="konten">
      <div class="judul">
        <div>
          <h1>Laporan</h1>
          <p>Lihat kinerja penyewaan, pendapatan, dan pemanfaatan peralatan.</p>
          <small>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</small>
        </div>
        <button type="button" class="btn-utama tanpa-cetak" style="border:0" onclick="window.print()">Unduh laporan PDF ↓</button>
      </div>

      <div class="kartu-grid">
        <div class="kartu"><span>Pendapatan diterima</span><b>{{ $rp($pendapatan) }}</b><small>{{ $rentang }}</small></div>
        <div class="kartu"><span>Total penyewaan</span><b>{{ $total }}</b><small>Pesanan masuk pada periode ini</small></div>
        <div class="kartu"><span>Pesanan selesai</span><b>{{ $selesai }}</b><small>Pengembalian telah tuntas</small></div>
        <div class="kartu"><span>Utilisasi peralatan</span><b>{{ $utilisasi }}%</b><small>{{ $disewa }} dari {{ $totalUnit }} unit disewa saat ini</small></div>
      </div>

      <section class="panel tanpa-cetak">
        <form class="pad saring" method="GET" action="{{ route('admin.laporan') }}">
          <b>Periode laporan</b>
          <select name="periode">
            @foreach ($periodeOpsi as $nilai => $label)
              <option value="{{ $nilai }}" @selected($periode === $nilai)>{{ $label }}</option>
            @endforeach
          </select>
          <select name="jenis">
            <option value="semua" @selected($jenis === 'semua')>Pendapatan &amp; penyewaan</option>
            <option value="pendapatan" @selected($jenis === 'pendapatan')>Pendapatan saja</option>
            <option value="penyewaan" @selected($jenis === 'penyewaan')>Penyewaan saja</option>
          </select>
          <button type="submit" class="btn-sm">Tampilkan laporan</button>
        </form>
      </section>

      <div class="{{ $jenis === 'semua' ? 'grafik-grid' : '' }}">
        @if ($jenis !== 'penyewaan')
          <section class="panel">
            <div class="pad">
              <h2>Pendapatan per minggu</h2>
              <p class="redup">Total diterima {{ $rp($pendapatan) }}</p>
              <div class="grafik">
                @foreach ($minggu as $m)
                  <div class="kolom">
                    <b>{{ $rp($m['pendapatan']) }}</b>
                    <i style="height: {{ round($m['pendapatan'] / $maks * 170) }}px"></i>
                    <small>{{ $m['label'] }}</small>
                  </div>
                @endforeach
              </div>
            </div>
          </section>
        @endif

        @if ($jenis !== 'pendapatan')
          <section class="panel">
            <div class="pad">
              <h2>Status penyewaan</h2>
              <p class="redup">{{ $total }} pesanan pada periode ini</p>
              @foreach ($statusList as $nama => $jumlah)
                <div class="status-baris">
                  <span>{{ $nama }}</span>
                  <div><i style="width: {{ $total ? round($jumlah / $total * 100) : 0 }}%"></i></div>
                  <b>{{ $jumlah }}</b>
                </div>
              @endforeach
            </div>
          </section>
        @endif
      </div>

      <section class="panel">
        <div class="panel-kepala">
          <h2>Rekap pendapatan &amp; penyewaan</h2>
          <a class="btn-garis btn-link tanpa-cetak" href="{{ route('admin.laporan.ekspor', ['periode' => $periode]) }}">Ekspor CSV ↓</a>
        </div>
        <div class="tabel">
          <table>
            <thead>
              <tr><th>Periode</th><th>Pesanan</th><th>Pembayaran terverifikasi</th><th>Pendapatan diterima</th></tr>
            </thead>
            <tbody>
              @foreach ($minggu as $m)
                <tr><td>{{ $m['label'] }}</td><td>{{ $m['pesanan'] }}</td><td>{{ $m['bayar'] }}</td><td><b>{{ $rp($m['pendapatan']) }}</b></td></tr>
              @endforeach
              <tr class="total"><td>Total</td><td>{{ $total }}</td><td>{{ $jumlahBayar }}</td><td>{{ $rp($pendapatan) }}</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <p class="kaki">Pendapatan hanya dari pembayaran terverifikasi.</p>
      <footer class="kaki">Segara Adventure · Panel admin penyewaan outdoor dan camping</footer>
    </main>
  </div>
</div>
</body>
</html>