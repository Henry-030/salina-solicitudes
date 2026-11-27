<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Tablero de seguimiento</h2></x-slot>
    <style>
        .sd-wrap{max-width:80rem;margin:0 auto;padding:24px 16px;display:flex;flex-direction:column;gap:20px}
        .sd-ok{padding:12px 16px;background:#dcfce7;color:#166534;border-radius:8px}
        .sd-acciones{display:flex;flex-wrap:wrap;gap:12px;align-items:center}
        .sd-btn{display:inline-flex;align-items:center;gap:8px;padding:11px 20px;border-radius:8px;font-weight:600;font-size:14px;text-decoration:none;cursor:pointer;border:2px solid transparent;transition:.15s}
        .sd-btn:hover{filter:brightness(1.1);transform:translateY(-1px)}
        .sd-guinda{background:#611232;color:#fff}
        .sd-blanco{background:#fff;color:#611232;border-color:#611232}
        .sd-dorado{background:#A57F2C;color:#fff}
        .sd-cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:14px}
        .sd-card{background:#fff;border-radius:12px;padding:18px 12px;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.08);border-top:5px solid var(--c)}
        .sd-card .n{font-size:38px;font-weight:800;line-height:1;color:var(--c)}
        .sd-card .t{margin-top:8px;font-size:12px;font-weight:600;letter-spacing:.05em;text-transform:uppercase;color:#6b7280}
        .sd-caja{background:#fff;border-radius:12px;padding:16px 20px;box-shadow:0 2px 8px rgba(0,0,0,.08)}
        .sd-semaforo{display:flex;flex-wrap:wrap;align-items:center;gap:28px}
        .sd-semaforo b{color:#611232}
        .sd-dot{display:inline-block;width:16px;height:16px;border-radius:50%;vertical-align:middle;margin-right:6px}
        .sd-filtros{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;align-items:center}
        .sd-filtros select,.sd-filtros input{border:1px solid #d1d5db;border-radius:8px;padding:9px;font-size:14px;width:100%}
        .sd-tabla{width:100%;border-collapse:collapse;font-size:14px}
        .sd-tabla th{background:#611232;color:#fff;text-align:left;padding:12px;font-weight:600}
        .sd-tabla td{padding:12px;border-top:1px solid #e5e7eb}
        .sd-tabla tr:hover td{background:#faf5f7}
        .sd-link{color:#611232;font-weight:700;text-decoration:none}
        .sd-link:hover{text-decoration:underline}
    </style>

    <div class="sd-wrap">
        @if(session('ok'))
            <div class="sd-ok">{{ session('ok') }}</div>
        @endif

        <div class="sd-acciones">
            @if(in_array(auth()->user()->rol, ['admin', 'oficialia']))
            <a href="{{ route('solicitudes.create') }}" class="sd-btn sd-guinda">+ Nueva solicitud</a>
            @endif
            <a href="{{ route('solicitudes.index') }}" class="sd-btn sd-blanco">Ver todas las solicitudes</a>
            @if(in_array(auth()->user()->rol, ['admin', 'oficialia']))
            <form method="POST" action="{{ route('plazos.revisar') }}" style="margin:0">@csrf
                <button type="submit" class="sd-btn sd-dorado">&#128276; Revisar plazos ahora</button>
            </form>
            @endif
        </div>

        <div class="sd-cards">
            @foreach([['Total',$c['total'],'#374151'],['Recibidas',$c['recibida'],'#611232'],['Canalizadas',$c['canalizada'],'#0369a1'],['En proceso',$c['en_proceso'],'#d97706'],['Atendidas',$c['atendida'],'#15803d'],['Vencidas',$c['vencidas'],'#dc2626'],['Con pr&oacute;rroga',$c['prorroga'],'#7e22ce']] as [$t,$n,$color])
                <div class="sd-card" style="--c: {{ $color }}"><div class="n">{{ $n }}</div><div class="t">{!! $t !!}</div></div>
            @endforeach
        </div>

        <div class="sd-caja sd-semaforo">
            <b>Sem&aacute;foro (solicitudes abiertas)</b>
            <span><i class="sd-dot" style="background:#22c55e"></i>{{ $c['verde'] }} en tiempo</span>
            <span><i class="sd-dot" style="background:#facc15"></i>{{ $c['amarillo'] }} por vencer</span>
            <span><i class="sd-dot" style="background:#ef4444"></i>{{ $c['rojo'] }} atrasadas</span>
        </div>

        <form method="GET" class="sd-caja sd-filtros">
            <select name="estado">
                <option value="">Todos los estados</option>
                @foreach(['recibida','canalizada','en_proceso','atendida'] as $e)
                    <option value="{{ $e }}" @selected(request('estado')===$e)>{{ ucfirst(str_replace('_',' ',$e)) }}</option>
                @endforeach
            </select>
            <select name="dependencia">
                <option value="">Todas las &aacute;reas</option>
                @foreach($dependencias as $d)
                    <option value="{{ $d->id }}" @selected(request('dependencia')==$d->id)>{{ $d->nombre }}</option>
                @endforeach
            </select>
            <div><label style="display:block;font-size:12px;font-weight:600;color:#611232;margin-bottom:4px">Desde</label><input type="date" name="desde" value="{{ request('desde') }}"></div>
            <div><label style="display:block;font-size:12px;font-weight:600;color:#611232;margin-bottom:4px">Hasta</label><input type="date" name="hasta" value="{{ request('hasta') }}"></div>
            <div style="display:flex;gap:10px;align-items:center">
                <button type="submit" class="sd-btn sd-guinda" style="padding:9px 18px">Filtrar</button>
                <a href="{{ route('dashboard') }}" class="sd-link" style="font-weight:500">Limpiar</a>
            </div>
        </form>

        @php $semcol = ['verde'=>'#22c55e','amarillo'=>'#facc15','rojo'=>'#ef4444','azul'=>'#3b82f6']; @endphp
        <div class="sd-caja" style="padding:0;overflow-x:auto">
            <table class="sd-tabla">
                <thead><tr><th>Folio</th><th>Solicitante</th><th>Asunto</th><th>L&iacute;mite</th><th>Estado</th><th>Sem&aacute;foro</th><th></th></tr></thead>
                <tbody>
                @forelse($solicitudes as $s)
                    <tr>
                        <td style="font-family:monospace;font-weight:600">{{ $s->folio }}</td>
                        <td>{{ $s->solicitante->nombre }}</td>
                        <td>{{ $s->asunto }}</td>
                        <td>{{ $s->fecha_limite?->format('d/m/Y') }}</td>
                        <td>{{ ucfirst(str_replace('_',' ',$s->estado)) }}</td>
                        <td><span class="sd-dot" style="background: {{ $semcol[$s->semaforo] ?? '#9ca3af' }}"></span></td>
                        <td><a class="sd-link" href="{{ route('solicitudes.show', $s) }}">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="padding:24px;text-align:center;color:#6b7280">Sin resultados.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div>{{ $solicitudes->links() }}</div>
    </div>
</x-app-layout>