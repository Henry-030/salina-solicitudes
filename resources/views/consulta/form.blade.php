<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Consulta de solicitudes &middot; Salina Cruz</title>
<style>
:root { --guinda:#611232; --rojo:#9D2449; --oscuro:#3b0a1e; --dorado:#A57F2C; --verde:#002F2A; --gris:#f3f1ef; }
* { box-sizing:border-box; }
body { margin:0; font-family:"Figtree","Segoe UI",Arial,sans-serif; background:var(--gris); color:#2b2b2b; min-height:100vh; display:flex; flex-direction:column; }
a { text-decoration:none; }
.wrap { max-width:1100px; margin:0 auto; padding:0 24px; width:100%; }
header { background:var(--guinda); color:#fff; border-bottom:4px solid var(--dorado); }
header .wrap { display:flex; justify-content:space-between; align-items:center; padding-top:16px; padding-bottom:16px; }
header .marca b { font-size:20px; display:block; }
header .marca small { opacity:.8; font-size:12px; }
header nav a { color:#fff; font-weight:600; margin-left:24px; font-size:15px; }
header nav a:hover { text-decoration:underline; }
.hero { background:linear-gradient(160deg, var(--oscuro) 0%, var(--guinda) 55%, var(--rojo) 100%); color:#fff; padding:44px 0 90px; border-radius:0 0 50% 50% / 0 0 40px 40px; text-align:center; }
.hero h1 { font-size:34px; margin:0 0 8px; }
.hero p { margin:0; opacity:.9; font-size:17px; }
main { flex:1; }
.caja { background:#fff; max-width:480px; margin:-50px auto 0; border-radius:12px; padding:30px; box-shadow:0 4px 16px rgba(0,0,0,.15); border-top:5px solid var(--dorado); }
.caja label { display:block; font-size:13px; font-weight:700; color:var(--guinda); margin:14px 0 6px; }
.caja input { width:100%; border:1px solid #c9c4bf; border-radius:8px; padding:12px 14px; font-size:16px; outline:none; }
.caja input:focus { border-color:var(--guinda); box-shadow:0 0 0 3px rgba(97,18,50,.15); }
.caja input.folio { font-family:Consolas,monospace; text-transform:uppercase; }
.error { color:#b00020; font-size:13px; margin:8px 0 0; }
.btn-consultar { width:100%; margin-top:22px; background:var(--guinda); color:#fff; border:0; border-radius:8px; padding:14px; font-size:17px; font-weight:700; cursor:pointer; }
.btn-consultar:hover { background:var(--rojo); }
.privado { text-align:center; font-size:12px; color:#777; margin:20px 0 0; }
footer { margin-top:40px; background:var(--verde); color:#cfe3df; font-size:13px; padding:22px 0; border-top:4px solid var(--dorado); }
</style>
</head>
<body>
<header>
    <div class="wrap">
        <div class="marca">
            <b>H. Ayuntamiento de Salina Cruz</b>
            <small>Oficial&iacute;a de Partes &middot; Periodo 2025-2027</small>
        </div>
        <nav>
            <a href="{{ url('/') }}">Inicio</a>
            <a href="{{ url('/consulta') }}">Consulta</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="wrap">
        <h1>Consulta tu solicitud</h1>
        <p>Ingresa tu folio y el tel&eacute;fono o correo que registraste en ventanilla.</p>
    </div>
</section>

<main class="wrap">
    <div class="caja">
        <form method="POST" action="{{ route('consulta.buscar') }}">
            @csrf
            <label for="folio">Folio</label>
            <input id="folio" class="folio" name="folio" value="{{ old('folio', $folio) }}" placeholder="Ej. SAL-2026-00001" required>
            <label for="contacto">Tel&eacute;fono o correo electr&oacute;nico</label>
            <input id="contacto" name="contacto" value="{{ old('contacto') }}" placeholder="El que diste en ventanilla" required>
            @error('contacto')<p class="error">{{ $message }}</p>@enderror
            @error('folio')<p class="error">{{ $message }}</p>@enderror
            <button type="submit" class="btn-consultar">Consultar</button>
        </form>
        <p class="privado">Tus datos personales no se muestran en esta consulta.</p>
    </div>
</main>

<footer>
    <div class="wrap">H. Ayuntamiento de Salina Cruz &middot; Oficial&iacute;a de Partes &middot; Unidad de Enlace de Transformaci&oacute;n Digital</div>
</footer>
</body>
</html>