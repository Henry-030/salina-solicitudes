@php
    $pasos = ['recibida' => 'Recibida', 'canalizada' => 'Canalizada', 'en_proceso' => 'En proceso', 'atendida' => 'Atendida'];
    $idx = array_search($s->estado, array_keys($pasos)); $idx = $idx === false ? 0 : $idx;
    $etiquetas = [
        'registro' => 'Solicitud recibida en Oficialía de Partes',
        'acuse_generado' => 'Acuse de recibo emitido',
        'turnado' => 'Turnada a las áreas municipales competentes',
        'respuesta_area' => 'Un área municipal registró su respuesta',
    ];
    $partes = explode(' ', $s->solicitante->nombre);
    $nombre = array_shift($partes) . ' ' . collect($partes)->map(fn ($p) => mb_substr($p, 0, 1) . '.')->implode(' ');
    $respuestas = $s->turnados->where('es_copia', false)->flatMap(fn ($t) => $t->respuestas->map(fn ($r) => [$t->dependencia->nombre, $r]));
@endphp
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Folio {{ $s->folio }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="bg-gray-100 min-h-screen p-4">
<div class="max-w-2xl mx-auto space-y-4">
    <div class="bg-white shadow rounded-lg p-6">
        <p class="text-xs uppercase tracking-wide text-gray-500">H. Ayuntamiento de Salina Cruz · Oficialía de Partes</p>
        <h1 class="text-2xl font-bold font-mono mt-1">{{ $s->folio }}</h1>
        <p class="text-sm text-gray-600 mt-1">{{ $s->asunto }}</p>
        <p class="text-sm text-gray-500">Solicitante: {{ $nombre }} · Recibida el {{ $s->fecha_recepcion->format('d/m/Y') }}</p>
        <div class="flex mt-6">
            @foreach($pasos as $k => $lbl)
                <div class="flex-1 text-center">
                    <div class="mx-auto w-8 h-8 rounded-full flex items-center justify-center text-sm text-white {{ $loop->index <= $idx ? 'bg-green-500' : 'bg-gray-300' }}">{{ $loop->index <= $idx ? '✓' : $loop->iteration }}</div>
                    <p class="text-xs mt-1 {{ $loop->index === $idx ? 'font-bold' : 'text-gray-500' }}">{{ $lbl }}</p>
                </div>
            @endforeach
        </div>
        <p class="text-xs text-gray-500 mt-4">Plazo estimado de respuesta: 15 a 30 días hábiles. Primer plazo: {{ $s->fecha_limite?->format('d/m/Y') }}.</p>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="font-semibold mb-2">Respuestas de las áreas</h2>
        @forelse($respuestas as [$dep, $r])
            <div class="border-t py-2 text-sm"><b>{{ $dep }}</b> · {{ $r->created_at->format('d/m/Y') }}<p class="text-gray-700">{{ $r->texto }}</p></div>
        @empty
            <p class="text-sm text-gray-500">Aún no hay respuestas. Te avisaremos cuando haya cambios.</p>
        @endforelse
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="font-semibold mb-2">Documentos disponibles</h2>
        @forelse($s->documentos as $doc)
            <a href="{{ route('consulta.documento', [$s->folio, $doc]) }}" class="block text-sm text-indigo-600 py-1">⬇ {{ $doc->nombre_original }}</a>
        @empty
            <p class="text-sm text-gray-500">No hay documentos para descargar por ahora.</p>
        @endforelse
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="font-semibold mb-2">Seguimiento</h2>
        @foreach($s->movimientos->filter(fn ($m) => isset($etiquetas[$m->accion])) as $m)
            <p class="text-sm border-t py-1"><span class="text-gray-400">{{ $m->created_at->format('d/m/Y H:i') }}</span> — {{ $etiquetas[$m->accion] }}</p>
        @endforeach
    </div>
    <p class="text-center"><a href="{{ route('consulta.form') }}" class="text-sm text-gray-500">← Nueva consulta</a></p>
</div></body></html>