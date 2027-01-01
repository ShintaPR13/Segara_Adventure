@php $v = fn ($k) => old($k, $p[$k]); @endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pengaturan | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}?v=7">
  <style>
    .atur { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items: start; }
    .isian { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 12px; }
    .isian label { display: grid; gap: 6px; font-size: 13px; font-weight: 600; align-content: start; }
    .isian .lebar { grid-column: 1 / -1; }
    .isian input, .isian select, .isian textarea { width: 100%; min-height: 40px; padding: 8px 12px; border: 1px solid #CFC7B5; border-radius: 8px; font: inherit; background: #fff; }
    .saklar { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 12px 0; border-top: 1px solid #EFE9DB; }
    .saklar small { display: block; }
    .saklar input { appearance: none; flex: none; width: 40px; height: 22px; border-radius: 20px; background: #CFC7B5; cursor: pointer; position: relative; }
    .saklar input::after { content: ''; position: absolute; top: 3px; left: 3px; width: 16px; height: 16px; border-radius: 50%; background: #fff; }
    .saklar input:checked { background: #1F4D3A; }
    .saklar input:checked::after { left: 21px; }
    .tombol { display: flex; justify-content: flex-end; gap: 12px; margin-bottom: 16px; }
    .tombol a { display: inline-flex; align-items: center; color: #1A1F1C; }
    @media (max-width: 980px) { .atur, .isian { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<div class="app">
  @include('admin.partials.sidebar')

  <div class="isi">
    <header class="topbar">
      <strong>Panel administrasi</strong>
      <form action="{{ route('admin.penyewaan') }}" method="GET" class="cari-atas">
        <input type="hidden" name="periode" value="semua">
        <input type="search" name="q" placeholder="Cari pesanan atau pelanggan...">
      </form>
      <details class="dd">
        <summary>Notifikasi ({{ $notif['menunggu'] + $notif['terlambat'] }})</summary>
        <div class="dd-isi">
          <a href="{{ route('admin.pembayaran', ['status' => 'menunggu']) }}">{{ $notif['menunggu'] }} pesanan menunggu pembayaran</a>
          <a href="{{ route('admin.penyewaan', ['status' => 'terlambat', 'periode' => 'semua']) }}">{{ $notif['terlambat'] }} pengembalian terlambat</a>
        </div>
      </details>
      <details class="dd">
        <summary>{{ auth()->user()->nama_lengkap }} ▾</summary>
        <div class="dd-isi">
          <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit">Keluar</button></form>
        </div>
      </details>
    </header>

    <main class="konten">
      <div class="judul">
        <div>
          <h1>Pengaturan</h1>
          <p>Kelola profil usaha, kebijakan penyewaan, dan preferensi administrasi.</p>
          <small>Pengelolaan / Pengaturan</small>
        </div>
      </div>

      @if (session('sukses'))
        <div class="sukses" role="status">{{ session('sukses') }}</div>
      @endif
      @foreach ($errors->all() as $e) <div class="merah">{{ $e }}</div> @endforeach

      <form method="POST" action="{{ route('admin.pengaturan.simpan') }}">
        @csrf @method('PUT')
        <div class="atur">
          <div>
            <section class="panel"><div class="pad">
              <h2>Profil usaha</h2>
              <p class="redup">Informasi usaha yang ditampilkan kepada pelanggan.</p>
              <div class="isian">
                <label>Nama usaha <input name="nama_usaha" value="{{ $v('nama_usaha') }}" required></label>
                <label>Jenis usaha <input name="jenis_usaha" value="{{ $v('jenis_usaha') }}" required></label>
                <label>Nomor WhatsApp <input name="whatsapp" value="{{ $v('whatsapp') }}" placeholder="Masukkan nomor WhatsApp usaha"></label>
                <label>Email usaha <input type="email" name="email" value="{{ $v('email') }}" placeholder="Masukkan alamat email usaha"></label>
                <label class="lebar">Alamat pengambilan &amp; pengembalian
                  <textarea name="alamat" rows="3" placeholder="Masukkan alamat lengkap lokasi toko">{{ $v('alamat') }}</textarea></label>
              </div>
            </div></section>

            <section class="panel"><div class="pad">
              <h2>Aturan penyewaan</h2>
              <p class="redup">Aturan berlaku untuk pesanan baru setelah perubahan disimpan.</p>
              <div class="isian">
                <label>Durasi sewa minimum (hari) <input type="number" min="1" name="durasi_minimum" value="{{ $v('durasi_minimum') }}" required></label>
                <label>Batas waktu pengembalian (WIB) <input type="time" name="batas_kembali" value="{{ $v('batas_kembali') }}" required></label>
                <label>Denda keterlambatan / hari (Rp) <input type="number" min="0" name="denda" value="{{ $v('denda') }}" required></label>
                <label>Deposit / uang jaminan
                  <select name="deposit">
                    @foreach ($pilihan['deposit'] as $o) <option @selected($v('deposit') === $o)>{{ $o }}</option> @endforeach
                  </select></label>
                <label>Batas waktu pembayaran
                  <select name="batas_bayar">
                    @foreach ($pilihan['batas_bayar'] as $o) <option value="{{ $o }}" @selected($v('batas_bayar') === $o)>{{ $o }} jam</option> @endforeach
                  </select></label>
                <label>Identitas pelanggan
                  <select name="identitas">
                    @foreach ($pilihan['identitas'] as $o) <option @selected($v('identitas') === $o)>{{ $o }}</option> @endforeach
                  </select></label>
              </div>
            </div></section>
          </div>

          <div>
            <section class="panel"><div class="pad">
              <h2>Jam operasional</h2>
              <p class="redup">Waktu layanan toko · Zona waktu WIB</p>
              <div class="isian">
                <label>Jam buka <input type="time" name="jam_buka" value="{{ $v('jam_buka') }}" required></label>
                <label>Jam tutup <input type="time" name="jam_tutup" value="{{ $v('jam_tutup') }}" required></label>
                <label class="lebar">Hari buka
                  <select name="hari_buka">
                    @foreach ($pilihan['hari_buka'] as $o) <option @selected($v('hari_buka') === $o)>{{ $o }}</option> @endforeach
                  </select></label>
              </div>
            </div></section>

            <section class="panel"><div class="pad">
              <h2>Preferensi notifikasi</h2>
              <p class="redup">Atur pemberitahuan untuk admin.</p>
              @foreach ([
                  'notif_pesanan' => ['Pesanan baru', 'Pemberitahuan saat pesanan masuk'],
                  'notif_kembali' => ['Pengingat pengembalian', 'Satu hari sebelum jadwal kembali'],
                  'notif_stok'    => ['Stok menipis', 'Saat stok tersedia ≤ 5 unit'],
              ] as $kunci => [$judul, $ket])
                <label class="saklar">
                  <span><b>{{ $judul }}</b><small>{{ $ket }}</small></span>
                  <input type="checkbox" name="{{ $kunci }}" value="1"
                         @checked($errors->any() ? old($kunci) : $p[$kunci] === '1')>
                </label>
              @endforeach
            </div></section>

            <section class="panel"><div class="pad">
              <h2>Akun &amp; keamanan</h2>
              <p class="redup">Kelola akses akun administrator.</p>
              <div class="saklar"><b>{{ auth()->user()->nama_lengkap }}</b><span class="st st-dikembalikan">Administrator</span></div>
              <div class="saklar"><span>Kata sandi</span>
                <button type="button" class="btn-garis"
                        onclick="var s = document.getElementById('sandi'); s.open = true; s.scrollIntoView()">Ubah kata sandi</button>
              </div>
              <div class="isian">
                <label class="lebar">Keluar otomatis
                  <select name="keluar_otomatis">
                    @foreach ($pilihan['keluar_otomatis'] as $o) <option value="{{ $o }}" @selected($v('keluar_otomatis') === $o)>{{ $o }} menit</option> @endforeach
                  </select></label>
              </div>
            </div></section>
          </div>
        </div>

        <div class="tombol">
          <a class="btn-garis" href="{{ route('admin.pengaturan') }}">Batalkan</a>
          <button type="submit" class="btn-sm">Simpan perubahan</button>
        </div>
      </form>

      <details class="panel" id="sandi" @if ($errors->has('sandi_lama') || $errors->has('sandi_baru')) open @endif>
        <summary class="pad">Ubah kata sandi</summary>
        <form class="pad" method="POST" action="{{ route('admin.pengaturan.sandi') }}">
          @csrf @method('PUT')
          <div class="isian">
            <label class="lebar">Kata sandi lama <input type="password" name="sandi_lama" required></label>
            <label>Kata sandi baru <input type="password" name="sandi_baru" minlength="8" required></label>
            <label>Ulangi kata sandi baru <input type="password" name="sandi_baru_confirmation" minlength="8" required></label>
          </div>
          <p><button type="submit" class="btn-sm">Simpan kata sandi</button></p>
        </form>
      </details>

      <footer class="kaki">Segara Adventure · Panel admin penyewaan outdoor dan camping</footer>
    </main>
  </div>
</div>
</body>
</html>