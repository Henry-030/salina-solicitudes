<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Prorroga extends Model
{
    protected $table = 'prorrogas';
    protected $guarded = [];

    public function turnado() { return $this->belongsTo(Turnado::class); }
}