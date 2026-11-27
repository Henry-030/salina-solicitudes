<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Solicitudes ciudadanas</h2></x-slot>
    <div class="py-6 max-w-7xl mx-auto px-4">
        @if(session('ok'))<div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif
        <a href="{{ route('solicitudes.create') }}" class="inline-block mb-4 px-4 py-2 bg-indigo-600 text-white rounded">+ Nueva solicitud</a>
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-left"><tr>
                    <th class="p-3">Folio</th><th>Solicitante</th><th>Asunto</th><th>Recepción</th><th>Límite</th><th>Estado</th><th>Semáforo</th><th></th>
                </tr></thead>
                <tbody>
                @php $col = ['verde'=>'bg-green-500','amarillo'=>'bg-yellow-400','rojo'=>'bg-red-500','azul'=>'bg-blue-500']; @endphp
                @forelse($solicitudes as $s)
                    <tr class="border-t">
                        <td class="p-3 font-mono">{{ $s->folio }}</td>
                        <td>{{ $s->solicitante->nombre }}</td>
                        <td>{{ $s->asunto }}</td>
                        <td>{{ $s->fecha_recepcion->format('d/m/Y') }}</td>
                        <td>{{ $s->fecha_limite?->format('d/m/Y') }}</td>
                        <td>{{ ucfirst(str_replace('_',' ',$s->estado)) }}</td>
                        <td><span class="inline-block w-4 h-4 rounded-full {{ $col[$s->semaforo] }}"></span></td>
                        <td><a class="text-indigo-600" href="{{ route('solicitudes.show', $s) }}">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-6 text-center text-gray-500">Aún no hay solicitudes.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $solicitudes->links() }}</div>
    </div>
</x-app-layout>