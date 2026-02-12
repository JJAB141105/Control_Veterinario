<x-dashadmin title="Historial de Tratamientos">

    <div x-data="{ showForm: false }"
        class="w-full bg-white rounded-xl shadow-xl shadow-red-100 border-4 border-red-100 md:p-8 p-4 hover:border-red-300 transition-colors duration-300">


        <div class="flex flex-col md:flex-row justify-between items-center mb-6 border-b border--100 pb-4 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Historial de Tratamientos</h2>
                <p class="text-sm text-gray-500">Registro de diagnósticos y medicación</p>
            </div>
            <button @click="showForm = !showForm"
                class="bg-red-500 hover:bg-red-700 text-white px-6 py-2.5 rounded-xl transition-all shadow-lg font-semibold flex items-center gap-2 active:scale-95">
                <span x-text="showForm ? '✕ Cerrar' : '+ Registrar Tratamiento'"></span>
            </button>
        </div>

        <div x-show="showForm" x-collapse x-transition
            class="mb-8 md:p-6 p-2 bg-white rounded-xl md:border-4 md:border-red-100 md:shadow-inner">
            @include('partials.Vet.VetTratamient')
        </div>

        <livewire:tratamiento-table-vet />


        <x-mensaje-instruc color="red" mensaje="Los tratamientos deben ser asignados por un veterinario." />
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fechaInicio = document.getElementById('fecha_inicio');
            const fechaFin = document.getElementById('fecha_fin');

            if (fechaInicio && fechaFin) {
                fechaFin.min = fechaInicio.value;

                fechaInicio.addEventListener('change', () => {
                    fechaFin.min = fechaInicio.value;
                    if (fechaFin.value && fechaFin.value < fechaInicio.value) {
                        fechaFin.value = fechaInicio.value;
                    }
                });
            }

            const textInputs = ['enfermedad', 'descripcion'];
            textInputs.forEach(id => {
                const input = document.getElementById(id);
                if (input) {
                    input.addEventListener('input', (e) => {
                        e.target.value = e.target.value.replace(/[^a-zA-Z\s\u00C0-\u00FF]/g, '');
                    });
                }
            });
        });
    </script>

</x-dashadmin>
