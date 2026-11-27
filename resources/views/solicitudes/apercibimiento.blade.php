@php
    $p = public_path('img/membrete.png');
    $fondo = file_exists($p) ? 'data:image/png;base64,' . base64_encode(file_get_contents($p)) : null;
    $t = $ap->turnado; $s = $t->solicitud;
@endphp
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8">
<style>
 @page { margin: 0; }
 body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#222;margin:0}
 .fondo{position:fixed;top:0;left:0;width:612pt;height:792pt}
 .cont{position:absolute;top:185pt;left:62pt;width:488pt;line-height:1.5}
 .borrador{border:2px solid #d0202a;color:#d0202a;padding:6px;text-align:center;font-weight:bold;margin:10px 0}
</style></head><body>
@if($fondo)<img class="fondo" src="{{ $fondo }}">@endif
<div class="cont">
 <p style="text-align:right">Salina Cruz, Oaxaca, a {{ now()->format('d/m/Y') }}</p>
 <p><b>{{ $t->dependencia->titular }}</b><br>{{ $t->dependencia->nombre }}<br>PRESENTE</p>
 <p style="text-align:center"><b>APERCIBIMIENTO POR FALTA DE RESPUESTA</b></p>
 <p>Por este medio se le hace de su conocimiento que la solicitud con folio <b>{{ $s->folio }}</b>, relativa a «{{ $s->asunto }}», turnada a esa área el {{ $t->fecha_canalizacion->format('d/m/Y') }}, concluyó su plazo de atención el {{ $t->fecha_limite->format('d/m/Y') }} sin que Oficialía de Partes recibiera respuesta o evidencia de atención.</p>
 <p>Se le exhorta a remitir a la brevedad la respuesta correspondiente. Se envía copia a {{ $rrhh->nombre ?? 'Recursos Humanos' }}.</p>
 <div class="borrador">DOCUMENTO PRELIMINAR · SUJETO A VALIDACIÓN DE LAS AUTORIDADES DEL AYUNTAMIENTO<br>Estado: {{ strtoupper($ap->estado) }}</div>
 <p style="margin-top:50px;text-align:center">______________________________<br>Oficialía de Partes</p>
</div></body></html>
