<?php
namespace App\Console\Commands;

use App\Models\{Turnado, Apercibimiento, Movimiento, Dependencia};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RevisarPlazos extends Command
{
    protected $signature = 'solicitudes:alertas';
    protected $description = 'Recordatorios a 15 días hábiles y apercibimientos por vencimiento';

    private function avisar($solicitudId, $destino, $asunto, $mensaje): void
    {
        DB::table('notificaciones')->insert([
            'solicitud_id' => $solicitudId, 'canal' => 'correo', 'destinatario' => $destino,
            'asunto' => $asunto, 'mensaje' => $mensaje, 'estado' => 'enviada',
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function handle(): int
    {
        $hoy = now()->startOfDay();
        $rrhh = Dependencia::where('siglas', 'RRHH')->first();
        $rec = $ape = 0;

        $turnados = Turnado::with('dependencia', 'solicitud', 'apercibimientos')
            ->where('es_copia', false)->where('estado', '!=', 'atendido')->get();

        foreach ($turnados as $t) {
            $folio = $t->solicitud->folio;
            $destino = $t->dependencia->correo ?? $t->dependencia->nombre;
            $habiles = (int) abs($t->fecha_canalizacion->diffInWeekdays($hoy));
            $vencido = $t->fecha_limite && $t->fecha_limite->lt($hoy);

            if (($habiles >= 15 || $vencido) &&
                !DB::table('notificaciones')->where('solicitud_id', $t->solicitud_id)->where('destinatario', $destino)->where('asunto', 'like', 'Recordatorio%')->exists()) {
                $this->avisar($t->solicitud_id, $destino, "Recordatorio: folio $folio pendiente",
                    "El folio $folio ({$t->solicitud->asunto}) lleva $habiles días hábiles sin atención.");
                Movimiento::registrar($t->solicitud_id, 'recordatorio_enviado', ['area' => $t->dependencia->siglas]);
                $rec++;
            }

            if ($vencido && $t->apercibimientos->isEmpty()) {
                Apercibimiento::create(['turnado_id' => $t->id, 'estado' => 'borrador', 'copia_rrhh' => true]);
                $this->avisar($t->solicitud_id, $destino, "Apercibimiento (borrador): folio $folio", 'Concluyó el plazo máximo sin respuesta. Sujeto a validación.');
                if ($rrhh) $this->avisar($t->solicitud_id, $rrhh->correo ?? $rrhh->nombre, "Copia de apercibimiento: folio $folio", "Área: {$t->dependencia->nombre}. Sujeto a validación.");
                Movimiento::registrar($t->solicitud_id, 'apercibimiento_generado', ['area' => $t->dependencia->siglas]);
                $ape++;
            }
        }

        $this->info("Revisión terminada: $rec recordatorio(s) y $ape apercibimiento(s) generados.");
        return self::SUCCESS;
    }
}