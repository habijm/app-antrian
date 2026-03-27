<?php

namespace App\Livewire;

use App\Models\Antrian;
use Livewire\Component;

class DaftarAntrian extends Component
{
  
     protected $listeners = ['antrianUpdated' => '$refresh']; // auto refresh jika event dipanggil

    public function render()
    {
        $antrian = Antrian::latest()->get();
        $lokets = \App\Models\Loket::all(); // pastikan model Loket sudah ada
        return view('livewire.daftar-antrian', [
            'antrian' => $antrian,
            'lokets' => $lokets
        ]);
    }
}