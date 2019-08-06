<?php


namespace App\Modules\Contato\Database\Seeds;

use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulePermissionSeeder extends Seeder
{
    const GUARD_NAME = 'api';

    public function run()
    {
        $array = [
            '\App\Modules\Contato\Http\Controllers\IndexController@index',
            '\App\Modules\Contato\Http\Controllers\IndexController@store',
            '\App\Modules\Contato\Http\Controllers\IndexController@show',
            '\App\Modules\Contato\Http\Controllers\IndexController@update',
            '\App\Modules\Contato\Http\Controllers\IndexController@destroy',
            '\App\Modules\Contato\Http\Controllers\TipoContatoController@index',
            '\App\Modules\Contato\Http\Controllers\UnidadeFederativaController@index',
        ];
        foreach ($array as $strName) {
            DB::table('permissions')->insert([
                'name' => $strName,
                'guard_name' => self::GUARD_NAME,
                'created_at' => new DateTime,
                'updated_at' => new DateTime,
            ]);
        }
    }
}
