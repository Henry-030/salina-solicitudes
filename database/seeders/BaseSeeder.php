<?php
namespace Database\Seeders;
use App\Models\{Dependencia, TipoAsunto, Etiqueta, User};
use Illuminate\Database\Seeder;

class BaseSeeder extends Seeder
{
    public function run(): void
    {
        $deps = [
            ['Despacho de Presidencia', 'PRES', true],
            ['Secretaría Municipal', 'SEC', true],
            ['Obras Públicas', 'OP', false],
            ['Servicios Públicos Municipales', 'SPM', false],
            ['Seguridad Pública y Vialidad', 'SEG', false],
            ['Tesorería Municipal', 'TES', false],
            ['Recursos Humanos', 'RRHH', false],
            ['Agua Potable y Alcantarillado', 'AGUA', false],
            ['Ecología y Medio Ambiente', 'ECO', false],
            ['DIF Municipal', 'DIF', false],
            ['Protección Civil', 'PC', false],
            ['Catastro', 'CAT', false],
        ];
        foreach ($deps as [$n, $s, $c]) {
            Dependencia::create(['nombre' => $n, 'siglas' => $s,
                'correo' => strtolower($s) . '@salinacruz.gob.mx', 'copia_obligatoria' => $c]);
        }

        foreach (['Petición', 'Queja', 'Solicitud de permiso', 'Solicitud de apoyo',
                  'Denuncia ciudadana', 'Solicitud de información', 'Reporte de servicio'] as $t) {
            TipoAsunto::create(['nombre' => $t]);
        }

        foreach (['alumbrado', 'bacheo', 'agua', 'basura', 'drenaje', 'seguridad',
                  'permiso', 'apoyo social', 'medio ambiente', 'urgente'] as $e) {
            Etiqueta::create(['nombre' => $e]);
        }

        $rrhh = Dependencia::where('siglas', 'RRHH')->first()->id;
        $sp   = Dependencia::where('siglas', 'SPM')->first()->id;
        $usuarios = [
            ['Administrador', 'admin@salinacruz.test', 'admin', null],
            ['Ventanilla Oficialía', 'oficialia@salinacruz.test', 'oficialia', null],
            ['Enlace Servicios Públicos', 'area@salinacruz.test', 'area', $sp],
            ['Recursos Humanos', 'rrhh@salinacruz.test', 'rrhh', $rrhh],
        ];
        foreach ($usuarios as [$n, $e, $r, $d]) {
            User::forceCreate(['name' => $n, 'email' => $e, 'password' => 'password',
                'rol' => $r, 'dependencia_id' => $d, 'activo' => true]);
        }
    }
}