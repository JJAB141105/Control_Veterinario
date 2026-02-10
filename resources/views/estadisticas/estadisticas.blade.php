<x-dashadmin title="Estadisticas">
    <div
        class="p-4 w-full bg-white rounded-xl shadow-xl shadow-amber-100 border-4 border-amber-50 md:p-8 hover:border-amber-100 transition-colors duration-300">

        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4 border-b border-gray-100 pb-4">
            <div class="flex flex-col md:text-left text-center">
                <h2 class="text-2xl font-bold text-gray-800" id="chartTitle">
                    Estadísticas de Citas por Mes
                </h2>
                <p class="text-sm text-gray-600">Estadísticas de citas veterinarias.</p>
            </div>

            <form method="GET" action="{{ route('admin.statistics') }}"
                class="flex items-center bg-gray-50 px-3 py-1 rounded-lg">
                <label for="year" class="mr-2 text-sm font-medium text-gray-600">Año:</label>
                <select id="year" name="year" onchange="this.form.submit()"
                    class="bg-transparent text-sm font-semibold focus:outline-none cursor-pointer">
                    @if (isset($years) && count($years) > 0)
                        @foreach ($years as $year)
                            <option value="{{ $year }}"
                                {{ isset($selectedYear) && $selectedYear == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    @else
                        <option value="{{ date('Y') }}">{{ date('Y') }}</option>
                    @endif
                </select>
            </form>
        </div>

        <div id="barChartContainer" class="relative">
            <div class="overflow-x-auto pb-4">
                <div style="min-width: {{ count($labels ?? []) * 60 }}px;">
                    <canvas id="appointmentsChart" style="height: 256px;"></canvas>
                </div>
            </div>

            <x-mensaje-instruc color="amber"
                mensaje="Haz clic en una barra para ver el detalle de especies por mes." />
        </div>

        <div id="pieChartContainer" class="hidden flex flex-col items-center justify-center space-y-6">
            <div class="w-full max-w-md h-64">
                <canvas id="speciesChart"></canvas>
            </div>

            <button onclick="resetView()"
                class="bg-amber-400 hover:bg-amber-500 text-white font-bold py-2.5 px-6 rounded-xl transition-all transform flex items-center gap-2 shadow-lg shadow-amber-200">
                <x-svg type="arrow-left" color="white" />
                Volver al resumen anual
            </button>
        </div>
    </div>

    <script>
        const labels = {!! json_encode($labels) !!};
        const datasets = {!! json_encode($datasets) !!};

        const barContainer = document.getElementById('barChartContainer');
        const pieContainer = document.getElementById('pieChartContainer');
        const titleElement = document.getElementById('chartTitle');
        let speciesChartInstance = null;

        const ctx = document.getElementById('appointmentsChart');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 3,

                elements: {
                    bar: {
                        borderWidth: 2,
                        borderRadius: 6,
                        hoverBorderWidth: 0.5,
                        hoverBorderColor: 'rgba(0, 0, 0, 0.8)'
                    }
                },

                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 14,
                            },
                            usePointStyle: true,
                            pointStyle: 'rectRounded',
                            padding: 20
                        }
                    },
                },

                onHover: (event, chartElement) => {
                    event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
                },

                onClick: (evt, activeElements) => {
                    if (activeElements.length > 0) {
                        const index = activeElements[0].index;
                        const selectedMonth = labels[index];

                        showSpeciesDetail(selectedMonth, index);
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });

        async function showSpeciesDetail(month, index) {
            barContainer.classList.add('hidden');
            pieContainer.classList.remove('hidden');
            titleElement.innerText = `Distribución de Especies - ${month}`;

            const url = '{{ route('admin.statistics.species') }}' + '?month=' + encodeURIComponent(month);

            try {
                const resp = await fetch(url);

                if (!resp.ok) throw new Error('Error al obtener los datos de especies');

                const json = await resp.json();

                const pieLabels = json.labels || [];
                const pieData = json.data || [];

                if (pieLabels.length === 0) {
                    renderPieChart(['Sin datos'], [1]);
                } else {
                    renderPieChart(pieLabels, pieData);
                }
            } catch (err) {
                renderPieChart(['Error'], [1]);
            }
        }

        function renderPieChart(pieLabels, pieData) {
            const ctxPie = document.getElementById('speciesChart');

            if (speciesChartInstance) {
                speciesChartInstance.destroy();
            }

            speciesChartInstance = new Chart(ctxPie, {
                type: 'pie',
                data: {
                    labels: pieLabels,
                    datasets: [{
                        label: 'Citas por Especie',
                        data: pieData,  
                        backgroundColor: [
                            'rgba(255, 99, 132, 0.6)',
                            'rgba(54, 162, 235, 0.6)',
                            'rgba(255, 206, 86, 0.6)',
                            'rgba(75, 192, 192, 0.6)',
                            'rgba(153, 102, 255, 0.6)',
                            'rgba(255, 159, 64, 0.6)'
                        ],
                        borderWidth: 2
                    }]
                },

                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'rectRounded',
                                
                                font: {
                                    size: 14,
                                }
                            }
                        }
                    }
                }
            });
        }

        function resetView() {
            pieContainer.classList.add('hidden');
            barContainer.classList.remove('hidden');
            titleElement.innerText = 'Estadísticas de Citas por Mes';

            const ctxPie = document.getElementById('speciesChart');

            if (speciesChartInstance) {
                speciesChartInstance.destroy();
            }
        }
    </script>
</x-dashadmin>
