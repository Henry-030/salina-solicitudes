<?php

namespace Database\Seeders;

use App\Models\ReglaIa;
use Illuminate\Database\Seeder;

class ReglasIaSeeder extends Seeder
{
    public function run(): void
    {
        if (ReglaIa::count() > 0) {
            return;
        }
        $datos = json_decode(file_get_contents(database_path('seeders/reglas_ia.json')), true);
        foreach ($datos as $d) {
            ReglaIa::create([
                'etiqueta' => $d['etiqueta'],
                'siglas' => implode(',', $d['siglas']),
                'palabras' => implode(', ', $d['palabras']),
            ]);
        }
    }
}
