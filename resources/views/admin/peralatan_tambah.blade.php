@extends('admin.layout', ['aktif' => 'peralatan'])
@section('judul', 'Tambah Peralatan')

@section('konten')
  <div class="judul">
    <div>
      <a href="{{ route('admin.peralatan') }}" class="kembali-tautan">← Kembali ke Peralatan &amp; stok</a>
      <h1>Tambah peralatan</h1>
      <p>Isi data alat baru. Kode alat dibuat otomatis setelah disimpan.</p>
    </div>
  </div>

  @if ($errors->any())
    <div class="galat" role="alert">Data belum bisa disimpan. Periksa isian yang pesannya berwarna merah.</div>
  @endif

  <form class="panel form-kartu" action="{{ route('admin.peralatan.simpan') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="form-grid">

      <div class="f">
        <label for="nama">Nama peralatan</label>
        <input id="nama" name="nama" value="{{ old('nama') }}" maxlength="150" required placeholder="Contoh: Tenda Dome 4 Orang">
        @error('nama') <span class="f-err">{{ $message }}</span> @enderror
      </div>

      <div class="f">
        <label for="category_id">Kategori</label>
        <select id="category_id" name="category_id" required>
          <option value="">Pilih kategori</option>
          @foreach ($kategori as $k)
            <option value="{{ $k->id }}" @selected((string) old('category_id') === (string) $k->id)>{{ $k->nama }}</option>
          @endforeach
        </select>
        @error('category_id') <span class="f-err">{{ $message }}</span> @enderror
      </div>

      <div class="f">
        <label for="harga_per_hari">Tarif per hari (Rp)</label>
        <input id="harga_per_hari" name="harga_per_hari" type="number" min="0" value="{{ old('harga_per_hari') }}" required placeholder="40000">
        @error('harga_per_hari') <span class="f-err">{{ $message }}</span> @enderror
      </div>

      <div class="f">
        <label for="deposit">Deposit (Rp)</label>
        <input id="deposit" name="deposit" type="number" min="0" value="{{ old('deposit', 0) }}" required>
        @error('deposit') <span class="f-err">{{ $message }}</span> @enderror
      </div>

      <div class="f">
        <label for="total_stok">Total stok (unit)</label>
        <input id="total_stok" name="total_stok" type="number" min="0" value="{{ old('total_stok') }}" required placeholder="10">
        @error('total_stok') <span class="f-err">{{ $message }}</span> @enderror
      </div>

      <div class="f">
        <label for="stok_perawatan">Dalam perawatan (unit)</label>
        <input id="stok_perawatan" name="stok_perawatan" type="number" min="0" value="{{ old('stok_perawatan', 0) }}" required>
        <small>Unit yang belum bisa disewakan. Kosongkan (0) untuk alat baru.</small>
        @error('stok_perawatan') <span class="f-err">{{ $message }}</span> @enderror
      </div>

      <div class="f penuh">
        <label for="deskripsi">Deskripsi (opsional)</label>
        <textarea id="deskripsi" name="deskripsi" maxlength="2000" placeholder="Kapasitas, ukuran, kondisi, atau kelengkapan alat.">{{ old('deskripsi') }}</textarea>
        @error('deskripsi') <span class="f-err">{{ $message }}</span> @enderror
      </div>

      <div class="f penuh">
        <label for="foto">Foto (opsional)</label>
        <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp">
        <small>Format JPG, PNG, atau WEBP. Maksimal 2 MB.</small>
        @error('foto') <span class="f-err">{{ $message }}</span> @enderror
      </div>

    </div>

    <div class="aksi-form">
      <button type="submit" class="btn-gelap">Simpan peralatan</button>
      <a href="{{ route('admin.peralatan') }}">Batal</a>
    </div>
  </form>
@endsection