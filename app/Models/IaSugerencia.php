<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class IaSugerencia extends Model
{
    protected $table = 'ia_sugerencias';
    protected $guarded = [];
    protected $casts = ['areas_sugeridas' => 'array', 'etiquetas_sugeridas' => 'array',
        'datos_faltantes' => 'array', 'aceptada' => 'boolean'];
}