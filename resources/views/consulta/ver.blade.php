@php
    $pasos = ['recibida' => 'Recibida', 'canalizada' => 'Canalizada', 'en_proceso' => 'En proceso', 'atendida' => 'Atendida'];
    $idx = array_search($s->estado, array_keys($pasos)); $idx = $idx === false ? 0 : $idx;
    $etiquetas = [
        'registro' => 'Solicitud recibida en Oficial&iacute;a de Partes',
        'acuse_generado' => 'Acuse de recibo emitido',
        'turnado' => 'Turnada a las &aacute;reas municipales competentes',
        'respuesta_area' => 'Un &aacute;rea municipal registr&oacute; su respuesta',
    ];
    $partes = explode(' ', $s->solicitante->nombre);
    $nombre = array_shift($partes) . ' ' . collect($partes)->map(fn ($p) => mb_substr($p, 0, 1) . '.')->implode(' ');
    $respuestas = $s->turnados->where('es_copia', false)->flatMap(fn ($t) => $t->respuestas->map(fn ($r) => [$t->dependencia->nombre, $r]));
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Folio {{ $s->folio }}</title>
<style>
:root { --guinda:#611232; --rojo:#9D2449; --oscuro:#3b0a1e; --dorado:#A57F2C; --verde:#002F2A; --gris:#f3f1ef; }
* { box-sizing:border-box; }
body { margin:0; font-family:"Figtree","Segoe UI",Arial,sans-serif; background:var(--gris); color:#2b2b2b; min-height:100vh; display:flex; flex-direction:column; }
a { text-decoration:none; }
.wrap { max-width:1100px; margin:0 auto; padding:0 24px; width:100%; }
.cont { max-width:760px; margin:0 auto; width:100%; padding:0 16px; }
header { background:var(--guinda); color:#fff; border-bottom:4px solid var(--dorado); }
header .wrap { display:flex; justify-content:space-between; align-items:center; padding-top:16px; padding-bottom:16px; }
header .marca b { font-size:20px; display:block; }
header .marca small { opacity:.8; font-size:12px; }
header nav a { color:#fff; font-weight:600; margin-left:24px; font-size:15px; }
header nav a:hover { text-decoration:underline; }
.hero { background:linear-gradient(160deg, var(--oscuro) 0%, var(--guinda) 55%, var(--rojo) 100%); color:#fff; padding:36px 0 80px; border-radius:0 0 50% 50% / 0 0 40px 40px; text-align:center; }
.hero small { opacity:.85; letter-spacing:.08em; text-transform:uppercase; font-size:12px; }
.hero h1 { font-size:36px; margin:6px 0 8px; font-family:Consolas,monospace; }
.hero p { margin:0; opacity:.92; font-size:17px; }
main { flex:1; }
.tarjeta { background:#fff; border-radius:12px; padding:24px; box-shadow:0 4px 16px rgba(0,0,0,.12); border-top:5px solid var(--guinda); margin-bottom:20px; }
.tarjeta.primera { margin-top:-50px; border-top-color:var(--dorado); }
.tarjeta h2 { margin:0 0 12px; font-size:19px; color:var(--guinda); }
.datos { font-size:14px; color:#555; margin:0 0 4px; }
.pasos { display:flex; margin:22px 0 6px; }
.paso { flex:1; text-align:center; position:relative; }
.paso:not(:last-child)::after { content:""; position:absolute; top:17px; left:calc(50% + 20px); right:calc(-50% + 20px); height:3px; background:#ddd; }
.paso.ok:not(:last-child)::after { background:var(--verde); }
.circ { width:36px; height:36px; border-radius:50%; margin:0 auto; display:flex; align-items:center; justify-content:center; background:#ddd; color:#fff; font-weight:700; position:relative; z-index:1; }
.paso.ok .circ { background:var(--verde); }
.paso.actual .circ { background:var(--dorado); box-shadow:0 0 0 4px rgba(165,127,44,.25); }
.paso p { font-size:12px; margin:6px 0 0; color:#777; }
.paso.actual p { font-weight:700; color:var(--guinda); }
.plazo { font-size:13px; color:#666; margin:14px 0 0; }
.resp { border-top:1px solid #eee; padding:10px 0; font-size:14px; }
.resp p { margin:4px 0 0; color:#444; }
.vacio { font-size:14px; color:#777; margin:0; }
.doc { display:block; padding:9px 12px; margin:6px 0; border:1px solid var(--guinda); color:var(--guinda); border-radius:8px; font-size:14px; font-weight:600; }
.doc:hover { background:var(--guinda); color:#fff; }
.mov { border-top:1px solid #eee; padding:8px 0; font-size:14px; }
.mov span { color:#888; margin-right:6px; }
.nueva { display:inline-block; margin:6px 0 10px; color:var(--guinda); font-weight:700; font-size:14px; }
.nueva:hover { text-decoration:underline; }
footer { margin-top:30px; background:var(--verde); color:#cfe3df; font-size:13px; padding:22px 0; border-top:4px solid var(--dorado); }
</style>
</head>
<body>
<header>
    <div class="wrap">
        <div class="marca">
            <b>H. Ayuntamiento de Salina Cruz</b>
            <small>Oficial&iacute;a de Partes &middot; Periodo 2025-2027</small>
        </div>
        <nav>
            <a href="{{ url('/') }}">Inicio</a>
            <a href="{{ route('consulta.form') }}">Nueva consulta</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="wrap">
        <small>Folio de tu solicitud</small>
        <h1>{{ $s->folio }}</h1>
        <p>{{ $s->asunto }}</p>
    </div>
</section>

<main class="cont">
    <div class="tarjeta primera">
        <p class="datos">Solicitante: <b>{{ $nombre }}</b> &middot; Recibida el {{ $s->fecha_recepcion->format('d/m/Y') }}</p>
        <div class="pasos">
            @foreach($pasos as $k => $lbl)
                <div class="paso {{ $loop->index < $idx ? 'ok' : '' }} {{ $loop->index === $idx ? 'actual' : '' }}">
                    <div class="circ">@if($loop->index < $idx)&#10003;@else{{ $loop->iteration }}@endif</div>
                    <p>{{ $lbl }}</p>
                </div>
            @endforeach
        </div>
        <p class="plazo">Plazo estimado de respuesta: 15 a 30 d&iacute;as h&aacute;biles. Primer plazo: {{ $s->fecha_limite?->format('d/m/Y') }}.</p>
    </div>

    <div class="tarjeta">
        <h2>Respuestas de las &aacute;reas</h2>
        @forelse($respuestas as [$dep, $r])
            <div class="resp"><b>{{ $dep }}</b> &middot; {{ $r->created_at->format('d/m/Y') }}<p>{{ $r->texto }}</p></div>
        @empty
            <p class="vacio">A&uacute;n no hay respuestas. Te avisaremos cuando haya cambios.</p>
        @endforelse
    </div>

    <div class="tarjeta">
        <h2>Documentos disponibles</h2>
        @forelse($s->documentos as $doc)
            <a href="{{ route('consulta.documento', [$s->folio, $doc]) }}" class="doc">&#8595; {{ $doc->nombre_original }}</a>
        @empty
            <p class="vacio">No hay documentos para descargar por ahora.</p>
        @endforelse
    </div>

    <div class="tarjeta">
        <h2>Seguimiento</h2>
        @foreach($s->movimientos->filter(fn ($m) => isset($etiquetas[$m->accion])) as $m)
            <p class="mov"><span>{{ $m->created_at->format('d/m/Y H:i') }}</span> &mdash; {!! $etiquetas[$m->accion] !!}</p>
        @endforeach
    </div>

    <a class="nueva" href="{{ route('consulta.form') }}">&#8592; Nueva consulta</a>
</main>

<footer>
    <div class="wrap">H. Ayuntamiento de Salina Cruz &middot; Oficial&iacute;a de Partes &middot; Unidad de Enlace de Transformaci&oacute;n Digital</div>
</footer>
</body>
</html>