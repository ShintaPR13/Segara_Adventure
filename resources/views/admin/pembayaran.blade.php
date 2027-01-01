@php
  $param = ['q' => $q, 'status' => $status, 'metode' => $metode, 'periode' => $periode, 'urut' => $urut];
  $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pembayaran | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=5">
</head>
<body>
<div class="app">
  @include('admin.partials.sidebar')

  <div class="isi">
    <header class="topbar">
      <strong>Panel administrasi</strong>
      <form action="{{ route('admin.pembayaran') }}" method="GET" class="cari-atas">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari pesanan atau pelanggan...">
      </form>
      <details class="dd">
        <summary>Notifikasi ({{ $notif['menunggu'] + $notif['terlambat'] }})</summary>
        <div class="dd-isi">
          <a href="{{ route('admin.pembayaran', ['status' => 'menunggu']) }}">{{ $kartu['menunggu'] }} pesanan menunggu pembayaran</a>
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
          <h1>Pembayaran</h1>
          <p>Pantau transaksi masuk, verifikasi bukti bayar, dan tagihan penyewaan.</p>
          <small>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</small>
        </div>
        <button type="button" class="btn-utama" style="border:0"
                onclick="document.getElementById('catat').open = true">+ Catat pembayaran</button>
      </div>

      @if (session('sukses'))
        <div class="sukses" role="status">{{ session('sukses') }}</div>
      @endif

      <details class="panel" id="catat" @if ($errors->any()) open @endif>
        <summary class="pad">Form catat pembayaran</summary>
        <form class="pad" method="POST" action="{{ route('admin.pembayaran.simpan') }}" enctype="multipart/form-data">
          @csrf
          @foreach ($errors->all() as $e) <div class="merah">{{ $e }}</div> @endforeach
          <div class="filter" style="padding:8px 0; grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
            <select name="booking_id" required>
              <option value="">Pilih pesanan</option>
              @foreach ($belumBayar as $b)
                <option value="{{ $b->getKey() }}">{{ $b->kode }} · {{ $b->user?->nama_lengkap }} · {{ $rp($b->total_bayar) }}</option>
              @endforeach
            </select>
            <select name="metode" required>
              @foreach ($metodeOpsi as $m) <option>{{ $m }}</option> @endforeach
            </select>
            <input type="date" name="tanggal" value="{{ today()->toDateString() }}" required>
            <input type="file" name="bukti" accept=".jpg,.jpeg,.png,.pdf">
          </div>
          <button type="submit" class="btn-sm">Simpan</button>
        </form>
      </details>

      <div class="kartu-grid">
        <div class="kartu"><span>Diterima bulan ini</span><b>{{ $rp($kartu['diterima']) }}</b><small>Pembayaran terverifikasi</small></div>
        <div class="kartu"><span>Perlu verifikasi</span><b>{{ $kartu['verifikasi'] }}</b><small>Bukti pembayaran diterima</small></div>
        <div class="kartu"><span>Menunggu pembayaran</span><b>{{ $kartu['menunggu'] }}</b><small>Pesanan belum dibayar</small></div>
        <div class="kartu"><span>Nilai tagihan tertunda</span><b>{{ $rp($kartu['tagihan']) }}</b><small>Total dari {{ $kartu['jumlah'] }} pesanan</small></div>
      </div>

      <section class="panel">
        <div class="panel-kepala">
          <h2>Daftar pembayaran</h2>
          <a class="btn-garis btn-link" href="{{ route('admin.pembayaran.ekspor', $param) }}">Ekspor data ↓</a>
        </div>

        <nav class="tab">
          @foreach ($tab as $nilai => [$nama, $jumlah])
            <a class="{{ $status === $nilai ? 'ini' : '' }}"
               href="{{ route('admin.pembayaran', array_merge($param, ['status' => $nilai])) }}">{{ $nama }} ({{ $jumlah }})</a>
          @endforeach
        </nav>

        <form class="filter filter-sewa" method="GET" action="{{ route('admin.pembayaran') }}">
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari ID sewa atau nama pelanggan...">
          <select name="metode">
            <option value="">Semua metode</option>
            @foreach ($metodeOpsi as $m) <option @selected($metode === $m)>{{ $m }}</option> @endforeach
          </select>
          <select name="periode">
            <option value="">Semua periode</option>
            @foreach ($periodeOpsi as $nilai => $label)
              <option value="{{ $nilai }}" @selected($periode === $nilai)>{{ $label }}</option>
            @endforeach
          </select>
          <input type="hidden" name="status" value="{{ $status }}">
          <input type="hidden" name="urut" value="{{ $urut }}">
          <button type="submit" class="btn-sm">Terapkan</button>
        </form>

        <div class="info-hasil">
          <span>{{ $pesanan->total() }} pembayaran ditemukan</span>
          <a href="{{ route('admin.pembayaran', array_merge($param, ['urut' => $urut === 'terbaru' ? 'terlama' : 'terbaru'])) }}">
            Urutkan: {{ $urut === 'terbaru' ? 'Terbaru ↓' : 'Terlama ↑' }}</a>
        </div>

        <div class="tabel">
          <table>
            <thead>
              <tr><th>ID sewa</th><th>Pelanggan</th><th>Tanggal</th><th>Metode</th><th>Nominal</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              @forelse ($pesanan as $b)
                @php
                  $p     = $b->pembayaran;
                  $lunas = $b->status !== 'pending';
                  $wa    = preg_replace('/^0/', '62', preg_replace('/\D/', '', (string) $b->user?->no_telepon));
                  $pesan = "Halo {$b->user?->nama_lengkap}, pesanan {$b->kode} sebesar {$rp($b->total_bayar)} menunggu pembayaran.";
                @endphp
                <tr>
                  <td><b>{{ $b->kode }}</b></td>
                  <td>{{ $b->user?->nama_lengkap }}</td>
                  <td>{{ ($p?->tanggal ?? $b->created_at)?->locale('id')->translatedFormat('j M Y') }}</td>
                  <td>{{ $p?->metode ?? '—' }}</td>
                  <td>{{ $rp($p?->nominal ?? $b->total_bayar) }}</td>
                  <td>
                    @if ($lunas) <span class="st st-diambil">Terverifikasi</span>
                    @elseif ($p) <span class="st st-terlambat">Perlu verifikasi</span>
                    @else <span class="st st-pending">Menunggu bayar</span>
                    @endif
                  </td>
                  <td>
                    @if ($lunas)
                      <a href="{{ route('admin.pembayaran.kuitansi', $b) }}" target="_blank">Kuitansi →</a>
                    @elseif ($p)
                      <button type="button" class="btn-teks" data-detail="b{{ $b->getKey() }}">Cek bukti →</button>
                    @elseif ($wa)
                      <a href="https://wa.me/{{ $wa }}?text={{ urlencode($pesan) }}" target="_blank" rel="noopener">Ingatkan →</a>
                    @else
                      —
                    @endif
                  </td>
                </tr>
                @if (! $lunas && $p)
                  <tr class="detail" id="b{{ $b->getKey() }}" hidden>
                    <td colspan="7">
                      <div class="aksi-grup">
                        @if ($p->bukti)
                          <a href="{{ route('admin.pembayaran.bukti', $p) }}" target="_blank">Buka bukti bayar</a>
                        @else
                          <span class="redup">Tidak ada file bukti</span>
                        @endif
                        <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $p) }}">
                          @csrf @method('PATCH')
                          <button type="submit" class="btn-sm">Verifikasi</button>
                        </form>
                        <form method="POST" action="{{ route('admin.pembayaran.tolak', $p) }}" onsubmit="return confirm('Tolak bukti ini?')">
                          @csrf @method('DELETE')
                          <button type="submit" class="btn-teks bahaya">Tolak</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @endif
              @empty
                <tr><td colspan="7" class="kosong">Tidak ada pembayaran yang cocok.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="panel-kaki">
          <span>Menampilkan {{ $pesanan->firstItem() ?? 0 }}–{{ $pesanan->lastItem() ?? 0 }} dari {{ $pesanan->total() }} pembayaran</span>
          @if ($pesanan->lastPage() > 1)
            <div class="halaman">
              @if ($pesanan->previousPageUrl()) <a href="{{ $pesanan->previousPageUrl() }}">‹</a> @endif
              @foreach (range(1, $pesanan->lastPage()) as $n)
                <a href="{{ $pesanan->url($n) }}" class="{{ $n === $pesanan->currentPage() ? 'ini' : '' }}">{{ $n }}</a>
              @endforeach
              @if ($pesanan->nextPageUrl()) <a href="{{ $pesanan->nextPageUrl() }}">›</a> @endif
            </div>
          @endif
        </div>
      </section>

      @if ($kartu['verifikasi'])
        <p class="kaki">{{ $kartu['verifikasi'] }} bukti pembayaran perlu diverifikasi sebelum pesanan disiapkan.</p>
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
      b.textContent = baris.hidden ? 'Cek bukti →' : 'Tutup ↑';
    });
  });
</script>
</body>
</html>