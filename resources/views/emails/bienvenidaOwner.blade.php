<div class="p-6 bg-white rounded-lg shadow-md text-gray-600 text-lg leading-relaxed">
    <h1 class="text-2xl font-bold text-gray-800">¡Bienvenido a nuestra comunidad {{ $nombre }} {{ $apellido }}!</h1>
    <p>Estamos encantados de tenerte con nosotros. En nuestra plataforma, podrás gestionar tus mascotas, programar citas con veterinarios y mucho más.</p>
    <p>Si tienes alguna pregunta o necesitas ayuda, no dudes en contactarnos. ¡Estamos aquí para ayudarte!</p>
    <p>¡Gracias por unirte a nosotros!</p>

    <p>Puedes ingresar a tu cuenta desde <a href="{{ route('login') }}">aquí</a>.</p>
    <p class="text-sm">Tu correo electrónico registrado es: {{ $correo }}</p>
    <p class="text-sm">Tu contraseña es: {{ $password }}</p>

    <p>Saludos,<br>El equipo de nuestra plataforma</p>
</div>

