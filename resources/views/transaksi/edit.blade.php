@extends('layouts.dashboard')

@section('content')
    <h2>Edit Transaksi</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ url('transaksi/' . $row->transaksi_id) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="menu_id" class="form-label fw-bold">Pilih Menu</label>
                    <select class="form-control" name="menu_id" id="menu_id" required>
                        <option value="">-- Pilih Menu --</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->menu_id }}" 
                                {{ $row->menu_id == $menu->menu_id ? 'selected' : '' }}>
                                {{ $menu->menu_nama }} (Rp {{ number_format($menu->harga, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jumlah" class="form-label fw-bold">Jumlah Porsi</label>
                    <input type="number" class="form-control" name="jumlah" id="jumlah" 
                        min="1" value="{{ $row->jumlah }}" required>
                </div>

                <div class="mb-3">
                    <label for="metode_pembayaran" class="form-label fw-bold">Metode Pembayaran</label>
                    <select class="form-control" name="metode_pembayaran" id="metode_pembayaran" required>
                        <option value="Tunai" {{ $row->metode_pembayaran == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="QRIS" {{ $row->metode_pembayaran == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                        <option value="Transfer" {{ $row->metode_pembayaran == 'Transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">Update Transaksi</button>
                <a href="{{ url('transaksi') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection