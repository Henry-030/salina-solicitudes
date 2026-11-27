<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ReglaIa extends Model
{
    protected $table = 'reglas_ia';
    protected $fillable = ['etiqueta', 'siglas', 'palabras', 'activa'];
    protected $casts = ['activa' => 'boolean'];

    public static function paraServicio(): array
    {
        return static::where('activa', true)->get()->map(fn ($r) => [
            'etiqueta' => $r->etiqueta,
            'siglas' => array_values(array_filter(array_map('trim', explode(',', $r->siglas)))),
            'palabras' => array_values(array_filter(array_map(
                fn ($p) => Str::ascii(mb_strtolower(trim($p))),
                explode(',', $r->palabras)
            ))),
        ])->all();
    }
}
