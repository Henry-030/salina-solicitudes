# Sistema Digital de Gesti&oacute;n y Seguimiento de Solicitudes Ciudadanas

**DISRUPTIC Hackathon 2026 &middot; Problem&aacute;tica #2** &middot; H. Ayuntamiento de Salina Cruz &times; Instituto Tecnol&oacute;gico de Salina Cruz

Plataforma web para la **Oficial&iacute;a de Partes** del Municipio de Salina Cruz. Permite recibir, registrar, canalizar y dar seguimiento a las solicitudes ciudadanas, con un **modelo h&iacute;brido**: la ciudadan&iacute;a entrega sus documentos en ventanilla y el personal municipal los gestiona en el sistema.
Equipo: Chitronix
-Nolasco Jimenez Jesus Enrique 
-Amador Lopez Carlos Armando
-Pérez Lopez Christofer 

## Flujo del sistema

Recepci&oacute;n f&iacute;sica &rarr; Registro digital y folio &rarr; Acuse con QR &rarr; Digitalizaci&oacute;n del expediente &rarr; Canalizaci&oacute;n a las &aacute;reas &rarr; Seguimiento y alertas &rarr; Respuesta municipal &rarr; Consulta ciudadana

## Funcionalidades

### 1. Recepci&oacute;n y registro
- Registro de la solicitud y del solicitante (nombre, tel&eacute;fono, correo, colonia).
- Folio &uacute;nico autom&aacute;tico (`SAL-2026-00001`).
- Acuse de recibo en PDF con c&oacute;digo QR, fecha, persona que recibi&oacute; y plazo de 15 a 30 d&iacute;as h&aacute;biles.
- Expediente electr&oacute;nico con documentos digitalizados y huella SHA-256.
- Eliminaci&oacute;n de expedientes solo por administrador, con motivo obligatorio y registro de la acci&oacute;n.

### 2. Canalizaci&oacute;n a &aacute;reas
- Turnado a una o varias &aacute;reas municipales (35 &aacute;reas con sus siglas).
- Copia obligatoria a Jefatura de Oficina de Presidencia y Secretar&iacute;a Municipal.
- Notificaci&oacute;n por correo electr&oacute;nico a las &aacute;reas.
- Respuestas, observaciones y pr&oacute;rrogas por &aacute;rea.
- Historial de movimientos por folio.

### 3. Seguimiento y portal ciudadano
- Tablero con tarjetas, filtros por estado, &aacute;rea y fechas, y **sem&aacute;foro** (en tiempo, por vencer, atrasada).
- Portal p&uacute;blico de consulta por folio, validado con el tel&eacute;fono o correo registrado, sin exponer datos personales.
- Registro de ciudadano y secci&oacute;n *Mis solicitudes*.
- Aviso al ciudadano por WhatsApp (asistido, con el mensaje ya redactado).

### 4. Alertas y control de plazos
- Revisi&oacute;n de plazos con alerta a los 15 d&iacute;as h&aacute;biles sin atenci&oacute;n.
- Solicitud de pr&oacute;rroga de 15 d&iacute;as h&aacute;biles: el &aacute;rea la solicita y Oficial&iacute;a o administraci&oacute;n la autoriza o rechaza.
- Apercibimiento en borrador con copia a Recursos Humanos, sujeto a validaci&oacute;n del administrador.

## Inteligencia Artificial

Servicio independiente en Python (FastAPI, puerto 8001) que **sugiere** y nunca decide:
- &Aacute;reas responsables, por reglas editables (pantalla de administrador) y similitud TF-IDF.
- Etiquetas, urgencia sugerida con su motivo, resumen y datos faltantes.

El personal de Oficial&iacute;a revisa y decide la canalizaci&oacute;n final.

## Roles y permisos

| Rol | Qu&eacute; puede hacer |
|---|---|
| Administrador | Todo, incluida la validaci&oacute;n de apercibimientos, la eliminaci&oacute;n con motivo y las reglas de IA |
| Oficial&iacute;a de Partes | Registrar, sugerir con IA, turnar, revisar plazos, resolver pr&oacute;rrogas, avisar por WhatsApp |
| &Aacute;rea responsable | Ver sus turnados, registrar respuestas y solicitar pr&oacute;rrogas |
| Recursos Humanos | Solo lectura; recibe copia de los apercibimientos |
| Ciudadano | Consultar sus solicitudes y sus respuestas |

## Tecnolog&iacute;as

- **Backend:** Laravel 13, PHP 8.5, MySQL
- **Frontend:** Blade, Tailwind (Breeze) y CSS propio con la paleta gob.mx
- **PDF y QR:** DomPDF y bacon/qr-code
- **IA:** Python, FastAPI, Uvicorn
- **Correo:** SMTP
- **Acceso p&uacute;blico para la demo:** Cloudflare Tunnel

## Instalaci&oacute;n

Requisitos: PHP 8.5, Composer, MySQL, Node.js y Python 3.

```bash
# 1. Dependencias
composer install
npm install
npm run build

# 2. Configuraci&oacute;n
cp .env.example .env
php artisan key:generate
# Edita .env con la base de datos (salina_solicitudes) y el correo SMTP

# 3. Base de datos
php artisan migrate

# 4. Servicio de IA (en otra terminal)
cd ia-service
pip install fastapi uvicorn
python -m uvicorn main:app --port 8001

# 5. Aplicaci&oacute;n (en otra terminal)
php artisan serve
```

La aplicaci&oacute;n queda en `http://127.0.0.1:8000`.

## Estructura

```
app/                Controladores, modelos y middleware (roles)
resources/views/    Vistas Blade (portada, tablero, solicitudes, consulta)
routes/web.php      Rutas protegidas por rol
ia-service/         Servicio de IA (FastAPI)
lang/               Textos en espa&ntilde;ol
```

## Sujeto a factibilidad

Como indica el reto, estas integraciones deben validarse con el Ayuntamiento y quedan como siguiente fase:
- Llave MX como autenticaci&oacute;n ciudadana.
- Env&iacute;o autom&aacute;tico por WhatsApp Business (hoy es asistido) o SMS.
- Firma electr&oacute;nica avanzada.
- Integraci&oacute;n con los sistemas de las dependencias municipales.
- Efectos administrativos de los apercibimientos (hoy son borradores que valida el administrador).

## Visi&oacute;n a futuro

Gesti&oacute;n digital de tr&aacute;mites y servicios municipales: solicitudes en l&iacute;nea, adjuntos, notificaciones, reportes por periodo, &aacute;rea y tiempos de atenci&oacute;n, e indicadores de desempe&ntilde;o de las &aacute;reas.

## Equipo

Proyecto desarrollado por estudiantes de Ingenier&iacute;a en Tecnolog&iacute;as de la Informaci&oacute;n y Comunicaciones, Instituto Tecnol&oacute;gico de Salina Cruz.
