<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Solicitud extends Model
{
    use SoftDeletes;
    protected $table = 'solicitudes';
    protected $guarded = [];
    protected $casts = ['fecha_recepcion' => 'date', 'fecha_limite' => 'date',
        'doc_legible' => 'boolean', 'doc_completo' => 'boolean'];

    public function solicitante() { return $this->belongsTo(Solicitante::class); }
    public function recibidoPor() { return $this->belongsTo(User::class, 'recibido_por'); }
    public function tipoAsunto()  { return $this->belongsTo(TipoAsunto::class); }
    public function turnados()    { return $this->hasMany(Turnado::class); }
    public function documentos()  { return $this->hasMany(Documento::class); }
    public function movimientos() { return $this->hasMany(Movimiento::class); }
    public function etiquetas()   { return $this->belongsToMany(Etiqueta::class, 'etiqueta_solicitud'); }
    public function sugerencia()  { return $this->hasOne(IaSugerencia::class); }

    // Folio único: SAL-2026-00001
    public static function generarFolio(): string
    {
        $n = (static::withTrashed()->whereYear('created_at', now()->year)->count()) + 1;
        return sprintf('SAL-%d-%05d', now()->year, $n);
    }

    // Semáforo: verde / amarillo / rojo / azul (atendida)
    public function getSemaforoAttribute(): string
    {
        if ($this->estado === 'atendida') return 'azul';
        if (!$this->fecha_limite) return 'verde';
        $hoy = now()->startOfDay();
        if ($this->fecha_limite->lt($hoy)) return 'rojo';
        return $this->fecha_limite->lte($hoy->copy()->addDays(5)) ? 'amarillo' : 'verde';
    }

    protected static function booted(): void
{
    static::addGlobalScope('por_area', function ($q) {
        $u = auth()->user();
        if ($u && $u->rol === 'area') {
            $q->whereHas('turnados', fn ($t) => $t->where('dependencia_id', $u->dependencia_id));
        }
    });
}




}