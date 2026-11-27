<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Respuesta extends Model
{
    protected $table = 'respuestas';
    protected $guarded = [];

    public function turnado() { return $this->belongsTo(Turnado::class); }
}