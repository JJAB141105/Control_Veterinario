<x-dashownerjs>
    <section class="flex flex-col items-center justify-center p-4 gap-8 md:p-8 w-full">

        <div
            class="w-full max-w-4xl bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-6 md:p-8 hover:border-emerald-300 transition-colors duration-300">
            <div class="mb-6 border-b border-gray-100 pb-4">
                <h2 class="text-2xl font-bold text-gray-800">Solicitar Cita Médica</h2>
                <p class="text-sm text-gray-500 mt-1">Agenda una consulta con nuestros especialistas.</p>
            </div>
            <livewire:citas-form-owner :mascotas="$mascotas" :veterinarios="$veterinarios" />
        </div>
        <livewire:citas-table-owner :citas="$citas" />

    </section>
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('cita-creada', (data) => {
                console.log('Datos recibidos:', data);
                const params = Array.isArray(data) ? data[0] : data;

                Swal.fire({
                    title: '¡Excelente!',
                    text: params.message,
                    icon: params.type,
                    confirmButtonColor: '#10b981',
                    confirmButtonText: 'Aceptar'
                });
            });
        });
        document.addEventListener('livewire:init', () => {
            Livewire.on('eliminada-cita', ({
                message,
                type
            }) => {
                Swal.fire({
                    title: '¡Eliminada!',
                    text: message,
                    icon: type,
                    confirmButtonColor: '#dc2626',
                    confirmButtonText: 'Aceptar'
                });
            });
        });
        document.addEventListener('livewire:init', () => {
            window.addEventListener('confirmar-eliminacion', event => {
                let id = event.detail.id;
                Swal.fire({
                    title: '¿Eliminar cita?',
                    text: "Esta acción es irreversible",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Borrar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.dispatch('deleteCita', {
                            id: id
                        });
                    }
                });
            });
        });
    </script>
</x-dashownerjs>
