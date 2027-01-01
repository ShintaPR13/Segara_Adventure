@php $admin = auth()->user(); @endphp
<aside class="sidebar">
  <div class="brand">
    <strong>SAGARA</strong>
    <small>Outdoor &amp; camping rental</small>
  </div>

  <div class="grup">MENU UTAMA</div>
  <nav class="menu">
    <a class="{{ ($aktif ?? '') === 'dashboard' ? 'aktif' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a class="{{ ($aktif ?? '') === 'penyewaan' ? 'aktif' : '' }}" href="{{ route('admin.penyewaan') }}">Penyewaan</a>
    <a class="{{ ($aktif ?? '') === 'peralatan' ? 'aktif' : '' }}" href="{{ route('admin.peralatan') }}">Peralatan &amp; stok</a>
    <a class="{{ request()->routeIs('admin.pengembalian*') ? 'aktif' : '' }}" href="{{ route('admin.pengembalian') }}">Pengembalian</a>
    <a class="{{ request()->routeIs('admin.pelanggan*') ? 'aktif' : '' }}" href="{{ route('admin.pelanggan') }}">Pelanggan</a>
    <a class="{{ request()->routeIs('admin.pembayaran*') ? 'aktif' : '' }}" href="{{ route('admin.pembayaran') }}">Pembayaran</a>
    <a class="{{ request()->routeIs('admin.laporan*') ? 'aktif' : '' }}" href="{{ route('admin.laporan') }}">Laporan</a>
  </nav>

  <div class="grup">PENGELOLAAN</div>
  <nav class="menu">
    <a class="{{ request()->routeIs('admin.pengaturan*') ? 'aktif' : '' }}" href="{{ route('admin.pengaturan') }}">Pengaturan</a>
  </nav>

  <div class="profil">
    <strong>{{ $admin->nama_lengkap }}</strong>
    <small>Administrator</small>
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit" class="btn-keluar">Keluar</button>
    </form>
  </div>
</aside>
