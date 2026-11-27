<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Documento extends Model
{
    protected $table = 'documentos';
    protected $guarded = [];
    protected $casts = ['visible_ciudadano' => 'boolean', 'autorizado' => 'boolean'];

    public function solicitud() { return $this->belongsTo(Solicitud::class); }
}