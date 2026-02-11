<x-dashowner>

    <section class="w-full max-w-7xl mx-auto p-4 flex flex-col lg:flex-row gap-8 items-start">

        @include('partials.Pet.PetForm')

        <div
            class="w-full lg:w-1/2 bg-white rounded-xl shadow-xl border-4 border-emerald-100 p-4 hover:border-emerald-300 transition ease-in-out duration-300">

            <div class="flex mb-6">
                <h2 class="text-xl md:text-2xl font-bold text-emerald-600">Mascotas Registradas</h2>
            </div>

            <livewire:pet-table-owner />
        </div>

    </section>

</x-dashowner>
