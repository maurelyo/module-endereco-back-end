<?php

use Illuminate\Support\Facades\Route;


Route::group(['middleware' => ['api']], function () {
    // private routes
    Route::middleware('auth:api')->group(function () {
        Route::get('/telefone',                     'TelefoneController@index');
        Route::get('/telefone/{telefone}',          'TelefoneController@show');
        Route::post('/telefone',                    'TelefoneController@store');
        Route::put('/telefone/{telefone}',          'TelefoneController@update');
        Route::delete('/telefone/{telefone}',       'TelefoneController@destroy');

        Route::get('/email',                     'EmailController@index');
        Route::get('/email/{email}',          'EmailController@show');
        Route::post('/email',                    'EmailController@store');
        Route::put('/email/{email}',          'EmailController@update');
        Route::delete('/email/{email}',       'EmailController@destroy');

        Route::get('/telefone/ddi',             'DdiController@index');
        Route::get('/telefone/tipo-telefone',   'TipoTelefoneController@index');
        Route::get('/email/tipo-email',         'TipoEmailController@index');
    });
});
