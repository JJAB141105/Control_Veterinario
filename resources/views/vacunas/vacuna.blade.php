<x-dashadmin title="Vacunas">
    <section class="md:flex flex-col md:flex-row gap-8 p-2 md:p-4">
        <!-- Formulario de Vacuna -->
        <livewire:vacuna-form />
        <!-- Tabla de Vacunas -->
        <livewire:vacuna-table />
    </section>
    <!-- Alertas -->
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('alert', (event) => {
                Swal.fire({
                    title: '¡Excelente!',
                    text: event.message,
                    icon: event.type,
                    confirmButtonColor: '#8b5cf6'
                });
            });
        });
        document.addEventListener('livewire:init', () => {

            Livewire.on('swal:modal', (event) => {

                const data = Array.isArray(event) ? event[0] : event;

                Swal.fire({
                    title: data.title,
                    text: data.text,
                    icon: data.type,
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#7c3aed',
                    iconColor: data.type === 'success' ? '#10b981' : '#ef4444',
                });
            });

        });
    </script>
</x-dashadmin>
