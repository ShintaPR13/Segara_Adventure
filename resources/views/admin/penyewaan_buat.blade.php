@php $baris = old('items') ?: [['item_id' => '', 'qty' => 1]]; @endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buat Penyewaan | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
  <style>
    .form-sewa { display: grid; gap: 14px; max-width: 640px; }
    .form-sewa label { display: grid; gap: 6px; font-weight: 600; font-size: 13px; }
    .form-sewa input, .form-sewa select { width: 100%; min-height: 40px; padding: 8px 12px; border: 1px solid #CFC7B5; border-radius: 8px; font: inherit; background: #fff; }
    .alat { display: grid; grid-template-columns: 1fr 80px 140px; gap: 12px; margin-bottom: 8px; }
  </style>
</head>
<body>
<div class="app">
  @include('admin.partials.sidebar', ['aktif' => 'penyewaan'])

  <div class="isi">
    <main class="konten">
      <div class="judul">
        <div>
          <h1>Buat penyewaan</h1>
          <p><a href="{{ route('admin.penyewaan') }}">← Kembali ke daftar penyewaan</a></p>
        </div>
      </div>

      <section class="panel"><div class="pad">
        @foreach ($errors->all() as $e) <p class="merah">{{ $e }}</p> @endforeach

        <form class="form-sewa" method="POST" action="{{ route('admin.penyewaan.simpan') }}">
          @csrf
          <label>Pelanggan
            <select name="user_id" required>
              <option value="">Pilih pelanggan</option>
              @foreach ($pelanggan as $u)
                <option value="{{ $u->getKey() }}" @selected(old('user_id') == $u->getKey())>{{ $u->nama_lengkap }}</option>
              @endforeach
            </select></label>

          <label>Tanggal ambil
            <input type="date" name="tanggal_ambil" min="{{ today()->toDateString() }}" value="{{ old('tanggal_ambil', today()->toDateString()) }}" required></label>
          <label>Tanggal kembali
            <input type="date" name="tanggal_kembali" min="{{ today()->toDateString() }}" value="{{ old('tanggal_kembali') }}" required></label>

          <div>
            <b>Peralatan dan jumlah</b>
            <div id="daftar-alat">
              @foreach ($baris as $n => $r)
                <div class="alat">
                  <select name="items[{{ $n }}][item_id]">
                    <option value="">Pilih alat</option>
                    @foreach ($alat as $a)
                     <option value="{{ $a->id }}" @selected(($r['item_id'] ?? '') == $a->id)
    data-harga="{{ (int) collect($a->getAttributes())->first(fn ($v, $k) => preg_match('/harga|tarif|price/i', $k)) }}">{{ $a->nama }}</option>
                    @endforeach
                  </select>
                  <input type="number" min="1" name="items[{{ $n }}][qty]" value="{{ $r['qty'] ?? 1 }}" aria-label="Jumlah">
                  <input type="number" min="0" class="harga" name="items[{{ $n }}][harga]" value="{{ $r['harga'] ?? '' }}" placeholder="Harga/hari">
                </div>
              @endforeach
            </div>
            <button type="button" class="btn-teks" id="tambah-alat">+ Tambah alat lain</button>
          </div>

          <!-- <label>Total biaya sewa (Rp) -->
            <!-- <input type="number" min="0" name="total_sewa" value="{{ old('total_sewa') }}" required></label> -->
          <div class="sukses" style="margin:0">
  Total sewa: <b id="total">Rp0</b> <small id="rincian"></small>
</div>
            <label>Deposit (Rp)
            <input type="number" min="0" name="total_deposit" value="{{ old('total_deposit', 0) }}" required></label>

          <button type="submit" class="btn-sm">Simpan penyewaan</button>
        </form>
      </div></section>
    </main>
  </div>
</div>

<script>
  var daftar = document.getElementById('daftar-alat'), nomor = 100;
  document.getElementById('tambah-alat').addEventListener('click', function () {
    var baru = daftar.firstElementChild.cloneNode(true);
    nomor++;
    baru.querySelector('select').name = 'items[' + nomor + '][item_id]';
    baru.querySelector('select').value = '';
    baru.querySelector('input').name = 'items[' + nomor + '][qty]';
    baru.querySelector('input').value = 1;
    baru.querySelector('.harga').name = 'items[' + nomor + '][harga]';
    baru.querySelector('.harga').value = '';
    daftar.appendChild(baru);
  });
  daftar.addEventListener('change', function (e) {
  if (e.target.tagName !== 'SELECT') return;
  var pilihan = e.target.options[e.target.selectedIndex];
  e.target.closest('.alat').querySelector('.harga').value = pilihan.dataset.harga || '';
});
function hitungTotal() {
  var ambil = document.querySelector('[name=tanggal_ambil]').value;
  var kembali = document.querySelector('[name=tanggal_kembali]').value;
  var hari = ambil && kembali ? (new Date(kembali) - new Date(ambil)) / 86400000 + 1 : 0;
  var perHari = 0;

  daftar.querySelectorAll('.alat').forEach(function (baris) {
    if (!baris.querySelector('select').value) return;
    var qty = baris.querySelector('[name$="[qty]"]').value;
    var harga = baris.querySelector('.harga').value;
    perHari += qty * harga;
  });

  document.getElementById('total').textContent = 'Rp' + (perHari * Math.max(0, hari)).toLocaleString('id-ID');
  document.getElementById('rincian').textContent = hari > 0
    ? '(Rp' + perHari.toLocaleString('id-ID') + ' × ' + hari + ' hari)'
    : '(isi tanggal kembali)';
}

var formSewa = document.querySelector('.form-sewa');
formSewa.addEventListener('input', hitungTotal);
formSewa.addEventListener('change', hitungTotal);
hitungTotal();
</script>
</body>
</html>