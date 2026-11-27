<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Folio {{ $s->folio }}</h2></x-slot>
    <div class="py-6 max-w-4xl mx-auto px-4 space-y-4">
        @if(session('ok'))<div class="p-3 bg-green-100 text-green-800 rounded">{{ session('ok') }}</div>@endif
        <div class="bg-white shadow rounded p-6 space-y-1">
            <p><b>Asunto:</b> {{ $s->asunto }}</p>
            <p><b>Solicitante:</b> {{ $s->solicitante->nombre }} · {{ $s->solicitante->telefono }} · {{ $s->solicitante->correo }}</p>
            <p><b>Colonia:</b> {{ $s->solicitante->colonia }}</p>
            <p><b>Recepción:</b> {{ $s->fecha_recepcion->format('d/m/Y') }} · <b>Límite:</b> {{ $s->fecha_limite?->format('d/m/Y') }}</p>
            <p><b>Estado:</b> {{ ucfirst($s->estado) }} · <b>Recibió:</b> {{ $s->recibidoPor->name }}</p>
            <p><b>Descripción:</b> {{ $s->descripcion }}</p>
            <a href="{{ route('solicitudes.acuse', $s) }}" target="_blank" class="inline-block mt-3 px-4 py-2 bg-indigo-600 text-white rounded">Imprimir acuse (PDF)</a>
            <a href="{{ route('solicitudes.index') }}" class="inline-block mt-3 ml-2 text-gray-600">← Volver</a>
                        @if(Auth::user()->rol === 'admin')
                <form method="POST" action="{{ route('solicitudes.destroy', $s) }}" class="mt-4 flex gap-2 items-center"
                      onsubmit="return confirm('¿Eliminar el expediente {{ $s->folio }}? Quedará registrado.');">
                    @csrf
                    @method('DELETE')
                    <input type="text" name="motivo" required minlength="10"
                           placeholder="Motivo de la eliminación (mín. 10 caracteres)"
                           class="border rounded px-2 py-1 text-sm flex-1">
                    <button class="px-3 py-1 bg-red-600 text-white rounded text-sm">Eliminar expediente</button>
                </form>
            @endif
        </div>
        <div class="bg-white shadow rounded p-6">
            <h3 class="font-semibold mb-2">Expediente</h3>
            @forelse($s->documentos as $doc)
                <p class="text-sm">📄 {{ $doc->nombre_original }} <span class="text-gray-400 font-mono">sha256: {{ substr($doc->hash_sha256, 0, 12) }}…</span></p>
            @empty <p class="text-sm text-gray-500">Sin documentos adjuntos.</p> @endforelse
        </div>
        
                @if(session('error'))<div class="p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>@endif
        <div class="bg-white shadow rounded p-6">
            <div class="flex justify-between items-center mb-3">
                <h3 class="font-semibold">Canalización a áreas</h3>
                <form method="POST" action="{{ route('solicitudes.sugerir', $s) }}">@csrf
                    <button class="px-3 py-1 bg-purple-600 text-white rounded text-sm">✨ Sugerir con IA</button>
                </form>
            </div>
            @php $sigIa = collect($s->sugerencia?->areas_sugeridas)->pluck('siglas')->all(); @endphp
            @if($s->sugerencia)
                <div class="mb-3 p-3 bg-purple-50 rounded text-sm space-y-1">
                    <p><b>Áreas sugeridas:</b>
                        @foreach($s->sugerencia->areas_sugeridas as $a) <span class="px-2 py-0.5 bg-purple-200 rounded">{{ $a['siglas'] }}</span> @endforeach
                        @if(!count($s->sugerencia->areas_sugeridas)) Sin coincidencias, elige manualmente. @endif
                    </p>
                    <p><b>Etiquetas:</b> {{ implode(', ', $s->sugerencia->etiquetas_sugeridas ?? []) ?: '—' }}</p>
                    @if(!empty($s->sugerencia->urgencia))
                        <p><b>Urgencia sugerida:</b>
                            <span class="px-2 py-0.5 rounded text-white text-xs {{ ['alta'=>'bg-red-600','media'=>'bg-amber-500','baja'=>'bg-green-600'][$s->sugerencia->urgencia] ?? 'bg-gray-500' }}">{{ strtoupper($s->sugerencia->urgencia) }}</span>
                            <span class="text-xs text-gray-500">{{ $s->sugerencia->motivo_urgencia }}</span></p>
                    @endif
                    @if(!empty($s->sugerencia->resumen))
                        <p><b>Resumen:</b> {{ $s->sugerencia->resumen }}</p>
                    @endif
                    @if(!empty($s->sugerencia->datos_faltantes))
                        <p class="text-amber-700"><b>⚠ Datos faltantes:</b> {{ implode('; ', $s->sugerencia->datos_faltantes) }}</p>
                    @endif
                    <p class="text-gray-500 text-xs">Sugerencia automática: el personal de Oficialía decide la canalización final.</p>
                </div>
            @endif
            <form method="POST" action="{{ route('solicitudes.turnar', $s) }}">@csrf
                <div class="grid grid-cols-2 gap-1 text-sm">
                    @foreach($dependencias as $d)
                        <label class="flex gap-2"><input type="checkbox" name="dependencias[]" value="{{ $d->id }}" @checked(in_array($d->siglas, $sigIa))>
                            {{ $d->nombre }} @if($d->siglas)<b style="color:#611232">({{ $d->siglas }})</b>@endif @if($d->copia_obligatoria)<span class="text-xs text-gray-400">(recibe copia)</span>@endif</label>
                    @endforeach
                </div>
                <button class="mt-3 px-4 py-2 bg-indigo-600 text-white rounded">Turnar a las áreas seleccionadas</button>
            </form>
        </div>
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