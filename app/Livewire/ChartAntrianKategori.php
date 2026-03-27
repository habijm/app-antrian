<?php

namespace App\Livewire;

use Livewire\Component;

class ChartAntrianKategori extends Component
{
    public function render()
    {
        // Data chart: jumlah antrian per hari (7 hari terakhir) per kategori
        $days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $days->push(now()->subDays($i)->format('Y-m-d'));
        }

        $chartCategories = $days->map(function($d) { return $d; });
        $chartTeller = $days->map(function($d) {
            return \App\Models\Antrian::whereDate('created_at', $d)->whereHas('loket', function($q){ $q->where('kategori', 'teller'); })->count();
        });
        $chartCs = $days->map(function($d) {
            return \App\Models\Antrian::whereDate('created_at', $d)->whereHas('loket', function($q){ $q->where('kategori', 'cs'); })->count();
        });

        return view('livewire.chart-antrian-kategori', [
            'chartCategories' => $chartCategories,
            'chartTeller' => $chartTeller,
            'chartCs' => $chartCs,
        ]);
    }
}