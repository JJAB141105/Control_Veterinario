<div class="p-6 bg-white rounded-lg shadow-md text-gray-600 text-lg leading-relaxed">
    <h2 class="text-2xl font-bold text-gray-800">¡Alerta de cita!</h2>
    <p class="mt-2">Se ha programado una nueva cita con los siguientes detalles:</p>
    <p class="mt-4"><strong>Dueño:</strong> {{ $cita->owner->nombre }} {{ $cita->owner->apellido }}</p>
    <p class="mt-2"><strong>Mascota:</strong> {{ $cita->pet->nombre }}</p>
    <p class="mt-2"><strong>Fecha:</strong> {{ $cita->fecha }}</p>
    <p class="mt-2"><strong>Hora entrada:</strong> {{ $cita->hora_entrada }}</p>
    <p class="mt-2"><strong>Hora salida:</strong> {{ $cita->hora_salida }}</p>
    <p class="mt-2"><strong>Motivo:</strong> {{ $cita->motivo }}</p>

    <p class="mt-4">Actualmente la cita está en estado: {{ $cita->estado }}</p>
    <p class="mt-4">Por favor, asegúrate de estar preparado para esta cita.</p>
    <p class="mt-4">Atentamente,</p>
    <p class="mt-2">El equipo de atención veterinaria</p>
</div>