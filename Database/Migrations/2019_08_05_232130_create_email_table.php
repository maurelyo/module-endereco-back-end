<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmailTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tb_email', function (Blueprint $table) {
            $table->uuid('id_email');
            $table->primary('id_email');
            $table->smallInteger('id_tipo_email');
            $table->foreign('id_tipo_email')->references('id_tipo_email')->on('tb_tipo_email');
            $table->string('ds_email', 100);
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
        Schema::dropIfExists('tb_email');
    }
}
