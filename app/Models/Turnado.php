<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Turnado extends Model
{
    protected $table = 'turnados';
    protected $guarded = [];
    protected $casts = ['fecha_canalizacion' => 'date', 'fecha_limite' => 'date',
        'es_copia' => 'boolean', 'sugerida_por_ia' => 'boolean'];

    public function solicitud()   { return $this->belongsTo(Solicitud::class); }
    public function dependencia() { return $this->belongsTo(Dependencia::class); }
    public function respuestas()  { return $this->hasMany(Respuesta::class); }
    public function prorrogas()   { return $this->hasMany(Prorroga::class); }
    public function apercibimientos() { return $this->hasMany(Apercibimiento::class); }
}