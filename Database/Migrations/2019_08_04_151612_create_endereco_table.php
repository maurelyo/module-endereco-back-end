<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


class CreateEnderecoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_endereco', function (Blueprint $table) {
            $table->uuid('id_endereco');
            $table->primary('id_endereco');
            $table->smallInteger('id_tipo_endereco');
            $table->foreign('id_tipo_endereco')->references('id_tipo_endereco')->on('tb_tipo_endereco');
            $table->smallInteger('id_unidade_federativa');
            $table->foreign('id_unidade_federativa')->references('id_unidade_federativa')->on('tb_unidade_federativa');
            $table->string('co_cep', 8)->nullable();
            $table->string('ds_logradouro', 200);
            $table->string('co_numero', 10);
            $table->string('no_cidade', 80);
            $table->string('no_bairro', 80);
            $table->string('ds_referencia', 100)->nullable();
            $table->timestamp('dt_exclusao')->nullable();
            $table->timestamp('dt_alteracao')->useCurrent();
            $table->integer('id_usuario')->useCurrent();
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
        Schema::dropIfExists('tb_endereco');
    }
}
