<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Consulta de solicitudes · Salina Cruz</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
<div class="bg-white shadow rounded-lg p-8 w-full max-w-md">
    <p class="text-xs uppercase tracking-wide text-gray-500 text-center">H. Ayuntamiento de Salina Cruz</p>
    <h1 class="text-xl font-bold text-center mb-1">Consulta tu solicitud</h1>
    <p class="text-sm text-gray-500 text-center mb-6">Ingresa tu folio y el teléfono o correo que registraste en ventanilla.</p>
    <form method="POST" action="{{ route('consulta.buscar') }}" class="space-y-4">
        @csrf
        <input name="folio" value="{{ old('folio', $folio) }}" placeholder="Folio (ej. SAL-2026-00001)" class="border rounded p-2 w-full font-mono uppercase" required>
        <input name="contacto" value="{{ old('contacto') }}" placeholder="Teléfono o correo electrónico" class="border rounded p-2 w-full" required>
        @error('contacto')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        @error('folio')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        <button class="w-full py-2 bg-indigo-600 text-white rounded">Consultar</button>
    </form>
    <p class="text-xs text-gray-400 text-center mt-6">Tus datos personales no se muestran en esta consulta.</p>
</div></body></html>