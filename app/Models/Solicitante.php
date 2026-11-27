<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Solicitante extends Model
{
    protected $table = 'solicitantes';
    protected $guarded = [];
    protected $casts = ['datos_adicionales' => 'array'];
}