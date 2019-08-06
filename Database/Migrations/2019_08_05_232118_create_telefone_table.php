<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTelefoneTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_telefone', function (Blueprint $table) {
            $table->uuid('id_telefone');
            $table->primary('id_telefone');
            $table->smallInteger('id_tipo_telefone');
            $table->foreign('id_tipo_telefone')->references('id_tipo_telefone')->on('tb_tipo_telefone');
            $table->integer('id_ddi');
            $table->foreign('id_ddi')->references('id_ddi')->on('tb_ddi');
            $table->string('nu_telefone', 13);
            $table->timestamp('dt_exclusao')->nullable();
            $table->timestamp('dt_alteracao')->useCurrent();
            $table->integer('id_usuario');
            $table->foreign('id_usuario')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_telefone');
    }
}
