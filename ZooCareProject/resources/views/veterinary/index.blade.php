<x-dashadmin title="Panel Veterinario">
    <div class="flex flex-col items-center justify-center gap-2 mb-6 px-1">
        <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Bienvenido al panel de control Dr.
            {{ auth()->user()->nombre }}</h1>
        <span class="text-2xl md:text-3xl font-bold text-gray-800"><span
                class="text-emerald-600">ZOO</span>-Veterinary</span>
    </div>

    <div class="mb-8">
        <h2 class="text-xl font-bold mb-4 px-1 text-gray-800">Mi Resumen</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <a href="{{ route('veterinary.citas') }}"
                        class="text-sm font-medium text-gray-500 hover:text-rose-500">Mis Pacientes</a>
                    <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $citaCount }}</p>
                </div>
                <a href="{{ route('veterinary.citas') }}"
                    class="bg-rose-100 p-3 rounded-full hover:bg-rose-200 transition-colors">
                    <x-svg type="cita" color="rose" class="w-6 h-6" />
                </a>
            </div>

            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <a href="{{ route('veterinary.vacunas') }}"
                        class="text-sm font-medium text-gray-500 hover:text-violet-600">Control de Vacunas</a>
                    <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $vacunaCount }}</p>
                </div>
                <a href="{{ route('veterinary.vacunas') }}"
                    class="bg-violet-100 p-3 rounded-full hover:bg-violet-200 transition-colors">
                    <x-svg type="vacuna" color="violet" class="w-6 h-6" />
                </a>
            </div>

            <div
                class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition-shadow">
                <div>
                    <a href="{{ route('veterinary.tratamientos') }}"
                        class="text-sm font-medium text-gray-500 hover:text-red-600">Mis Tratamientos</a>
                    <p class="text-2xl md:text-3xl font-bold text-gray-900">{{ $tratamientoCount }}</p>
                </div>
                <a href="{{ route('veterinary.tratamientos') }}"
                    class="bg-red-100 p-3 rounded-full hover:bg-red-200 transition-colors">
                    <x-svg type="tratamiento" color="red" class="w-6 h-6" />
                </a>
            </div>

        </div>

        <div class="flex flex-col lg:flex-row gap-6 w-full mb-8">
            <div class="w-full lg:w-1/2 flex flex-col">
                <div class="flex items-center justify-between mb-4 px-1">
                    <h2 class="text-lg font-semibold text-gray-800">
                        <span class="text-violet-600">Vacunas</span> más usadas en mis tratamientos
                    </h2>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-4">
                    <canvas id="appointmentsChart" style="height: 250px;"></canvas>
                </div>
            </div>

            <div class="w-full lg:w-1/2 flex flex-col">
                <div class="flex items-center justify-between mb-4 px-1">
                    <h2 class="text-lg font-semibold text-gray-800">
                        <span class="text-teal-700">Mis próximas</span> citas
                    </h2>
                </div>
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                    <table class="w-full text-center">
                        <thead class="bg-teal-700 text-white text-sm">
                            <tr>
                                <th class="py-3 px-2">Estado</th>
                                <th class="py-3 px-2">Paciente / Dueño</th>
                                <th class="py-3 px-2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-teal-50">
                            @foreach ($citasRecientes as $c)
                                <tr class="hover:bg-teal-50 transition-colors">
                                    <td class="py-3 px-2">
                                        <span
                                            class="px-2 py-1 rounded-full text-xs font-bold {{ $c->estado == 'Pendiente' ? 'bg-orange-100 text-orange-700' : 'bg-emerald-100 text-emerald-700' }}">
                                            {{ $c->estado }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-2 text-sm text-gray-700">
                                        {{ $c->pet->nombre }} ({{ $c->owner->nombre }})
                                    </td>
                                    <td class="py-3 px-2">
                                        <x-btn-edti-delt :edit-route="route('veterinary.tratamientos.edit', $c->id)" :view-route="route('veterinary.tratamientos.more', $c->id)" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="p-4 border-t border-gray-50 flex justify-center">
                        <x-btn-simple type="emerald" :href="route('veterinary.citas')" class="w-full md:w-auto text-center text-sm">
                            Ver todos
                        </x-btn-simple>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('appointmentsChart');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labels) !!},
                    datasets: {!! json_encode($datasets) !!}
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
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
        </script>
</x-dashadmin>
