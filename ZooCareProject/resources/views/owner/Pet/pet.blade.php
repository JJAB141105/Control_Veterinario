<x-dashownerjs>

    <section class="w-full max-w-7xl mx-auto p-4 flex flex-col lg:flex-row gap-8 items-start">

        <livewire:pet-form-owner />

        <div
            class="w-full lg:w-1/2 bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-4 hover:border-emerald-300 transition ease-in-out duration-300">

            <div class="flex mb-6">
                <h2 class="text-xl md:text-2xl font-bold text-emerald-600">Mascotas Registradas</h2>
            </div>

            <livewire:pet-table-owner />
        </div>

    </section>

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
            Livewire.on('eliminada-Pet', ({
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
                    title: '¿Eliminar Mascota?',
                    text: "Esta acción es irreversible",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Borrar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Livewire.dispatch('deletePet', {
                            id: id
                        });
                    }
                });
            });
        });

        (function() {
            const input = document.getElementById('nombre');
            if (!input) return;
            const sanitize = (value) => value.replace(/[^\p{L} \-']/gu, '');

            input.addEventListener('input', (e) => {
                const sanitized = sanitize(e.target.value);
                if (sanitized !== e.target.value) {
                    e.target.value = sanitized;
                    e.target.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        })();
        (function() {
            const input1 = document.getElementById('raza');
            if (!input1) return;
            const sanitize = (value) => value.replace(/[^\p{L} \-']/gu, '');

            input1.addEventListener('input', (e) => {
                const sanitized = sanitize(e.target.value);
                if (sanitized !== e.target.value) {
                    e.target.value = sanitized;
                    e.target.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        })();
        (function() {
            const input2 = document.getElementById('padecimiento');
            if (!input2) return;
            const sanitize = (value) => value.replace(/[^\p{L} \-']/gu, '');

            input2.addEventListener('input', (e) => {
                const sanitized = sanitize(e.target.value);
                if (sanitized !== e.target.value) {
                    e.target.value = sanitized;
                    e.target.dispatchEvent(new Event('input', {
                        bubbles: true
                    }));
                }
            });
        })();
    </script>
</x-dashownerjs>
