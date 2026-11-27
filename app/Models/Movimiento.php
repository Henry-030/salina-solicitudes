<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Movimiento extends Model
{
    public $timestamps = false;
    protected $table = 'movimientos';
    protected $guarded = [];
    protected $casts = ['detalle' => 'array', 'created_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }

    // Uso: Movimiento::registrar($solicitud->id, 'registro', ['folio' => $folio]);
    public static function registrar(int $solicitudId, string $accion, array $detalle = []): self
    {
        $previo = static::where('solicitud_id', $solicitudId)->latest('id')->value('hash');
        $hash = hash('sha256', $previo . $solicitudId . $accion . json_encode($detalle) . now());
        return static::create([
            'solicitud_id' => $solicitudId,
            'user_id'      => auth()->id(),
            'accion'       => $accion,
            'detalle'      => $detalle,
            'ip'           => request()->ip(),
            'hash_previo'  => $previo,
            'hash'         => $hash,
        ]);
    }
}