import unicodedata
from mejoras import similares, urgencia, resumen
from fastapi import FastAPI
from pydantic import BaseModel
from typing import Optional

app = FastAPI(title="Asistente IA - Oficialía de Partes")

# (etiqueta, [siglas de áreas], [palabras clave])
GRUPOS = [
    ("alumbrado", ["SPM"], ["alumbrado", "luminaria", "lampara", "poste de luz", "apagado"]),
    ("electricidad", ["CFE", "SPM"], ["cfe", "comision federal de electricidad", "sin luz", "apagon", "transformador", "cable de luz"]),
    ("basura", ["SPM"], ["basura", "recolecta", "tiradero", "limpia"]),
    ("panteones", ["DPAN"], ["panteon", "cementerio", "tumba", "fosa", "inhumacion", "exhumacion", "difunto"]),
    ("bacheo", ["OP", "SOPDU"], ["bache", "bacheo", "pavimento", "banqueta", "tope", "calle destruida", "obra publica"]),
    ("desarrollo urbano", ["DDU", "SOPDU"], ["uso de suelo", "licencia de construccion", "construccion", "alineamiento", "numero oficial", "fraccionamiento", "urbanizacion"]),
    ("agua", ["AGUA"], ["agua", "fuga", "pipa", "potable", "sin agua"]),
    ("drenaje", ["AGUA", "PC"], ["drenaje", "alcantarilla", "aguas negras", "coladera"]),
    ("seguridad", ["SEG"], ["robo", "asalto", "patrulla", "policia", "inseguridad", "pandilla", "vandalismo"]),
    ("vialidad", ["SVTM", "SEG"], ["vialidad", "transito", "transporte", "taxi", "mototaxi", "semaforo", "estacionamiento", "combi"]),
    ("permiso", ["SEC"], ["permiso", "licencia", "constancia", "autorizacion", "anuncio"]),
    ("comercio", ["CFSA", "DRPM"], ["ambulante", "puesto ambulante", "puesto semifijo", "comercio fijo", "semifijo", "vendedor", "comerciante", "via publica"]),
    ("bares", ["DBCGN", "DRPM"], ["cantina", "giro negro", "venta de alcohol", "cervecer", "antro"]),
    ("mercados", ["DTM"], ["tianguis", "mercado", "locatario"]),
    ("medio ambiente", ["ECO"], ["tala de arbol", "talar", "arbol", "contamina", "humo", "ruido", "playa", "ecologia", "residuos"]),
    ("parques y jardines", ["DPJ"], ["parque", "jardin", "area verde", "poda", "pasto", "camellon"]),
    ("urgente", ["PC"], ["incendio", "inundacion", "derrumbe", "riesgo", "emergencia", "huracan", "bombero", "sismo", "temblor"]),
    ("catastro", ["CAT"], ["predial", "terreno", "escritura", "catastro", "deslinde"]),
    ("pago", ["TES"], ["pago", "multa", "adeudo", "cobro", "recibo", "impuesto"]),
    ("apoyo social", ["DIF"], ["apoyo", "despensa", "beca", "adulto mayor", "discapacidad", "silla de ruedas", "asistencia social"]),
    ("salud", ["DMED"], ["medico", "consulta medica", "medicina", "enfermo", "ambulancia", "salud", "vacuna", "clinica"]),
    ("mujer", ["IMM", "DIF"], ["violencia de genero", "violencia familiar", "mujer", "maltrato", "acoso", "igualdad de genero"]),
    ("juventud", ["IMJ"], ["joven", "juventud", "taller juvenil"]),
    ("transparencia", ["UT"], ["transparencia", "informacion publica", "solicitud de informacion", "acceso a la informacion", "presupuesto"]),
    ("queja", ["CONT", "RRHH"], ["servidor publico", "funcionario", "corrupcion", "mal trato", "negligencia", "abuso de autoridad"]),
    ("juridico", ["JUEZ"], ["juzgado", "juez", "falta administrativa", "conciliacion", "mediacion", "vecinal"]),
    ("colonias", ["DABC"], ["agencia municipal", "agente municipal", "comite de colonia", "barrio", "comite vecinal"]),
    ("economia", ["SDFE"], ["empleo", "negocio", "emprendedor", "fomento economico", "pyme"]),
    ("reglamentos", ["DRPM"], ["reglamento", "clausura", "planeacion municipal", "inspeccion"]),
]


class Solicitud(BaseModel):
    asunto: str
    descripcion: Optional[str] = ""
    telefono: Optional[str] = ""
    correo: Optional[str] = ""
    colonia: Optional[str] = ""
    reglas: Optional[list] = None
    historial: Optional[list] = None


def norm(t: str) -> str:
    t = unicodedata.normalize("NFD", (t or "").lower())
    return "".join(c for c in t if unicodedata.category(c) != "Mn")


@app.post("/clasificar")
def clasificar(s: Solicitud):
    texto = norm(f"{s.asunto} {s.descripcion}")
    areas, etiquetas = {}, []
    grupos = [(r["etiqueta"], r["siglas"], r["palabras"]) for r in s.reglas] if s.reglas else GRUPOS
    for etiqueta, siglas, palabras in grupos:
        hallada = next((p for p in palabras if p in texto), None)
        if hallada:
            etiquetas.append(etiqueta)
            for sg in siglas:
                areas.setdefault(sg, f"Coincide con «{hallada}»")

    if not areas:
        areas["SEC"] = "Sin coincidencias claras: revisión manual por Secretaría Municipal"

    faltantes = []
    if not (s.telefono or s.correo):
        faltantes.append("Teléfono o correo de contacto")
    if not s.colonia:
        faltantes.append("Colonia")
    if len((s.descripcion or "").strip()) < 20:
        faltantes.append("Descripción más detallada del asunto")

    for sg, sim in similares(texto, s.historial or []):
        if sg not in areas:
            areas[sg] = f"Similar a solicitudes anteriores ({int(sim * 100)}%)"
    nivel, motivo_urg = urgencia(texto)

    return {
        "areas": [{"siglas": k, "motivo": v} for k, v in areas.items()],
        "etiquetas": etiquetas,
        "datos_faltantes": faltantes,
        "urgencia": nivel,
        "motivo_urgencia": motivo_urg,
        "resumen": resumen(s.asunto, s.descripcion),
    }