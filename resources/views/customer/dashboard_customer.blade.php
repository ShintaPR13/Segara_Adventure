<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

@include('customer.partials.header')

<div class="hero">
  <div class="wrap">
    <h1>Sewa perlengkapan camping, tanpa ribet.</h1>
    <p>Pilih tanggal, cek stok langsung, dan booking dari rumah. Tinggal ambil dan berangkat.</p>

    <form class="search" action="#" method="GET">
      <div>
        <label for="tgl_ambil">Tanggal ambil</label>
        <input class="in" id="tgl_ambil" name="tgl_ambil" type="date">
      </div>
      <div>
        <label for="tgl_kembali">Tanggal kembali</label>
        <input class="in" id="tgl_kembali" name="tgl_kembali" type="date">
      </div>
      <div>
        <label for="kategori">Kategori</label>
        <select class="in" id="kategori" name="kategori">
          <option value="">Semua alat</option>
          <option>Tenda</option>
          <option>Carrier &amp; Daypack</option>
          <option>Sleeping Bag &amp; Matras</option>
          <option>Alat Masak</option>
          <option>Penerangan</option>
        </select>
      </div>
      <button class="btn" type="submit">Cek Ketersediaan</button>
    </form>
  </div>
</div>

<section class="wrap">
  <h2>Kategori</h2>
  <div class="chips">
    @foreach (\App\Models\Category::orderBy('nama')->get() as $k)
      <a class="chip" href="{{ route('katalog', ['kategori' => $k->slug]) }}">{{ $k->nama }}</a>
    @endforeach
    <!-- <a class="chip" href="#">Tenda</a>
    <a class="chip" href="#">Carrier &amp; Daypack</a>
    <a class="chip" href="#">Sleeping Bag &amp; Matras</a>
    <a class="chip" href="#">Alat Masak</a>
    <a class="chip" href="#">Penerangan</a> -->
  </div>
</section>

<section class="wrap">
  <h2>Paling sering disewa</h2>
  <div class="grid">
    <div class="card">
      <div class="ph">Foto produk</div>
      <div class="body">
        <div class="name">Tenda Dome 4 Orang</div>
        <div class="price">Rp [HARGA] / hari</div>
        <div class="stok">Tersedia</div>
        <button class="btn">Sewa</button>
      </div>
    </div>
    <div class="card">
      <div class="ph">Foto produk</div>
      <div class="body">
        <div class="name">Carrier 60L</div>
        <div class="price">Rp [HARGA] / hari</div>
        <div class="stok">Tersedia</div>
        <button class="btn">Sewa</button>
      </div>
    </div>
    <div class="card">
      <div class="ph">Foto produk</div>
      <div class="body">
        <div class="name">Sleeping Bag</div>
        <div class="price">Rp [HARGA] / hari</div>
        <div class="stok sedikit">Sisa 2 unit</div>
        <button class="btn">Sewa</button>
      </div>
    </div>
    <div class="card">
      <div class="ph">Foto produk</div>
      <div class="body">
        <div class="name">Kompor &amp; Nesting</div>
        <div class="price">Rp [HARGA] / hari</div>
        <div class="stok">Tersedia</div>
        <button class="btn">Sewa</button>
      </div>
    </div>
  </div>
</section>

<section class="wrap">
  <h2>Cara sewa</h2>
  <div class="grid">
    <div class="card step">
      <div class="no">1</div>
      <div class="judul">Pilih tanggal &amp; alat</div>
      <div class="ket">Stok dicek otomatis sesuai tanggal sewa.</div>
    </div>
    <div class="card step">
      <div class="no">2</div>
      <div class="judul">Booking &amp; bayar</div>
      <div class="ket">Bayar online, status pesanan langsung terkonfirmasi.</div>
    </div>
    <div class="card step">
      <div class="no">3</div>
      <div class="judul">Ambil alat</div>
      <div class="ket">Datang ke toko dan cek kondisi bersama petugas.</div>
    </div>
    <div class="card step">
      <div class="no">4</div>
      <div class="judul">Kembalikan</div>
      <div class="ket">Kembalikan tepat waktu agar deposit utuh.</div>
    </div>
  </div>
</section>

<section class="wrap">
  <h2>Mengapa menyewa di Segara?</h2>
  <div class="grid">
    <div class="card why">
      <div class="why-judul">Bayar sesuai kebutuhan</div>
      <div class="why-ket">Sewa per hari, tanpa perlu membeli alat yang hanya dipakai sesekali.</div>
    </div>
    <div class="card why">
      <div class="why-judul">Tanpa repot merawat</div>
      <div class="why-ket">Selesai camping, cukup kembalikan. Pembersihan dan perawatan kami yang urus.</div>
    </div>
    <div class="card why">
      <div class="why-judul">Alat siap pakai</div>
      <div class="why-ket">Setiap alat dicek kondisinya bersama petugas sebelum dibawa pulang.</div>
    </div>
    <div class="card why">
      <div class="why-judul">Berbagi, bukan membeli</div>
      <div class="why-ket">Satu alat dipakai banyak orang, jadi lebih hemat dan tidak menumpuk di rumah.</div>
    </div>
  </div>
</section>

<section class="band">
  <div class="wrap">
    <div class="band-head">
      <div>
        <h2>Kata para penyewa</h2>
        <p class="band-sub">[RATING] / 5 dari [JUMLAH] ulasan pelanggan</p>
      </div>
      <!-- <a href="#">Baca semua ulasan</a> -->
    </div>

    <div class="grid">
      <div class="card rev">
        <div class="rev-skor"><span class="bintang" aria-hidden="true">★★★★★</span> 5 / 5</div>
        <p class="rev-isi">"[ISI ULASAN PELANGGAN 1]"</p>
        <div class="rev-nama">[NAMA PELANGGAN]</div>
        <div class="rev-meta">[Alat yang disewa] · Penyewa terverifikasi</div>
      </div>
      <div class="card rev">
        <div class="rev-skor"><span class="bintang" aria-hidden="true">★★★★★</span> 5 / 5</div>
        <p class="rev-isi">"[ISI ULASAN PELANGGAN 2]"</p>
        <div class="rev-nama">[NAMA PELANGGAN]</div>
        <div class="rev-meta">[Alat yang disewa] · Penyewa terverifikasi</div>
      </div>
      <div class="card rev">
        <div class="rev-skor"><span class="bintang" aria-hidden="true">★★★★★</span> 5 / 5</div>
        <p class="rev-isi">"[ISI ULASAN PELANGGAN 3]"</p>
        <div class="rev-nama">[NAMA PELANGGAN]</div>
        <div class="rev-meta">[Alat yang disewa] · Penyewa terverifikasi</div>
      </div>
    </div>
  </div>
</section>

@include('customer.partials.footer')

</body>
</html>
