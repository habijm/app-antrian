<?php

namespace App\Http\Controllers;

use App\Models\Loket;
use App\Models\Antrian;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    // Halaman Guest (Customer)
    public function guest()
    {
        $antrian = Antrian::orderBy('id', 'desc')->get();
        return view('home.guest', compact('antrian'));
    }

    // Halaman Admin
    public function admin()
    {
        $antrian = Antrian::orderBy('id', 'desc')->get();
        $lokets  = Loket::all();

        $antrianTerakhir = Antrian::where('status', 'dipanggil')->latest('updated_at')->first();
        $antrianBerikutnya = Antrian::where('status', 'menunggu')->orderBy('id', 'asc')->first();

        // Ambil selected loket dari request atau session
        $selectedLoketId = request('loket_id') ?? session('loket_id');
        $antrianBerikutnyaLoket = null;
        if ($selectedLoketId) {
            $antrianBerikutnyaLoket = Antrian::where('loket_id', $selectedLoketId)
                ->where('status', 'menunggu')
                ->orderBy('id', 'asc')
                ->first();
        }

        return view('home.admin', compact('antrian', 'lokets', 'antrianTerakhir', 'antrianBerikutnya', 'antrianBerikutnyaLoket', 'selectedLoketId'));
    }

    // Ambil nomor antrian
    public function store(Request $request)
    {
        $request->validate([
            'kategori' => 'required|in:teller,cs',
        ]);

        // Cari loket aktif
        $loket = Loket::where('kategori', $request->kategori)
            ->where('is_active', true)
            ->first();

        if (!$loket) {
            return back()->with('error', 'Tidak ada loket aktif untuk kategori ini.');
        }

        $prefix = $request->kategori === 'teller' ? 'T' : 'C';


        // Cari nomor terakhir untuk kategori prefix HANYA untuk hari ini
        $today = now()->toDateString();
        $last = Antrian::where('nomor', 'like', $prefix . '%')
            ->whereDate('created_at', $today)
            ->latest('id')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->nomor, 1);
        } else {
            $lastNumber = 0;
        }

        $nextNumber = $lastNumber + 1;

        $nomor = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $antrian = Antrian::create([
            'nomor'    => $nomor,
            'status'   => 'menunggu',
            'loket_id' => $loket->id,
        ]);

        return redirect()->back()->with('success', $nomor);
    }




    // Panggil antrian (admin)
    public function panggil($id, $loketId)
    {
        $antrian = Antrian::findOrFail($id);

        $loket = Loket::findOrFail($loketId);

        $antrian->status = 'dipanggil';
        $antrian->loket_id = $loket->id;
        $antrian->save();

        return redirect()->back()->with([
            'panggil' => $antrian->nomor,
            'loket'   => $loket->nama, // supaya di speaker keluar "Loket 1"
        ]);
    }

    public function daftarantrian()
    {
        return view('home.daftarantrian');
    }
}