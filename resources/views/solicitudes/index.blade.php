<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Solicitudes ciudadanas</h2></x-slot>
    <style>
        .si-wrap{max-width:80rem;margin:0 auto;padding:24px 16px}
        .si-ok{margin-bottom:16px;padding:12px 16px;background:#dcfce7;color:#166534;border-radius:8px}
        .si-btn{display:inline-block;margin-bottom:16px;padding:11px 20px;border-radius:8px;background:#611232;color:#fff;font-weight:600;font-size:14px;text-decoration:none}
        .si-caja{background:#fff;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.08);overflow-x:auto}
        .si-tabla{width:100%;border-collapse:collapse;font-size:14px}
        .si-tabla th{background:#611232;color:#fff;text-align:left;padding:12px;font-weight:600;border:1px solid #7d2a4a}
        .si-tabla td{padding:11px 12px;border:1px solid #e5e7eb}
        .si-tabla tbody tr:nth-child(even) td{background:#faf5f7}
        .si-tabla tbody tr:hover td{background:#f3e6ec}
        .si-centro{text-align:center}
        .si-folio{font-family:monospace;font-weight:700;color:#611232;white-space:nowrap}
        .si-dot{display:inline-block;width:16px;height:16px;border-radius:50%}
        .si-estado{display:inline-block;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:700}
        .si-link{color:#611232;font-weight:700;text-decoration:none}
    </style>
    <div class="si-wrap">
        @if(session('ok'))
            <div class="si-ok">{{ session('ok') }}</div>
        @endif
        @if(in_array(auth()->user()->rol, ['admin', 'oficialia']))
        <a href="{{ route('solicitudes.create') }}" class="si-btn">+ Nueva solicitud</a>
        @endif

        @php
            $semcol = ['verde'=>'#22c55e','amarillo'=>'#facc15','rojo'=>'#ef4444','azul'=>'#3b82f6'];
            $estcol = ['recibida'=>['#f3e6ec','#611232'],'canalizada'=>['#e0f2fe','#0369a1'],'en_proceso'=>['#fef3c7','#b45309'],'atendida'=>['#dcfce7','#15803d']];
        @endphp

        <div class="si-caja">
            <table class="si-tabla">
                <thead><tr>
                    <th>Folio</th><th>Solicitante</th><th>Asunto</th><th>Recepci&oacute;n</th><th>L&iacute;mite</th><th>Estado</th><th class="si-centro">Sem&aacute;foro</th><th class="si-centro">Acci&oacute;n</th>
                </tr></thead>
                <tbody>
                @forelse($solicitudes as $s)
                    @php $ec = $estcol[$s->estado] ?? ['#f3f4f6','#374151']; @endphp
                    <tr>
                        <td class="si-folio">{{ $s->folio }}</td>
                        <td>{{ $s->solicitante->nombre }}</td>
                        <td>{{ $s->asunto }}</td>
                        <td>{{ $s->fecha_recepcion->format('d/m/Y') }}</td>
                        <td>{{ $s->fecha_limite?->format('d/m/Y') }}</td>
                        <td><span class="si-estado" style="background:{{ $ec[0] }};color:{{ $ec[1] }}">{{ ucfirst(str_replace('_',' ',$s->estado)) }}</span></td>
                        <td class="si-centro"><span class="si-dot" style="background:{{ $semcol[$s->semaforo] ?? '#9ca3af' }}"></span></td>
                        <td class="si-centro"><a class="si-link" href="{{ route('solicitudes.show', $s) }}">Ver</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="padding:24px;text-align:center;color:#6b7280">A&uacute;n no hay solicitudes.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:16px">{{ $solicitudes->links() }}</div>
    </div>
</x-app-layout>