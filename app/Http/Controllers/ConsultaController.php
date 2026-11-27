<?php
namespace App\Http\Controllers;

use App\Models\{Solicitud, Documento, Movimiento};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConsultaController extends Controller
{
    public function form(Request $r)
    {
        return view('consulta.form', ['folio' => $r->query('folio')]);
    }

    public function buscar(Request $r)
    {
        $d = $r->validate(['folio' => 'required|string|max:30', 'contacto' => 'required|string|max:150']);
        $s = Solicitud::with('solicitante')->where('folio', strtoupper(trim($d['folio'])))->first();

        $ok = false;
        if ($s) {
            $c = trim($d['contacto']);
            $correoOk = $c !== '' && strtolower($s->solicitante->correo ?? '') === strtolower($c);
            $telReal = preg_replace('/\D/', '', $s->solicitante->telefono ?? '');
            $telOk = $telReal !== '' && $telReal === preg_replace('/\D/', '', $c);
            $ok = $correoOk || $telOk;
        }

        if (!$ok) {
            return back()->withInput()->withErrors(['contacto' => 'No encontramos una solicitud con esos datos. Verifica tu folio y el teléfono o correo que registraste.']);
        }

        session()->push('consulta_ok', $s->id);
        Movimiento::registrar($s->id, 'consulta_ciudadana');
        return redirect()->route('consulta.ver', $s->folio);
    }

    public function ver(string $folio)
    {
        $s = Solicitud::with([
            'solicitante', 'turnados.dependencia', 'turnados.respuestas', 'movimientos',
            'documentos' => fn ($q) => $q->where('visible_ciudadano', true)->where('autorizado', true),
        ])->where('folio', $folio)->firstOrFail();

        if (!in_array($s->id, session('consulta_ok', []))) {
            return redirect()->route('consulta.form', ['folio' => $folio]);
        }
        return view('consulta.ver', compact('s'));
    }

    public function documento(string $folio, Documento $documento)
    {
        $s = Solicitud::where('folio', $folio)->firstOrFail();
        abort_unless(
            in_array($s->id, session('consulta_ok', [])) && $documento->solicitud_id === $s->id
            && $documento->visible_ciudadano && $documento->autorizado, 403);
        abort_unless(Storage::exists($documento->ruta), 404);

        Movimiento::registrar($s->id, 'descarga_ciudadano', ['documento' => $documento->id]);
        return Storage::download($documento->ruta, $documento->nombre_original);
    }
}