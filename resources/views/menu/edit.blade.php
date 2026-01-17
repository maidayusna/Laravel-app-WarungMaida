@extends('layouts.dashboard')

@section('content')
    <h2>Edit Menu</h2>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ url('menu/'.$row->menu_id) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="menu_nama" class="form-label fw-bold">Nama Menu</label>
                    <input type="text" class="form-control" name="menu_nama" id="menu_nama" value="{{$row->menu_nama}}" required>
                </div>
                <div class="mb-3">
                    <label for="jenis_sambal" class="form-label fw-bold">Jenis Sambal</label>
                    <input type="text" class="form-control" name="jenis_sambal" id="jenis_sambal" value="{{$row->jenis_sambal}}">
                </div>
                <div class="mb-3">
                    <label for="tambahan" class="form-label fw-bold">Tambahan</label>
                    <input type="text" class="form-control" name="tambahan" id="tambahan" value="{{$row->tambahan}}">
                </div>
                <div class="mb-3">
                    <label for="harga" class="form-label fw-bold">Harga</label>
                    <input type="number" class="form-control" name="harga" id="harga" value="{{$row->harga}}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Menu</button>
                <a href="{{ url('menu') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection