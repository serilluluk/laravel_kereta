<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RuteKereta;
use App\Models\Kereta;
use App\Models\Stasiun;

class RuteKeretaController extends Controller
{
    public function index(Request $request)
    {
        $query = RuteKereta::query();

        if ($request->has('search')) {
            $searchTerm = $request->input('search');
            $query->where(function ($q) use ($searchTerm) {
                $q->whereHas('stasiun', function ($subquery) use ($searchTerm) {
                    $subquery->where('nama_stasiun', 'like', '%' . $searchTerm . '%');
                })->orWhereHas('kereta', function ($subquery) use ($searchTerm) {
                    $subquery->where('nama_kereta', 'like', '%' . $searchTerm . '%');
                });
            });
        }

        $rute_kereta = $query->with('kereta','stasiun')->get();
        $kereta = Kereta::all();
        $stasiun = Stasiun::all();

        // Show error message if no results found
        if ($request->has('search') && $query->count() === 0) {
            return redirect()->route('rute_kereta.index')->with('error', 'Data tidak ditemukan.');
        }

        return view('rute_kereta', compact('rute_kereta', 'kereta', 'stasiun'));
    }

    public function create()
    {
        $kereta = Kereta::all();
        return view('rute_kereta.create', compact('kereta'));
        
        $stasiun = Stasiun::all();
        return view('rute_kereta.create', compact('stasiun'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kereta_id' => 'required|exists:kereta,id',
            'stasiun_id' => 'required|exists:kereta,id',
            'waktu_keberangkatan' => 'required|date_format:Y-m-d\TH:i',
            'waktu_kedatangan' => 'required|date_format:Y-m-d\TH:i',
        ]);

        try {
            RuteKereta::create($request->all());
            return redirect()->route('rute_kereta.index')
                ->with('success', 'Rute Kereta berhasil ditambahkan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan rute kereta: ' . $e->getMessage());
        }
    }

    public function edit(RuteKereta $rute_kereta)
    {
        $kereta = Kereta::all();
        return view('rute_kereta.edit', compact('rute_kereta', 'kereta'));

        $stasiun = Stasiun::all();
        return view('rute_kereta.edit', compact('rute_kereta', 'stasiun'));
    }

    public function update(Request $request, RuteKereta $rute_kereta)
    {
        $request->validate([
            'kereta_id' => 'exists:kereta,id',
            'stasiun_id' =>'exists:stasiun,id',
            'waktu_keberangkatan' => 'required|date_format:Y-m-d\TH:i',
            'waktu_kedatangan' => 'required|date_format:Y-m-d\TH:i',
        ]);

        try {
            $rute_kereta->update($request->all());
            return redirect()->route('rute_kereta.index')
                ->with('success', 'Rute Kereta berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui rute kereta: ' . $e->getMessage());
        }
    }

    public function destroy(RuteKereta $rute_kereta)
    {
        try {
            $rute_kereta->delete();
            return redirect()->route('rute_kereta.index')
                ->with('success', 'Rute Kereta berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus rute kereta: ' . $e->getMessage());
        }
    }
}
