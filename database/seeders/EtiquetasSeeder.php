<?php

namespace Database\Seeders;

use App\Models\Etiqueta;
use Illuminate\Database\Seeder;

class EtiquetasSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'alumbrado', 'electricidad', 'basura', 'panteones', 'bacheo', 'desarrollo urbano',
            'agua', 'drenaje', 'seguridad', 'vialidad', 'permiso', 'comercio', 'bares', 'mercados',
            'medio ambiente', 'parques y jardines', 'urgente', 'catastro', 'pago', 'apoyo social',
            'salud', 'mujer', 'juventud', 'transparencia', 'queja', 'juridico', 'colonias',
            'economia', 'reglamentos',
        ] as $e) {
            Etiqueta::firstOrCreate(['nombre' => $e]);
        }
    }
}