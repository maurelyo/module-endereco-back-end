<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;


class CreateUnidadeFederativaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_unidade_federativa', function (Blueprint $table) {
            $table->smallIncrements('id_unidade_federativa');
            $table->string('no_unidade_federativa', 30)->unique();
            $table->char('sg_unidade_federativa', 2)->unique();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tb_unidade_federativa');
    }
}
