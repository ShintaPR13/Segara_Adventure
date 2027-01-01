@php
  $param = ['q' => $q, 'status' => $status, 'periode' => $periode, 'urut' => $urut];
  $tgl = fn ($t) => $t ? \Illuminate\Support\Carbon::parse($t)->locale('id')->translatedFormat('j M Y') : '—';
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pelanggan | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=4">
</head>
<body>
<div class="app">
  @include('admin.partials.sidebar')

  <div class="isi">
    <header class="topbar">
      <strong>Panel administrasi</strong>
      <form action="{{ route('admin.pelanggan') }}" method="GET" class="cari-atas">
        <input type="search" name="q" value="{{ $q }}" placeholder="Cari pelanggan...">
      </form>
      <details class="dd">
        <summary>Notifikasi ({{ $notif['menunggu'] + $notif['terlambat'] }})</summary>
        <div class="dd-isi">
          <a href="{{ route('admin.penyewaan', ['status' => 'pending', 'periode' => 'semua']) }}">{{ $notif['menunggu'] }} pesanan menunggu pembayaran</a>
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
          <h1>Pelanggan</h1>
          <p>Kelola data pelanggan, verifikasi identitas, dan riwayat penyewaan.</p>
          <small>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</small>
        </div>
        <button type="button" class="btn-utama" style="border:0"
                onclick="document.getElementById('tambah').open = true; document.getElementById('nama').focus()">+ Tambah pelanggan</button>
      </div>

      @if (session('sukses'))
        <div class="sukses" role="status">{{ session('sukses') }}</div>
      @endif

      <details class="panel" id="tambah" @if ($errors->any()) open @endif>
        <summary class="pad">Form pelanggan baru</summary>
        <form class="pad" method="POST" action="{{ route('admin.pelanggan.simpan') }}">
          @csrf
          @foreach ($errors->all() as $e) <div class="merah">{{ $e }}</div> @endforeach
          <div class="filter" style="padding:8px 0; grid-template-columns:repeat(auto-fit,minmax(180px,1fr))">
            <input type="text" id="nama" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Nama lengkap" required>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required style="min-height:40px">
            <input type="tel" name="no_telepon" value="{{ old('no_telepon') }}" placeholder="Nomor telepon" required style="min-height:40px">
          </div>
          <button type="submit" class="btn-sm">Simpan</button>
        </form>
      </details>

      <div class="kartu-grid">
        <div class="kartu"><span>Total pelanggan</span><b>{{ $kartu['total'] }}</b><small>Pelanggan terdaftar</small></div>
        <div class="kartu"><span>Pelanggan baru</span><b>{{ $kartu['baru'] }}</b><small>Bergabung pada {{ now()->locale('id')->translatedFormat('F') }}</small></div>
        <div class="kartu"><span>Sedang menyewa</span><b>{{ $kartu['menyewa'] }}</b><small>Pelanggan dengan sewa aktif</small></div>
        <div class="kartu"><span>Belum terverifikasi</span><b>{{ $kartu['belum'] }}</b><small>Identitas perlu diperiksa</small></div>
      </div>

      <section class="panel">
        <div class="panel-kepala">
          <h2>Daftar pelanggan</h2>
          <a class="btn-garis btn-link" href="{{ route('admin.pelanggan.ekspor', $param) }}">Ekspor data ↓</a>
        </div>

        <nav class="tab">
          @foreach ($tab as $nilai => [$nama, $jumlah])
            <a class="{{ $status === $nilai ? 'ini' : '' }}"
               href="{{ route('admin.pelanggan', array_merge($param, ['status' => $nilai])) }}">{{ $nama }} ({{ $jumlah }})</a>
          @endforeach
        </nav>

        <form class="filter filter-sewa" method="GET" action="{{ route('admin.pelanggan') }}">
          <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, ID, atau nomor telepon...">
          <select name="status">
            @foreach ($tab as $nilai => [$nama])
              <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $nilai === '' ? 'Semua verifikasi' : $nama }}</option>
            @endforeach
          </select>
          <select name="periode">
            <option value="">Semua periode</option>
            @foreach ($periodeOpsi as $nilai => $label)
              <option value="{{ $nilai }}" @selected($periode === $nilai)>{{ $label }}</option>
            @endforeach
          </select>
          <input type="hidden" name="urut" value="{{ $urut }}">
          <button type="submit" class="btn-sm">Terapkan</button>
        </form>

        <div class="info-hasil">
          <span>{{ $pelanggan->total() }} pelanggan ditemukan</span>
          <a href="{{ route('admin.pelanggan', array_merge($param, ['urut' => $urut === 'terbaru' ? 'terlama' : 'terbaru'])) }}">
            Urutkan: {{ $urut === 'terbaru' ? 'Terbaru ↓' : 'Terlama ↑' }}</a>
        </div>

        <div class="tabel">
          <table>
            <thead>
              <tr><th>ID pelanggan</th><th>Nama pelanggan</th><th>Nomor telepon</th><th>Total sewa</th><th>Terakhir sewa</th><th>Verifikasi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
              @forelse ($pelanggan as $p)
                @php $aksi = $p->terverifikasi_pada ? 'Detail' : 'Verifikasi'; @endphp
                <tr>
                  <td><b>PL-{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</b></td>
                  <td>{{ $p->nama_lengkap }}</td>
                  <td>{{ $p->no_telepon ?: '—' }}</td>
                  <td>{{ $p->bookings_count }} kali</td>
                  <td>{{ $tgl($p->bookings_max_tanggal_ambil) }}</td>
                  <td>
                    @if ($p->terverifikasi_pada) <span class="st st-diambil">Terverifikasi</span>
                    @else <span class="st st-pending">Belum verifikasi</span>
                    @endif
                  </td>
                  <td><button type="button" class="btn-teks" data-detail="p{{ $p->id }}" data-label="{{ $aksi }} →">{{ $aksi }} →</button></td>
                </tr>
                <tr class="detail" id="p{{ $p->id }}" hidden>
                  <td colspan="7">
                    <div class="detail-isi">
                      <div><b>Kontak</b><div>{{ $p->email }}</div><div>{{ $p->no_telepon }}</div></div>
                      <div><b>Riwayat terakhir</b>
                        @forelse ($p->bookings->take(5) as $b)
                          <div>{{ $b->kode }} · {{ $tgl($b->tanggal_ambil) }}</div>
                        @empty
                          <div>Belum pernah menyewa</div>
                        @endforelse
                      </div>
                      @unless ($p->terverifikasi_pada)
                        <form method="POST" action="{{ route('admin.pelanggan.verifikasi', $p) }}">
                          @csrf @method('PATCH')
                          <label><input type="checkbox" required> Identitas asli sudah diperiksa</label>
                          <p><button type="submit" class="btn-sm">Verifikasi pelanggan</button></p>
                        </form>
                      @endunless
                    </div>
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="kosong">Tidak ada pelanggan yang cocok.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="panel-kaki">
          <span>Menampilkan {{ $pelanggan->firstItem() ?? 0 }}–{{ $pelanggan->lastItem() ?? 0 }} dari {{ $pelanggan->total() }} pelanggan</span>
          @if ($pelanggan->lastPage() > 1)
            @php
              $kini = $pelanggan->currentPage(); $akhir = $pelanggan->lastPage(); $lalu = 0;
              $nomor = collect([1, $kini - 1, $kini, $kini + 1, $akhir])
                  ->filter(fn ($n) => $n >= 1 && $n <= $akhir)->unique()->sort();
            @endphp
            <div class="halaman">
              @if ($pelanggan->previousPageUrl()) <a href="{{ $pelanggan->previousPageUrl() }}">‹</a> @endif
              @foreach ($nomor as $n)
                @if ($n - $lalu > 1) <span>…</span> @endif
                <a href="{{ $pelanggan->url($n) }}" class="{{ $n === $kini ? 'ini' : '' }}">{{ $n }}</a>
                @php $lalu = $n; @endphp
              @endforeach
              @if ($pelanggan->nextPageUrl()) <a href="{{ $pelanggan->nextPageUrl() }}">›</a> @endif
            </div>
          @endif
        </div>
      </section>

      <p class="kaki">Data kontak dan identitas pelanggan hanya digunakan untuk kebutuhan penyewaan.</p>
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