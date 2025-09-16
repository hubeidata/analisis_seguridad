<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequerimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requerimientos', function (Blueprint $table) {
            $table->id();
            $table->string('cod_req')->nullable();
            $table->unsignedBigInteger('id_origen_tipo')->nullable();
            $table->unsignedBigInteger('id_dep');
            $table->unsignedBigInteger('id_prov');
            $table->unsignedBigInteger('id_dist');
            $table->char('estado_referencias')->default('0');
            $table->char('estado_constancias')->default('0');
            $table->date('ref_doc_fecha')->nullable();
            $table->string('ref_doc_nro')->nullable();
            $table->text('observaciones')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->date('created_at');
            $table->date('updated_at')->nullable();
            $table->date('deleted_at')->nullable();
            $table->char('estado', 1)->default('1');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('requerimientos');
    }
}
