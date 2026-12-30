@php
  $admin = auth()->user();
  $menunggu  = \App\Models\Booking::where('status', 'pending')->count();
  $terlambatN = \App\Models\Booking::where('status', 'diambil')->whereDate('tanggal_kembali', '<', today())->count();
@endphp
<header class="topbar">
  <strong>Panel administrasi</strong>
  <form action="{{ route('admin.penyewaan') }}" method="GET" class="cari-atas">
    <input type="hidden" name="periode" value="semua">
    <input type="search" name="q" value="{{ $q ?? '' }}" placeholder="Cari pesanan atau pelanggan...">
  </form>

  <details class="dd">
    <summary>Notifikasi ({{ $menunggu + $terlambatN }})</summary>
    <div class="dd-isi">
      <a href="{{ route('admin.penyewaan', ['status' => 'pending', 'periode' => 'semua']) }}">{{ $menunggu }} pesanan menunggu pembayaran</a>
      <a href="{{ route('admin.penyewaan', ['status' => 'terlambat', 'periode' => 'semua']) }}">{{ $terlambatN }} pengembalian terlambat</a>
    </div>
  </details>

  <details class="dd">
    <summary>{{ $admin->nama_lengkap }} ▾</summary>
    <div class="dd-isi">
      <a href="{{ route('beranda') }}">Lihat situs</a>
      <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Keluar</button></form>
    </div>
  </details>
</header>
