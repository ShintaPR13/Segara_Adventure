<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $booking->kode }} - Segara Adventure</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

@include('customer.partials.header')

<section class="wrap">
  <p><a href="{{ route('pesanan') }}">&larr; Semua pesanan</a></p>

  @if (session('sukses'))
    <div class="sukses" role="status">{{ session('sukses') }}</div>
  @endif

  <div class="card" style="padding:24px">
    <div class="band-head" style="margin-bottom:12px">
      <div>
        <h2 style="margin:0">{{ $booking->kode }}</h2>
        <div class="deposit">Dibuat {{ $booking->created_at->format('d/m/Y H:i') }}</div>
      </div>
      <span class="badge {{ $booking->status }}">{{ $booking->status_label }}</span>
    </div>

    <p>
      Ambil: <strong>{{ $booking->tanggal_ambil->format('d/m/Y') }}</strong> &middot;
      Kembali: <strong>{{ $booking->tanggal_kembali->format('d/m/Y') }}</strong>
      ({{ $booking->lama_hari }} hari)
    </p>

    @foreach ($booking->items as $bi)
      <div class="baris">
        <span>{{ $bi->item->nama }} &times; {{ $bi->qty }}</span>
        <span>Rp {{ number_format($bi->harga_satuan * $bi->qty * $booking->lama_hari, 0, ',', '.') }}</span>
      </div>
    @endforeach

    <div class="baris"><span>Biaya sewa</span><span>Rp {{ number_format($booking->total_sewa, 0, ',', '.') }}</span></div>
    <div class="baris"><span>Deposit</span><span>Rp {{ number_format($booking->total_deposit, 0, ',', '.') }}</span></div>
    <div class="baris total"><span>Total</span><span>Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}</span></div>

    @if ($booking->status === 'pending')
      @php
        $pesanWa = 'Halo Segara Adventure, saya ingin konfirmasi pesanan ' . $booking->kode
                 . ' atas nama ' . auth()->user()->nama_lengkap . '.';
      @endphp
      <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px">
        <a class="btn" href="https://wa.me/6285187445558?text={{ rawurlencode($pesanWa) }}" target="_blank" rel="noopener">
          Konfirmasi lewat WhatsApp
        </a>
        <form action="{{ route('pesanan.batal', $booking) }}" method="POST"
              onsubmit="return confirm('Batalkan pesanan ini?')">
          @csrf
          @method('PATCH')
          <button class="btn btn-green" type="submit">Batalkan Pesanan</button>
        </form>
      </div>
    @endif
  </div>
</section>

@include('customer.partials.footer')
</body>
</html>