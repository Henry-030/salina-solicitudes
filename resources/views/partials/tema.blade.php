<style>
    :root { --guinda:#611232; --rojo:#9D2449; --oscuro:#3b0a1e; --dorado:#A57F2C; --verde:#002F2A; --gris:#f3f1ef; }

    /* Fondo general */
    body { background: var(--gris); }
    .min-h-screen.bg-gray-100 { background: var(--gris); }

    /* Menu superior */
    nav.bg-white { background: var(--guinda); border-bottom: 4px solid var(--dorado); }
    nav .space-x-8 a { color: #fff !important; border-color: transparent !important; font-weight: 600; opacity: .85; }
    nav .space-x-8 a:hover { opacity: 1; border-color: var(--dorado) !important; }
    nav .space-x-8 a[class*="border-indigo"] { opacity: 1; border-color: var(--dorado) !important; }
    nav button.inline-flex { background: transparent !important; color: #fff !important; }
    nav button.inline-flex span { color: #e8d9a8 !important; }
    nav svg.fill-current { color: #fff; }

    /* Encabezado de cada pagina */
    header.bg-white { background: #fff; border-left: 8px solid var(--guinda); }
    header.bg-white h2 { color: var(--guinda); }

    /* Botones principales */
    .bg-indigo-600, .bg-indigo-500, .bg-indigo-700, .bg-gray-800, .bg-purple-600 { background: var(--guinda) !important; color: #fff !important; }
    .bg-indigo-600:hover, .bg-indigo-500:hover, .bg-gray-800:hover, .bg-purple-600:hover { background: var(--rojo) !important; }
    .bg-green-600 { background: var(--verde) !important; }
    .text-indigo-600, .text-indigo-500 { color: var(--guinda) !important; }

    /* Tarjetas */
    .bg-white.shadow.sm\:rounded-lg, .bg-white.shadow-sm.sm\:rounded-lg { border-top: 4px solid var(--guinda); }

    /* Tablas */
    table thead { background: #f6eef1; }
    table th { color: var(--guinda); }

    /* Login / registro */
    .min-h-screen.sm\:justify-center { background: linear-gradient(160deg, var(--oscuro) 0%, var(--guinda) 55%, var(--rojo) 100%); }
    .min-h-screen.sm\:justify-center svg.fill-current { color: #fff; }
    .min-h-screen.sm\:justify-center .bg-white { border-top: 5px solid var(--dorado); }
    .min-h-screen.sm\:justify-center a.underline { color: var(--guinda); }
</style>