@extends('layouts.dashboard')

@section('content')
    <h2>Edit Riwayat Penjualan</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ url('history/'.$row->history_id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="menu_id" class="form-label fw-bold">Menu</label>
                    <select class="form-control" name="menu_id" id="menu_id" required>
                        @foreach($menus as $menu)
                            <option value="{{ $menu->menu_id }}" {{ $row->menu_id == $menu->menu_id ? 'selected' : '' }}>
                                {{ $menu->menu_nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="jumlah_terjual" class="form-label fw-bold">Jumlah Terjual</label>
                    <input type="number" class="form-control" name="jumlah_terjual" id="jumlah_terjual" value="{{$row->jumlah_terjual}}" required>
                  <small class="text-muted">*Sistem akan menghitung total harga otomatis berdasarkan harga menu.</small>
                </div>
                <div class="mb-3">
                    <label for="tanggal" class="form-label fw-bold">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" id="tanggal" value="{{$row->tanggal}}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update History</button>
                <a href="{{ url('history') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection