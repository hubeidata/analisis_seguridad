<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidoInformacionAccesoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedido_informacion_acceso', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('id_req')->nullable();
            $table->string('nro')->comment('Nro del pedido de informacion');
            $table->string('year')->comment('Año del pedido de informacion');
            $table->date('fecha')->comment('Fecha del pedido de informacion');
            $table->string('path_doc_file')->comment('Pedido de informacion scaneado')->nullable();
            $table->string('nro_ht');
            $table->date('fecha_ht');
            $table->string('nro_oficio');
            $table->string('nro_informe');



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
        Schema::dropIfExists('pedido_informacion_acceso');
    }
}
