<?php
namespace App\Http\Controllers;

use App\Models\{Solicitud, Solicitante, TipoAsunto, Documento, Movimiento};
use Barryvdh\DomPDF\Facade\Pdf;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProfileController;


class SolicitudController extends Controller
{
    public function index()
    {
        $solicitudes = Solicitud::with('solicitante')->latest()->paginate(15);
        return view('solicitudes.index', compact('solicitudes'));
    }

    public function create()
    {
        return view('solicitudes.create', ['tipos' => TipoAsunto::orderBy('nombre')->get()]);
    }

    public function store(Request $r)
    {
        $d = $r->validate([
            'nombre' => 'required|string|max:150',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:150',
            'colonia' => 'nullable|string|max:100',
            'asunto' => 'required|string|max:200',
            'descripcion' => 'nullable|string',
            'dependencia_origen' => 'nullable|string|max:150',
            'tipo_asunto_id' => 'nullable|exists:tipos_asunto,id',
            'observaciones_revision' => 'nullable|string',
            'documento' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $s = DB::transaction(function () use ($r, $d) {
            $solicitante = Solicitante::create($r->only('nombre', 'telefono', 'correo', 'colonia'));
            $folio = Solicitud::generarFolio();
            $hoy = now();

            $s = Solicitud::create([
                'folio' => $folio,
                'fecha_recepcion' => $hoy->toDateString(),
                'asunto' => $d['asunto'],
                'descripcion' => $d['descripcion'] ?? null,
                'dependencia_origen' => $d['dependencia_origen'] ?? null,
                'solicitante_id' => $solicitante->id,
                'recibido_por' => auth()->id(),
                'tipo_asunto_id' => $d['tipo_asunto_id'] ?? null,
                'doc_legible' => $r->boolean('doc_legible'),
                'doc_completo' => $r->boolean('doc_completo'),
                'observaciones_revision' => $d['observaciones_revision'] ?? null,
                'plazo_dias' => 15,
                'fecha_limite' => $hoy->copy()->addWeekdays(15)->toDateString(),
                'estado' => 'recibida',
            ]);

            if ($r->hasFile('documento')) {
                $f = $r->file('documento');
                Documento::create([
                    'solicitud_id' => $s->id,
                    'tipo' => 'original',
                    'nombre_original' => $f->getClientOriginalName(),
                    'ruta' => $f->store("expedientes/{$folio}"),
                    'hash_sha256' => hash_file('sha256', $f->getRealPath()),
                    'subido_por' => auth()->id(),
                ]);
            }

            Movimiento::registrar($s->id, 'registro', ['folio' => $folio]);
            return $s;
        });

        return redirect()->route('solicitudes.show', $s)->with('ok', "Solicitud registrada con folio {$s->folio}");
    }

    public function show(Solicitud $solicitud)
    {
        $solicitud->load('solicitante', 'recibidoPor', 'tipoAsunto', 'documentos', 'movimientos.user',
            'turnados.dependencia', 'turnados.respuestas', 'turnados.prorrogas', 'turnados.apercibimientos', 'sugerencia', 'etiquetas');
        return view('solicitudes.show', [
            's' => $solicitud,
            'dependencias' => \App\Models\Dependencia::where('activa', true)->orderBy('nombre')->get(),
        ]);
    }

    public function acuse(Solicitud $solicitud)
    {
        $solicitud->load('solicitante', 'recibidoPor');
        $url = url('/consulta?folio=' . $solicitud->folio);
        $svg = (new Writer(new ImageRenderer(new RendererStyle(110), new SvgImageBackEnd())))->writeString($url);
        $qr = 'data:image/svg+xml;base64,' . base64_encode($svg);

        Movimiento::registrar($solicitud->id, 'acuse_generado');
        return Pdf::loadView('solicitudes.acuse', ['s' => $solicitud, 'qr' => $qr])
            ->setPaper('letter')->stream("acuse-{$solicitud->folio}.pdf");
    }
}