@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Riwayat Penjualan</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ url('history') }}">
                @csrf
                
                <div class="mb-3">
                    <label for="menu_id" class="form-label fw-bold">Pilih Menu</label>
                    <select class="form-control" name="menu_id" id="menu_id" required>
                        <option value="">-- Pilih Menu --</option>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->menu_id }}">
                                {{ $menu->menu_nama }} (Rp {{ number_format($menu->harga) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jumlah_terjual" class="form-label fw-bold">Jumlah Terjual (Porsi)</label>
                    <input type="number" class="form-control" name="jumlah_terjual" id="jumlah_terjual" placeholder="Contoh: 5" required>
                    <small class="text-muted">*Sistem akan menghitung total harga otomatis berdasarkan harga menu.</small>
                </div>

                <div class="mb-3">
                    <label for="tanggal" class="form-label fw-bold">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" id="tanggal" value="{{ date('Y-m-d') }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan History</button>
                <a href="{{ url('history') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection