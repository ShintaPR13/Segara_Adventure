@php
  $labelStatus = ['pending' => 'Menunggu bayar', 'dibayar' => 'Siap diambil', 'diambil' => 'Disewa',
                  'dikembalikan' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
  $rentang = function ($a, $k) {
      $a = $a->copy()->locale('id'); $k = $k->copy()->locale('id');
      if ($a->isSameDay($k)) return $a->translatedFormat('j M Y');
      if ($a->format('Ym') === $k->format('Ym')) return $a->format('j') . '–' . $k->translatedFormat('j M Y');
      return $a->translatedFormat('j M') . ' – ' . $k->translatedFormat('j M Y');
  };
  $admin = auth()->user();
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body>
<div class="app">

  @include('admin.partials.sidebar', ['aktif' => 'dashboard'])

  <div class="isi">

    @include('admin.partials.topbar', ['q' => ''])

    <main class="konten">

      <div class="judul">
        <div>
          <h1>Dashboard Admin</h1>
          <p>Pantau penyewaan, kesiapan alat, dan pengembalian hari ini.</p>
          <small>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</small>
        </div>
      </div>

      @if (session('sukses'))
        <div class="sukses" role="status">{{ session('sukses') }}</div>
      @endif

      {{-- KARTU RINGKASAN --}}
      <div class="kartu-grid">
        <div class="kartu"><span>Penyewaan aktif</span><b>{{ $kartu['aktif'] }}</b><small>Pesanan sedang berjalan</small></div>
        <div class="kartu"><span>Pengambilan hari ini</span><b>{{ $kartu['ambil'] }}</b><small>Pesanan perlu disiapkan</small></div>
        <div class="kartu"><span>Pengembalian hari ini</span><b>{{ $kartu['kembali'] }}</b><small>Jadwal kembali hari ini</small></div>
        <div class="kartu"><span>Pendapatan bulan ini</span><b>Rp{{ number_format($kartu['pendapatan'], 0, ',', '.') }}</b><small>{{ $kartu['rentang'] }}</small></div>
      </div>

      {{-- PENYEWAAN TERBARU --}}
      <section class="panel" id="penyewaan">
        <div class="panel-kepala">
          <h2>Penyewaan terbaru</h2>
          <a href="{{ route('admin.penyewaan', ['periode' => 'semua']) }}">Lihat semua penyewaan →</a>
        </div>

        <form class="filter" method="GET" action="{{ route('admin.dashboard') }}#penyewaan">
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari ID sewa, pelanggan, atau peralatan...">
          <select name="status" onchange="this.form.submit()">
            <option value="">Semua status</option>
            @foreach ($labelStatus + ['terlambat' => 'Terlambat'] as $nilai => $label)
              <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
            @endforeach
          </select>
          <select name="periode" onchange="this.form.submit()">
            <option value="">Semua periode</option>
            @foreach ($periodeOpsi as $nilai => $label)
              <option value="{{ $nilai }}" @selected($periode === $nilai)>Periode: {{ $label }}</option>
            @endforeach
          </select>
        </form>

        <div class="tabel">
          <table>
            <thead>
              <tr><th>ID sewa</th><th>Pelanggan</th><th>Peralatan</th><th>Periode sewa</th><th>Status</th><th>Total</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              @forelse ($pesanan as $b)
                @php
                  $terlambat = $b->status === 'diambil' && $b->tanggal_kembali->lt(today());
                  $kls   = $terlambat ? 'terlambat' : $b->status;
                  $label = $terlambat ? 'Terlambat' : ($labelStatus[$b->status] ?? $b->status);
                  $awal  = $b->items->first();
                  $lain  = $b->items->count() - 1;
                @endphp
                <tr>
                  <td><b>{{ $b->kode }}</b></td>
                  <td>{{ $b->user?->nama_lengkap }}</td>
                  <td>{{ $awal?->item?->nama }} · {{ $awal?->qty }} unit @if ($lain > 0)<small class="redup">+{{ $lain }} lainnya</small>@endif</td>
                  <td>{{ $rentang($b->tanggal_ambil, $b->tanggal_kembali) }}</td>
                  <td><span class="st st-{{ $kls }}">{{ $label }}</span></td>
                  <td>Rp{{ number_format($b->total_bayar, 0, ',', '.') }}</td>
                  <td><button type="button" class="btn-teks" data-detail="d{{ $b->id }}">Detail →</button></td>
                </tr>
                <tr class="detail" id="d{{ $b->id }}" hidden>
                  <td colspan="7">
                    <div class="detail-isi">
                      <div>
                        <b>Alat disewa</b>
                        @foreach ($b->items as $d)
                          <div>{{ $d->item?->nama }} × {{ $d->qty }}</div>
                        @endforeach
                      </div>
                      <div>
                        <b>Kontak</b>
                        <div>{{ $b->user?->no_telepon }}</div>
                        <div>{{ $b->user?->email }}</div>
                      </div>
                      <div>
                        <b>Deposit</b>
                        <div>Rp{{ number_format($b->total_deposit, 0, ',', '.') }}</div>
                      </div>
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
            <div class="halaman">
              @if ($pesanan->previousPageUrl()) <a href="{{ $pesanan->previousPageUrl() }}#penyewaan">‹</a> @endif
              @foreach ($pesanan->getUrlRange(max(1, $pesanan->currentPage() - 2), min($pesanan->lastPage(), $pesanan->currentPage() + 2)) as $n => $url)
                <a href="{{ $url }}#penyewaan" class="{{ $n === $pesanan->currentPage() ? 'ini' : '' }}">{{ $n }}</a>
              @endforeach
              @if ($pesanan->nextPageUrl()) <a href="{{ $pesanan->nextPageUrl() }}#penyewaan">›</a> @endif
            </div>
          @endif
        </div>
      </section>

      {{-- BAWAH: PENGEMBALIAN + STOK --}}
      <div class="dua">
        <section class="panel" id="pengembalian">
          <div class="pad">
            <h2>Pengembalian hari ini</h2>
            <p class="redup">{{ $selesaiKembali }} dari {{ $totalJadwal }} jadwal selesai · Periksa kondisi alat sebelum selesai.</p>

            @forelse ($kembali as $b)
              @php $telat = $b->tanggal_kembali->lt(today()); @endphp
              <div class="baris">
                <div>
                  <b>{{ $b->user?->nama_lengkap }}</b>
                  <small class="redup">{{ $b->kode }} · {{ $b->items->first()?->item?->nama }}@if ($b->items->count() > 1) +{{ $b->items->count() - 1 }}@endif
                    @if ($telat) · <span class="merah">terlambat {{ (int) $b->tanggal_kembali->diffInDays(today()) }} hari</span>@endif</small>
                </div>
                <form action="{{ route('admin.pesanan.status', $b) }}" method="POST">
                  @csrf @method('PATCH')
                  <input type="hidden" name="status" value="dikembalikan">
                  <button type="submit" class="btn-garis">Proses →</button>
                </form>
              </div>
            @empty
              <p class="kosong">Tidak ada alat yang harus kembali hari ini.</p>
            @endforelse

            <a class="tautan" href="{{ route('admin.penyewaan', ['status' => 'diambil', 'periode' => 'semua']) }}">Lihat semua pengembalian →</a>
          </div>
        </section>

        <section class="panel" id="stok">
          <div class="pad">
            <h2>Stok perlu perhatian</h2>
            <p class="redup">Peralatan dengan stok tersedia ≤ 5 unit.</p>
            <table class="stok-tabel">
              <thead><tr><th>Peralatan</th><th>Tersedia / total</th></tr></thead>
              <tbody>
                @forelse ($stok as $i)
                  <tr><td>{{ $i->nama }}</td><td><b class="{{ $i->sisa === 0 ? 'merah' : '' }}">{{ $i->sisa }} / {{ $i->total_stok }} unit</b></td></tr>
                @empty
                  <tr><td colspan="2" class="kosong">Semua stok aman.</td></tr>
                @endforelse
              </tbody>
            </table>
              <a class="tautan" href="{{ route('admin.peralatan', ['stok' => 'menipis']) }}">Kelola peralatan &amp; stok →</a>
          </div>
        </section>
      </div>

      <footer class="kaki">Segara Adventure · Panel admin penyewaan outdoor dan camping</footer>
    </main>
  </div>
</div>

<script>
  // Buka/tutup baris detail penyewaan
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
