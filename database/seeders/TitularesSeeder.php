<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TitularesSeeder extends Seeder
{
    public function run(): void
    {
        $palacio = 'Edificio del Palacio Municipal, Calle Acapulco s/n, Col. Centro, C.P. 70600';
        $auditorio = 'Edificio de Auditorio Municipal, Col. Cantarranas, Av. Tampico y Calle Pacífico, C.P. 70680';

        // siglas => [titular, dirección]
        $datos = [
            'SEC'   => ['Lourdes Monserrat Rodríguez Benítez', $palacio],
            'TES'   => ['Luis López Vásquez', $palacio],
            'SGOB'  => ['Cibeles Chiñas de la Cruz', $palacio],
            'SRI'   => ['José Alfredo Jiménez Gómez', $palacio],
            'SOPDU' => ['Jonathan García Juárez', $palacio],
            'SDFE'  => ['Santiago Pérez Díaz', $palacio],
            'SVTM'  => ['José Luis Jiménez Pacheco', $auditorio],
            'PRES'  => ['Carmen Leticia Estrada Larios', $palacio],
            'SEG'   => ['Eloy Osuna Valdez', 'Av. Puerto Ángel s/n, Col. Cantarranas, C.P. 70600'],
            'CONT'  => ['Ibis Gilberto Orozco González', $palacio],
            'RRHH'  => ['Manuel Mendoza Morales', $palacio],
            'DABC'  => ['Karina Ivette Cabrera Alonso', $palacio],
            'DBCGN' => ['Hugo Alberto Sosa de la Cruz', $palacio],
            'DCS'   => ['Linda Carrisoza Gutiérrez', $palacio],
            'DDU'   => ['Blanca Alejandra Camacho González', $palacio],
            'DIF'   => ['Rodrigo Daniel Chavelas Cortés', 'Col. Jardines, Calle Orquídeas s/n (esquina con Gladiola), C.P. 70614'],
            'ECO'   => ['Diana González García', 'Edificio de Puerto Libre, Calle Pacífico s/n, Col. Cantarranas, C.P. 70680'],
            'OP'    => ['Gustavo Domínguez Morales', $palacio],
            'DPAN'  => ['Aridait Barraza Rivera', 'Col. San Juan, Oriente de Playa Abierta, C.P. 70682'],
            'DPJ'   => ['Raúl Joaquín Lavariega Martínez', 'Col. Centro, Calle Manzanillo 312, C.P. 70600'],
            'DRPM'  => ['Héctor Manuel Ríos Antonio', $palacio],
            'SPM'   => ['Apolinar García Hernández', $palacio],
            'DTM'   => ['Williams Miguel Pinkus Molina', 'Col. Centro, Av. Puerto Ángel con Calle La Paz, Barrio San Francisco, C.P. 70600'],
            'DMED'  => ['Gabriela López Santiago', $auditorio],
            'IMM'   => ['Soledad Berenice Zárate Aquino', 'Col. Centro, Calle Manzanillo 312, C.P. 70600'],
            'IMJ'   => ['Vanessa Guadalupe López Estrada', $palacio],
            'JUEZ'  => ['Bertha Alicia Olmos Yañez', $palacio],
            'CFE'   => ['Rosalino Sánchez Cabrera', $auditorio],
            'UT'    => ['Lizbeth Pinelo López', $auditorio],
            'CFSA'  => ['Francisca Monserrat Lavariega Romero', $palacio],
            'PC'    => ['Mireya Soto Silvas', 'Calzada Refinería, Col. Jardines, Calle Ceibas, C.P. 70614'],
        ];

        foreach ($datos as $siglas => [$titular, $direccion]) {
            DB::table('dependencias')->where('siglas', $siglas)
                ->update(['titular' => $titular, 'direccion' => $direccion]);
        }
    }
}