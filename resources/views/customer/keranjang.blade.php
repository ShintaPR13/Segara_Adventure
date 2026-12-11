<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Keranjang - Segara Adventure</title>
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body>

@include('customer.partials.header')

<section class="wrap">
  <h2>Keranjang Sewa</h2>
    @if (session('sukses'))
    <div class="sukses" role="status">{{ session('sukses') }}</div>
    @endif
    @if ($errors->any())
    <div class="error" style="display:block" role="alert">
        @foreach ($errors->all() as $pesan)
        <div>{{ $pesan }}</div>
        @endforeach
    </div>
    @endif

  @if ($items->isEmpty())
    <div class="kosong">
      Keranjang masih kosong. <a href="{{ route('katalog') }}">Lihat katalog</a>
    </div>
  @else
    <div class="cart">

      <div class="card">
        @foreach ($items as $item)
          <div class="cart-row" data-harga="{{ $item->harga_per_hari }}"
               data-deposit="{{ $item->deposit }}" data-qty="{{ $keranjang[$item->id] }}">
            <div class="thumb">
              @if ($item->foto)
                <img src="{{ asset('assets/images/produk/' . $item->foto) }}" alt="">
              @endif
            </div>

            <div>
              <div class="name">{{ $item->nama }}</div>
              <div class="price">Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }} / hari</div>
              <div class="deposit">Stok: {{ $item->total_stok }} unit</div>
            </div>

            <div class="aksi">
              <form action="{{ route('keranjang.ubah', $item) }}" method="POST" class="form-qty">
                @csrf
                @method('PATCH')
                <input class="in kecil" name="qty" type="number" min="1"
                       max="{{ $item->total_stok }}" value="{{ $keranjang[$item->id] }}"
                       aria-label="Jumlah {{ $item->nama }}">
                <button class="btn btn-green kecil-btn" type="submit">Ubah</button>
              </form>
              <form action="{{ route('keranjang.hapus', $item) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn-link" type="submit">Hapus</button>
              </form>
            </div>
          </div>
        @endforeach
      </div>

      <form class="card ringkasan" action="{{ route('pesan.simpan') }}" method="POST">
        @csrf
        <h3 style="margin:0 0 12px">Ringkasan</h3>

        <label for="tgl_ambil">Tanggal ambil</label>
        <input class="in" id="tgl_ambil" name="tanggal_ambil" type="date"
                value="{{ old('tanggal_ambil') }}" required>
        <label for="tgl_kembali" style="margin-top:12px">Tanggal kembali</label>
        <input class="in" id="tgl_kembali" name="tanggal_kembali" type="date"
                value="{{ old('tanggal_kembali') }}" required>

        <div class="baris"><span>Lama sewa</span><span id="hari">-</span></div>
        <div class="baris"><span>Biaya sewa</span><span id="sewa">-</span></div>
        <div class="baris"><span>Deposit</span><span id="deposit">-</span></div>
        <div class="baris total"><span>Total</span><span id="total">-</span></div>

        @auth
            <button class="btn" type="submit" style="width:100%;margin-top:16px">Buat Pesanan</button>
        @else
            <a class="btn" href="{{ route('login') }}" style="width:100%;margin-top:16px;justify-content:center">
            Masuk untuk memesan
            </a>
        @endauth

            <p class="deposit" style="margin-top:8px">Deposit dikembalikan setelah alat dikembalikan dalam kondisi baik.</p>
        </form>

      <!-- <aside class="card ringkasan">
        <h3 style="margin:0 0 12px">Ringkasan</h3>

        <label for="tgl_ambil">Tanggal ambil</label>
        <input class="in" id="tgl_ambil" type="date">
        <label for="tgl_kembali" style="margin-top:12px">Tanggal kembali</label>
        <input class="in" id="tgl_kembali" type="date">

        <div class="baris"><span>Lama sewa</span><span id="hari">-</span></div>
        <div class="baris"><span>Biaya sewa</span><span id="sewa">-</span></div>
        <div class="baris"><span>Deposit</span><span id="deposit">-</span></div>
        <div class="baris total"><span>Total</span><span id="total">-</span></div>

        <button class="btn" type="button" id="lanjut" disabled style="width:100%;margin-top:16px">
          Lanjut ke Pemesanan
        </button>
        <p class="deposit" style="margin-top:8px">Deposit dikembalikan setelah alat dikembalikan dalam kondisi baik.</p>
      </aside> -->

    </div>
  @endif
</section>

@include('customer.partials.footer')

<script>
  var rows = document.querySelectorAll('.cart-row');
  var ambil = document.getElementById('tgl_ambil');
  var kembali = document.getElementById('tgl_kembali');

  if (ambil) {
    var rp = function (n) { return 'Rp ' + n.toLocaleString('id-ID'); };
    var hariIni = new Date().toISOString().slice(0, 10);
    ambil.min = hariIni;
    kembali.min = hariIni;

    function hitung() {
      ambil.value && (kembali.min = ambil.value);
      if (!ambil.value || !kembali.value || kembali.value < ambil.value) return;

      var selisih = (new Date(kembali.value) - new Date(ambil.value)) / 86400000;
      var hari = Math.max(1, selisih);   // minimal 1 hari
      var perHari = 0, deposit = 0;
      rows.forEach(function (r) {
        var q = parseInt(r.dataset.qty, 10);
        perHari += parseInt(r.dataset.harga, 10) * q;
        deposit += parseInt(r.dataset.deposit, 10) * q;
      });

      document.getElementById('hari').textContent = hari + ' hari';
      document.getElementById('sewa').textContent = rp(perHari * hari);
      document.getElementById('deposit').textContent = rp(deposit);
      document.getElementById('total').textContent = rp(perHari * hari + deposit);
    }
    ambil.addEventListener('change', hitung);
    kembali.addEventListener('change', hitung);
  }
</script>
</body>
</html>