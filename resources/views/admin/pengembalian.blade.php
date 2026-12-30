@php
  $param = ['q' => $q, 'status' => $status, 'tanggal' => $tanggal, 'urut' => $urut];
  $rp = fn ($n) => 'Rp' . number_format($n, 0, ',', '.');
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengembalian | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=3">
</head>
<body>
<div class="app">
  @include('admin.partials.sidebar')

  <div class="isi">
    <header class="topbar">
      <strong>Panel administrasi</strong>
      <form action="{{ route('admin.pengembalian') }}" method="GET" class="cari-atas">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari pesanan atau pelanggan...">
      </form>
      <details class="dd">
        <summary>Notifikasi ({{ $notif['menunggu'] + $notif['terlambat'] }})</summary>
        <div class="dd-isi">
          <a href="{{ route('admin.penyewaan', ['status' => 'pending', 'periode' => 'semua']) }}">{{ $notif['menunggu'] }} pesanan menunggu pembayaran</a>
          <a href="{{ route('admin.pengembalian', ['status' => 'terlambat']) }}">{{ $notif['terlambat'] }} pengembalian terlambat</a>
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
          <h1>Pengembalian</h1>
          <p>Kelola jadwal kembali, pemeriksaan kondisi alat, dan denda penyewaan.</p>
          <small>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</small>
        </div>
        <a class="btn-utama" href="#cari" onclick="document.getElementById('cari').focus()">+ Proses pengembalian</a>
      </div>

      @if (session('sukses'))
        <div class="sukses" role="status">{{ session('sukses') }}</div>
      @endif

      <div class="kartu-grid">
        <div class="kartu"><span>Jadwal hari ini</span><b>{{ $kartu['hariIni'] }}</b><small>Pesanan dijadwalkan kembali</small></div>
        <div class="kartu"><span>Terlambat kembali</span><b>{{ $kartu['terlambat'] }}</b><small>Perlu segera ditindaklanjuti</small></div>
        <div class="kartu"><span>Selesai bulan ini</span><b>{{ $kartu['selesai'] }}</b><small>Pengembalian telah diperiksa</small></div>
        <div class="kartu"><span>Denda belum dibayar</span><b>{{ $rp($kartu['denda']) }}</b><small>Dari {{ $kartu['terlambat'] }} pesanan terlambat</small></div>
      </div>

      <section class="panel">
        <div class="panel-kepala">
          <h2>Daftar pengembalian</h2>
          <a class="btn-garis btn-link" href="{{ route('admin.pengembalian.ekspor', $param) }}">Ekspor data ↓</a>
        </div>

        <nav class="tab">
          @foreach ($tab as $nilai => [$nama, $jumlah])
            <a class="{{ $status === $nilai ? 'ini' : '' }}"
               href="{{ route('admin.pengembalian', array_merge($param, ['status' => $nilai])) }}">{{ $nama }} ({{ $jumlah }})</a>
          @endforeach
        </nav>

        <form class="filter filter-sewa" method="GET" action="{{ route('admin.pengembalian') }}">
          <input type="search" id="cari" name="q" value="{{ $q }}" placeholder="Cari ID sewa atau pelanggan...">
          <select name="status">
            @foreach ($tab as $nilai => [$nama])
              <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $nilai === '' ? 'Semua status' : $nama }}</option>
            @endforeach
          </select>
          <input type="date" name="tanggal" value="{{ $tanggal }}">
          <input type="hidden" name="urut" value="{{ $urut }}">
          <button type="submit" class="btn-sm">Terapkan</button>
        </form>

        <div class="info-hasil">
          <span>{{ $pesanan->total() }} pengembalian ditemukan</span>
          <a href="{{ route('admin.pengembalian', array_merge($param, ['urut' => $urut === 'terdekat' ? 'terjauh' : 'terdekat'])) }}">
            Urutkan: {{ $urut === 'terdekat' ? 'Jadwal terdekat ↑' : 'Jadwal terlama ↓' }}</a>
        </div>

        <div class="tabel">
          <table>
            <thead>
              <tr><th>ID sewa</th><th>Pelanggan</th><th>Peralatan</th><th>Jadwal kembali</th><th>Status</th><th>Denda</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              @forelse ($pesanan as $b)
                @php
                  $selesai = $b->status === 'dikembalikan';
                  $hari    = $selesai ? 0 : $b->hariTerlambat();
                  $denda   = $selesai ? $b->denda : $hari * \App\Models\Booking::dendaPerHari();
                  $aksi    = $selesai ? 'Detail' : ($hari ? 'Proses' : 'Periksa');
                  $awal    = $b->items->first();
                @endphp
                <tr>
                  <td><b>{{ $b->kode }}</b></td>
                  <td>{{ $b->user?->nama_lengkap }}</td>
                  <td>{{ $awal?->item?->nama }} · {{ $awal?->qty }} unit
                    @if ($b->items->count() > 1) <small class="redup">+{{ $b->items->count() - 1 }} lainnya</small> @endif</td>
                  <td>{{ $b->tanggal_kembali->locale('id')->translatedFormat('j M Y') }}</td>
                  <td>
                    @if ($selesai) <span class="st st-dikembalikan">Selesai</span>
                    @elseif ($hari) <span class="st st-terlambat">Terlambat {{ $hari }} hari</span>
                    @else <span class="st st-diambil">Hari ini</span>
                    @endif
                  </td>
                  <td>{{ $denda ? $rp($denda) : '—' }}</td>
                  <td><button type="button" class="btn-teks" data-detail="d{{ $b->id }}" data-label="{{ $aksi }} →">{{ $aksi }} →</button></td>
                </tr>
                <tr class="detail" id="d{{ $b->id }}" hidden>
                  <td colspan="7">
                    <div class="detail-isi">
                      <div><b>Periksa kelengkapan</b>
                        @foreach ($b->items as $d) <div>{{ $d->item?->nama }} × {{ $d->qty }}</div> @endforeach
                      </div>
                      <div><b>Kontak</b><div>{{ $b->user?->no_telepon }}</div><div>{{ $b->user?->email }}</div></div>
                      <div><b>Deposit</b><div>{{ $rp($b->total_deposit) }}</div></div>
                      @unless ($selesai)
                        <form method="POST" action="{{ route('admin.pesanan.status', $b) }}">
                          @csrf @method('PATCH')
                          <input type="hidden" name="status" value="dikembalikan">
                          <label><input type="checkbox" required> Alat lengkap dan sudah diperiksa
                            @if ($denda), denda {{ $rp($denda) }} sudah diterima @endif</label>
                          <p><button type="submit" class="btn-sm">Selesaikan pengembalian</button></p>
                        </form>
                      @endunless
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="kosong">Tidak ada pengembalian yang cocok.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="panel-kaki">
          <span>Menampilkan {{ $pesanan->firstItem() ?? 0 }}–{{ $pesanan->lastItem() ?? 0 }} dari {{ $pesanan->total() }} pengembalian</span>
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

      <p class="kaki">Periksa kelengkapan dan kondisi alat sebelum menyelesaikan pengembalian.</p>
      <footer class="kaki">Segara Adventure · Panel admin penyewaan outdoor dan camping</footer>
    </main>
  </div>
</div>

<script>
  document.querySelectorAll('[data-detail]').forEach(function (b) {
    b.addEventListener('click', function () {
      var baris = document.getElementById(b.dataset.detail);
      baris.hidden = !baris.hidden;
      b.textContent = baris.hidden ? b.dataset.label : 'Tutup ↑';
    });
  });
</script>
</body>
</html>