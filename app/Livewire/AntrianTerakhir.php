<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Antrian;

class AntrianTerakhir extends Component
{
    public $antrianTerakhir;

    public function render()
    {
        // Ambil antrian terbaru yang sedang dipanggil
        $this->antrianTerakhir = Antrian::with('loket')
            ->where('status', 'dipanggil')
            ->orderBy('updated_at', 'desc')
            ->first();

        return view('livewire.antrian-terakhir');
    }

    public function panggilUlang(): void
    {
        if ($this->antrianTerakhir && $this->antrianTerakhir->loket) {
            $this->dispatch(
                'panggilUlang',
                nomor: $this->antrianTerakhir->nomor,
                loket: $this->antrianTerakhir->loket->nama
            );
        }
    }
}
