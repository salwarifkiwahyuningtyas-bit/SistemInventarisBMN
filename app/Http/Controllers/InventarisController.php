<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    // Menampilkan semua data inventaris
    public function index()
    {
        $inventaris = Inventaris::all();

        return view('inventaris', [
            'dataInventaris' => $inventaris
        ]);
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('tambah_inventaris');
    }

    // Menyimpan data
    public function store(Request $request)
    {
        $validatedData = $request->validate([

            'kode_aset' => 'required|max:5|unique:inventaris,kode_aset',

            'nama_barang' => 'required|min:3|max:100',

            'kategori' => 'required',

            'lokasi' => 'required',

            'tanggal_diterima' => 'required|date',

            'kondisi' => 'required'
        ]);

        Inventaris::create($validatedData);

        return redirect('/inventaris')
            ->with('success', 'Data inventaris berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $inventaris = Inventaris::findOrFail($id);

        return view('edit_inventaris', [
            'inventaris' => $inventaris
        ]);
    }

    // Update data inventaris
    public function update(Request $request, $id)
    {
        $inventaris = Inventaris::findOrFail($id);

        $validatedData = $request->validate([

            'kode_aset' => 'required|max:5|unique:inventaris,kode_aset,' . $inventaris->id,

            'nama_barang' => 'required|min:3|max:100',

            'kategori' => 'required',

            'lokasi' => 'required',

            'tanggal_diterima' => 'required|date',

            'kondisi' => 'required'
        ]);

        $inventaris->update($validatedData);

        return redirect('/inventaris')
            ->with('success', 'Data inventaris berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy($id)
    {
        $inventaris = Inventaris::findOrFail($id);

        $inventaris->delete();

        return redirect('/inventaris')
            ->with('success', 'Data inventaris berhasil dihapus!');
    }
}