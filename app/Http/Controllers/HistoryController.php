<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\History;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = History::all();
        return view('history.index', compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     */
public function create()
{
    $menus = \App\Models\Menu::all(); 
    return view('history.create', compact('menus'));
}

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {

        $menu = \App\Models\Menu::findOrFail($request->menu_id);

        $total_hitung = $menu->harga * $request->jumlah_terjual;


        History::create([
            'menu_id'        => $request->menu_id,
            'jumlah_terjual' => $request->jumlah_terjual,
            'total_harga'    => $total_hitung, 
            'tanggal'        => $request->tanggal,
        ]);

        return redirect('/history')->with('success', 'Data berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $row = History::findOrFail($id);
        $menus = \App\Models\Menu::all(); 
        return view('history.edit', compact('row', 'menus'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, string $id)
{
    $menu = \App\Models\Menu::findOrFail($request->menu_id);

    // Hitung ulang berdasarkan harga menu terbaru x jumlah yang diinput
    $total_hitung = $menu->harga * $request->jumlah_terjual;
    
    $row = History::findOrFail($id);
    
    $row->update([
        'menu_id'        => $request->menu_id,
        'jumlah_terjual' => $request->jumlah_terjual,
        'total_harga'    => $total_hitung, // GUNAKAN VARIABEL INI, BUKAN $request->total_harga
        'tanggal'        => $request->tanggal,
    ]);

    return redirect('/history')->with('success', 'Data history berhasil diperbarui!');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = History::findOrFail($id);
        $row->delete();

        return redirect('/history')->with('success', 'Data history berhasil dihapus!');
    }

    public function cetak()
    {
    $rows = History::with('menu')->get();
    return view('history.cetak', compact('rows'));
    }


}
