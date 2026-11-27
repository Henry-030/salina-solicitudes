<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Oficialía de Partes · H. Ayuntamiento de Salina Cruz</title>
    <style>
        :root { --guinda:#611232; --rojo:#9D2449; --oscuro:#3b0a1e; --dorado:#A57F2C; --verde:#002F2A; --gris:#f3f1ef; }
        * { box-sizing: border-box; }
        body { margin:0; font-family: "Figtree", "Segoe UI", Arial, sans-serif; background:var(--gris); color:#2b2b2b; }
        a { text-decoration:none; }
        .wrap { max-width:1100px; margin:0 auto; padding:0 24px; }
        header { background:var(--guinda); color:#fff; border-bottom:4px solid var(--dorado); }
        header .wrap { display:flex; justify-content:space-between; align-items:center; padding-top:16px; padding-bottom:16px; }
        header .marca b { font-size:20px; display:block; }
        header .marca small { opacity:.8; font-size:12px; }
        header nav a { color:#fff; font-weight:600; margin-left:24px; font-size:15px; }
        header nav a:hover { text-decoration:underline; }
        .hero { background:linear-gradient(160deg, var(--oscuro) 0%, var(--guinda) 55%, var(--rojo) 100%); color:#fff; padding:56px 0 90px; border-radius:0 0 50% 50% / 0 0 40px 40px; }
        .hero h1 { font-size:38px; margin:0 0 8px; }
        .hero p { margin:0; opacity:.9; font-size:18px; }
        .buscador { display:flex; margin-top:28px; background:#fff; border-radius:999px; overflow:hidden; box-shadow:0 8px 24px rgba(0,0,0,.3); }
        .buscador input { flex:1; border:0; padding:20px 28px; font-size:18px; outline:none; color:#333; }
        .buscador button { background:var(--oscuro); color:#fff; border:0; padding:0 38px; font-size:17px; font-weight:700; cursor:pointer; }
        .buscador button:hover { background:#000; }
        .nota { font-size:13px; opacity:.85; margin-top:10px; }
        .tarjetas { display:grid; grid-template-columns:repeat(auto-fit, minmax(290px, 1fr)); gap:22px; margin-top:-48px; }
        .tarjeta { background:#fff; border-radius:12px; padding:26px; box-shadow:0 4px 16px rgba(0,0,0,.12); border-top:5px solid var(--guinda); }
        .tarjeta:nth-child(2) { border-top-color:var(--dorado); }
        .tarjeta:nth-child(3) { border-top-color:var(--verde); }
        .tarjeta h2 { margin:0 0 8px; font-size:20px; color:var(--guinda); }
        .tarjeta p { margin:0; color:#555; font-size:15px; line-height:1.5; }
        .botones { margin-top:18px; display:flex; gap:10px; flex-wrap:wrap; }
        .btn { display:inline-block; padding:10px 20px; border-radius:8px; font-weight:700; font-size:14px; }
        .btn-guinda { background:var(--guinda); color:#fff; }
        .btn-guinda:hover { background:var(--rojo); }
        .btn-borde { border:2px solid var(--guinda); color:var(--guinda); }
        .btn-borde:hover { background:var(--guinda); color:#fff; }
        .btn-verde { background:var(--verde); color:#fff; }
        .btn-verde:hover { background:#014a42; }
        .semaforo { list-style:none; padding:0; margin:10px 0 0; }
        .semaforo li { display:flex; align-items:center; gap:10px; margin:7px 0; font-size:15px; }
        .punto { width:14px; height:14px; border-radius:50%; display:inline-block; }
        .usuario { display:inline-flex; align-items:center; gap:10px; margin-left:24px; }
        .avatar { width:34px; height:34px; border-radius:50%; background:var(--dorado); color:#fff; font-weight:700; display:inline-flex; align-items:center; justify-content:center; }
        .usuario small { opacity:.8; display:block; font-size:11px; line-height:1; }
        .usuario b { font-size:14px; line-height:1.2; }
        .btn-salir { background:transparent; border:1px solid #fff; color:#fff; border-radius:6px; padding:5px 12px; font-size:13px; cursor:pointer; margin-left:12px; }
        .btn-salir:hover { background:#fff; color:var(--guinda); }
        footer { margin-top:40px; background:var(--verde); color:#cfe3df; font-size:13px; padding:22px 0; border-top:4px solid var(--dorado); }
    </style>
</head>
<body>
    <header>
        <div class="wrap">
            <div class="marca">
                <b>H. Ayuntamiento de Salina Cruz</b>
                <small>Oficialía de Partes · Periodo 2025-2027</small>
            </div>
            <nav>
                @auth
                    @php $u = auth()->user(); $destino = $u->rol === 'ciudadano' ? route('mis-solicitudes') : route('dashboard'); @endphp
                    <a href="{{ $destino }}" class="usuario">
                        <span class="avatar">{{ strtoupper(mb_substr($u->name, 0, 1)) }}</span>
                        <span><small>{{ $u->rol === 'ciudadano' ? 'Ciudadano' : ucfirst($u->rol) }}</small><b>{{ $u->name }}</b></span>
                    </a>
                @endauth
                <a href="{{ url('/consulta') }}">Consulta</a>
                @auth
                    @php $u = auth()->user(); $destino = $u->rol === 'ciudadano' ? route('mis-solicitudes') : route('dashboard'); @endphp
                    
                    <a href="{{ $destino }}" style="margin-left:14px">{{ $u->rol === 'ciudadano' ? 'Mis solicitudes' : 'Ir al panel' }}</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button class="btn-salir" type="submit">Salir</button>
                    </form>
                @else
                    <a href="{{ url('/login') }}">Iniciar sesión</a>
                @endauth
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="wrap">
            <h1>Seguimiento de Solicitudes Ciudadanas</h1>
            <p>Consulta el estado de tu trámite con el folio de tu acuse.</p>
            @php $directo = auth()->check() && auth()->user()->rol === 'ciudadano'; @endphp
            <form method="{{ $directo ? 'POST' : 'GET' }}" action="{{ $directo ? route('consulta.directa') : url('/consulta') }}" class="buscador">
                @if($directo) @csrf @endif
                <input name="folio" placeholder="Ejemplo: SAL-2026-00109" required>
                <button type="submit">Buscar</button>
            </form>
            @if($errors->any())<p class="nota" style="background:#fff;color:#9D2449;padding:8px 14px;border-radius:8px;display:inline-block;opacity:1">{{ $errors->first() }}</p>@endif
            <p class="nota">@if($directo) Sesión iniciada: se validará con el correo de tu cuenta. @else Te pediremos tu teléfono o correo para validar tu identidad. @endif</p>
        </div>
    </section>

    <main class="wrap">
        <div class="tarjetas">
            <div class="tarjeta">
                <h2>Soy ciudadano</h2>
                <p>Crea tu cuenta para ver tus solicitudes y descargar respuestas.</p>
                <div class="botones">
                    @guest
                        <a class="btn btn-guinda" href="{{ url('/register') }}">Crear cuenta</a>
                        <a class="btn btn-borde" href="{{ url('/login') }}">Entrar</a>
                    @endguest
                    @auth
                        @if(auth()->user()->rol === 'ciudadano')
                            <a class="btn btn-guinda" href="{{ route('mis-solicitudes') }}">Ir a mi panel</a>
                        @endif
                    @endauth
                </div>
            </div>
            <div class="tarjeta">
                <h2>Personal municipal</h2>
                <p>Administración, Oficialía de Partes, áreas responsables y Recursos Humanos.</p>
                <div class="botones">
                    @guest
                        <a class="btn btn-verde" href="{{ url('/login') }}">Iniciar sesión</a>
                    @endguest
                    @auth
                        @if(auth()->user()->rol !== 'ciudadano')
                            <a class="btn btn-verde" href="{{ route('dashboard') }}">Ir a mi panel</a>
                        @endif
                    @endauth
                </div>
            </div>
            <div class="tarjeta">
                <h2>¿Cómo funciona?</h2>
                <ul class="semaforo">
                    <li><span class="punto" style="background:#2e9e5b"></span> En tiempo</li>
                    <li><span class="punto" style="background:#e8b923"></span> Próxima a vencer</li>
                    <li><span class="punto" style="background:#d6322f"></span> Vencida</li>
                </ul>
                <p style="font-size:13px;margin-top:8px">Plazo estimado de respuesta: 15 a 30 días hábiles.</p>
            </div>
        </div>
    </main>

    <footer>
        <div class="wrap">Oficialía de Partes · Unidad de Enlace de Transformación Digital · Llave MX y WhatsApp: sujetas a factibilidad.</div>
    </footer>
</body>
</html>