@extends('admin.layout', ['aktif' => 'penyewaan'])
@section('judul', 'Penyewaan')

@php
  $rentang = function ($a, $k) {
      $a = $a->copy()->locale('id'); $k = $k->copy()->locale('id');
      if ($a->isSameDay($k)) return $a->translatedFormat('j M Y');
      if ($a->format('Ym') === $k->format('Ym')) return $a->format('j') . '–' . $k->translatedFormat('j M Y');
      return $a->translatedFormat('j M') . ' – ' . $k->translatedFormat('j M Y');
  };
  $param = fn (array $tambah = []) => array_filter(array_merge(
      ['q' => $q, 'periode' => $periode, 'status' => $status, 'urutan' => $urutan === 'terlama' ? 'terlama' : null], $tambah
  ), fn ($v) => $v !== null && $v !== '');
  $hal = $pesanan->currentPage(); $akhir = $pesanan->lastPage();
  $nomor = collect([1, $hal - 1, $hal, $hal + 1, $akhir])->filter(fn ($n) => $n >= 1 && $n <= $akhir)->unique()->sort()->values();
@endphp

@section('konten')
  <div class="judul">
    <div>
      <h1>Penyewaan</h1>
      <p>Kelola pesanan sewa, jadwal pengambilan, dan status peralatan.</p>
      <small>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</small>
    </div>
    <a class="btn-utama" href="{{ route('admin.penyewaan.buat') }}">+ Buat penyewaan</a>
  </div>

  @if (session('sukses'))
    <div class="sukses" role="status">{{ session('sukses') }}</div>
  @endif

  <div class="kartu-grid">
    <div class="kartu"><span>Total penyewaan</span><b>{{ $kartu['total'] }}</b><small>Seluruh pesanan{{ $kartu['label'] ? ' ' . $kartu['label'] : '' }}</small></div>
    <div class="kartu"><span>Sedang disewa</span><b>{{ $kartu['disewa'] }}</b><small>Pesanan sedang berjalan</small></div>
    <div class="kartu"><span>Siap diambil</span><b>{{ $kartu['siap'] }}</b><small>Peralatan siap diserahkan</small></div>
    <div class="kartu"><span>Terlambat kembali</span><b>{{ $kartu['terlambat'] }}</b><small>Perlu tindak lanjut</small></div>
  </div>

  <section class="panel">
    <div class="panel-kepala">
      <h2>Daftar penyewaan</h2>
      <a class="btn-garis" href="{{ route('admin.penyewaan.ekspor', $param()) }}">Ekspor data ↓</a>
    </div>

    <nav class="tab" aria-label="Filter status">
      @foreach ($tab as $label => $t)
        <a href="{{ route('admin.penyewaan', $param(['status' => $t['status']])) }}"
           class="{{ ($status ?: null) === $t['status'] ? 'ini' : '' }}">{{ $label }} ({{ $t['n'] }})</a>
      @endforeach
    </nav>

    <form class="filter-p" method="GET" action="{{ route('admin.penyewaan') }}">
      @if ($urutan === 'terlama') <input type="hidden" name="urutan" value="terlama"> @endif
      <input type="search" name="q" value="{{ $q }}" placeholder="Cari ID sewa, pelanggan, atau peralatan...">
      <select name="status" aria-label="Status">
        <option value="">Semua status</option>
        @foreach ($labelStatus + ['terlambat' => 'Terlambat'] as $nilai => $label)
          <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
        @endforeach
      </select>
      <select name="periode" aria-label="Periode">
        <option value="semua" @selected($periode === 'semua')>Semua periode</option>
        @foreach ($periodeOpsi as $nilai => $label)
          <option value="{{ $nilai }}" @selected($periode === $nilai)>{{ $label }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn-gelap">Terapkan</button>
    </form>

    <div class="meta-baris">
      <span>{{ $pesanan->total() }} penyewaan ditemukan</span>
      <a href="{{ route('admin.penyewaan', $param(['urutan' => $urutan === 'terlama' ? null : 'terlama'])) }}">
        Urutkan: {{ $urutan === 'terlama' ? 'Terlama ↑' : 'Terbaru ↓' }}
      </a>
    </div>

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
            <tr><td colspan="7" class="kosong">Tidak ada penyewaan yang cocok dengan filter ini.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="panel-kaki">
      <span>Menampilkan {{ $pesanan->firstItem() ?? 0 }}–{{ $pesanan->lastItem() ?? 0 }} dari {{ $pesanan->total() }} penyewaan</span>
      @if ($akhir > 1)
        <div class="halaman">
          @if ($pesanan->previousPageUrl()) <a href="{{ $pesanan->previousPageUrl() }}" aria-label="Sebelumnya">‹</a> @endif
          @php $sebelum = 0; @endphp
          @foreach ($nomor as $n)
            @if ($n - $sebelum > 1) <span>…</span> @endif
            <a href="{{ $pesanan->url($n) }}" class="{{ $n === $hal ? 'ini' : '' }}">{{ $n }}</a>
            @php $sebelum = $n; @endphp
          @endforeach
          @if ($pesanan->nextPageUrl()) <a href="{{ $pesanan->nextPageUrl() }}" aria-label="Berikutnya">›</a> @endif
        </div>
      @endif
    </div>
  </section>

  @if ($kartu['terlambat'] > 0)
    <p class="catatan"><a href="{{ route('admin.penyewaan', ['status' => 'terlambat', 'periode' => 'semua']) }}">{{ $kartu['terlambat'] }} penyewaan terlambat</a> — tindak lanjuti pelanggan melalui detail penyewaan.</p>
  @endif
@endsection

@push('skrip')
<script>
  document.querySelectorAll('[data-detail]').forEach(function (b) {
    b.addEventListener('click', function () {
      var baris = document.getElementById(b.dataset.detail);
      baris.hidden = !baris.hidden;
      b.textContent = baris.hidden ? 'Detail →' : 'Tutup ↑';
    });
  });
</script>
@endpush
