@extends('general.app')

@section('title', 'Ayuda y Soporte | Zoocare')

@section('content')

    <div class="bg-emerald-600 pb-24 pt-16">
        <div class="container mx-auto px-6 text-center">
            <h1 class="text-3xl md:text-5xl font-bold text-white mb-4">Centro de Ayuda</h1>
            <p class="text-emerald-100 text-lg max-w-2xl mx-auto">
                ¿Tienes problemas con tu cuenta? No te preocupes, estamos aquí para resolver cualquier inconveniente
                técnico.
            </p>
        </div>
    </div>

    <div class="container mx-auto px-6 -mt-16 mb-20 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div
                class="bg-white p-8 rounded-xl shadow-lg border-l-4 border-emerald-500 hover:transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-emerald-100 p-3 rounded-full text-emerald-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Olvidé mi contraseña</h3>
                </div>
                <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                    Entendemos que la seguridad es lo primero. Para proteger tu información y la de tus mascotas, no
                    realizamos envíos automáticos de claves.
                </p>
                <div class="bg-slate-50 p-3 rounded border border-slate-100">
                    <p class="text-sm text-slate-700">
                        <span class="font-bold text-emerald-600">Solución:</span> Por favor, comunícate con nuestro equipo
                        de soporte para realizar una <strong>validación de identidad manual</strong> y restablecer tu acceso
                        de forma segura.
                    </p>
                </div>
            </div>

            <div
                class="bg-white p-8 rounded-xl shadow-lg border-l-4 border-red-400 hover:transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-red-100 p-3 rounded-full text-red-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Eliminé mi cuenta por error</h3>
                </div>
                <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                    ¡No entres en pánico! Mantenemos copias de seguridad temporales por un periodo limitado para casos de
                    emergencia como este.
                </p>
                <div class="bg-slate-50 p-3 rounded border border-slate-100">
                    <p class="text-sm text-slate-700">
                        <span class="font-bold text-emerald-600">Solución:</span> Escríbenos inmediatamente solicitando una
                        <strong>restauración de base de datos</strong>. Nuestro departamento técnico priorizará tu caso para
                        recuperar tu historial.
                    </p>
                </div>
            </div>

            <div
                class="bg-white p-8 rounded-xl shadow-lg border-l-4 border-sky-500 hover:transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-sky-100 p-3 rounded-full text-sky-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">No puedo iniciar sesión</h3>
                </div>
                <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                    A veces pueden ocurrir conflictos con credenciales antiguas o bloqueos temporales de seguridad en el
                    navegador.
                </p>
                <div class="bg-slate-50 p-3 rounded border border-slate-100">
                    <p class="text-sm text-slate-700">
                        <span class="font-bold text-emerald-600">Solución:</span> Si el problema persiste, contacta a
                        atención al cliente describiendo el error. Te guiaremos paso a paso para <strong>desbloquear tu
                            usuario</strong> manualmente desde el panel administrativo.
                    </p>
                </div>
            </div>

            <div
                class="bg-white p-8 rounded-xl shadow-lg border-l-4 border-indigo-500 hover:transform hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-indigo-100 p-3 rounded-full text-indigo-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800">Error en el registro</h3>
                </div>
                <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                    Queremos que formes parte de Zoocare. Si el formulario no avanza, puede deberse a que tu correo ya está
                    en uso o hay un dato con formato inválido.
                </p>
                <div class="bg-slate-50 p-3 rounded border border-slate-100">
                    <p class="text-sm text-slate-700">
                        <span class="font-bold text-emerald-600">Solución:</span> Envíanos tus datos por nuestros canales
                        oficiales. Realizaremos un <strong>registro asistido</strong> para darte de alta en el sistema sin
                        inconvenientes.
                    </p>
                </div>
            </div>

        </div>
    </div>

    <section class="bg-slate-50 py-16">
        <div class="container mx-auto px-6 text-center">
            <h2 class="text-2xl md:text-3xl font-bold text-slate-800 mb-8">Ponte en contacto con Soporte</h2>
            <p class="text-gray-500 mb-10">Nuestro equipo está disponible de Lunes a Viernes de 8:00 AM a 6:00 PM</p>

            <div class="flex flex-col md:flex-row justify-center gap-6">
                <a href="https://api.whatsapp.com/send?phone=5273415930" target="_blank"
                    class="group flex items-center justify-center gap-4 bg-white px-8 py-4 rounded-xl shadow-sm border border-emerald-100 hover:shadow-md hover:border-emerald-300 transition-all">
                    <div
                        class="bg-emerald-100 text-emerald-600 w-12 h-12 rounded-full flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Chat en vivo</p>
                        <p class="text-slate-800 font-bold text-lg">WhatsApp</p>
                    </div>
                </a>

                <a href="mailto:info.zoocare.vet@gmail.com"
                    class="group flex items-center justify-center gap-4 bg-white px-8 py-4 rounded-xl shadow-sm border border-emerald-100 hover:shadow-md hover:border-emerald-300 transition-all">
                    <div
                        class="bg-sky-100 text-sky-600 w-12 h-12 rounded-full flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-envelope"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider">Correo Electrónico</p>
                        <p class="text-slate-800 font-bold text-lg">info.zoocare.vet@gmail.com</p>
                    </div>
                </a>
            </div>
        </div>
    </section>

@endsection
