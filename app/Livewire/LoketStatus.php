<?php

namespace App\Livewire;

use App\Models\Loket;
use App\Models\Antrian;
use Livewire\Component;

class LoketStatus extends Component
{
    public $highlightedLoketId;

    public function render()
    {
        $loketCs = [];
        $loketTeller = [];
        $today = now()->toDateString();

        // Ambil semua loket CS
        $csLokets = Loket::where('kategori', 'cs')->get();
        foreach ($csLokets as $loket) {
            $loketCs[$loket->id] = Antrian::where('loket_id', $loket->id)
                ->where('status', 'dipanggil')
                ->whereDate('created_at', $today)
                ->latest()
                ->first();
        }

        // Ambil semua loket Teller
        $tellerLokets = Loket::where('kategori', 'teller')->get();
        foreach ($tellerLokets as $loket) {
            $loketTeller[$loket->id] = Antrian::where('loket_id', $loket->id)
                ->where('status', 'dipanggil')
                ->whereDate('created_at', $today)
                ->latest()
                ->first();
        }

        // // Cari teller yang statusnya 'dipanggil' terbaru
        // $antrianTellerDipanggil = Antrian::whereHas('loket', function ($q) {
        //     $q->where('kategori', 'teller');
        // })
        //     ->where('status', 'dipanggil')
        //     ->latest()
        //     ->first();

        // $this->highlightedLoketId = $antrianTellerDipanggil?->loket_id;

        // Ambil antrian terakhir yang dipanggil untuk kategori teller
        $antrianTellerBerikutnya = Antrian::whereHas('loket', function ($q) {
            $q->where('kategori', 'teller');
        })
            ->where('status', 'dipanggil')
            ->whereDate('created_at', $today)
            ->latest('created_at')
            ->first();

        // Ambil antrian terakhir yang dipanggil untuk kategori cs
        $antrianCsBerikutnya = Antrian::whereHas('loket', function ($q) {
            $q->where('kategori', 'cs');
        })
            ->where('status', 'dipanggil')
            ->whereDate('created_at', $today)
            ->latest('created_at')
            ->first();

        return view('livewire.loket-status', [
            'loketCs' => $loketCs,
            'loketTeller' => $loketTeller,
            'antrianTellerBerikutnya' => $antrianTellerBerikutnya,
            'antrianCsBerikutnya' => $antrianCsBerikutnya,
            // 'highlightedLoketId' => $this->highlightedLoketId,
        ]);
    }
}