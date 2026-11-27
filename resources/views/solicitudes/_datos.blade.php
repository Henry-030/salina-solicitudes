<style>
.dt-card { background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.08); border-top:5px solid #A57F2C; padding:24px; }
.dt-top { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:18px; }
.dt-small { margin:0; font-size:12px; letter-spacing:.08em; text-transform:uppercase; color:#888; }
.dt-asunto { margin:4px 0 0; font-size:24px; font-weight:700; color:#611232; }
.dt-estado { display:inline-block; color:#fff; border-radius:999px; padding:6px 18px; font-size:14px; font-weight:700; }
.dt-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(210px, 1fr)); gap:12px; }
.dt-item { background:#faf8f6; border:1px solid #eee; border-radius:10px; padding:10px 14px; }
.dt-item span { display:block; font-size:11px; letter-spacing:.06em; text-transform:uppercase; color:#A57F2C; font-weight:700; }
.dt-item b { display:block; margin-top:3px; font-size:15px; color:#2b2b2b; font-weight:600; word-break:break-word; }
.dt-desc { margin-top:14px; background:#faf5f7; border-left:5px solid #611232; border-radius:8px; padding:14px 16px; }
.dt-desc span { display:block; font-size:11px; letter-spacing:.06em; text-transform:uppercase; color:#611232; font-weight:700; margin-bottom:4px; }
.dt-desc p { margin:0; font-size:15px; color:#333; line-height:1.5; }
.dt-btns { display:flex; gap:12px; align-items:center; flex-wrap:wrap; margin-top:18px; }
.dt-btn { display:inline-block; background:#611232; color:#fff; border-radius:8px; padding:11px 22px; font-weight:700; font-size:14px; text-decoration:none; }
.dt-btn:hover { background:#9D2449; }
.dt-volver { color:#611232; font-weight:700; font-size:14px; text-decoration:none; }
.dt-volver:hover { text-decoration:underline; }
.dt-peligro { margin-top:20px; border:1px solid #e3b5b5; background:#fff5f5; border-radius:10px; padding:14px 16px; }
.dt-peligro p { margin:0 0 8px; font-size:13px; font-weight:700; color:#b00020; }
.dt-peligro form { display:flex; gap:10px; flex-wrap:wrap; }
.dt-peligro input { flex:1; min-width:240px; border:1px solid #d9b0b0; border-radius:8px; padding:9px 12px; font-size:14px; }
.dt-peligro button { background:#b00020; color:#fff; border:0; border-radius:8px; padding:9px 18px; font-weight:700; font-size:14px; cursor:pointer; }
.dt-peligro button:hover { background:#8a0019; }
.dt-exp { background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.08); border-top:5px solid #002F2A; padding:24px; margin-top:16px; }
.dt-exp h3 { margin:0 0 12px; font-size:20px; font-weight:700; color:#002F2A; }
.dt-doc { display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; border:1px solid #dfe8e6; background:#f6faf9; border-radius:10px; padding:10px 14px; margin-bottom:8px; }
.dt-doc b { color:#002F2A; font-size:15px; }
.dt-hash { font-family:Consolas,monospace; font-size:12px; background:#e3eeec; color:#014a42; border-radius:6px; padding:3px 8px; }
.dt-vacio { margin:0; font-size:14px; color:#777; }
</style>

@php
    $colEst = ['recibida' => '#611232', 'canalizada' => '#1565c0', 'en_proceso' => '#d9822b', 'atendida' => '#2e7d32'][$s->estado] ?? '#666';
@endphp

<div class="dt-card">
    <div class="dt-top">
        <div>
            <p class="dt-small">Asunto de la solicitud</p>
            <h3 class="dt-asunto">{{ $s->asunto }}</h3>
        </div>
        <span class="dt-estado" style="background:{{ $colEst }}">{{ ucfirst(str_replace('_', ' ', $s->estado)) }}</span>
    </div>

    <div class="dt-grid">
        <div class="dt-item"><span>Solicitante</span><b>{{ $s->solicitante->nombre }}</b></div>
        <div class="dt-item"><span>Tel&eacute;fono</span><b>{{ $s->solicitante->telefono }}</b></div>
        <div class="dt-item"><span>Correo</span><b>{{ $s->solicitante->correo }}</b></div>
        <div class="dt-item"><span>Colonia</span><b>{{ $s->solicitante->colonia }}</b></div>
        <div class="dt-item"><span>Recepci&oacute;n</span><b>{{ $s->fecha_recepcion->format('d/m/Y') }}</b></div>
        <div class="dt-item"><span>L&iacute;mite</span><b>{{ $s->fecha_limite?->format('d/m/Y') }}</b></div>
        <div class="dt-item"><span>Recibi&oacute;</span><b>{{ $s->recibidoPor->name }}</b></div>
    </div>

    <div class="dt-desc">
        <span>Descripci&oacute;n</span>
        <p>{{ $s->descripcion }}</p>
    </div>

    <div class="dt-btns">
        <a href="{{ route('solicitudes.acuse', $s) }}" target="_blank" class="dt-btn">Imprimir acuse (PDF)</a>
        @php
            $tel = preg_replace('/\D/', '', $s->solicitante->telefono);
            if (strlen($tel) === 10) { $tel = '52' . $tel; }
            $msgWa = 'H. Ayuntamiento de Salina Cruz: hola ' . $s->solicitante->nombre . ', su solicitud con folio ' . $s->folio . ' esta en estado "' . str_replace('_', ' ', $s->estado) . '". Consulte su avance en ' . url('/consulta') . '?folio=' . $s->folio;
        @endphp
        <a href="https://wa.me/{{ $tel }}?text={{ rawurlencode($msgWa) }}" target="_blank" rel="noopener" class="dt-btn" style="background:#128C4A">Avisar por WhatsApp</a>
        <a href="{{ route('solicitudes.index') }}" class="dt-volver">&larr; Volver</a>
    </div>

    @if(Auth::user()->rol === 'admin')
        <div class="dt-peligro">
            <p>Zona de administrador: eliminar expediente</p>
            <form method="POST" action="{{ route('solicitudes.destroy', $s) }}"
                  onsubmit="return confirm('&iquest;Eliminar el expediente {{ $s->folio }}? Quedar&aacute; registrado.');">
                @csrf
                @method('DELETE')
                <input type="text" name="motivo" required minlength="10" placeholder="Motivo de la eliminaci&oacute;n (m&iacute;n. 10 caracteres)">
                <button type="submit">Eliminar expediente</button>
            </form>
        </div>
    @endif
</div>

<div class="dt-exp">
    <h3>Expediente</h3>
    @forelse($s->documentos as $doc)
        <div class="dt-doc">
            <b>&#128196; {{ $doc->nombre_original }}</b>
            <span class="dt-hash">SHA-256: {{ substr($doc->hash_sha256, 0, 12) }}&hellip;</span>
        </div>
    @empty
        <p class="dt-vacio">Sin documentos adjuntos.</p>
    @endforelse
</div>