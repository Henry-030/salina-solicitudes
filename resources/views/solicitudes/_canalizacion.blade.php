<style>
.cn-card { background:#fff; border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.08); border-top:5px solid #611232; padding:24px; }
.cn-head { display:flex; justify-content:space-between; align-items:flex-start; gap:16px; flex-wrap:wrap; margin-bottom:16px; }
.cn-titulo { margin:0; font-size:20px; font-weight:700; color:#611232; }
.cn-sub { margin:4px 0 0; font-size:13px; color:#777; }
.cn-ia { background:#611232; color:#fff; border:0; border-radius:8px; padding:10px 18px; font-weight:700; font-size:14px; cursor:pointer; }
.cn-ia:hover { background:#9D2449; }
.cn-ia-box { background:#faf5f7; border:1px solid #e6d3db; border-left:5px solid #611232; border-radius:10px; padding:16px; margin-bottom:20px; display:grid; gap:10px; }
.cn-fila { display:flex; flex-wrap:wrap; gap:8px; align-items:center; font-size:14px; }
.cn-fila > b { color:#611232; min-width:130px; }
.cn-chip { display:inline-block; background:#611232; color:#fff; border-radius:999px; padding:3px 12px; font-size:13px; font-weight:700; }
.cn-etq { display:inline-block; background:#eee; color:#444; border-radius:999px; padding:3px 12px; font-size:13px; }
.cn-urg { display:inline-block; color:#fff; border-radius:6px; padding:3px 12px; font-size:12px; font-weight:700; letter-spacing:.05em; }
.cn-nota { font-size:12px; color:#777; margin:0; }
.cn-falta { background:#fff7e0; border:1px solid #A57F2C; color:#7a5a10; border-radius:8px; padding:8px 12px; font-size:13px; }
.cn-buscar { width:100%; border:1px solid #c9c4bf; border-radius:8px; padding:12px 14px; font-size:15px; outline:none; margin-bottom:6px; }
.cn-buscar:focus { border-color:#611232; box-shadow:0 0 0 3px rgba(97,18,50,.15); }
.cn-h { margin:20px 0 10px; font-size:15px; font-weight:700; color:#611232; padding-bottom:6px; border-bottom:2px solid #A57F2C; }
.cn-h.cn-copia-h { color:#7a5a10; }
.cn-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(260px, 1fr)); gap:10px; }
.cn-ar { display:flex; gap:10px; align-items:flex-start; border:1px solid #ddd; border-radius:10px; padding:10px 12px; cursor:pointer; background:#fff; transition:all .15s; }
.cn-ar:hover { border-color:#A57F2C; background:#fffaf0; }
.cn-ar input { margin-top:3px; width:18px; height:18px; accent-color:#611232; flex-shrink:0; }
.cn-ar:has(input:checked) { border-color:#611232; background:#f7ebf0; box-shadow:0 0 0 2px rgba(97,18,50,.15); }
.cn-txt b { display:block; color:#611232; font-size:15px; }
.cn-txt small { display:block; color:#555; font-size:12px; line-height:1.3; }
.cn-sug .cn-ar { border-color:#611232; background:#fbf3f6; }
.cn-cop .cn-ar { border-color:#A57F2C; background:#fffaf0; }
.cn-cop .cn-ar:has(input:checked) { background:#f6e9c8; box-shadow:0 0 0 2px rgba(165,127,44,.3); }
.cn-cop .cn-ar input { accent-color:#A57F2C; }
.cn-pie { display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap; margin-top:22px; padding-top:16px; border-top:1px solid #eee; }
.cn-cuenta { font-size:15px; color:#444; }
.cn-cuenta b { color:#611232; font-size:20px; }
.cn-turnar { background:#611232; color:#fff; border:0; border-radius:10px; padding:14px 28px; font-size:16px; font-weight:700; cursor:pointer; }
.cn-turnar:hover { background:#9D2449; }
</style>

@php
    $sigIa = collect($s->sugerencia?->areas_sugeridas)->pluck('siglas')->all();
    $sug = $dependencias->filter(fn ($d) => in_array($d->siglas, $sigIa) && !$d->copia_obligatoria);
    $cop = $dependencias->filter(fn ($d) => $d->copia_obligatoria);
    $otr = $dependencias->reject(fn ($d) => in_array($d->siglas, $sigIa) || $d->copia_obligatoria);
    $grupos = [
        ['t' => '&#10024; Sugeridas por la IA', 'c' => 'cn-sug', 'h' => '', 'l' => $sug],
        ['t' => '&Aacute;reas municipales', 'c' => 'cn-otr', 'h' => '', 'l' => $otr],
        ['t' => 'Reciben copia (Presidencia y Secretar&iacute;a)', 'c' => 'cn-cop', 'h' => 'cn-copia-h', 'l' => $cop],
    ];
@endphp

<div class="cn-card">
    <div class="cn-head">
        <div>
            <h3 class="cn-titulo">Canalizaci&oacute;n a &aacute;reas</h3>
            <p class="cn-sub">Revisa la sugerencia, ajusta las &aacute;reas y turna.</p>
        </div>
        <form method="POST" action="{{ route('solicitudes.sugerir', $s) }}">@csrf
            <button class="cn-ia">&#10024; Sugerir con IA</button>
        </form>
    </div>

    @if($s->sugerencia)
        @php
            $urg = $s->sugerencia->urgencia ?? null;
            $colUrg = ['alta' => '#c62828', 'media' => '#A57F2C', 'baja' => '#2e7d32'][$urg] ?? '#666';
        @endphp
        <div class="cn-ia-box">
            <div class="cn-fila"><b>&Aacute;reas sugeridas</b>
                @forelse($s->sugerencia->areas_sugeridas as $a)<span class="cn-chip">{{ $a['siglas'] }}</span>@empty<span class="cn-nota">Sin coincidencias, elige manualmente.</span>@endforelse
            </div>
            <div class="cn-fila"><b>Etiquetas</b>
                @forelse(($s->sugerencia->etiquetas_sugeridas ?? []) as $e)<span class="cn-etq">{{ $e }}</span>@empty<span class="cn-nota">Sin etiquetas</span>@endforelse
            </div>
            @if(!empty($s->sugerencia->urgencia))
                <div class="cn-fila"><b>Urgencia</b>
                    <span class="cn-urg" style="background:{{ $colUrg }}">{{ strtoupper($s->sugerencia->urgencia) }}</span>
                    <span class="cn-nota">{{ $s->sugerencia->motivo_urgencia }}</span>
                </div>
            @endif
            @if(!empty($s->sugerencia->resumen))
                <div class="cn-fila"><b>Resumen</b><span>{{ $s->sugerencia->resumen }}</span></div>
            @endif
            @if(!empty($s->sugerencia->datos_faltantes))
                <div class="cn-falta"><b>&#9888; Datos faltantes:</b> {{ implode('; ', $s->sugerencia->datos_faltantes) }}</div>
            @endif
            <p class="cn-nota">Sugerencia autom&aacute;tica: el personal de Oficial&iacute;a decide la canalizaci&oacute;n final.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('solicitudes.turnar', $s) }}" id="cn-form">@csrf
        <input type="search" id="cn-buscar" class="cn-buscar" placeholder="Buscar &aacute;rea por nombre o siglas...">

        @foreach($grupos as $g)
            @if($g['l']->count())
                <h4 class="cn-h {{ $g['h'] }}">{!! $g['t'] !!}</h4>
                <div class="cn-grid {{ $g['c'] }}">
                    @foreach($g['l'] as $d)
                        <label class="cn-ar" data-t="{{ mb_strtolower($d->nombre . ' ' . $d->siglas) }}">
                            <input type="checkbox" name="dependencias[]" value="{{ $d->id }}" @checked(in_array($d->siglas, $sigIa))>
                            <span class="cn-txt">
                                @if($d->siglas)<b>{{ $d->siglas }}</b>@endif
                                <small>{{ $d->nombre }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
        @endforeach

        <div class="cn-pie">
            <span class="cn-cuenta"><b id="cn-n">0</b> &aacute;reas seleccionadas</span>
            <button type="submit" class="cn-turnar">Turnar a las &aacute;reas seleccionadas</button>
        </div>
    </form>
</div>

<script>
(function () {
    var f = document.getElementById('cn-form');
    if (!f) return;
    var n = document.getElementById('cn-n');
    var b = document.getElementById('cn-buscar');
    function cuenta() { n.textContent = f.querySelectorAll('input[name="dependencias[]"]:checked').length; }
    f.addEventListener('change', cuenta);
    cuenta();
    b.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
    b.addEventListener('input', function () {
        var q = b.value.toLowerCase().trim();
        f.querySelectorAll('.cn-ar').forEach(function (l) {
            l.style.display = (!q || l.getAttribute('data-t').indexOf(q) > -1) ? '' : 'none';
        });
    });
})();
</script>