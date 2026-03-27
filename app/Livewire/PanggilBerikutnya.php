<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Antrian;
use App\Models\Loket;

class PanggilBerikutnya extends Component
{
    public $selectedLoketId;

    public function render()
    {
        return view('livewire.panggil-berikutnya', [
            'antrianBerikutnya' => Antrian::where('status', 'menunggu')
                ->orderBy('created_at')
                ->first(),
            'lokets' => Loket::where('is_active', true)->get(),
        ]);
    }

    public function panggil()
    {
        $antrian = Antrian::where('status', 'menunggu')->orderBy('created_at')->first();

        if (!$this->selectedLoketId || !$antrian) {
            session()->flash('message', '❌ Data tidak valid');
            return;
        }

        $antrian->update([
            'status' => 'dipanggil',
            'loket_id' => $this->selectedLoketId,
        ]);

        $loketNama = $antrian->loket?->nama ?? '';

        // Dispatch dengan 2 tahap: sebelum & sesudah
        $this->dispatch(
            'playSound',
            nomor: $antrian->nomor,
            loket: $loketNama
        );

        session()->flash('message', "✅ Antrian {$antrian->nomor} dipanggil ke loket {$loketNama}");
        $this->selectedLoketId = null;
    }
}