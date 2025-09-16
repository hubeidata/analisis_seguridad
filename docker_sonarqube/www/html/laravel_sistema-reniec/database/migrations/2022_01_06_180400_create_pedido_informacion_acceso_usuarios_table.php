<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidoInformacionAccesoUsuariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pedido_informacion_acceso_usuarios', function (Blueprint $table) {

            $table->id();
            $table->unsignedBigInteger('id_pedido_acceso');
            $table->unsignedBigInteger('id_requerimientos');
            $table->boolean('estado')->default(true);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pedido_informacion_acceso_usuarios');
    }
}
