<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin | Segara Adventure</title>
<style>
  * { box-sizing: border-box; }
  body { margin: 0; background: #F4EFE6; color: #1A1F1C;
         font-family: system-ui, -apple-system, "Segoe UI", sans-serif; }
  a { color: #1F4D3A; font-weight: 600; text-decoration: none; }
  a:hover { color: #B4531A; text-decoration: underline; }

  .page { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; }

  .side { background: #1F4D3A; color: #fff; padding: 48px;
          display: flex; flex-direction: column; justify-content: space-between; }
  .logo { display: flex; align-items: center; gap: 10px; font-size: 24px; font-weight: 800; color: #fff; }
  .logo img { height: 40px; width: 40px; object-fit: cover; border-radius: 50%; }
  .logo:hover { color: #fff; text-decoration: none; }
  .side h1 { font-size: 38px; line-height: 1.2; margin: 0 0 14px; max-width: 440px; }
  .side p { color: #DDEBE3; font-size: 17px; line-height: 1.6; max-width: 420px; margin: 0; }
  .side small { color: #A8C7B8; }

  .main { display: flex; align-items: center; justify-content: center; padding: 32px 24px; }
  .box { width: 100%; max-width: 440px; background: #fff; border: 1px solid #E3DCCD;
         border-radius: 16px; padding: 28px; }
  .mobile-logo { display: none; font-size: 22px; font-weight: 800; color: #1F4D3A; margin-bottom: 16px; }
  h2 { margin: 0 0 4px; font-size: 26px; }
  .sub { margin: 0 0 24px; color: #4A4538; }

  .field { margin-bottom: 16px; }
  label { display: block; font-size: 14px; font-weight: 600; color: #4A4538; margin-bottom: 6px; }
  .in { width: 100%; min-height: 46px; padding: 10px 12px; font-size: 16px;
        border: 1px solid #CFC7B5; border-radius: 8px; background: #fff; }
  .in:focus { outline: 2px solid #1F4D3A; outline-offset: 1px; border-color: #1F4D3A; }
  .pw { position: relative; }
  .pw .in { padding-right: 96px; }
  .pw button { position: absolute; right: 6px; top: 6px; height: 34px; padding: 0 10px; border: 0;
               background: transparent; color: #1F4D3A; font-weight: 600; font-size: 14px;
               cursor: pointer; border-radius: 6px; }
  .pw button:hover { background: #F4EFE6; }

  .btn { width: 100%; min-height: 48px; margin-top: 8px; background: #B4531A; color: #fff; border: 0;
         border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; }
  .btn:hover { background: #9A4515; }
  .error { background: #FBECE6; color: #8A2A0E; border: 1px solid #F0C4B3;
           border-radius: 8px; padding: 10px 12px; font-size: 14px; margin-bottom: 16px; }
  .kembali { text-align: center; margin: 20px 0 0; font-size: 14px; }

  @media (max-width: 860px) {
    .page { grid-template-columns: 1fr; }
    .side { display: none; }
    .mobile-logo { display: block; }
  }
</style>
</head>
<body>
<div class="page">

  <aside class="side">
    <a href="{{ route('beranda') }}" class="logo">
      <img src="{{ asset('assets/images/logo_lingkaran.jpeg') }}" alt="">
      <span>Segara Adventure</span>
    </a>
    <div>
      <h1>Kelola pesanan dan stok alat.</h1>
      <p>Halaman ini khusus admin. Pelanggan silakan masuk lewat halaman login biasa.</p>
    </div>
    <small>Segara Adventure, Sleman, Yogyakarta</small>
  </aside>

  <main class="main">
    <div class="box">
      <div class="mobile-logo">Segara Adventure</div>
      <h2>Login Admin</h2>
      <p class="sub">Masuk dengan akun admin untuk membuka dashboard.</p>

      @error('email')
        <div class="error" role="alert">{{ $message }}</div>
      @enderror
      @error('password')
        <div class="error" role="alert">{{ $message }}</div>
      @enderror

      <form action="{{ route('admin.login.proses') }}" method="POST">
        @csrf
        <div class="field">
          <label for="email">Masukkan Email</label>
          <input class="in" id="email" name="email" type="email" autocomplete="email"
                 placeholder="admin@email.com" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="field">
          <label for="password">Masukkan Password</label>
          <div class="pw">
            <input class="in" id="password" name="password" type="password"
                   autocomplete="current-password" required>
            <button type="button" id="lihat">Lihat</button>
          </div>
        </div>
        <button class="btn" type="submit">Masuk</button>
      </form>

      <p class="kembali"><a href="{{ route('beranda') }}">Kembali ke situs</a></p>
    </div>
  </main>
</div>

<script>
  document.getElementById('lihat').addEventListener('click', function () {
    var input = document.getElementById('password');
    var tersembunyi = input.type === 'password';
    input.type = tersembunyi ? 'text' : 'password';
    this.textContent = tersembunyi ? 'Sembunyikan' : 'Lihat';
  });
</script>
</body>
</html>