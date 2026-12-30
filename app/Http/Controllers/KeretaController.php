<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kereta;

class KeretaController extends Controller
{
    public function index()
    {
        $kereta = Kereta::all();
        return view('kereta', compact('kereta'));
    }

    public function create()
    {
        return view('kereta.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kereta' => 'required|string|max:255',
        ]);

        // Check if the nama_kereta already exists
        if (Kereta::where('nama_kereta', $request->nama_kereta)->exists()) {
            return redirect()->back()->withInput()->with('error', 'Nama kereta sudah ada dalam database.');
        }

        try {
            Kereta::create($request->all());
            return redirect()->route('kereta.index')->with('success', 'Kereta berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan kereta: ' . $e->getMessage());
        }
    }


    public function edit(Kereta $kereta)
    {
        return view('kereta.edit', compact('kereta'));
    }

    public function update(Request $request, Kereta $kereta)
    {
        $request->validate([
            'nama_kereta' => 'required|string|max:255|unique:kereta,nama_kereta,' . $kereta->id,
          ]);

        // Check if the nama_kereta already exists
        if (Kereta::where('nama_kereta', $request->nama_kereta)->exists()) {
            return redirect()->back()->withInput()->with('error', 'Nama kereta sudah ada dalam database.');
        }

        try {
            $kereta->update($request->all());
            return redirect()->route('kereta.index')
                ->with('success', 'Kereta berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kereta: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $kereta = Kereta::findOrFail($id);

        // Check if there are related rute_kereta records
        if ($kereta->ruteKereta()->exists()) {
            return back()->with('error', 'Tidak dapat dihapus karena kereta ini digunakan di rute kereta.');
        }

        $kereta->delete();
        return back()->with('success', 'Kereta berhasil dihapus.');
    }
}
