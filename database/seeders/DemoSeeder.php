<?php
namespace Database\Seeders;
use App\Models\{Solicitante, Solicitud, Turnado, Respuesta, Prorroga, Dependencia, User};
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $u = User::where('email', 'oficialia@salinacruz.test')->first()->id;
        // [asunto, días atrás, estado, siglas del área, colonia, nombre]
        $datos = [
            ['Lámpara apagada en calle principal', 2, 'recibida', null, 'Centro', 'María López Ruiz'],
            ['Bacheo en Av. Tampico', 4, 'canalizada', 'OP', 'Barrio Nuevo', 'Carlos Gómez Pérez'],
            ['Fuga de agua potable', 6, 'en_proceso', 'AGUA', 'San Pablo Sur', 'Luis Ramírez Cruz'],
            ['Recolección de basura irregular', 8, 'canalizada', 'SPM', 'Las Pilas', 'Ana Torres Díaz'],
            ['Permiso para evento social', 11, 'en_proceso', 'SEC', 'Playa Abierta', 'José Martínez Ríos'],
            ['Apoyo para adulto mayor', 12, 'canalizada', 'DIF', 'Cuauhtémoc', 'Rosa Hernández Gil'],
            ['Tala de árbol en riesgo', 14, 'en_proceso', 'ECO', 'Barrio Espinal', 'Pedro Sánchez León'],
            ['Drenaje colapsado', 17, 'en_proceso', 'AGUA', 'San Pablo Sur', 'Laura Mendoza Vega'],
            ['Inseguridad en parque', 19, 'canalizada', 'SEG', 'Deportiva', 'Miguel Ángel Cruz'],
            ['Alumbrado en andador', 22, 'en_proceso', 'SPM', 'Las Pilas', 'Elena Castro Mora'],
            ['Constancia de residencia', 5, 'atendida', 'SEC', 'Centro', 'Jorge Luna Soto'],
            ['Reporte de bache', 9, 'atendida', 'OP', 'Barrio Nuevo', 'Sofía Reyes Ortiz'],
            ['Pago de predial', 16, 'atendida', 'CAT', 'Centro', 'Daniel Aguilar Paz'],
            ['Riesgo de inundación', 3, 'canalizada', 'PC', 'Playa Abierta', 'Claudia Vargas Ibarra'],
        ];

        foreach ($datos as $i => [$asunto, $dias, $estado, $sig, $colonia, $nombre]) {
            $f = now()->subDays($dias)->startOfDay();
            $sol = Solicitante::create(['nombre' => $nombre, 'telefono' => '97110000' . sprintf('%02d', $i), 'correo' => "demo$i@correo.test", 'colonia' => $colonia]);
            $s = Solicitud::create([
                'folio' => sprintf('SAL-2026-%05d', 100 + $i), 'fecha_recepcion' => $f->toDateString(), 'asunto' => $asunto,
                'descripcion' => "Ciudadano solicita atención al siguiente asunto: $asunto, en la colonia $colonia.",
                'solicitante_id' => $sol->id, 'recibido_por' => $u, 'plazo_dias' => 15,
                'fecha_limite' => $f->copy()->addWeekdays(15)->toDateString(), 'estado' => $estado,
                'created_at' => $f, 'updated_at' => $f,
            ]);
            if (!$sig) continue;
            $t = Turnado::create(['solicitud_id' => $s->id, 'dependencia_id' => Dependencia::where('siglas', $sig)->first()->id,
                'fecha_canalizacion' => $f->copy()->addDay()->toDateString(), 'fecha_limite' => $s->fecha_limite,
                'estado' => $estado === 'atendida' ? 'atendido' : 'pendiente', 'sugerida_por_ia' => $i % 2 === 0, 'canalizado_por' => $u]);
            if ($estado === 'atendida') Respuesta::create(['turnado_id' => $t->id, 'texto' => 'Se atendió la solicitud conforme al procedimiento.', 'registrada_por' => $u]);
            if ($asunto === 'Drenaje colapsado') Prorroga::create(['turnado_id' => $t->id, 'dias_adicionales' => 15, 'motivo' => 'Se requiere material para la reparación.', 'estado' => 'autorizada', 'solicitada_por' => $u]);
        }
    }
}