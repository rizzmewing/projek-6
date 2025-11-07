@extends('layouts.pegawai')

@section('pegawai-content')
<h3>Buat Transaksi</h3>

<form method="POST" action="{{ route('pegawai.transaksi.store') }}">
  @csrf

  <div id="items-container">
    <div class="row mb-2 item-row">
      <div class="col-md-6">
        <select name="items[0][menu_id]" class="form-select" required>
          <option value="">-- Pilih Menu --</option>
          @foreach($menus as $m)
            <option value="{{ $m->id }}" data-harga="{{ $m->harga }}">{{ $m->nama }} (Rp {{ number_format($m->harga,0,',','.') }}) - stok: {{ $m->stok }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3">
        <input type="number" name="items[0][qty]" class="form-control" min="1" value="1" required>
      </div>
      <div class="col-md-3">
        <button type="button" class="btn btn-danger btn-sm remove-item">Hapus</button>
      </div>
    </div>
  </div>

  <div class="mb-3">
    <button type="button" id="add-item" class="btn btn-secondary btn-sm">Tambah Item</button>
  </div>

  <button class="btn btn-primary">Simpan Transaksi</button>
</form>

@push('scripts')
<script>
  let idx = 1;
  document.getElementById('add-item').addEventListener('click', function(){
    const container = document.getElementById('items-container');
    const row = document.querySelector('.item-row').cloneNode(true);
    row.querySelectorAll('select,input').forEach(el => {
      if (el.tagName === 'SELECT') el.selectedIndex = 0;
      else if (el.type === 'number') el.value = 1;
    });
    row.querySelectorAll('[name]').forEach(el=>{
      el.name = el.name.replace(/\d+/, idx);
    });
    container.appendChild(row);
    idx++;
  });

  document.getElementById('items-container').addEventListener('click', function(e){
    if (e.target.classList.contains('remove-item')) {
      const rows = document.querySelectorAll('.item-row');
      if (rows.length > 1) {
        e.target.closest('.item-row').remove();
      } else {
        alert('Minimal 1 item.');
      }
    }
  });
</script>
@endpush
@endsection
