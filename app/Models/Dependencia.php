<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Dependencia extends Model
{
    protected $table = 'dependencias';
    protected $guarded = [];
    protected $casts = ['copia_obligatoria' => 'boolean', 'activa' => 'boolean'];
}