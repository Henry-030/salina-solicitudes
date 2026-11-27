@php
    $p = public_path('img/membrete.png');
    $fondo = file_exists($p) ? 'data:image/png;base64,' . base64_encode(file_get_contents($p)) : null;
@endphp
<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8">
<style>
 @page { margin: 0; }
 body{font-family:DejaVu Sans,sans-serif;font-size:11.5px;color:#222;margin:0}
 .fondo{position:fixed;top:0;left:0;width:612pt;height:792pt}
 .cont{position:absolute;top:180pt;left:62pt;width:488pt}
 .titulo{text-align:center;font-size:13px;font-weight:bold;margin:0 0 8px}
 .folio{border:2px solid #d0202a;padding:7px;text-align:center;font-size:19px;font-weight:bold;margin:6px 0 12px}
 td{padding:4px;vertical-align:top} .lbl{font-weight:bold;width:32%}
 .firma{margin-top:42px;text-align:center}
 .lema{position:fixed;bottom:62pt;left:0;width:612pt;text-align:center;font-size:12px;color:#333}
</style></head><body>

@if($fondo)<img class="fondo" src="{{ $fondo }}">@endif

<div class="cont">
 <p class="titulo">OFICIALÍA DE PARTES · ACUSE DE RECIBO</p>
 <div class="folio">FOLIO: {{ $s->folio }}</div>
 <table width="100%">
  <tr><td class="lbl">Fecha de recepción:</td><td>{{ $s->fecha_recepcion->format('d/m/Y') }}</td></tr>
  <tr><td class="lbl">Solicitante:</td><td>{{ $s->solicitante->nombre }}</td></tr>
  <tr><td class="lbl">Colonia:</td><td>{{ $s->solicitante->colonia }}</td></tr>
  <tr><td class="lbl">Asunto:</td><td>{{ $s->asunto }}</td></tr>
  <tr><td class="lbl">Recibió:</td><td>{{ $s->recibidoPor->name }}</td></tr>
  <tr><td class="lbl">Plazo estimado de respuesta:</td><td>15 a 30 días hábiles. Primer plazo vence el {{ $s->fecha_limite->format('d/m/Y') }}.</td></tr>
 </table>
 <table width="100%" style="margin-top:16px"><tr>
  <td width="62%">Conserve este acuse. Puede consultar el estado de su solicitud escaneando el código QR o con su folio.</td>
  <td align="center"><img src="{{ $qr }}" width="105"><br>Consulta tu trámite</td>
 </tr></table>
 <div class="firma">______________________________<br>{{ $s->recibidoPor->name }}<br>Oficialía de Partes</div>
</div>

<div class="lema">“En unidad seguiremos avanzando”</div>
</body></html>