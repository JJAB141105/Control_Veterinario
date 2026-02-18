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
                    <div class="w-full md:w-1/3 flex items-end gap-2">
                        <div x-data="{ open: false, selectedName: 'Seleccionar...', selectedId: '' }" x-init="$watch('selectedId', value => {
                            // Force update the input value before calling the function
                            document.getElementById('selectorTipo').value = value;
                            mostrarFormulario();
                        })" class="relative w-full"
                            @click.outside="open = false"
                            @reset-selector.window="selectedId = ''; selectedName = 'Seleccionar...'">
                            <label class="block text-xs font-bold text-slate-700 mb-1 ml-1">TIPO DE USUARIO:</label>
                            <input type="hidden" id="selectorTipo" x-model="selectedId">

                            <button type="button" @click="open = !open"
                                class="w-full bg-white text-left flex justify-between items-center rounded-lg border border-gray-300 px-4 py-2 text-gray-700 font-semibold outline-none transition-all cursor-pointer shadow-sm focus:ring-2"
                                :class="{
                                    'border-emerald-500 ring-emerald-200 text-emerald-700': selectedId === 'dueño',
                                    'border-sky-500 ring-sky-200 text-sky-700': selectedId === 'veterinario',
                                    'border-gray-300 hover:border-sky-300': !selectedId
                                }">
                                <span x-text="selectedId ? selectedName : 'Seleccionar...'"
                                    :class="{ 'text-gray-500': !selectedId, 'text-gray-900': selectedId }"></span>
                                <svg class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div x-show="open" x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 translate-y-0"
                                x-transition:leave-end="opacity-0 translate-y-1"
                                class="absolute z-50 w-full mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto ring-1 ring-black ring-opacity-5">

                                <div class="py-1">

                                    <div @click="selectedName = 'Veterinario'; selectedId = 'veterinario'; open = false"
                                        class="px-4 py-3 hover:bg-sky-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                        <span class="font-medium group-hover:text-sky-700">Veterinario</span>
                                        <span x-show="selectedId == 'veterinario'" class="text-sky-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </div>

                                    <div @click="selectedName = 'Dueño'; selectedId = 'dueño'; open = false"
                                        class="px-4 py-3 hover:bg-emerald-50 cursor-pointer text-gray-700 transition-colors border-b border-gray-50 last:border-0 flex items-center justify-between group">
                                        <span class="font-medium group-hover:text-emerald-700">Dueño</span>
                                        <span x-show="selectedId == 'dueño'" class="text-emerald-600">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                        </span>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <button id="btn-cancelar" onclick="cancelarFormulario()"
                            class="hidden mb-0.5 bg-red-100 hover:bg-red-200 text-red-600 border border-red-200 font-bold py-2 px-3 rounded-lg transition-all duration-300 items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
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
            var btnCancelar = document.getElementById('btn-cancelar');

            divDueno.classList.add('hidden');
            divVet.classList.add('hidden');
            msgDefault.classList.add('hidden');


            if (valor === 'dueño') {
                selector.classList.remove('focus:ring-sky-200');
                selector.classList.remove('focus:border-sky-500');
                selector.classList.add('focus:border-emerald-500');
                selector.classList.add('focus:ring-emerald-200');
                divDueno.classList.remove('hidden');
                btnCancelar.classList.remove('hidden');
                btnCancelar.classList.add('flex');
            } else if (valor === 'veterinario') {
                selector.classList.remove('focus:ring-emerald-200');
                selector.classList.remove('focus:border-emerald-500');
                selector.classList.add('focus:border-sky-500');
                selector.classList.add('focus:ring-sky-200');
                divVet.classList.remove('hidden');
                btnCancelar.classList.remove('hidden');
                btnCancelar.classList.add('flex');
            } else {
                msgDefault.classList.remove('hidden');
                btnCancelar.classList.add('hidden');
                btnCancelar.classList.remove('flex');
            }
        }

        function cancelarFormulario() {
            window.dispatchEvent(new CustomEvent('reset-selector'));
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
