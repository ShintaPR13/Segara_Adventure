<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Segara Adventure</title>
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
  /* .logo { font-size: 22px; font-weight: 800; color: #1F4D3A; } */
  .logo {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  font-size: 22px;
  font-weight: 800;
  color: #1F4D3A;
}
.logo img { height: 40px; width: auto; display: block; }
  nav { display: flex; gap: 24px; align-items: center; flex-wrap: wrap; }

  /* //logo
  .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
.logo img { height: 40px; width: auto; display: block; } */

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
footer { margin-top: 64px; background: #1A1F1C; color: #DDD6C6; padding: 48px 0 20px; }
.foot-grid { display: grid; gap: 32px;
             grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
.foot-logo { font-size: 22px; font-weight: 800; color: #fff; margin-bottom: 10px; }
.foot-desc { margin: 0; line-height: 1.6; }
footer h3 { margin: 0 0 12px; font-size: 16px; color: #fff; }
footer p { margin: 0 0 12px; line-height: 1.6; }
footer ul { list-style: none; margin: 0; padding: 0; }
footer li { margin-bottom: 8px; }
footer a { color: #F0C9A6; font-weight: 500; }
footer a:hover { color: #fff; }
.foot-bottom { margin-top: 32px; padding-top: 20px; border-top: 1px solid #343B36;
               font-size: 14px; color: #A9A290; }

/* Mengapa menyewa */
.why { padding: 20px; }
.why-judul { font-weight: 700; margin-bottom: 6px; color: #1F4D3A; }
.why-ket { color: #4A4538; font-size: 15px; line-height: 1.5; }

/* Ulasan */
.band { background: #EBE4D4; margin-top: 56px; padding-bottom: 56px; }
.band-head { display: flex; justify-content: space-between; align-items: flex-end;
             flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
.band-head h2 { margin-bottom: 4px; }
.band-sub { margin: 0; color: #4A4538; }
.rev { padding: 20px; }
.rev-skor { font-weight: 700; font-size: 14px; }
.bintang { color: #B4531A; letter-spacing: 2px; margin-right: 6px; }
.rev-isi { margin: 12px 0; line-height: 1.6; }
.rev-nama { font-weight: 700; font-size: 14px; }
.rev-meta { font-size: 13px; color: #6B6455; margin-top: 2px; }

  @media (max-width: 600px) { .hero h1 { font-size: 32px; } }
</style>
</head>
<body>

<header>
  <div class="wrap">
    <a href="/" class="logo">
   <img src="{{ asset('assets/images/logo_segara.jpeg') }}" alt="Segara Adventure">
  <span>Segara Adventure</span>
    </a>
    
    <!-- <div class="logo">Segara Adventure</div> -->
    <nav>
      <a href="#">Katalog</a>
      <a href="#">Paket</a>
      <a href="#">Cara Sewa</a>
      <a href="#">Pesanan Saya</a>
      <a class="btn btn-green" href="/masuk">Masuk</a>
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

<footer>
  <div class="wrap">
    <div class="foot-grid">

      <div>
        <div class="foot-logo">Segara Adventure</div>
        <p class="foot-desc">Sewa perlengkapan outdoor dan camping di Yogyakarta. Alat terawat, stok jelas, booking mudah.</p>
      </div>

      <div>
        <h3>Kontak</h3>
        <p>Jl. Kapten Haryadi, RT.03/RW.24, Ngentak, Sinduharjo, Kec. Ngaglik, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55581</p>
        <p>
          <a href="https://wa.me/6285187445558">WhatsApp: 0851-8744-5558</a><br>
          <a href="tel:+6285187445558">Telepon: 0851-8744-5558</a>
        </p>
        <p><a href="https://www.google.com/maps/search/?api=1&query=Jl.+Kapten+Haryadi+Ngentak+Sinduharjo+Ngaglik+Sleman" target="_blank" rel="noopener">Lihat di Google Maps</a></p>
      </div>

      <div>
        <h3>Jam Buka</h3>
        <p>Setiap hari<br>09.00 - 21.00 WIB</p>
      </div>

      <div>
        <h3>Menu</h3>
        <ul>
          <li><a href="#">Katalog</a></li>
          <li><a href="#">Paket</a></li>
          <li><a href="#">Cara Sewa</a></li>
          <li><a href="#">Syarat &amp; Ketentuan</a></li>
        </ul>
      </div>

    </div>
    <div class="foot-bottom">&copy; 2026 Segara Adventure. Hak cipta dilindungi.</div>
  </div>
</footer>


</body>
</html>
