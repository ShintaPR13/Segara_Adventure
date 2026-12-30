<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Kuitansi {{ $b->kode }}</title>
</head>
<body style="font-family:sans-serif;max-width:480px;margin:40px auto">
  <h2>Segara Adventure</h2>
  <p>Kuitansi pembayaran <b>{{ $b->kode }}</b></p>
  <hr>
  <p>Pelanggan: {{ $b->user?->nama_lengkap }}</p>
  <p>Tanggal: {{ $b->pembayaran?->tanggal?->locale('id')->translatedFormat('j F Y') ?? '—' }}</p>
  <p>Metode: {{ $b->pembayaran?->metode ?? '—' }}</p>
  <p>Jumlah: <b>Rp{{ number_format($b->pembayaran?->nominal ?? $b->total_bayar, 0, ',', '.') }}</b></p>
  <hr>
  <button onclick="window.print()">Cetak</button>
</body>
</html>