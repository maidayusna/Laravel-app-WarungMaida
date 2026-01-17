@extends('layouts.dashboard')

@section('content')
    <h2>Tambah Menu Baru</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ url('menu') }}">
                @csrf
                <div class="mb-3">
                    <label for="menu_nama" class="form-label fw-bold">Nama Menu</label>
                    <input type="text" class="form-control" name="menu_nama" id="menu_nama" placeholder="Contoh: Ayam Bakar" required>
                </div>
                <div class="mb-3">
                    <label for="jenis_sambal" class="form-label fw-bold">Jenis Sambal</label>
                    <input type="text" class="form-control" name="jenis_sambal" id="jenis_sambal" placeholder="Contoh: Sambal Terasi">
                </div>
                <div class="mb-3">
                    <label for="tambahan" class="form-label fw-bold">Tambahan</label>
                    <input type="text" class="form-control" name="tambahan" id="tambahan" placeholder="Contoh: Nasi + Lalapan">
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label fw-bold">Harga (Rp)</label>
                    <input type="number" class="form-control" name="harga" id="harga" required>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Menu</button>
                <a href="{{ url('menu') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
@endsection