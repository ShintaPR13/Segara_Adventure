<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Segara Rental</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; background: #F4EFE6; color: #1A1F1C;
         font-family: system-ui, -apple-system, "Segoe UI", sans-serif; }
  a { color: #1F4D3A; text-decoration: none; font-weight: 600; }
  a:hover { color: #B4531A; }
  h1, h2 { margin: 0; }
  .wrap { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

  /* Header */
  header { background: #fff; border-bottom: 1px solid #E3DCCD; }
  header .wrap { display: flex; align-items: center; justify-content: space-between;
                 min-height: 68px; flex-wrap: wrap; gap: 12px; }
  .logo { font-size: 22px; font-weight: 800; color: #1F4D3A; }
  nav { display: flex; gap: 24px; align-items: center; flex-wrap: wrap; }

  /* Tombol & input */
  .btn { background: #B4531A; color: #fff; border: 0; border-radius: 8px;
         padding: 12px 20px; font-size: 16px; font-weight: 600;
         min-height: 44px; cursor: pointer; }
  .btn:hover { background: #9A4515; }
  .btn-green { background: #1F4D3A; }
  .btn-green:hover { background: #173B2D; }
  .in { width: 100%; min-height: 44px; padding: 10px 12px; font-size: 16px;
        border: 1px solid #CFC7B5; border-radius: 8px; background: #fff; }
  label { display: block; font-size: 13px; font-weight: 600;
          color: #4A4538; margin-bottom: 6px; }

  /* Hero */
  .hero { background: #1F4D3A; color: #fff; padding: 64px 0 72px; }
  .hero h1 { font-size: 46px; line-height: 1.15; max-width: 700px; margin-bottom: 12px; }
  .hero p { font-size: 18px; max-width: 600px; color: #DDEBE3; margin: 0 0 32px; }
  .search { background: #fff; color: #1A1F1C; border-radius: 14px; padding: 20px;
            display: grid; gap: 16px; align-items: end;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); }

  /* Section */
  section { padding-top: 48px; }
  section h2 { font-size: 26px; margin-bottom: 20px; }
  .chips { display: flex; gap: 12px; flex-wrap: wrap; }
  .chip { background: #fff; border: 1px solid #E3DCCD; border-radius: 999px;
          padding: 12px 22px; }
  .grid { display: grid; gap: 20px;
          grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }

  /* Kartu produk */
  .card { background: #fff; border: 1px solid #E3DCCD; border-radius: 12px;
          overflow: hidden; display: flex; flex-direction: column; }
  .ph { height: 150px; background: #DCD5C5; display: flex; align-items: center;
        justify-content: center; color: #5B5547; font-size: 14px; }
  .card .body { padding: 16px; display: flex; flex-direction: column; gap: 6px; }
  .name { font-weight: 700; }
  .price { color: #4A4538; }
  .stok { font-size: 14px; font-weight: 600; color: #1F6B3F; }
  .stok.sedikit { color: #8A4B12; }
  .card .btn { margin-top: 8px; }

  /* Langkah */
  .step { padding: 20px; }
  .step .no { font-weight: 800; font-size: 28px; color: #B4531A; }
  .step .judul { font-weight: 700; margin: 6px 0; }
  .step .ket { color: #4A4538; }

  /* Footer */
  footer { margin-top: 64px; background: #1A1F1C; color: #DDD6C6; padding: 28px 0; }
  footer .wrap { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
  footer strong { color: #fff; }

  @media (max-width: 600px) { .hero h1 { font-size: 32px; } }
</style>
</head>
<body>

<header>
  <div class="wrap">
    <div class="logo">Segara Rental</div>
    <nav>
      <a href="#">Katalog</a>
      <a href="#">Paket</a>
      <a href="#">Cara Sewa</a>
      <a href="#">Pesanan Saya</a>
      <button class="btn btn-green">Masuk</button>
    </nav>
  </div>
</header>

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
    <a class="chip" href="#">Tenda</a>
    <a class="chip" href="#">Carrier &amp; Daypack</a>
    <a class="chip" href="#">Sleeping Bag &amp; Matras</a>
    <a class="chip" href="#">Alat Masak</a>
    <a class="chip" href="#">Penerangan</a>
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

<footer>
  <div class="wrap">
    <strong>Segara Rental</strong>
    <div>[ALAMAT] · [NO WHATSAPP] · [JAM BUKA]</div>
  </div>
</footer>

</body>
</html>
