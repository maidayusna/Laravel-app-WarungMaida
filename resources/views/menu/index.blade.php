@extends('layouts.dashboard')

@section('content')
    <h2>Daftar Menu Makanan</h2>

    <div class="mb-3">
        <a href="{{ url('menu/create') }}" class="btn btn-primary">Tambah Menu Baru</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th> <th>Nama Menu</th>
                <th>Jenis Sambal</th>
                <th>Tambahan</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
            <tr>
                <td>{{ $loop->iteration }}</td> 
                
                <td>{{ $row->menu_nama }}</td>
                <td>{{ $row->jenis_sambal }}</td>
                <td>{{ $row->tambahan }}</td>
                <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ url('menu/' . $row->menu_id . '/edit') }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ url('menu/' . $row->menu_id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus menu ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection