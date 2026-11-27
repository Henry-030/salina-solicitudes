<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Apercibimiento extends Model
{
    protected $table = 'apercibimientos';
    protected $guarded = [];
    protected $casts = ['copia_rrhh' => 'boolean'];

    public function turnado() { return $this->belongsTo(Turnado::class); }
}