<x-dashadmin title="Tratamientos">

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

        <div x-show="showForm" x-transition.duration.300ms class="mb-6">
            <livewire:tratamiento-form-admin />
        </div>

        <livewire:tratamiento-table-admin />


        <x-mensaje-instruc color="red" mensaje="Los tratamientos deben ser asignados por un veterinario." />
    </div>

    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('alert', (data) => {
                Swal.fire({
                    title: '¡Éxito!',
                    text: data.message,
                    icon: data.type,
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#EF4444'
                });
            });

            Livewire.on('tratamiento-deleted', () => {
                Swal.fire({
                    title: '¡Eliminado!',
                    text: 'El tratamiento ha sido eliminado correctamente.',
                    icon: 'success',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#EF4444'
                });
            });
        });

        function confirmDelete(id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "¡No podrás revertir esto!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444', // Red-500
                cancelButtonColor: '#6B7280', // Gray-500
                confirmButtonText: 'Sí, eliminarlo',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.dispatch('delete-tratamiento', {
                        id: id
                    });
                }
            })
        }
    </script>
</x-dashadmin>
