<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['json.response']], function () {
    // private routes
    Route::middleware('auth:api')->group(function () {
        Route::get('/', 'IndexController@index');
        Route::post('/', 'IndexController@store');
        Route::get('/tipo-endereco', 'TipoEnderecoController@index');
        Route::get('/unidade-federativa', 'UnidadeFederativaController@index');
    });
});
