<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $item->nama }} - Segara Adventure</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

@include('customer.partials.header')

<section class="wrap">
  <p><a href="{{ route('katalog') }}">&larr; Kembali ke katalog</a></p>

  @if (session('sukses'))
    <div class="sukses" role="status">
      {{ session('sukses') }} <a href="{{ route('keranjang') }}">Lihat keranjang</a>
    </div>
  @endif

  <div class="detail">
    <div class="foto">
      @if ($item->foto)
        <img src="{{ asset('assets/images/produk/' . $item->foto) }}" alt="{{ $item->nama }}">
      @else
        Foto produk
      @endif
    </div>

    <div>
      <div class="kat">{{ $item->category->nama }}</div>
      <h1>{{ $item->nama }}</h1>
      <div class="harga">Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }} <small>/ hari</small></div>
      @if ($item->deposit > 0)
        <p class="deposit">Deposit Rp {{ number_format($item->deposit, 0, ',', '.') }} per unit</p>
      @endif

      <p style="line-height:1.6">{{ $item->deskripsi ?? 'Belum ada deskripsi untuk alat ini.' }}</p>

      @if ($item->total_stok <= 0)
        <p class="stok habis">Stok habis</p>
      @else
        <p class="stok {{ $item->total_stok <= 2 ? 'sedikit' : '' }}">
          {{ $item->total_stok <= 2 ? 'Sisa ' . $item->total_stok . ' unit' : 'Tersedia' }}
        </p>

        <form action="{{ route('keranjang.tambah', $item) }}" method="POST">
          @csrf
          <label for="qty">Jumlah</label>
          <div class="qty">
            <button type="button" id="kurang" aria-label="Kurangi">&minus;</button>
            <input id="qty" name="qty" type="number" value="1" min="1" max="{{ $item->total_stok }}">
            <button type="button" id="tambah" aria-label="Tambah">+</button>
          </div>
          @error('qty') <div class="error" style="display:block">{{ $message }}</div> @enderror

          <div style="margin-top:20px">
            <button class="btn" type="submit">Tambah ke Keranjang</button>
          </div>
        </form>
      @endif
    </div>
  </div>
</section>

@include('customer.partials.footer')

<script>
  var qty = document.getElementById('qty');
  if (qty) {
    var maks = parseInt(qty.max, 10);
    document.getElementById('kurang').addEventListener('click', function () {
      qty.value = Math.max(1, parseInt(qty.value || 1, 10) - 1);
    });
    document.getElementById('tambah').addEventListener('click', function () {
      qty.value = Math.min(maks, parseInt(qty.value || 1, 10) + 1);
    });
  }
</script>
</body>
</html>