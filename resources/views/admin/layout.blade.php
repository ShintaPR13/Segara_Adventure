<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('judul') | Segara Adventure</title>
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body>
<div class="app">
  @include('admin.partials.sidebar', ['aktif' => $aktif ?? ''])
  <div class="isi">
    @include('admin.partials.topbar', ['q' => $q ?? ''])
    <main class="konten">
      @yield('konten')
      <footer class="kaki">Segara Adventure · Panel admin penyewaan outdoor dan camping</footer>
    </main>
  </div>
</div>
@stack('skrip')
</body>
</html>
