<?php

namespace App\Http\Controllers;

use App\Models\ReglaIa;
use Illuminate\Http\Request;

class ReglaIaController extends Controller
{
    public function index()
    {
        return view('reglas.index', ['reglas' => ReglaIa::orderBy('etiqueta')->get()]);
    }

    public function store(Request $r)
    {
        ReglaIa::create($this->datos($r));
        return back()->with('ok', 'Regla agregada.');
    }

    public function update(Request $r, ReglaIa $regla)
    {
        $regla->update($this->datos($r));
        return back()->with('ok', 'Regla actualizada.');
    }

    public function destroy(ReglaIa $regla)
    {
        $regla->delete();
        return back()->with('ok', 'Regla eliminada.');
    }

    private function datos(Request $r): array
    {
        $d = $r->validate([
            'etiqueta' => 'required|string|max:100',
            'siglas' => 'required|string|max:100',
            'palabras' => 'required|string',
        ]);
        $d['siglas'] = strtoupper(str_replace(' ', '', $d['siglas']));
        $d['activa'] = $r->boolean('activa');
        return $d;
    }
}