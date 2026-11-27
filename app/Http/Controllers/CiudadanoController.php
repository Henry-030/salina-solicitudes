<?php

namespace App\Http\Controllers;

use App\Models\Solicitud;

class CiudadanoController extends Controller
{
    public function index()
    {
        $correo = strtolower(auth()->user()->email);
        $solicitudes = Solicitud::withoutGlobalScope('por_area')
            ->whereHas('solicitante', fn ($q) => $q->whereRaw('LOWER(correo) = ?', [$correo]))
            ->latest('id')->get();

        return view('ciudadano.index', compact('solicitudes'));
    }
}