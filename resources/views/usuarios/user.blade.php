<x-dashadmin title="Usuarios">

    <section class="flex flex-col gap-8 p-2 md:p-6">

        <div class="w-full bg-white rounded-xl shadow-xl shadow-sky-100 border-4 border-sky-100 hover:border-sky-300 transition-all duration-300 p-2 md:p-6"
            id="container-dad">

            <div
                class="flex flex-col md:flex-row md:items-center w-full justify-between gap-4 mb-6 border-b border-gray-100 pb-4">
                <div class="md:w-1/2 w-full md:text-left text-center">
                    <h2 class="text-2xl font-bold text-gray-800">Directorio de Usuarios</h2>
                    <p class="text-gray-500">Aqui puedes gestionar los usuarios</p>
                </div>

                <div class="flex gap-2 md:justify-end justify-center">
                    <button onclick="mostrarTabla('veterinarios')" id="btn-vet"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-lg shadow transition-all flex items-center gap-2 text-sm">
                        Veterinarios
                    </button>
                    <button onclick="mostrarTabla('duenos')" id="btn-owner"
                        class="bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-2 px-4 rounded-lg shadow transition-all flex items-center gap-2 text-sm opacity-60">
                        Dueños
                    </button>
                </div>
            </div>

            <div class="relative w-full overflow-auto rounded-xl border border-gray-200 bg-gray-50 scroll-smooth">

                <div id="view-veterinarios" class="w-full transition-opacity duration-300">
                    <livewire:vet-table />
                </div>

                <div id="view-duenos" class="w-full hidden transition-opacity duration-300">
                    <livewire:owner-table />
                </div>

            </div>
        </div>

        <div class="w-full bg-white rounded-xl shadow-lg border border-gray-200 p-4 md:p-6">
            <div class="max-w-4xl mx-auto">

                <div
                    class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 border-b border-gray-100 pb-6">
                    <div>
                        <h1 class="text-slate-800 text-xl font-bold">Registrar Nuevo Usuario</h1>
                        <p class="text-slate-500 text-sm">Selecciona el tipo de perfil para desplegar el formulario.</p>
                    </div>
                    <div class="w-full md:w-1/3 relative">
                        <label class="block text-xs font-bold text-slate-700 mb-1 ml-1">TIPO DE USUARIO:</label>
                        <select id="selectorTipo" onchange="mostrarFormulario()"
                            class="w-full appearance-none rounded-lg border border-gray-300 bg-gray-50 px-4 py-2 text-gray-700 font-semibold focus:border-sky-500 focus:ring-2 focus:ring-sky-200 outline-none transition-all cursor-pointer">
                            <option selected disabled value="">Seleccionar...</option>
                            <option value="veterinario">Veterinario</option>
                            <option value="dueño">Dueño</option>
                        </select>
                        <div
                            class="pointer-events-none absolute inset-y-0 right-0 top-6 flex items-center px-3 text-gray-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-xl border border-dashed border-gray-300  md:p-4">

                    <div id="mensaje-default-form" class="flex flex-col items-center justify-center py-8 text-gray-400">
                        <svg class="w-12 h-12 mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        <x-mensaje-instruc color="sky"
                            mensaje="El formulario aparecerá aquí cuando selecciones una opción." />
                    </div>

                    <div id="formDueno" class="hidden w-full">
                        @include('partials.Owner.OwnerForm')
                    </div>
                    <div id="formVeterinario" class="hidden w-full">
                        @include('partials.Vet.VetForm')
                    </div>

                </div>
            </div>
        </div>
    </section>

    <script>
        function mostrarFormulario() {
            var selector = document.getElementById('selectorTipo');
            var valor = selector.value;
            var divDueno = document.getElementById('formDueno');
            var divVet = document.getElementById('formVeterinario');
            var msgDefault = document.getElementById('mensaje-default-form');

            divDueno.classList.add('hidden');
            divVet.classList.add('hidden');
            msgDefault.classList.add('hidden');



            if (valor === 'dueño') {
                selector.classList.remove('focus:ring-sky-200');
                selector.classList.remove('focus:border-sky-500');
                selector.classList.add('focus:border-emerald-500');
                selector.classList.add('focus:ring-emerald-200');
                divDueno.classList.remove('hidden');
            } else if (valor === 'veterinario') {
                selector.classList.remove('focus:ring-emerald-200');
                selector.classList.remove('focus:border-emerald-500');
                selector.classList.add('focus:border-sky-500');
                selector.classList.add('focus:ring-sky-200');
                divVet.classList.remove('hidden');
            } else {
                msgDefault.classList.remove('hidden');
            }
        }

        function mostrarTabla(tipo) {
            var lablesearch = document.getElementById('LableSearch');
            var viewVet = document.getElementById('view-veterinarios');
            var viewDueno = document.getElementById('view-duenos');
            var container = document.getElementById('container-dad');

            var btnVet = document.getElementById('btn-vet');
            var btnOwner = document.getElementById('btn-owner');

            if (tipo === 'veterinarios') {
                container.classList.remove('border-emerald-100')
                container.classList.remove('hover:border-emerald-300')
                container.classList.remove('shadow-emerald-100')
                container.classList.add('border-sky-100')
                container.classList.add('hover:border-sky-300')
                container.classList.add('shadow-sky-100')
                viewVet.classList.remove('hidden');
                viewDueno.classList.add('hidden');
                btnVet.classList.remove('opacity-60');
                btnOwner.classList.add('opacity-60');
            } else {
                container.classList.remove('border-sky-100')
                container.classList.remove('hover:border-sky-300')
                container.classList.remove('shadow-sky-100')
                container.classList.add('border-emerald-100')
                container.classList.add('hover:border-emerald-300')
                container.classList.add('shadow-emerald-100')
                viewVet.classList.add('hidden');
                viewDueno.classList.remove('hidden');
                btnVet.classList.add('opacity-60');
                btnOwner.classList.remove('opacity-60');
            }
        }
    </script>
</x-dashadmin>
