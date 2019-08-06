<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['api']], function () {
    // private routes
    Route::middleware('auth:api')->group(function () {
        Route::get('/telefone', 'TelefoneController@index');
        Route::post('/email', 'EmailController@store');
        Route::get('/telefone/ddi', 'DdiController@index');
        Route::get('/telefone/tipo-telefone', 'TipoTelefoneController@index');
        Route::get('/email/tipo-email', 'TipoEmailController@index');
    });
});
