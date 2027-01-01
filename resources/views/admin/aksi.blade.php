<div class="aksi-grup">
  @foreach (\App\Http\Controllers\Admin\DashboardController::ALUR[$b->status] ?? [] as $ke => $label)
    <form action="{{ route('admin.pesanan.status', $b) }}" method="POST"
          @if ($ke === 'dibatalkan') onsubmit="return confirm('Batalkan pesanan {{ $b->kode }}?')" @endif>
      @csrf @method('PATCH')
      <input type="hidden" name="status" value="{{ $ke }}">
      <button type="submit" class="{{ $ke === 'dibatalkan' ? 'btn-teks bahaya' : 'btn-sm' }}">{{ $label }}</button>
    </form>
  @endforeach
</div>
