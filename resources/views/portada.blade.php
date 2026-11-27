<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Oficialía de Partes · H. Ayuntamiento de Salina Cruz</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <header class="bg-[#7a1f3d] text-white">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <div>
                <p class="text-lg font-bold leading-tight">H. Ayuntamiento de Salina Cruz</p>
                <p class="text-xs opacity-80">Oficialía de Partes · Periodo 2025-2027</p>
            </div>
            <nav class="flex gap-5 text-sm font-semibold">
                <a href="{{ url('/consulta') }}" class="hover:underline">Consulta</a>
                <a href="{{ url('/login') }}" class="hover:underline">Iniciar sesión</a>
            </nav>
        </div>
    </header>

    <section class="bg-gradient-to-b from-[#7a1f3d] to-[#4a1126] text-white pb-16 pt-10">
        <div class="max-w-4xl mx-auto px-6">
            <h1 class="text-3xl md:text-4xl font-bold">Seguimiento de Solicitudes Ciudadanas</h1>
            <p class="mt-2 opacity-90">Consulta el estado de tu trámite con el folio de tu acuse.</p>
            <form method="GET" action="{{ url('/consulta') }}" class="mt-6 flex bg-white rounded-full overflow-hidden shadow-lg">
                <input name="folio" placeholder="Ejemplo: SAL-2026-00109" class="flex-1 px-6 py-4 text-gray-800 border-0 focus:ring-0" required>
                <button class="bg-[#4a1126] px-8 font-semibold hover:bg-black">Buscar</button>
            </form>
            <p class="mt-2 text-xs opacity-80">Te pediremos tu teléfono o correo para validar tu identidad.</p>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 -mt-8 grid md:grid-cols-3 gap-5">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="font-bold text-lg">Soy ciudadano</h2>
            <p class="text-sm text-gray-600 mt-1">Crea tu cuenta para ver tus solicitudes y descargar respuestas.</p>
            <div class="mt-4 flex gap-2">
                <a href="{{ url('/register') }}" class="bg-[#7a1f3d] text-white rounded px-4 py-2 text-sm">Crear cuenta</a>
                <a href="{{ url('/login') }}" class="border border-[#7a1f3d] text-[#7a1f3d] rounded px-4 py-2 text-sm">Entrar</a>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="font-bold text-lg">Personal municipal</h2>
            <p class="text-sm text-gray-600 mt-1">Administración, Oficialía de Partes, áreas responsables y Recursos Humanos.</p>
            <a href="{{ url('/login') }}" class="mt-4 inline-block bg-gray-800 text-white rounded px-4 py-2 text-sm">Iniciar sesión</a>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="font-bold text-lg">¿Cómo funciona?</h2>
            <ul class="text-sm mt-2 space-y-1">
                <li><span class="inline-block w-3 h-3 rounded-full bg-green-500"></span> En tiempo</li>
                <li><span class="inline-block w-3 h-3 rounded-full bg-amber-400"></span> Próxima a vencer</li>
                <li><span class="inline-block w-3 h-3 rounded-full bg-red-500"></span> Vencida</li>
            </ul>
            <p class="text-xs text-gray-500 mt-2">Plazo estimado de respuesta: 15 a 30 días hábiles.</p>
        </div>
    </section>

    <footer class="max-w-6xl mx-auto px-6 py-10 text-xs text-gray-500">
        Oficialía de Partes · Unidad de Enlace de Transformación Digital · Llave MX y WhatsApp: sujetas a factibilidad.
    </footer>
</body>
</html>