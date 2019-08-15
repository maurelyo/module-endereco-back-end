<?php


namespace App\Modules\Contato\Database\Seeds;

use App\Core\Domain\RoleEntity;
use DateTime;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModulePermissionSeeder extends Seeder
{
    public function run()
    {
        $array = [
            '\App\Modules\Contato\Http\Controllers\TelefoneController@index',
            '\App\Modules\Contato\Http\Controllers\TelefoneController@store',
            '\App\Modules\Contato\Http\Controllers\TelefoneController@show',
            '\App\Modules\Contato\Http\Controllers\TelefoneController@update',
            '\App\Modules\Contato\Http\Controllers\TelefoneController@destroy',

            '\App\Modules\Contato\Http\Controllers\EmailController@index',
            '\App\Modules\Contato\Http\Controllers\EmailController@store',
            '\App\Modules\Contato\Http\Controllers\EmailController@show',
            '\App\Modules\Contato\Http\Controllers\EmailController@update',
            '\App\Modules\Contato\Http\Controllers\EmailController@destroy',

            '\App\Modules\Contato\Http\Controllers\TipoEmailController@index',
            '\App\Modules\Contato\Http\Controllers\TipoTelefoneController@index',
        ];
        foreach ($array as $strName) {
            DB::table('permissions')->insert([
                'name' => $strName,
                'guard_name' => RoleEntity::GUARD_NAME,
                'created_at' => new DateTime,
                'updated_at' => new DateTime,
            ]);
        }
    }
}
