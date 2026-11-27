<?php
namespace App\Http\Controllers;

use App\Models\{Solicitud, Dependencia};
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        $hoy = now()->startOfDay();
        $base = Solicitud::query()
            ->when($r->estado, fn ($q, $v) => $q->where('estado', $v))
            ->when($r->dependencia, fn ($q, $v) => $q->whereHas('turnados', fn ($t) => $t->where('dependencia_id', $v)->where('es_copia', false)))
            ->when($r->desde, fn ($q, $v) => $q->whereDate('fecha_recepcion', '>=', $v))
            ->when($r->hasta, fn ($q, $v) => $q->whereDate('fecha_recepcion', '<=', $v));

        $abiertas = (clone $base)->where('estado', '!=', 'atendida');
        $c = [
            'total'      => (clone $base)->count(),
            'recibida'   => (clone $base)->where('estado', 'recibida')->count(),
            'canalizada' => (clone $base)->where('estado', 'canalizada')->count(),
            'en_proceso' => (clone $base)->where('estado', 'en_proceso')->count(),
            'atendida'   => (clone $base)->where('estado', 'atendida')->count(),
            'vencidas'   => (clone $abiertas)->whereDate('fecha_limite', '<', $hoy)->count(),
            'prorroga'   => (clone $base)->whereHas('turnados.prorrogas', fn ($q) => $q->where('estado', 'autorizada'))->count(),
            'verde'      => (clone $abiertas)->whereDate('fecha_limite', '>', $hoy->copy()->addDays(5))->count(),
            'amarillo'   => (clone $abiertas)->whereDate('fecha_limite', '>=', $hoy)->whereDate('fecha_limite', '<=', $hoy->copy()->addDays(5))->count(),
            'rojo'       => (clone $abiertas)->whereDate('fecha_limite', '<', $hoy)->count(),
        ];

        return view('dashboard', [
            'c' => $c,
            'solicitudes' => $base->with('solicitante')->orderByRaw("estado = 'atendida'")->orderBy('fecha_limite')->paginate(10)->withQueryString(),
            'dependencias' => Dependencia::orderBy('nombre')->get(),
        ]);
    }
}