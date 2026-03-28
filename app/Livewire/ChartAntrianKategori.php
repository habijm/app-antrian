<?php

namespace App\Livewire;

use Livewire\Attributes\Url;
use Livewire\Component;

class ChartAntrianKategori extends Component
{
    #[Url(as: 'bulan')]
    public $selectedMonth;

    public function mount()
    {
        $this->selectedMonth = $this->selectedMonth ?: now()->format('Y-m');
    }

    public function render()
    {
        $months = collect();

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months->push([
                'value' => $date->format('Y-m'),
                'label' => $date->translatedFormat('F Y'),
            ]);
        }

        if (!$months->pluck('value')->contains($this->selectedMonth)) {
            $this->selectedMonth = now()->format('Y-m');
        }

        $chartData = $this->getChartData($this->selectedMonth, $months);

        return view('livewire.chart-antrian-kategori', [
            'months' => $months,
            'selectedMonth' => $this->selectedMonth,
            'selectedMonthLabel' => $chartData['selectedMonthLabel'],
            'chartTeller' => $chartData['chartTeller'],
            'chartCs' => $chartData['chartCs'],
        ]);
    }

    public function updatedSelectedMonth()
    {
        $months = collect();

        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months->push([
                'value' => $date->format('Y-m'),
                'label' => $date->translatedFormat('F Y'),
            ]);
        }

        if (!$months->pluck('value')->contains($this->selectedMonth)) {
            $this->selectedMonth = now()->format('Y-m');
        }

        $chartData = $this->getChartData($this->selectedMonth, $months);

        $this->dispatch(
            'antrian-chart-updated',
            chartTeller: $chartData['chartTeller'],
            chartCs: $chartData['chartCs'],
            selectedMonthLabel: $chartData['selectedMonthLabel']
        );
    }

    private function getChartData(string $selectedMonth, $months): array
    {
        [$year, $month] = explode('-', $selectedMonth);

        $chartTeller = \App\Models\Antrian::whereYear('created_at', (int) $year)
            ->whereMonth('created_at', (int) $month)
            ->whereHas('loket', function ($q) {
                $q->where('kategori', 'teller');
            })
            ->count();

        $chartCs = \App\Models\Antrian::whereYear('created_at', (int) $year)
            ->whereMonth('created_at', (int) $month)
            ->whereHas('loket', function ($q) {
                $q->where('kategori', 'cs');
            })
            ->count();

        return [
            'selectedMonthLabel' => $months->firstWhere('value', $selectedMonth)['label'] ?? now()->translatedFormat('F Y'),
            'chartTeller' => $chartTeller,
            'chartCs' => $chartCs,
        ];
    }
}
