<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use Illuminate\Http\Request;

class LoketController extends Controller
{
    public function index()
    {
        $lokets = Loket::all();
        return view('home.lokets', compact('lokets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:teller,cs',
        ]);

        Loket::create([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Loket berhasil ditambahkan.');
    }

    public function update(Request $request, Loket $loket)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|in:teller,cs',
        ]);

        $loket->update([
            'nama' => $request->nama,
            'kategori' => $request->kategori,
            'is_active' => $request->has('is_active'),
        ]);

        return back()->with('success', 'Loket berhasil diperbarui.');
    }

    public function destroy(Loket $loket)
    {
        $loket->delete();
        return back()->with('success', 'Loket berhasil dihapus.');
    }

    public function toggle(Loket $loket)
    {
        $loket->is_active = !$loket->is_active;
        $loket->save();

        return back()->with('success', 'Status loket berhasil diubah.');
    }
}