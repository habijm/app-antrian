<div class="p-4">
    <div class="mb-4 flex justify-center">
        <select id="bulan" wire:model.live="selectedMonth" class="w-48 border-gray-300 rounded-md shadow-sm">
            @foreach ($months as $month)
                <option value="{{ $month['value'] }}">
                    {{ $month['label'] }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex justify-center min-h-[360px]" wire:ignore>
        <div id="antrian-pie-chart"></div>
    </div>
</div>

@once
    <script>
        document.addEventListener('livewire:init', function() {
            var chartElement = document.querySelector('#antrian-pie-chart');

            if (!chartElement || !window.ApexCharts) {
                return;
            }

            if (window.antrianPieChart) {
                window.antrianPieChart.destroy();
            }

            window.antrianPieChart = new window.ApexCharts(chartElement, {
                series: [{{ $chartTeller }}, {{ $chartCs }}],
                chart: {
                    width: 300,
                    type: 'pie',
                },
                labels: ['Teller', 'CS'],
                title: {
                    text: 'Antrian Bulan {{ $selectedMonthLabel }}',
                    align: 'center'
                },
                tooltip: {
                    y: {
                        formatter: function(val) {
                            return val + ' antrian';
                        }
                    }
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 200
                        },
                        legend: {
                            position: 'bottom'
                        }
                    }
                }]
            });

            window.antrianPieChart.render();

            Livewire.on('antrian-chart-updated', function(event) {
                var payload = Array.isArray(event) ? event[0] : event;

                if (!window.antrianPieChart || !payload) {
                    return;
                }

                window.antrianPieChart.updateSeries([payload.chartTeller, payload.chartCs]);
                window.antrianPieChart.updateOptions({
                    title: {
                        text: 'Antrian Bulan ' + payload.selectedMonthLabel,
                        align: 'center'
                    }
                });
            });
        });
    </script>
@endonce
