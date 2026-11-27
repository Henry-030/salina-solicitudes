<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Folio {{ $s->folio }}</h2></x-slot>
    <div class="py-6 max-w-4xl mx-auto px-4 space-y-4">
        @if(session('ok'))<div class="p-3 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif
        @include('solicitudes._datos')
        
                @if(session('error'))<div class="p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>@endif
        @if(in_array(auth()->user()->rol, ['admin', 'oficialia']))
        @include('solicitudes._canalizacion')
        @endif
        @if($s->turnados->count())
        <div class="bg-white shadow rounded p-6">
            <h3 class="font-semibold mb-2">Áreas responsables</h3>
            @foreach($s->turnados as $t)
                <div class="border-t py-3 text-sm">
                    <p><b>{{ $t->dependencia->nombre }}@if($t->dependencia->siglas) ({{ $t->dependencia->siglas }})@endif</b> <span class="text-xs text-gray-500">· {{ $t->dependencia->titular }}</span>
                        @if($t->es_copia)<span class="px-2 bg-gray-200 rounded text-xs">copia</span>@endif
                        @if($t->sugerida_por_ia)<span class="px-2 bg-purple-200 rounded text-xs">IA</span>@endif
                        · {{ ucfirst($t->estado) }} · límite {{ $t->fecha_limite?->format('d/m/Y') }}</p>
                    @foreach($t->respuestas as $resp)<p class="text-green-700">↳ {{ $resp->texto }}</p>@endforeach
                    @if(!$t->es_copia && $t->estado !== 'atendido')
                        <form method="POST" action="{{ route('turnados.responder', $t) }}" class="mt-2 flex gap-2">@csrf
                            <input name="texto" placeholder="Respuesta o evidencia del área" class="border rounded p-1 flex-1" required>
                            <button class="px-3 bg-green-600 text-white rounded">Registrar respuesta</button>
                        </form>
                    @endif
                        @if(!$t->es_copia)
                        @foreach($t->prorrogas as $p)
                            <p class="mt-1 text-purple-700">⏱ Prórroga de {{ $p->dias_adicionales }} días hábiles: <b>{{ ucfirst($p->estado) }}</b> · {{ $p->motivo }}
                            @if($p->estado === 'pendiente' && in_array(auth()->user()->rol, ['admin','oficialia']))
                                <form method="POST" action="{{ route('prorrogas.resolver', [$p, 'autorizar']) }}" class="inline">@csrf<button class="px-2 bg-green-600 text-white rounded text-xs">Autorizar</button></form>
                                <form method="POST" action="{{ route('prorrogas.resolver', [$p, 'rechazar']) }}" class="inline">@csrf<button class="px-2 bg-red-600 text-white rounded text-xs">Rechazar</button></form>
                            @endif</p>
                        @endforeach
                        @if($t->estado !== 'atendido' && !$t->prorrogas->whereIn('estado', ['pendiente','autorizada'])->count())
                            <form method="POST" action="{{ route('prorrogas.solicitar', $t) }}" class="mt-2 flex gap-2">@csrf
                                <input name="motivo" placeholder="Motivo de la prórroga (+15 días hábiles)" class="border rounded p-1 flex-1 text-xs" required>
                                <button class="px-3 bg-purple-600 text-white rounded text-xs">Solicitar prórroga</button>
                            </form>
                        @endif
                        @foreach($t->apercibimientos as $ap)
                            <p class="mt-1 text-red-700">⚠ Apercibimiento ({{ $ap->estado }}) con copia a RRHH, sujeto a validación ·
                                <a class="underline" target="_blank" href="{{ route('apercibimientos.pdf', $ap) }}">Ver PDF</a>
                            @if($ap->estado === 'borrador' && auth()->user()->rol === 'admin')
                                <form method="POST" action="{{ route('apercibimientos.validar', $ap) }}" class="inline">@csrf<button class="px-2 bg-gray-700 text-white rounded text-xs">Validar</button></form>
                            @endif</p>
                        @endforeach
                    @endif
                
                </div>
            @endforeach
        </div>
        @endif
        <div class="bg-white shadow rounded p-6">
            <h3 class="font-semibold mb-2">Historial de movimientos</h3>
            @foreach($s->movimientos as $m)
                <p class="text-sm border-t py-1">{{ $m->created_at->format('d/m/Y H:i') }} — <b>{{ $m->accion }}</b> por {{ $m->user?->name ?? 'sistema' }}</p>
            @endforeach
        </div>
    </div>
</x-app-layout>