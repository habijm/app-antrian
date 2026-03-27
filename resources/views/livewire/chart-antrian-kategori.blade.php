<div class="p-4">
    <div id="chart" class=""></div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('livewire:load', function() {
            // Data dari PHP
            var chartCategories = @json($chartCategories ?? []);
            var chartTeller = @json($chartTeller ?? []);
            var chartCs = @json($chartCs ?? []);

            var options = {
                series: [{
                        name: 'Teller',
                        data: chartTeller
                    },
                    {
                        name: 'CS',
                        data: chartCs
                    }
                ],
                chart: {
                    height: 400,
                    type: 'area'
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth'
                },
                xaxis: {
                    type: 'category',
                    categories: chartCategories
                },
                tooltip: {
                    x: {
                        format: 'dd/MM/yy'
                    },
                },
            };

            // Hapus chart lama jika ada
            if (window.chartAntrianKategori) {
                window.chartAntrianKategori.destroy();
            }
            window.chartAntrianKategori = new ApexCharts(document.querySelector("#chart"), options);
            window.chartAntrianKategori.render();
        });
    </script>
@endpush
