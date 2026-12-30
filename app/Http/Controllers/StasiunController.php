<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stasiun;

class StasiunController extends Controller
{
    public function index()
    {
        $stasiun = Stasiun::all();
        return view('stasiun', compact('stasiun'));
    }

    public function create()
    {
        return view('stasiun.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_stasiun' => 'required|string|max:255',
        ]);

        // Check if the nama_kereta already exists
        if (Stasiun::where('nama_stasiun', $request->nama_stasiun)->exists()) {
            return redirect()->back()->withInput()->with('error', 'Nama stasiun sudah ada dalam database.');
        }

        try {
            Stasiun::create($request->all());
            return redirect()->route('stasiun.index')->with('success', 'Stasiun berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan stasiun: ' . $e->getMessage());
        }
    }


    public function edit(Stasiun $stasiun)
    {
        return view('stasiun.edit', compact('stasiun'));
    }

    public function update(Request $request, Stasiun $stasiun)
    {
        $request->validate([
            'nama_stasiun' => 'required|string|max:255|unique:stasiun,nama_stasiun,' . $stasiun->id,
          ]);

        // Check if the nama_kereta already exists
        if (Stasiun::where('nama_stasiun', $request->nama_stasiun)->exists()) {
            return redirect()->back()->withInput()->with('error', 'Nama stasiun sudah ada dalam database.');
        }

        try {
            $stasiun->update($request->all());
            return redirect()->route('stasiun.index')
                ->with('success', 'stasiun berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui stasiun: ' . $e->getMessage());
        }
    }
    public function destroy($id)
    {
        $stasiun = Stasiun::findOrFail($id);

        // Check if there are related rute_kereta records
        if ($stasiun->ruteKereta()->exists()) {
            return back()->with('error', 'Tidak dapat dihapus karena stasiun ini digunakan di rute kereta.');
        }

        $stasiun->delete();
        return back()->with('success', 'Stasiun berhasil dihapus.');
    }
}
