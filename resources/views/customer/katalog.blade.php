<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Katalog - Segara Adventure</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
<style>
  .page-head { background: #1F4D3A; color: #fff; padding: 40px 0; }
  .page-head h1 { font-size: 34px; margin-bottom: 6px; }
  .page-head p { margin: 0; color: #DDEBE3; }

  .filter { display: flex; gap: 12px; flex-wrap: wrap; align-items: flex-end; margin-bottom: 16px; }
  .filter .cari { flex: 1; min-width: 220px; }
  .filter .btn { margin: 0; }
  a.chip.aktif { background: #1F4D3A; color: #fff; border-color: #1F4D3A; }
  .hasil { color: #4A4538; margin: 16px 0 20px; }

  .ph img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .kat { font-size: 13px; color: #6B6455; }
  .deposit { font-size: 13px; color: #6B6455; }
  .stok.habis { color: #8A2A0E; }
  .btn[aria-disabled="true"] { background: #B9B2A1; cursor: not-allowed; pointer-events: none; }

  .kosong { background: #fff; border: 1px solid #E3DCCD; border-radius: 12px;
            padding: 40px 20px; text-align: center; color: #4A4538; }
</style>
</head>
<body>

@include('customer.partials.header')

<div class="page-head">
  <div class="wrap">
    <h1>Katalog Alat</h1>
    <p>Pilih perlengkapan outdoor dan camping untuk perjalananmu.</p>
  </div>
</div>

<section class="wrap">

  <form class="filter" action="{{ route('katalog') }}" method="GET">
    @if (request('kategori'))
      <input type="hidden" name="kategori" value="{{ request('kategori') }}">
    @endif
    <div class="cari">
      <label for="q">Cari alat</label>
      <input class="in" id="q" name="q" type="search"
             placeholder="Contoh: tenda, carrier" value="{{ request('q') }}">
    </div>
    <button class="btn" type="submit">Cari</button>
  </form>

  <div class="chips">
    <a class="chip {{ request('kategori') ? '' : 'aktif' }}" href="{{ route('katalog') }}">Semua</a>
    @foreach ($kategori as $k)
      <a class="chip {{ request('kategori') === $k->slug ? 'aktif' : '' }}"
         href="{{ route('katalog', ['kategori' => $k->slug]) }}">{{ $k->nama }}</a>
    @endforeach
  </div>

  <p class="hasil">Menampilkan {{ $items->count() }} alat</p>

  @if ($items->isEmpty())
    <div class="kosong">
      Alat yang dicari tidak ditemukan. Coba kata kunci atau kategori lain.
    </div>
  @else
    <div class="grid">
      @foreach ($items as $item)
        <div class="card">
          <div class="ph">
            @if ($item->foto)
              <img src="{{ asset('assets/images/produk/' . $item->foto) }}" alt="{{ $item->nama }}">
            @else
              Foto produk
            @endif
          </div>
          <div class="body">
            <div class="kat">{{ $item->category->nama }}</div>
            <div class="name">{{ $item->nama }}</div>
            <div class="price">Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }} / hari</div>
            @if ($item->deposit > 0)
              <div class="deposit">Deposit Rp {{ number_format($item->deposit, 0, ',', '.') }}</div>
            @endif

            @if ($item->total_stok <= 0)
              <div class="stok habis">Stok habis</div>
              <a class="btn" href="#" aria-disabled="true">Sewa</a>
            @elseif ($item->total_stok <= 2)
              <div class="stok sedikit">Sisa {{ $item->total_stok }} unit</div>
              <!-- <a class="btn" href="#">Sewa</a> -->
               <a class="btn" href="{{ route('alat.detail', $item) }}">Sewa</a>
            @else
              <div class="stok">Tersedia</div>
              <!-- <a class="btn" href="#">Sewa</a> -->
               <a class="btn" href="{{ route('alat.detail', $item) }}">Sewa</a>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  @endif

</section>

@include('customer.partials.footer')

</body>
</html>