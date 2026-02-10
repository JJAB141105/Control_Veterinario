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
    </script>
</x-dashadmin>
