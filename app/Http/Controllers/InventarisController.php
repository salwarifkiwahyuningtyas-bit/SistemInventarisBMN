<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;
use App\Models\Ruangan;

class InventarisController extends Controller
{
    // Menampilkan semua data inventaris
    public function index()
    {
        $inventaris = Inventaris::with('ruangan')->get();

        return view('inventaris', [
            'dataInventaris' => $inventaris
        ]);
    }

    // Menampilkan form tambah data
    public function create()
    {
        $ruangans = Ruangan::all();

        return view('tambah_inventaris', [
            'ruangans' => $ruangans
        ]);
    }

    // Menyimpan data
    public function store(Request $request)
    {
        $validatedData = $request->validate([

            'kode_aset' => 'required|max:5|unique:inventaris,kode_aset',

            'nama_barang' => 'required|min:3|max:100',

            'kategori' => 'required',

            'ruangan_id' => 'required',

            'tanggal_diterima' => 'required|date',

            'kondisi' => 'required',

            'foto_aset' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto_aset')) {

            $validatedData['foto_aset'] =
                $request->file('foto_aset')
                        ->store('foto_aset', 'public');
        }

        Inventaris::create($validatedData);

        return redirect('/inventaris')
            ->with('success', 'Data inventaris berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $inventaris = Inventaris::findOrFail($id);

        $ruangans = Ruangan::all();

        return view('edit_inventaris', [
            'inventaris' => $inventaris,
            'ruangans' => $ruangans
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

            'ruangan_id' => 'required',

            'tanggal_diterima' => 'required|date',

            'kondisi' => 'required',

            'foto_aset' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto_aset')) {

            $validatedData['foto_aset'] =
                $request->file('foto_aset')
                        ->store('foto_aset', 'public');
        }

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