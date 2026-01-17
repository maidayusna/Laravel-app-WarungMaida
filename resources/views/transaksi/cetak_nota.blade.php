<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota Transaksi #{{ $row->transaksi_id }}</title>
    <style>
        /* Ukuran Struk Kasir (Thermal Paper 80mm) */
        @page { size: 80mm 200mm; margin: 0; }
        body { 
            font-family: 'Courier New', Courier, monospace; 
            width: 70mm; 
            margin: 0 auto; 
            padding: 10px; 
            font-size: 12px;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
        .bold { font-weight: bold; }
        table { width: 100%; border-collapse: collapse; }
        .no-print { margin-top: 20px; }
        
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="text-center">
        <h3 style="margin: 0;">WARUNG KITA</h3>
        <p style="margin: 0;">Jl. Kemenangan No. 99, Medan</p>
        <p style="margin: 0;">Telp: 0812-3456-7890</p>
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <td>ID: #{{ $row->transaksi_id }}</td>
            <td class="text-right">{{ date('d/m/y H:i', strtotime($row->tanggal_transaksi)) }}</td>
        </tr>
        <tr>
            <td colspan="2">Kasir: {{ Auth::user()->name ?? 'Staff' }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td colspan="2" class="bold">{{ $row->menu->menu_nama ?? 'Menu' }}</td>
        </tr>
        <tr>
            <td>{{ $row->jumlah }} x Rp {{ number_format($row->harga_satuan, 0, ',', '.') }}</td>
            <td class="text-right">Rp {{ number_format($row->total_bayar, 0, ',', '.') }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr class="bold">
            <td>TOTAL</td>
            <td class="text-right">Rp {{ number_format($row->total_bayar, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Metode</td>
            <td class="text-right">{{ $row->metode_pembayaran }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <div class="text-center">
        <p>LUNAS</p>
        <p>*** Terima Kasih ***</p>
        <p>Selamat Menikmati!</p>
    </div>

    <div class="no-print text-center">
        <hr>
        <button onclick="window.print()" style="cursor:pointer; padding: 5px 15px;">Cetak Nota</button>
        <a href="{{ url('transaksi') }}" style="text-decoration: none; display: inline-block; padding: 5px 15px; background: #eee; color: #000;