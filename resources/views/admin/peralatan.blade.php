@extends('admin.layout', ['aktif' => 'peralatan'])
@section('judul', 'Peralatan & Stok')

@php
  $param = fn (array $tambah = []) => array_filter(array_merge(
      ['q' => $cari, 'kategori' => $kategoriId, 'stok' => $stok, 'urutan' => $urutan === 'tertinggi' ? 'tertinggi' : null], $tambah
  ), fn ($v) => $v !== null && $v !== '');
@endphp

@section('konten')
  <div class="judul">
    <div>
      <h1>Peralatan &amp; Stok</h1>
      <p>Kelola inventaris, tarif sewa, dan kesiapan peralatan outdoor.</p>
      <small>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</small>
    </div>
        <a class="btn-utama" href="{{ route('admin.peralatan.tambah') }}">+ Tambah peralatan</a>
  </div>

  @if (session('sukses'))
    <div class="sukses" role="status">{{ session('sukses') }}</div>
  @endif
  @if ($errors->any())
    <div class="galat" role="alert">{{ $errors->first() }}</div>
  @endif

  <div class="kartu-grid">
    <div class="kartu"><span>Total inventaris</span><b>{{ $kartu['total'] }}</b><small>Unit dari {{ $kartu['jenis'] }} jenis peralatan</small></div>
    <div class="kartu"><span>Tersedia</span><b>{{ $kartu['tersedia'] }}</b><small>Unit siap untuk disewakan</small></div>
    <div class="kartu"><span>Sedang disewa</span><b>{{ $kartu['disewa'] }}</b><small>Unit dibawa pelanggan</small></div>
    <div class="kartu"><span>Dalam perawatan</span><b>{{ $kartu['dirawat'] }}</b><small>Unit belum dapat disewakan</small></div>
  </div>

  <section class="panel">
    <div class="panel-kepala">
      <h2>Daftar peralatan</h2>
      <a class="btn-garis" href="{{ route('admin.peralatan.ekspor', $param()) }}">Ekspor data ↓</a>
    </div>

    <nav class="tab" aria-label="Filter stok">
      @foreach ($tab as $label => $t)
        <a href="{{ route('admin.peralatan', $param(['stok' => $t['nilai']])) }}"
           class="{{ ($stok ?: null) === $t['nilai'] ? 'ini' : '' }}">{{ $label }} ({{ $t['n'] }})</a>
      @endforeach
    </nav>

    <form class="filter-p" method="GET" action="{{ route('admin.peralatan') }}">
      @if ($urutan === 'tertinggi') <input type="hidden" name="urutan" value="tertinggi"> @endif
      <input type="search" name="q" value="{{ $cari }}" placeholder="Cari kode atau nama peralatan...">
      <select name="kategori" aria-label="Kategori">
        <option value="">Semua kategori</option>
        @foreach ($kategori as $k)
          <option value="{{ $k->id }}" @selected((string) $kategoriId === (string) $k->id)>{{ $k->nama }}</option>
        @endforeach
      </select>
      <select name="stok" aria-label="Stok">
        <option value="">Semua stok</option>
        <option value="cukup" @selected($stok === 'cukup')>Stok cukup</option>
        <option value="menipis" @selected($stok === 'menipis')>Stok menipis</option>
        <option value="dirawat" @selected($stok === 'dirawat')>Dalam perawatan</option>
      </select>
      <button type="submit" class="btn-gelap">Terapkan</button>
    </form>

    <div class="meta-baris">
      <span>{{ $alat->count() }} jenis peralatan • {{ $alat->sum('total_stok') }} unit inventaris</span>
      <a href="{{ route('admin.peralatan', $param(['urutan' => $urutan === 'tertinggi' ? null : 'tertinggi'])) }}">
        Urutkan: {{ $urutan === 'tertinggi' ? 'Stok tertinggi ↓' : 'Stok terendah ↑' }}
      </a>
    </div>

    <div class="tabel">
      <table>
        <thead>
          <tr>
            <th>Kode</th><th>Nama peralatan</th><th>Kategori</th><th>Tarif / hari</th>
            <th class="num">Total</th><th class="num">Tersedia</th><th class="num">Disewa</th><th class="num">Dirawat</th>
            <th>Status stok</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($alat as $i)
            @php
              $kls   = $i->tersedia === 0 ? 'habis' : ($i->menipis ? 'menipis' : 'cukup');
              $label = $i->tersedia === 0 ? 'Habis' : ($i->menipis ? 'Stok menipis' : 'Stok cukup');
            @endphp
            <tr>
              <td><b>{{ $i->kode }}</b></td>
              <td>{{ $i->nama }}</td>
              <td>{{ $i->category?->nama }}</td>
              <td>Rp{{ number_format($i->harga_per_hari, 0, ',', '.') }}</td>
              <td class="num">{{ $i->total_stok }}</td>
              <td class="num"><b>{{ $i->tersedia }}</b></td>
              <td class="num">{{ $i->disewa }}</td>
              <td class="num">{{ $i->dirawat }}</td>
              <td><span class="st st-{{ $kls }}">{{ $label }}</span></td>
              <td><button type="button" class="btn-teks" data-detail="k{{ $i->id }}">Kelola →</button></td>
            </tr>
            <tr class="detail" id="k{{ $i->id }}" hidden>
              <td colspan="10">
                <form class="kelola-form" action="{{ route('admin.peralatan.update', $i) }}" method="POST">
                  @csrf @method('PATCH')
                  <label>Total stok
                    <input type="number" name="total_stok" min="0" value="{{ $i->total_stok }}" required>
                  </label>
                  <label>Dalam perawatan
                    <input type="number" name="stok_perawatan" min="0" value="{{ $i->dirawat }}" required>
                  </label>
                  <label>Tarif per hari (Rp)
                    <input type="number" name="harga_per_hari" min="0" value="{{ $i->harga_per_hari }}" required>
                  </label>
                  <button type="submit" class="btn-sm">Simpan</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="10" class="kosong">Tidak ada peralatan yang cocok dengan filter ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="panel-kaki">
      <span>Menampilkan {{ $alat->count() }} jenis peralatan</span>
      <span>Stok menipis: tersedia ≤ {{ $batas }} unit</span>
    </div>
  </section>

  @if ($menipisN > 0)
    <p class="catatan"><a href="{{ route('admin.peralatan', ['stok' => 'menipis']) }}">{{ $menipisN }} jenis peralatan memiliki stok menipis</a> — periksa ketersediaan sebelum menerima pesanan.</p>
  @endif
@endsection

@push('skrip')
<script>
  document.querySelectorAll('[data-detail]').forEach(function (b) {
    b.addEventListener('click', function () {
      var baris = document.getElementById(b.dataset.detail);
      baris.hidden = !baris.hidden;
      b.textContent = baris.hidden ? 'Kelola →' : 'Tutup ↑';
    });
  });
</script>
@endpush