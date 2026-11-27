<?php
namespace App\Http\Controllers;

use App\Models\{Turnado, Prorroga, Apercibimiento, Movimiento, Dependencia};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Artisan, DB};

class PlazoController extends Controller
{
    public function solicitar(Request $r, Turnado $turnado)
    {
        $r->validate(['motivo' => 'required|string|max:500']);
        if ($turnado->prorrogas()->whereIn('estado', ['pendiente', 'autorizada'])->exists()) {
            return back()->with('error', 'Este turnado ya tiene una prórroga solicitada o autorizada.');
        }
        Prorroga::create(['turnado_id' => $turnado->id, 'dias_adicionales' => 15, 'motivo' => $r->motivo,
            'estado' => 'pendiente', 'solicitada_por' => auth()->id()]);
        Movimiento::registrar($turnado->solicitud_id, 'prorroga_solicitada', ['area' => $turnado->dependencia->siglas]);
        return back()->with('ok', 'Prórroga solicitada; queda pendiente de autorización.');
    }

    public function resolver(Prorroga $prorroga, string $accion)
    {
        abort_unless(in_array(auth()->user()->rol, ['admin', 'oficialia']) && $prorroga->estado === 'pendiente', 403);
        $ok = $accion === 'autorizar';
        $t = $prorroga->turnado;

        DB::transaction(function () use ($prorroga, $t, $ok) {
            $prorroga->update(['estado' => $ok ? 'autorizada' : 'rechazada']);
            if ($ok) {
                $nueva = $t->fecha_limite->copy()->addWeekdays($prorroga->dias_adicionales);
                $t->update(['fecha_limite' => $nueva]);
                if ($t->solicitud->fecha_limite->lt($nueva)) $t->solicitud->update(['fecha_limite' => $nueva]);
            }
            DB::table('autorizaciones')->insert([
                'accion' => 'prorroga', 'objeto_type' => 'prorroga', 'objeto_id' => $prorroga->id, 'paso_orden' => 1,
                'rol_requerido' => 'admin/oficialia', 'estado' => $ok ? 'aprobada' : 'rechazada', 'user_id' => auth()->id(),
                'resuelto_en' => now(), 'created_at' => now(), 'updated_at' => now(),
            ]);
            Movimiento::registrar($t->solicitud_id, $ok ? 'prorroga_autorizada' : 'prorroga_rechazada', ['dias' => $prorroga->dias_adicionales]);
        });
        return back()->with('ok', $ok ? 'Prórroga autorizada: +15 días hábiles.' : 'Prórroga rechazada.');
    }

    public function validar(Apercibimiento $apercibimiento)
    {
        abort_unless(auth()->user()->rol === 'admin' && $apercibimiento->estado === 'borrador', 403);
        $apercibimiento->update(['estado' => 'validado']);
        Movimiento::registrar($apercibimiento->turnado->solicitud_id, 'apercibimiento_validado');
        return back()->with('ok', 'Apercibimiento validado por la autoridad.');
    }

    public function pdf(Apercibimiento $apercibimiento)
    {
        $apercibimiento->load('turnado.dependencia', 'turnado.solicitud');
        return Pdf::loadView('solicitudes.apercibimiento', ['ap' => $apercibimiento, 'rrhh' => Dependencia::where('siglas', 'RRHH')->first()])
            ->setPaper('letter')->stream("apercibimiento-{$apercibimiento->turnado->solicitud->folio}.pdf");
    }

    public function revisar()
    {
        abort_unless(in_array(auth()->user()->rol, ['admin', 'oficialia']), 403);
        Artisan::call('solicitudes:alertas');
        return back()->with('ok', trim(Artisan::output()));
    }
}