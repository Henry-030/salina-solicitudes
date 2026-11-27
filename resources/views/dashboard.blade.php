<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Tablero de seguimiento</h2></x-slot>
    <div class="py-6 max-w-7xl mx-auto px-4 space-y-5">
        @if(session('ok'))<div class="p-3 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif
        <div class="flex gap-3">
            <a href="{{ route('solicitudes.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded">+ Nueva solicitud</a>
            <a href="{{ route('solicitudes.index') }}" class="px-4 py-2 bg-white border rounded text-gray-700">Ver todas las solicitudes</a>
            <form method="POST" action="{{ route('plazos.revisar') }}">@csrf
            <button class="px-4 py-2 bg-amber-500 text-white rounded">🔔 Revisar plazos ahora</button></form>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
            @foreach([['Total',$c['total'],'text-gray-800'],['Recibidas',$c['recibida'],'text-indigo-600'],['Canalizadas',$c['canalizada'],'text-sky-600'],
            ['En proceso',$c['en_proceso'],'text-amber-600'],['Atendidas',$c['atendida'],'text-green-600'],['Vencidas',$c['vencidas'],'text-red-600'],['Con prórroga',$c['prorroga'],'text-purple-600']] as [$t,$n,$col])
            <div class="bg-white shadow rounded p-4 text-center"><p class="text-3xl font-bold {{ $col }}">{{ $n }}</p><p class="text-xs text-gray-500">{{ $t }}</p></div>
            @endforeach
        </div>

        <div class="bg-white shadow rounded p-4 flex flex-wrap items-center gap-6">
            <b class="text-sm">Semáforo (solicitudes abiertas)</b>
            <span class="flex items-center gap-2"><i class="w-4 h-4 rounded-full bg-green-500 inline-block"></i> {{ $c['verde'] }} en tiempo</span>
            <span class="flex items-center gap-2"><i class="w-4 h-4 rounded-full bg-yellow-400 inline-block"></i> {{ $c['amarillo'] }} por vencer</span>
            <span class="flex items-center gap-2"><i class="w-4 h-4 rounded-full bg-red-500 inline-block"></i> {{ $c['rojo'] }} atrasadas</span>
        </div>

        <form method="GET" class="bg-white shadow rounded p-4 grid grid-cols-2 md:grid-cols-5 gap-3 text-sm">
            <select name="estado" class="border rounded p-2"><option value="">Todos los estados</option>
                @foreach(['recibida','canalizada','en_proceso','atendida'] as $e)<option value="{{ $e }}" @selected(request('estado')===$e)>{{ ucfirst(str_replace('_',' ',$e)) }}</option>@endforeach</select>
            <select name="dependencia" class="border rounded p-2"><option value="">Todas las áreas</option>
                @foreach($dependencias as $d)<option value="{{ $d->id }}" @selected(request('dependencia')==$d->id)>{{ $d->nombre }}</option>@endforeach</select>
            <input type="date" name="desde" value="{{ request('desde') }}" class="border rounded p-2">
            <input type="date" name="hasta" value="{{ request('hasta') }}" class="border rounded p-2">
            <div class="flex gap-2"><button class="px-4 py-2 bg-indigo-600 text-white rounded">Filtrar</button>
                <a href="{{ route('dashboard') }}" class="px-3 py-2 text-gray-500">Limpiar</a></div>
        </form>

        @php $col = ['verde'=>'bg-green-500','amarillo'=>'bg-yellow-400','rojo'=>'bg-red-500','azul'=>'bg-blue-500']; @endphp
        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100 text-left"><tr><th class="p-3">Folio</th><th>Solicitante</th><th>Asunto</th><th>Límite</th><th>Estado</th><th>Semáforo</th><th></th></tr></thead>
                <tbody>
                @forelse($solicitudes as $s)
                    <tr class="border-t">
                        <td class="p-3 font-mono">{{ $s->folio }}</td><td>{{ $s->solicitante->nombre }}</td><td>{{ $s->asunto }}</td>
                        <td>{{ $s->fecha_limite?->format('d/m/Y') }}</td><td>{{ ucfirst(str_replace('_',' ',$s->estado)) }}</td>
                        <td><span class="inline-block w-4 h-4 rounded-full {{ $col[$s->semaforo] }}"></span></td>
                        <td><a class="text-indigo-600" href="{{ route('solicitudes.show', $s) }}">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-6 text-center text-gray-500">Sin resultados.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $solicitudes->links() }}</div>
    </div>
</x-app-layout>