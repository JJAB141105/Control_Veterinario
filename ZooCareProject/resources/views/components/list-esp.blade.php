@props([
    'type' => 'especie',
    'razon' => 'create',
    'tabla' => null,
    'campo' => null,
    'required' => false,
    'wire:model.live.debounce.300ms' => null,
    'wire:model' => null,
])

@php
    use App\Models\species;
    $species = species::all();
    $label = ucfirst($type);
    if ($type === 'category') {
        $label = 'Categoría';
    }
    if (is_null($campo)) {
        if ($type === 'category') {
            $campo = 'category_id';
        } else {
            $campo = 'especie_id';
        }
    }
@endphp

<div class="w-full">
    <label for="{{ $type }}" class="block text-sm font-semibold text-gray-700 mb-2">
        {{ $label }}
    </label>

    <select name="{{ $type }}" id="{{ $type }}"
        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-gray-700 focus:border-slate-500 focus:ring-2 focus:ring-slate-200 outline-none transition-all bg-white"
        oninvalid="this.setCustomValidity('Debes seleccionar una opción')" oninput="this.setCustomValidity('')"
        @if (!$required) required @endif>

        <option value="" disabled {{ $razon == 'create' && !old($type) ? 'selected' : '' }}>
            Selecciona una opción
        </option>

        @foreach ($species as $opcion)
            @php
                $isSelected = false;

                if ($razon == 'create') {
                    $isSelected = old($type) == $opcion->id;
                } elseif ($razon == 'edit' && $tabla) {
                    $valor = $tabla->$campo ?? '';
                    if (is_object($valor)) {
                        $valor = $valor->id;
                    }
                    $isSelected = $valor == $opcion->id;
                }
            @endphp

            <option value="{{ $opcion->id }}" {{ $isSelected ? 'selected' : '' }}>
                {{ $opcion->nombre }}
            </option>
        @endforeach
    </select>
</div>
