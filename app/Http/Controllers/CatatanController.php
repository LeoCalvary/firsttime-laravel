<?php

namespace App\Http\Controllers;

use App\Models\Catatan;
use Illuminate\Http\Request;

class CatatanController extends Controller
{
    // Tampilkan semua catatan
    public function index()
    {
        $catatans = Catatan::all();
        return view('catatan.index', compact('catatans'));
    }

    // Form tambah
    public function create()
    {
        return view('catatan.create');
    }

    // Simpan catatan baru
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required'
        ]);

        Catatan::create($request->all());

        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil dibuat!');
    }

    // Form edit
    public function edit($id)
    {
        $catatan = Catatan::findOrFail($id);
        return view('catatan.edit', compact('catatan'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required'
        ]);

        $catatan = Catatan::findOrFail($id);
        $catatan->update($request->all());

        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil diupdate!');
    }

    // Hapus data
    public function destroy($id)
    {
        $catatan = Catatan::findOrFail($id);
        $catatan->delete();

        return redirect()->route('catatan.index')->with('success', 'Catatan berhasil dihapus!');
    }
}