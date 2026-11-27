<?php

namespace Database\Seeders;

use App\Models\Dependencia;
use Illuminate\Database\Seeder;

class DependenciasSeeder extends Seeder
{
    public function run(): void
    {
        // [nombre, siglas, copia_obligatoria]
        $deps = [
            ['Secretaría Municipal', 'SEC', true],
            ['Jefatura de Oficina de Presidencia', 'PRES', true],
            ['Tesorería Municipal', 'TES', false],
            ['Secretaría de Gobierno', 'SGOB', false],
            ['Secretaría de Relaciones Institucionales y Proyectos Estratégicos', 'SRI', false],
            ['Secretaría de Obras Públicas y Desarrollo Urbano', 'SOPDU', false],
            ['Secretaría de Desarrollo y Fomento Económico', 'SDFE', false],
            ['Secretaría de Vialidad y Transporte Municipal', 'SVTM', false],
            ['Comisaría de Seguridad Pública Municipal', 'SEG', false],
            ['Contraloría Municipal', 'CONT', false],
            ['Dirección de Recursos Humanos', 'RRHH', false],
            ['Dirección de Agencias, Barrios y Colonias', 'DABC', false],
            ['Dirección de Bares, Cantinas y Giros Negros', 'DBCGN', false],
            ['Dirección de Comunicación Social', 'DCS', false],
            ['Dirección de Desarrollo Urbano', 'DDU', false],
            ['Dirección de DIF Municipal', 'DIF', false],
            ['Dirección de Ecología y Medio Ambiente', 'ECO', false],
            ['Dirección de Obras Públicas', 'OP', false],
            ['Dirección de Panteones', 'DPAN', false],
            ['Dirección de Parques y Jardines', 'DPJ', false],
            ['Dirección de Reglamentos y Planeación Municipal', 'DRPM', false],
            ['Dirección de Servicios Generales Municipales', 'SPM', false],
            ['Dirección de Tianguis y Mercados', 'DTM', false],
            ['Dirección Médica', 'DMED', false],
            ['Instancia Municipal de la Mujer', 'IMM', false],
            ['Instituto Municipal de la Juventud', 'IMJ', false],
            ['Juzgado Municipal', 'JUEZ', false],
            ['Unidad de Enlace con la Comisión Federal de Electricidad', 'CFE', false],
            ['Unidad de Transparencia y Acceso a la Información Pública', 'UT', false],
            ['Coordinación de Comercio Fijo, Semifijo y Ambulantes', 'CFSA', false],
            ['Coordinación Municipal de Protección Civil y Bomberos', 'PC', false],
        ];

        foreach ($deps as [$nombre, $siglas, $copia]) {
            Dependencia::updateOrCreate(
                ['siglas' => $siglas],
                [
                    'nombre' => $nombre,
                    'correo' => strtolower($siglas) . '@salinacruz.test',
                    'copia_obligatoria' => $copia,
                ]
            );
        }
    }
}