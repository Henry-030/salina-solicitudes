<?php
namespace App\Http\Controllers;

use App\Models\{Solicitud, Turnado, Dependencia, Etiqueta, IaSugerencia, Respuesta, Movimiento};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Http};

class TurnadoController extends Controller
{
    public function sugerir(Solicitud $solicitud)
    {
        $solicitud->load('solicitante');
        try {
            $r = Http::timeout(5)->post('http://127.0.0.1:8001/clasificar', [
                'reglas' => \App\Models\ReglaIa::paraServicio(),
                'historial' => $this->historial($solicitud),
                'asunto' => $solicitud->asunto,
                'descripcion' => $solicitud->descripcion,
                'telefono' => $solicitud->solicitante->telefono,
                'correo' => $solicitud->solicitante->correo,
                'colonia' => $solicitud->solicitante->colonia,
            ])->throw()->json();
        } catch (\Throwable $e) {
            return back()->with('error', 'El servicio de IA no responde. Inicia el servidor Python (puerto 8001).');
        }

        IaSugerencia::updateOrCreate(['solicitud_id' => $solicitud->id], [
            'areas_sugeridas' => $r['areas'],
            'etiquetas_sugeridas' => $r['etiquetas'],
            'datos_faltantes' => $r['datos_faltantes'],
            'urgencia' => $r['urgencia'] ?? null,
            'motivo_urgencia' => $r['motivo_urgencia'] ?? null,
            'resumen' => $r['resumen'] ?? null,
            'aceptada' => null,
        ]);
        Movimiento::registrar($solicitud->id, 'sugerencia_ia', ['areas' => collect($r['areas'])->pluck('siglas')]);

        return back()->with('ok', 'Sugerencia de IA generada. Revísala antes de turnar.');
    }

    private function historial(Solicitud $actual): array
    {
        return Solicitud::withoutGlobalScope('por_area')
            ->where('id', '!=', $actual->id)
            ->whereHas('turnados', fn ($q) => $q->where('es_copia', false))
            ->with(['turnados' => fn ($q) => $q->where('es_copia', false)->with('dependencia:id,siglas')])
            ->latest('id')->limit(300)->get()
            ->map(fn ($s) => [
                'texto' => $s->asunto . ' ' . $s->descripcion,
                'siglas' => $s->turnados->pluck('dependencia.siglas')->filter()->unique()->values()->all(),
            ])->all();
    }

    public function store(Request $r, Solicitud $solicitud)
    {
        $r->validate(['dependencias' => 'required|array|min:1', 'dependencias.*' => 'exists:dependencias,id']);

        DB::transaction(function () use ($r, $solicitud) {
            $sug = $solicitud->sugerencia;
            $idsIa = $sug ? Dependencia::whereIn('siglas', collect($sug->areas_sugeridas)->pluck('siglas'))->pluck('id') : collect();
            $yaTurnadas = $solicitud->turnados()->pluck('dependencia_id')->map(fn ($i) => (int) $i);
            $ids = collect($r->dependencias)->map(fn ($i) => (int) $i)->diff($yaTurnadas)->values();
            $copias = Dependencia::where('copia_obligatoria', true)->pluck('id')->diff($ids)->diff($solicitud->turnados()->pluck('dependencia_id'));
            $limite = now()->addWeekdays(15)->toDateString();

            if ($ids->isEmpty() && $copias->isEmpty()) { return; }

            foreach ($ids->merge($copias)->unique() as $depId) {
                $esCopia = $copias->contains($depId);
                Turnado::create([
                    'solicitud_id' => $solicitud->id,
                    'dependencia_id' => $depId,
                    'fecha_canalizacion' => now()->toDateString(),
                    'fecha_limite' => $limite,
                    'estado' => $esCopia ? 'copia' : 'pendiente',
                    'es_copia' => $esCopia,
                    'sugerida_por_ia' => $idsIa->contains($depId),
                    'canalizado_por' => auth()->id(),
                ]);
                $dep = Dependencia::find($depId);
                DB::table('notificaciones')->insert([
                    'solicitud_id' => $solicitud->id, 'canal' => 'correo',
                    'destinatario' => $dep->correo ?? $dep->nombre,
                    'asunto' => "Solicitud {$solicitud->folio} turnada" . ($esCopia ? ' (copia)' : ''),
                    'mensaje' => "Asunto: {$solicitud->asunto}. Fecha límite: {$limite}.",
                    'estado' => 'enviada', 'created_at' => now(), 'updated_at' => now(),
                ]);
            }

            if ($sug) {
                $sug->update(['aceptada' => true]);
                $tags = collect($sug->etiquetas_sugeridas)->map(fn ($n) => Etiqueta::firstOrCreate(['nombre' => $n])->id);
                $solicitud->etiquetas()->syncWithoutDetaching($tags);
            }

            $solicitud->update(['estado' => 'canalizada']);
            Movimiento::registrar($solicitud->id, 'turnado', ['dependencias' => $ids->all(), 'copias' => $copias->values()->all()]);
        });

        return back()->with('ok', 'Solicitud turnada y áreas notificadas.');
    }

    public function responder(Request $r, Turnado $turnado)
    {
        $r->validate(['texto' => 'required|string']);
        Respuesta::create(['turnado_id' => $turnado->id, 'texto' => $r->texto, 'registrada_por' => auth()->id()]);
        $turnado->update(['estado' => 'atendido']);

        $s = $turnado->solicitud;
        $pendientes = $s->turnados()->where('es_copia', false)->where('estado', '!=', 'atendido')->exists();
        $s->update(['estado' => $pendientes ? 'en_proceso' : 'atendida']);
        Movimiento::registrar($s->id, 'respuesta_area', ['dependencia' => $turnado->dependencia->siglas]);

        return back()->with('ok', 'Respuesta registrada.');
    }
}