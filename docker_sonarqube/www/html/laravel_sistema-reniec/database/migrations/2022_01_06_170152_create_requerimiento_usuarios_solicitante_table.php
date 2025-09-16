<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequerimientoUsuariosSolicitanteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requerimiento_usuarios_solicitante', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('id_req');
            $table->string('dni');
            $table->string('cip');
            $table->string('grado');
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('unidad');

            $table->string('unidad1')->nullable();;
            $table->string('unidad2')->nullable();;
            $table->string('unidad3')->nullable();;
            $table->string('unidad4')->nullable();;
            $table->string('unidad5')->nullable();;
            $table->string('unidad6')->nullable();;
            $table->string('unidad7')->nullable();;
            $table->string('unidad8')->nullable();;
            $table->string('unidad9')->nullable();;

            $table->string('correo_unidad');
            $table->string('telf_jefe_unidad');

            $table->string('email_personal');
            $table->string('email_institucional');
            $table->string('telf_personal');
            $table->string('telf_unidad')->nullable();
            $table->unsignedBigInteger('id_motivo_tipo');
            $table->unsignedBigInteger('id_servicio_tipo');
            $table->unsignedBigInteger('id_acceso_tipo');
            $table->unsignedBigInteger('id_calificacion_tipo')->default('1');
            $table->unsignedBigInteger('id_constancias')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('nro_acta')->nullable();
            $table->string('path_doc_file')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->date('created_at');
            $table->date('updated_at')->nullable();
            $table->date('deleted_at')->nullable();

            $table->char('estado', 1)->default('1');
            $table->string('year_creacion')->nullable();
            $table->string('fecha_inactivo')->nullable();
            $table->string('motivo_desha')->nullable();;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('requerimiento_usuarios_solicitante');
    }
}
