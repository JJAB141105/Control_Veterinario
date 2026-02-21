<div class="p-6 bg-white rounded-lg shadow-md text-gray-600 text-lg leading-relaxed">
    <h2 class="text-xl font-bold mb-4">Cambio en el estado de la cita</h2>
    <p class="mb-2"> Saludos {{ $cita->owner->nombre }} {{ $cita->owner->apellido }}</p>
    <p class="mb-2">Tu cita para {{ $cita->pet->nombre }}  ({{ $cita->pet->especie->nombre }}) ha sido editada y se encuentra en estado: "{{ $cita->estado }}". </p>

    <p class="mb-4">Por favor, revisa los detalles de tu cita actualizada en nuestra plataforma.</p>
    <p class="font-bold">Atentamente,</p>
    <p class="mb-4">El equipo de atención veterinaria</p>
</div>