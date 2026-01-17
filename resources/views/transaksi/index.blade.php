@extends('layouts.dashboard')

@section('content')
    <h2>Data Transaksi Penjualan</h2>

    <div class="mb-3">
        <a href="{{ url('transaksi/create') }}" class="btn btn-primary">Input Transaksi Baru</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Metode</th>
                <th>Qty</th>
                <th>Total Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->menu->menu_nama ?? 'Menu Dihapus' }}</td>
                <td>{{ $row->metode_pembayaran }}</td>
                <td>{{ $row->jumlah }}</td>
                <td>Rp {{ number_format($row->total_bayar, 0, ',', '.') }}</td>
                <td>
                    <a href="{{ url('transaksi/' . $row->transaksi_id . '/cetak_nota') }}" target="_blank" class="btn btn-info btn-sm">Nota</a>
                    <a href="{{ url('transaksi/' . $row->transaksi_id . '/edit') }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ url('transaksi/' . $row->transaksi_id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Batalkan transaksi ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection