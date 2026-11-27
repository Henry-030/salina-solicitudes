<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dependencias', function (Blueprint $t) {
            $t->id();
            $t->string('nombre');
            $t->string('siglas')->unique();
            $t->string('correo')->nullable();
            $t->boolean('copia_obligatoria')->default(false);
            $t->boolean('activa')->default(true);
            $t->timestamps();
        });

        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('dependencia_id')->nullable()->constrained('dependencias')->nullOnDelete();
            $t->boolean('activo')->default(true);
            $t->string('rol')->default('oficialia');
        });

        Schema::create('solicitantes', function (Blueprint $t) {
            $t->id();
            $t->string('nombre');
            $t->string('telefono')->nullable();
            $t->string('correo')->nullable();
            $t->string('colonia')->nullable();
            $t->json('datos_adicionales')->nullable();
            $t->timestamps();
        });

        Schema::create('tipos_asunto', function (Blueprint $t) {
            $t->id();
            $t->string('nombre')->unique();
            $t->timestamps();
        });

        Schema::create('etiquetas', function (Blueprint $t) {
            $t->id();
            $t->string('nombre')->unique();
            $t->timestamps();
        });

        Schema::create('solicitudes', function (Blueprint $t) {
            $t->id();
            $t->string('folio')->unique();
            $t->date('fecha_recepcion');
            $t->string('asunto');
            $t->text('descripcion')->nullable();
            $t->string('dependencia_origen')->nullable();
            $t->foreignId('solicitante_id')->constrained('solicitantes');
            $t->foreignId('recibido_por')->constrained('users');
            $t->foreignId('tipo_asunto_id')->nullable()->constrained('tipos_asunto');
            $t->boolean('doc_legible')->default(true);
            $t->boolean('doc_completo')->default(true);
            $t->text('observaciones_revision')->nullable();
            $t->unsignedSmallInteger('plazo_dias')->default(15);
            $t->date('fecha_limite')->nullable();
            $t->string('estado')->default('recibida');
            $t->timestamps();
            $t->softDeletes();
            $t->index(['estado', 'fecha_limite']);
        });

        Schema::create('etiqueta_solicitud', function (Blueprint $t) {
            $t->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $t->foreignId('etiqueta_id')->constrained('etiquetas')->cascadeOnDelete();
            $t->primary(['solicitud_id', 'etiqueta_id']);
        });

        Schema::create('turnados', function (Blueprint $t) {
            $t->id();
            $t->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $t->foreignId('dependencia_id')->constrained('dependencias');
            $t->date('fecha_canalizacion');
            $t->date('fecha_limite')->nullable();
            $t->string('estado')->default('pendiente');
            $t->boolean('es_copia')->default(false);
            $t->boolean('sugerida_por_ia')->default(false);
            $t->foreignId('canalizado_por')->constrained('users');
            $t->timestamps();
        });

        Schema::create('documentos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $t->foreignId('turnado_id')->nullable()->constrained('turnados')->nullOnDelete();
            $t->string('tipo');
            $t->string('nombre_original');
            $t->string('ruta');
            $t->string('hash_sha256', 64);
            $t->boolean('visible_ciudadano')->default(false);
            $t->boolean('autorizado')->default(false);
            $t->foreignId('subido_por')->constrained('users');
            $t->timestamps();
        });

        Schema::create('respuestas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('turnado_id')->constrained('turnados')->cascadeOnDelete();
            $t->text('texto');
            $t->string('estado')->default('registrada');
            $t->foreignId('registrada_por')->constrained('users');
            $t->timestamps();
        });

        Schema::create('prorrogas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('turnado_id')->constrained('turnados')->cascadeOnDelete();
            $t->unsignedSmallInteger('dias_adicionales')->default(15);
            $t->text('motivo');
            $t->string('estado')->default('pendiente');
            $t->foreignId('solicitada_por')->constrained('users');
            $t->timestamps();
        });

        Schema::create('apercibimientos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('turnado_id')->constrained('turnados')->cascadeOnDelete();
            $t->foreignId('documento_id')->nullable()->constrained('documentos')->nullOnDelete();
            $t->string('estado')->default('borrador');
            $t->boolean('copia_rrhh')->default(true);
            $t->timestamps();
        });

        Schema::create('movimientos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('accion');
            $t->json('detalle')->nullable();
            $t->string('ip', 45)->nullable();
            $t->string('hash_previo', 64)->nullable();
            $t->string('hash', 64);
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('autorizaciones', function (Blueprint $t) {
            $t->id();
            $t->string('accion');
            $t->string('objeto_type');
            $t->unsignedBigInteger('objeto_id');
            $t->unsignedSmallInteger('paso_orden')->default(1);
            $t->string('rol_requerido');
            $t->string('estado')->default('pendiente');
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('comentario')->nullable();
            $t->timestamp('resuelto_en')->nullable();
            $t->timestamps();
        });

        Schema::create('notificaciones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('solicitud_id')->nullable()->constrained('solicitudes')->cascadeOnDelete();
            $t->string('canal');
            $t->string('destinatario');
            $t->string('asunto');
            $t->text('mensaje')->nullable();
            $t->string('estado')->default('pendiente');
            $t->timestamps();
        });

        Schema::create('ia_sugerencias', function (Blueprint $t) {
            $t->id();
            $t->foreignId('solicitud_id')->constrained('solicitudes')->cascadeOnDelete();
            $t->json('areas_sugeridas')->nullable();
            $t->json('etiquetas_sugeridas')->nullable();
            $t->json('datos_faltantes')->nullable();
            $t->boolean('aceptada')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['ia_sugerencias','notificaciones','autorizaciones','movimientos','apercibimientos',
                  'prorrogas','respuestas','documentos','turnados','etiqueta_solicitud','solicitudes',
                  'etiquetas','tipos_asunto','solicitantes'] as $tabla) {
            Schema::dropIfExists($tabla);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropConstrainedForeignId('dependencia_id');
            $t->dropColumn(['activo', 'rol']);
        });
        Schema::dropIfExists('dependencias');
    }
};