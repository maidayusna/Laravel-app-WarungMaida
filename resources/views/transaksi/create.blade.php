@extends('layouts.dashboard')

@section('content')
    <h2>Input Transaksi Baru</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ url('transaksi') }}">
                @csrf
<div class="mb-3">
    <label for="menu_id" class="form-label fw-bold">Pilih Menu</label>
    <select class="form-control" name="menu_id" id="menu_id" required>
        <option value="">-- Pilih Menu --</option>
        @foreach($menus as $menu)
            <option value="{{ $menu->menu_id }}">
                {{ $menu->menu_nama }} (Rp {{ number_format($menu->harga, 0, ',', '.') }})
            </option>
        @endforeach
    </select>
</div>
                <div class="mb-3">
                    <label for="jumlah" class="form-label fw-bold">Jumlah Porsi</label>
                    <input type="number" class="form-control" name="jumlah" id="jumlah" min="1" value="1" required>
                </div>
                <div class="mb-3">
                    <label for="metode_pembayaran" class="form-label fw-bold">Metode Pembayaran</label>
                    <select class="form-control" name="metode_pembayaran" id="metode_pembayaran" required>
                        <option value="Tunai">Tunai</option>
                        <option value="QRIS">QRIS</option>
                        <option value="Transfer">Transfer</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">Proses Transaksi</button>
                <a href="{{ url('transaksi') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection