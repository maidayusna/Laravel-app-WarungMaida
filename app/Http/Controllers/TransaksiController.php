<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Menu;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $rows = Transaksi::with('menu')->orderBy('tanggal_transaksi', 'desc')->get();
        return view('transaksi.index', compact('rows'));
    }

public function create()
    {
        $menus = Menu::all();
        
        // Mengambil daftar sambal yang unik dari tabel menu
        $sambals = Menu::select('jenis_sambal')
                    ->whereNotNull('jenis_sambal')
                    ->distinct()
                    ->get();

        return view('transaksi.create', compact('menus', 'sambals'));
    }

public function store(Request $request)
    {
        $menu = Menu::findOrFail($request->menu_id);

        Transaksi::create([
            'menu_id'           => $request->menu_id,
            'jumlah'            => $request->jumlah,
            'harga_satuan'      => $menu->harga,
            'metode_pembayaran' => $request->metode_pembayaran,
            'tanggal_transaksi' => now(),
        ]);

        return redirect('/transaksi')->with('success', 'Transaksi Berhasil Disimpan');
    }
    public function show(string $id)
    {
        //
    }


public function edit(string $id)
    {
        $row = Transaksi::findOrFail($id);
        $menus = Menu::all();
        
        // Variabel $sambals dihapus agar tidak menyebabkan error "Undefined variable"
        return view('transaksi.edit', compact('row', 'menus'));
    }

public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($request->menu_id);
        $transaksi = Transaksi::findOrFail($id);

        $transaksi->update([
            'menu_id'           => $request->menu_id,
            'jumlah'            => $request->jumlah,
            'harga_satuan'      => $menu->harga,
            'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        return redirect('/transaksi')->with('success', 'Transaksi Berhasil Diupdate!');
    }

        public function destroy(string $id)
    {
        $row = Transaksi::findOrFail($id);
        $row->delete();

        return redirect('/transaksi')->with('success', 'Data transaksi berhasil dihapus!');
    }

    public function cetak_nota(string $id)
    {
        $row = Transaksi::with('menu')->findOrFail($id);
        return view('transaksi.cetak_nota', compact('row'));
    }
}