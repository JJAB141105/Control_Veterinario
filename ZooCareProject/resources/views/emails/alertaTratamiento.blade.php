<div class="p-6 bg-white rounded-lg shadow-md text-gray-600 text-lg leading-relaxed">
    <h2 class="text-2xl font-bold text-gray-800">¡Alerta de tratamiento!</h2>
    <p class="mt-4">Hola, {{ $tratamiento->cita->owner->nombre }} {{ $tratamiento->cita->owner->apellido }}</p>

    <p class="mt-2">Se ha registrado un nuevo tratamiento de la cita que realizaste {{ $tratamiento->cita->fecha }} en nuestra sede con los siguientes detalles:</p>
    <p class="mt-4"><strong>Mascota:</strong> {{ $tratamiento->cita->pet->nombre }}</p>
    <p class="mt-2"><strong>Enfermedad:</strong> {{ $tratamiento->enfermedad }}</p>
    @if($tratamiento->vacuna)
    <p class="mt-2"><strong>Vacuna:</strong> {{ $tratamiento->vacuna->nombre }}</p>
    <p class="mt-2"><strong>Dosis:</strong> {{ $tratamiento->vacuna->dosis }}</p>
    @endif
    <p class="mt-2"><strong>Descripción:</strong> {{ $tratamiento->descripcion }}</p>
    <p class="mt-2"><strong>Fecha de inicio:</strong> {{ $tratamiento->fecha_inicio }}</p>
    <p class="mt-2"><strong>Fecha de finalización:</strong> {{ $tratamiento->fecha_fin }}</p>

    <p class="mt-4">Por favor, asegúrate de seguir las indicaciones del tratamiento.</p>
    <p class="mt-4">Atentamente,</p>
    <p class="mt-2">El equipo de atención veterinaria</p>

</div>
