<div class="p-6 bg-white rounded-lg shadow-md text-gray-600 text-lg leading-relaxed">
    <h2 class="text-2xl font-bold text-gray-800">¡Bienvenido a nuestra plataforma {{ $nombre }} {{ $apellido }}!</h2>
    <p>Somos una gran familia de veterinarios comprometidos con el bienestar animal.</p>
    <p>Estamos encantados de tenerte con nosotros y esperamos que disfrutes de todas las funcionalidades que nuestra plataforma tiene para ofrecerte.</p>
    <p>Si tienes alguna pregunta o necesitas ayuda, no dudes en contactarnos. Estamos aquí para apoyarte en cada paso del camino.</p>
    <p>¡Gracias por unirte a nosotros y esperamos que tengas una experiencia increíble!</p>

    <p>Puedes ingresar a tu cuenta desde <a href="{{ route('login') }}">aquí</a>.</p>
    <p class="text-sm">Tu correo electrónico registrado es: {{ $correo }}</p>
    <p class="text-sm">Tu contraseña es: {{ $password }}</p>

    <p>Saludos,<br>El equipo de atención veterinaria</p>
</div>

