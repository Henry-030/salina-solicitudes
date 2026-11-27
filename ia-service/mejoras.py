import math
import re
import unicodedata
from collections import Counter

STOP = set("de la el en y a los las un una por con para que del al se su sus es lo como mas pero este esta estos estas muy sobre entre hay ya me mi nos le les ser fue son tiene ciudadano solicita atencion siguiente asunto colonia".split())

ALTA = ["incendio", "inundacion", "derrumbe", "emergencia", "herido", "peligro", "fuga de gas", "accidente", "sismo", "huracan", "cable caido", "urgente", "riesgo"]
MEDIA = ["fuga", "apagon", "sin luz", "sin agua", "robo", "asalto", "violencia", "bache", "drenaje", "aguas negras", "amenaza", "acoso"]


def norm(t):
    t = unicodedata.normalize("NFD", (t or "").lower())
    return "".join(c for c in t if unicodedata.category(c) != "Mn")


def tokens(t):
    return [w for w in re.findall(r"[a-z0-9]+", norm(t)) if len(w) > 2 and w not in STOP]


def similares(texto, historial, umbral=0.3, maximo=2):
    docs = [tokens(h.get("texto", "")) for h in historial]
    q = tokens(texto)
    if not q or not docs:
        return []
    n = len(docs) + 1
    df = Counter()
    for d in docs + [q]:
        df.update(set(d))
    idf = {w: math.log((n + 1) / (c + 1)) + 1 for w, c in df.items()}

    def vec(d):
        tf = Counter(d)
        return {w: (c / len(d)) * idf[w] for w, c in tf.items()}

    def cos(a, b):
        dot = sum(v * b.get(w, 0) for w, v in a.items())
        na = math.sqrt(sum(v * v for v in a.values()))
        nb = math.sqrt(sum(v * v for v in b.values()))
        return dot / (na * nb) if na and nb else 0

    vq = vec(q)
    puntaje = {}
    for h, d in zip(historial, docs):
        if not d:
            continue
        sim = cos(vq, vec(d))
        if sim >= umbral:
            for sg in h.get("siglas", []):
                puntaje[sg] = max(puntaje.get(sg, 0), sim)
    return sorted(puntaje.items(), key=lambda x: -x[1])[:maximo]


def urgencia(texto):
    t = norm(texto)
    for p in ALTA:
        if p in t:
            return "alta", f"Contiene «{p}»"
    for p in MEDIA:
        if p in t:
            return "media", f"Contiene «{p}»"
    return "baja", "Sin indicios de urgencia"


def resumen(asunto, descripcion, limite=140):
    d = re.sub(r"\s+", " ", (descripcion or "").strip())
    m = re.match(r"(.+?[.!?])(\s|$)", d)
    frase = m.group(1) if m else d
    base = f"{asunto}. {frase}".strip() if frase else (asunto or "")
    if len(base) > limite:
        base = base[:limite].rsplit(" ", 1)[0] + "…"
    return base