<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pesanan Saya - Segara Adventure</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

@include('customer.partials.header')

<section class="wrap">
  <h2>Pesanan Saya</h2>

  @if (session('sukses'))
    <div class="sukses" role="status">{{ session('sukses') }}</div>
  @endif

  @if ($pesanan->isEmpty())
    <div class="kosong">
      Belum ada pesanan. <a href="{{ route('katalog') }}">Lihat katalog</a>
    </div>
  @else
    <div style="display:grid;gap:16px">
      @foreach ($pesanan as $p)
        <a class="card pesanan-kartu" href="{{ route('pesanan.detail', $p) }}">
          <div>
            <div class="name">{{ $p->kode }}</div>
            <div class="deposit">
              {{ $p->tanggal_ambil->format('d/m/Y') }} - {{ $p->tanggal_kembali->format('d/m/Y') }}
              ({{ $p->lama_hari }} hari)
            </div>
          </div>
          <div class="kanan">
            <span class="badge {{ $p->status }}">{{ $p->status_label }}</span>
            <div class="name">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</div>
          </div>
        </a>
      @endforeach
    </div>
  @endif
</section>

@include('customer.partials.footer')
</body>
</html>