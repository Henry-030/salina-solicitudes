<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Mis solicitudes</h2>
    </x-slot>
    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow sm:rounded-lg">
            <p class="text-sm text-gray-600 mb-4">Aquí aparecen las solicitudes registradas en ventanilla con tu correo: {{ auth()->user()->email }}</p>
            @forelse($solicitudes as $s)
                <div class="flex justify-between items-center border-b py-3">
                    <div>
                        <p class="font-semibold">{{ $s->folio }} · {{ $s->asunto }}</p>
                        <p class="text-xs text-gray-500">Recibida {{ $s->fecha_recepcion?->format('d/m/Y') }} · Límite {{ $s->fecha_limite?->format('d/m/Y') }} · Estado: {{ ucfirst($s->estado) }}</p>
                    </div>
                    <form method="POST" action="{{ route('consulta.directa') }}">@csrf<input type="hidden" name="folio" value="{{ $s->folio }}"><button type="submit" style="background:#611232;color:#fff;border-radius:6px;padding:6px 14px;font-size:14px;border:0;cursor:pointer">Consultar</button></form>
                </div>
            @empty
                <p class="text-gray-500">Aún no hay solicitudes con tu correo. Pide en ventanilla que registren el mismo correo de tu cuenta.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>