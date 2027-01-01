<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk atau Daftar - Segara Adventure</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; background: #F4EFE6; color: #1A1F1C;
         font-family: system-ui, -apple-system, "Segoe UI", sans-serif; }
  a { color: #1F4D3A; font-weight: 600; text-decoration: none; }
  a:hover { color: #B4531A; text-decoration: underline; }

  .page { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; }

  /* Panel kiri */
  .side { background: #1F4D3A; color: #fff; padding: 48px;
          display: flex; flex-direction: column; justify-content: space-between; }
  .side .logo { font-size: 24px; font-weight: 800; color: #fff; 
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        font-weight: 800;}
  
  .logo img { height: 40px; width: auto; display: block; 
        /* width: 40px;
        height: 40px; */
        object-fit: cover;
        border-radius: 50%;
        /* display: block;*/
    }
  nav { display: flex; gap: 24px; align-items: center; flex-wrap: wrap; }
  .side h1 { font-size: 38px; line-height: 1.2; margin: 0 0 14px; max-width: 440px; }
  .side p { color: #DDEBE3; font-size: 17px; max-width: 420px; margin: 0 0 24px; line-height: 1.6; }
  .side ul { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; color: #DDEBE3; }
  .side li::before { content: "\2713"; color: #F0C9A6; font-weight: 700; margin-right: 10px; }
  .side small { color: #A8C7B8; }

  /* Panel kanan */
  .main { display: flex; align-items: center; justify-content: center; padding: 32px 24px; }
  .box { width: 100%; max-width: 440px; background: #fff; border: 1px solid #E3DCCD;
         border-radius: 16px; padding: 28px; }
  .mobile-logo { display: none; font-size: 22px; font-weight: 800;
                 color: #1F4D3A; margin-bottom: 16px; }

  .tabs { display: grid; grid-template-columns: 1fr 1fr; background: #F4EFE6;
          border-radius: 10px; padding: 4px; margin-bottom: 24px; }
  .tab { border: 0; background: transparent; padding: 11px; font-size: 16px; font-weight: 600;
         color: #4A4538; border-radius: 8px; cursor: pointer; min-height: 44px; }
  .tab[aria-selected="true"] { background: #fff; color: #1F4D3A; box-shadow: 0 1px 3px rgba(0,0,0,.12); }

  h2 { margin: 0 0 4px; font-size: 24px; }
  .sub { margin: 0 0 20px; color: #4A4538; }

  .field { margin-bottom: 16px; }
  label { display: block; font-size: 14px; font-weight: 600; color: #4A4538; margin-bottom: 6px; }
  .in { width: 100%; min-height: 46px; padding: 10px 12px; font-size: 16px;
        border: 1px solid #CFC7B5; border-radius: 8px; background: #fff; }
  .in:focus { outline: 2px solid #1F4D3A; outline-offset: 1px; border-color: #1F4D3A; }
  .hint { font-size: 13px; color: #6B6455; margin-top: 4px; }

  .pw { position: relative; }
  .pw .in { padding-right: 72px; }
  .pw button { position: absolute; right: 6px; top: 6px; height: 34px; padding: 0 10px;
               border: 0; background: transparent; color: #1F4D3A; font-weight: 600;
               font-size: 14px; cursor: pointer; border-radius: 6px; }
  .pw button:hover { background: #F4EFE6; }

  .row { display: flex; justify-content: space-between; align-items: center;
         flex-wrap: wrap; gap: 8px; margin-bottom: 20px; font-size: 14px; }
  .check { display: flex; gap: 8px; align-items: flex-start; font-size: 14px;
           font-weight: 400; color: #1A1F1C; margin: 0; }
  .check input { margin-top: 3px; width: 18px; height: 18px; accent-color: #1F4D3A; flex: none; }

  .btn { width: 100%; min-height: 48px; background: #B4531A; color: #fff; border: 0;
         border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; }
  .btn:hover { background: #9A4515; }

a.btn {
  display: flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  color: #fff;
}
a.btn:hover {
  color: #fff;
  text-decoration: none;
}

  .or { display: flex; align-items: center; gap: 12px; color: #6B6455;
        font-size: 13px; margin: 20px 0; }
  .or::before, .or::after { content: ""; flex: 1; height: 1px; background: #E3DCCD; }
  .btn-wa { display: flex; align-items: center; justify-content: center; min-height: 46px;
            border: 1px solid #CFC7B5; border-radius: 8px; color: #1A1F1C; font-weight: 600; }
  .btn-wa:hover { background: #F4EFE6; text-decoration: none; color: #1A1F1C; }
  .sukses { background: #E7F3EC; color: #1F5B38; border: 1px solid #BFDCCB;
          border-radius: 8px; padding: 10px 12px; font-size: 14px; margin-bottom: 16px; }
  .error { background: #FBECE6; color: #8A2A0E; border: 1px solid #F0C4B3;
           border-radius: 8px; padding: 10px 12px; font-size: 14px; margin-bottom: 16px; display: none; }
  .switch { text-align: center; margin: 20px 0 0; font-size: 14px; color: #4A4538; }
  .switch button { border: 0; background: none; padding: 0; font: inherit; font-weight: 600;
                   color: #1F4D3A; cursor: pointer; }
  .switch button:hover { color: #B4531A; text-decoration: underline; }
  .hidden { display: none; }

  @media (max-width: 860px) {
    .page { grid-template-columns: 1fr; }
    .side { display: none; }
    .mobile-logo { display: block; }
    .main { align-items: flex-start; padding-top: 24px; }
  }
</style>
</head>
<body>

<div class="page">

  <aside class="side">
     <a href="/" class="logo">
        <img src="{{ asset('assets/images/logo_lingkaran.jpeg') }}" alt="Segara Adventure">
        <span>Segara Adventure</span>
    </a>
    <div>
      <h1>Siap camping? Mulai dari akun kamu.</h1>
      <p>Daftar sekali, lalu booking alat outdoor kapan saja dan pantau pesananmu dari satu tempat.</p>
      <ul>
        <li>Cek stok langsung sesuai tanggal sewa</li>
        <li>Riwayat dan status pesanan tersimpan</li>
        <li>Booking ulang lebih cepat</li>
      </ul>
    </div>
    <small>Segara Adventure, Sleman, Yogyakarta</small>
  </aside>

  <main class="main">
    <div class="box">
      <div class="mobile-logo">Segara Adventure</div>

      <div class="tabs" role="tablist">
        <button class="tab" id="tab-masuk" role="tab" aria-selected="true" aria-controls="panel-masuk" type="button">Masuk</button>
        <button class="tab" id="tab-daftar" role="tab" aria-selected="false" aria-controls="panel-daftar" type="button">Daftar</button>
      </div>

      <!-- LOGIN -->
      <section id="panel-masuk" role="tabpanel" aria-labelledby="tab-masuk">
        <h2>Selamat datang kembali</h2>
        <p class="sub">Masuk untuk melanjutkan booking.</p>

      @if (session('sukses'))
        <div class="sukses" role="status">{{ session('sukses') }}</div>
      @endif

      @error('email')
        <div class="error" style="display:block" role="alert">{{ $message }}</div>
      @enderror

      <form action="{{ route('login.proses') }}" method="POST">
        @csrf
        <div class="field">
          <label for="login-email">Email</label>
          <input class="in" id="login-email" name="email" type="email" autocomplete="email"
                placeholder="nama@gmail.com" value="{{ old('email') }}" required>
        </div>
        <div class="field">
          <label for="login-pass">Kata sandi</label>
          <div class="pw">
            <input class="in" id="login-pass" name="password" type="password"
                  autocomplete="current-password" placeholder="Masukkan kata sandi" required>
            <button type="button" data-toggle="login-pass">Lihat</button>
          </div>
        </div>
        <div class="row">
          <label class="check"><input type="checkbox" name="remember"> Ingat saya</label>
          <a href="#">Lupa kata sandi?</a>
        </div>
        <button class="btn" type="submit">Masuk</button>
      </form>

        <div class="or">atau</div>
        <a class="btn-wa" href="https://wa.me/6285187445558">Ada kendala? Hubungi kami lewat WhatsApp</a>

        <p class="switch">Belum punya akun? <button type="button" data-go="daftar">Daftar sekarang</button></p>
        <p class="switch"><a href="{{ route('admin.login') }}">Masuk sebagai admin</a></p>
      </section>

      <!-- REGISTRASI -->
      <section id="panel-daftar" class="hidden" role="tabpanel" aria-labelledby="tab-daftar">
        <h2>Buat akun baru</h2>
        <p class="sub">Gratis, hanya butuh satu menit.</p>

      @if ($errors->daftar->any())
        <div class="error" style="display:block" role="alert">
          @foreach ($errors->daftar->all() as $pesan)
            <div>{{ $pesan }}</div>
          @endforeach
        </div>
      @endif

      <form action="{{ route('register.proses') }}" method="POST">
        @csrf
        <div class="field">
          <label for="reg-nama">Nama lengkap</label>
          <input class="in" id="reg-nama" name="nama_lengkap" type="text" autocomplete="name"
                placeholder="Sesuai identitas" value="{{ old('nama_lengkap') }}" required>
        </div>
        <div class="field">
          <label for="reg-email">Email</label>
          <input class="in" id="reg-email" name="email" type="email" autocomplete="email"
                placeholder="nama@email.com" value="{{ old('email') }}" required>
        </div>
        <div class="field">
          <label for="reg-hp">Nomor WhatsApp</label>
          <input class="in" id="reg-hp" name="no_telepon" type="tel" autocomplete="tel"
                placeholder="08xx-xxxx-xxxx" value="{{ old('no_telepon') }}" required>
          <div class="hint">Dipakai untuk konfirmasi pesanan dan pengingat pengembalian.</div>
        </div>
        <div class="field">
          <label for="reg-pass">Kata sandi</label>
          <div class="pw">
            <input class="in" id="reg-pass" name="password" type="password"
                  autocomplete="new-password" minlength="8" required>
            <button type="button" data-toggle="reg-pass">Lihat</button>
          </div>
          <div class="hint">Minimal 8 karakter.</div>
        </div>
        <div class="field">
          <label for="reg-pass2">Ulangi kata sandi</label>
          <input class="in" id="reg-pass2" name="password_confirmation" type="password"
                autocomplete="new-password" required>
        </div>
        <div class="row">
          <label class="check">
            <input type="checkbox" name="setuju" required>
            <span>Saya setuju dengan <a href="#">Syarat &amp; Ketentuan</a> sewa.</span>
          </label>
        </div>
        <button class="btn" type="submit">Daftar</button>
      </form>
        <p class="switch">Sudah punya akun? <button type="button" data-go="masuk">Masuk</button></p>
      </section>
    </div>
  </main>
</div>

<script>
  // Pindah antara tab Masuk dan Daftar
  function tampil(nama) {
    ['masuk', 'daftar'].forEach(function (n) {
      var aktif = n === nama;
      document.getElementById('panel-' + n).classList.toggle('hidden', !aktif);
      document.getElementById('tab-' + n).setAttribute('aria-selected', aktif);
    });
  }
  document.querySelectorAll('.tab').forEach(function (t) {
    t.addEventListener('click', function () { tampil(t.id.replace('tab-', '')); });
  });
  document.querySelectorAll('[data-go]').forEach(function (b) {
    b.addEventListener('click', function () { tampil(b.dataset.go); });
  });

  // Tombol Lihat / Sembunyikan kata sandi
  document.querySelectorAll('[data-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var input = document.getElementById(b.dataset.toggle);
      var tersembunyi = input.type === 'password';
      input.type = tersembunyi ? 'text' : 'password';
      b.textContent = tersembunyi ? 'Sembunyikan' : 'Lihat';
    });
  });

  // supaya tab daftar terbuka otomatis kalau register gagal
  @if ($errors->daftar->any())
    tampil('daftar');
  @endif
</script>
</body>
</html>
