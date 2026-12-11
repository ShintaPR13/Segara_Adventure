<header>
  <div class="wrap">
    <a href="/" class="logo">
   <img src="{{ asset('assets/images/logo_segara.jpeg') }}" alt="Segara Adventure">
  <span>Segara Adventure</span>
    </a>
    
    <!-- <div class="logo">Segara Adventure</div> -->
    <nav>
      <a href="{{ route('katalog') }}">Katalog</a>
      <a href="#">Paket</a>
      <a href="#">Cara Sewa</a>

       <!-- Link keranjang (BARU) -->
      <a href="{{ route('keranjang') }}">
        Keranjang
        @if (array_sum(session('keranjang', [])) > 0)
          ({{ array_sum(session('keranjang', [])) }})
        @endif
      </a>

      @auth
      <a href="{{ route('pesanan') }}">Pesanan Saya</a>
        <!-- <a href="#">Pesanan Saya</a> -->
        <span class="halo">Halo, {{ auth()->user()->nama_lengkap }}</span>
        <form action="{{ route('logout') }}" method="POST" class="form-keluar">
          @csrf
          <button class="btn btn-green" type="submit">Keluar</button>
        </form>
      @else
        <a class="btn btn-green" href="{{ route('login') }}">Masuk</a>
      @endauth
    </nav>
  </div>
</header>
