@extends('layouts.dashboard')

@section('content')
    <h2>Riwayat Penjualan (History)</h2>

    <div class="mb-3">
        <a href="{{ url('history/create') }}" class="btn btn-primary">Tambah History Manual</a>
        <a href="{{ url('history/cetak') }}" target="_blank" class="btn btn-success">Cetak Laporan Penjualan</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Menu</th>
                <th>Porsi Terjual</th>
                <th>Total Pendapatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
            <tr>
                <td>{{ date('d-m-Y', strtotime($row->tanggal)) }}</td>
                <td>{{ $row->menu->menu_nama ?? 'Menu Tidak Ada' }}</td>
                <td>{{ $row->jumlah_terjual }}</td>
                <td>Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ url('history/' . $row->history_id . '/edit') }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ url('history/' . $row->history_id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data history ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection